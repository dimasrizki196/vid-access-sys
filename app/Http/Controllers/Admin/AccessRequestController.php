<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use Illuminate\Http\Request;
use App\Models\VideoAccess;
use App\Models\AuditLog;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AccessRequestController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'pending');
        $search = $request->query('search');
        $category_id = $request->query('category_id');

        // Input filter waktu dinamis
        $filter_type = $request->query('filter_type');
        $filter_date = $request->query('filter_date');
        $filter_month = $request->query('filter_month');
        $filter_year = $request->query('filter_year');

        // 1. Query Dasar
        $query = AccessRequest::with(['user', 'video.category', 'videoAccess'])->latest();

        // 2. Filter Tab Status
        if ($tab === 'pending') {
            $query->where('status', 'pending');
        } elseif ($tab === 'aktif') {
            $query->where('status', 'approved');
        } elseif ($tab === 'kadaluarsa') {
            $query->where('status', 'expired');
        } elseif ($tab === 'ditolak') {
            $query->where('status', 'rejected');
        }

        // 3. PENCARIAN (Search)
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                    ->orWhereHas('video', fn($v) => $v->where('title', 'like', "%{$search}%"));
            });
        }

        // 4. FILTER KATEGORI
        if ($category_id) {
            $query->whereHas('video', fn($v) => $v->where('category_id', $category_id));
        }

        // 5. FILTER WAKTU DINAMIS
        if ($filter_type === 'harian' && $filter_date) {
            $query->whereDate('created_at', $filter_date);
        } elseif ($filter_type === 'bulanan' && $filter_month) {
            $parts = explode('-', $filter_month); // Format input type="month" adalah YYYY-MM
            if (count($parts) == 2) {
                $query->whereYear('created_at', $parts[0])->whereMonth('created_at', $parts[1]);
            }
        } elseif ($filter_type === 'tahunan' && $filter_year) {
            $query->whereYear('created_at', $filter_year);
        }

        // Pagination (menyimpan semua parameter query di URL)
        $requests = $query->paginate(15)->appends($request->query());

        // Hitung total untuk badge tab (Tetap hitung tanpa filter search agar angkanya akurat secara global)
        $counts = [
            'pending' => AccessRequest::where('status', 'pending')->count(),
            'aktif' => AccessRequest::where('status', 'approved')->count(),
            'kadaluarsa' => AccessRequest::where('status', 'expired')->count(),
            'ditolak' => AccessRequest::where('status', 'rejected')->count(),
        ];

        // Ambil data kategori untuk dropdown filter
        $categories = Category::all();

        return view('admin.requests.index', compact('requests', 'tab', 'counts', 'categories'));
    }

    public function approve(Request $request, $id)
    {
        $request->validate(['end_time' => 'required|date|after:now']);

        $req = AccessRequest::findOrFail($id);
        $req->addHistory('approved', 'Akses disetujui sampai ' . $request->end_time);

        VideoAccess::updateOrCreate(
            ['access_request_id' => $req->id],
            ['start_time' => now(), 'end_time' => Carbon::parse($request->end_time)]
        );

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'APPROVE_ACCESS',
            'description' => "Menyetujui akses untuk {$req->user->name}",
            'target_id' => $req->id
        ]);

        return back()->with('success', 'Akses diberikan.');
    }

    public function reject(Request $request, $id)
    {
        $req = AccessRequest::findOrFail($id);
        $reason = $request->reason ?? 'Tidak ada alasan';

        $req->addHistory('rejected', $reason);
        VideoAccess::where('access_request_id', $req->id)->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'REJECT_ACCESS',
            'description' => "Menolak akses untuk {$req->user->name}. Alasan: {$reason}",
            'target_id' => $req->id
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }
}
