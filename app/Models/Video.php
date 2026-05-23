<?php

namespace App\Models;

use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;

#[Fillable(['category_id', 'title', 'slug', 'file_path', 'thumbnail_path', 'description'])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function accessRequests()
    {
        return $this->hasMany(AccessRequest::class);
    }
}
