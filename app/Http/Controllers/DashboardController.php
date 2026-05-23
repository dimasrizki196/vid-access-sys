<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Video;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ==========================================
        // 1. JIKA YANG LOGIN ADALAH ADMIN
        // ==========================================
        if ($user->role === 'admin') {
            $stats = [
                'pending' => AccessRequest::where('status', 'pending')->count(),
                'active'  => AccessRequest::where('status', 'approved')->count(),
                'videos'  => Video::count(),
                'users'   => User::where('role', 'customer')->count(),
            ];

            $recentPending = AccessRequest::with(['user', 'video'])
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact('stats', 'recentPending'));
        }

        // ==========================================
        // 2. JIKA YANG LOGIN ADALAH CUSTOMER
        // ==========================================
        $activeVideos = AccessRequest::with('video.category')
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->get();

        $pendingVideos = AccessRequest::with('video')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        $expiredVideos = AccessRequest::with('video')
            ->where('user_id', $user->id)
            ->where('status', 'expired')
            ->get();

        $rejectedVideos = AccessRequest::with('video')
            ->where('user_id', $user->id)
            ->where('status', 'rejected')
            ->get();

        // KITA KEMBALIKAN PERHITUNGAN STATS UNTUK CUSTOMER
        $stats = [
            'active'  => $activeVideos->count(),
            'pending' => $pendingVideos->count(),
            'expired' => $expiredVideos->count(),
            'videos'  => Video::count(),
        ];

        // Pastikan $stats dimasukkan ke dalam compact()
        return view('customer.dashboard', compact('activeVideos', 'pendingVideos', 'expiredVideos', 'rejectedVideos', 'stats'));
    }
}
