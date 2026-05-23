<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccessRequestController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'video_id' => 'required|exists:videos,id',
        ]);

        $user = Auth::user();

        // Cari apakah sebelumnya pernah mengajukan video ini
        $existingRequest = AccessRequest::where('user_id', $user->id)
            ->where('video_id', $request->video_id)
            ->latest()
            ->first();

        if ($existingRequest) {
            // Jika status masih pending, tolak pengajuan ganda
            if ($existingRequest->status === 'pending') {
                return back()->with('error', 'Anda sudah mengajukan akses untuk video ini dan sedang dalam proses.');
            }

            // Jika status approved, cek apakah benar-benar masih aktif
            if ($existingRequest->status === 'approved') {
                // Fallback keamanan jika cronjob telat berjalan 1-2 menit
                $isExpired = $existingRequest->videoAccess && $existingRequest->videoAccess->end_time <= now();

                if (!$isExpired) {
                    return back()->with('error', 'Anda sudah memiliki akses aktif untuk video ini.');
                }
            }

            // Jika statusnya 'rejected' atau 'expired' (atau approved tapi sudah lewat waktu di atas)
            // KITA GUNAKAN addHistory() AGAR MASUK KE TIMELINE!
            $existingRequest->addHistory('pending', 'Mengajukan ulang akses video.');

            return back()->with('success', 'Permintaan akses telah dikirim ulang ke Admin.');
        }

        // PENGAJUAN BARU (Belum pernah mengajukan video ini)
        $newRequest = AccessRequest::create([
            'user_id' => $user->id,
            'video_id' => $request->video_id,
            'status' => 'pending',
            // activity_history dibiarkan null dulu saat create
        ]);

        // Langsung catat riwayat pertamanya agar timeline tidak kosong
        $newRequest->addHistory('pending', 'Mengajukan akses video untuk pertama kalinya.');

        return back()->with('success', 'Pengajuan akses berhasil dikirim! Menunggu persetujuan Admin.');
    }

    public function index()
    {
        $requests = AccessRequest::with(['video.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('customer.requests.index', compact('requests'));
    }
}
