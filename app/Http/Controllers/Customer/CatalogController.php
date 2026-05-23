<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AccessRequest;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::with('category');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $videos = $query->latest()->paginate(12);

        return view('customer.catalog.index', compact('videos'));
    }

    public function show(Video $video)
    {
        $video->load('category');
        $user = Auth::user();

        $access = AccessRequest::with('videoAccess')
            ->where('user_id', $user->id)
            ->where('video_id', $video->id)
            ->latest()
            ->first();

        $status = 'none';

        if ($access) {
            if ($access->status === 'pending') {
                $status = 'pending';
            } elseif ($access->status === 'rejected') {
                $status = 'rejected';
            } elseif ($access->status === 'approved') {
                if ($access->videoAccess && $access->videoAccess->end_time > now()) {
                    $status = 'active';
                } else {
                    $status = 'expired';
                }
            }
        }

        return view('customer.catalog.show', compact('video', 'access', 'status'));
    }

    public function stream(Video $video)
    {
        $user = Auth::user();

        // 1. Cek Keamanan Akses
        $access = AccessRequest::with('videoAccess')
            ->where('user_id', $user->id)
            ->where('video_id', $video->id)
            ->where('status', 'approved')
            ->latest()
            ->first();

        if (!$access || !$access->videoAccess || $access->videoAccess->end_time <= now()) {
            abort(403, 'Akses video ditolak atau batas waktu telah habis.');
        }

        // 2. Cek File & Streaming (MENGGUNAKAN file_path)
        if (!Storage::disk('local')->exists($video->file_path)) {
            abort(404, 'File video tidak ditemukan di server.');
        }

        return response()->file(Storage::disk('local')->path($video->file_path));
    }
}
