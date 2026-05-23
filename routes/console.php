<?php

use App\Models\AccessRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('access:check-expired', function () {
    $requests = AccessRequest::where('status', 'approved')
        ->whereHas('videoAccess', function ($q) {
            $q->where('end_time', '<=', now());
        })->get();

    $count = 0;

    foreach ($requests as $req) {
        $req->addHistory('expired', 'Batas waktu akses telah berakhir secara otomatis.');
        $count++;
    }
    $this->info("Berhasil memproses {$count} akses yang kadaluarsa.");
})->purpose('Mengecek akses kadaluarsa');

Schedule::command('access:check-expired')->everyMinute();
