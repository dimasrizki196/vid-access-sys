<?php

namespace App\Models;

use Database\Factories\AccessRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Video;
use App\Models\VideoAccess;

class AccessRequest extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'video_id', 'status', 'rejection_reason', 'activity_history'];

    protected $casts = [
        'activity_history' => 'array',
    ];

    public function addHistory($status, $note = null)
    {
        $history = $this->activity_history ?? [];

        $history[] = [
            'status' => $status,
            'date'   => now()->toDateTimeString(),
            'note'   => $note
        ];

        $this->update([
            'status' => $status,
            'activity_history' => $history,
            'rejection_reason' => ($status === 'rejected') ? $note : $this->rejection_reason
        ]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function videoAccess()
    {
        return $this->hasOne(VideoAccess::class);
    }
}
