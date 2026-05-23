<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoAccess extends Model
{
    protected $fillable = ['access_request_id', 'start_time', 'end_time'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function accessRequest()
    {
        return $this->belongsTo(AccessRequest::class);
    }
}
