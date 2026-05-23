<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Models\AccessRequest;
use App\Models\AuditLog;

#[Signature('app:check-expired-access')]
#[Description('Command description')]
class CheckExpiredAccess extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $requests = AccessRequest::where('status', 'approved')
            ->whereHas('videoAccess', fn($q) => $q->where('end_time', '<=', now()))
            ->get();

        foreach ($requests as $req) {
            $hasExpiredHistory = collect($req->activity_history)->contains('status', 'expired');

            if (!$hasExpiredHistory) {
                $req->addHistory('expired', 'Akses otomatis berakhir.');
            }
        }
    }
}
