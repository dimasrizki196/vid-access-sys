<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Video::with('category')->latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $videos = $query->paginate(5)->withQueryString();
        return view('admin.videos.index', compact('videos', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'video' => 'required|mimes:mp4,mov,avi|max:51200',
        ]);

        $file = $request->file('video');
        $path = $file->store('videos', 'local');

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Video::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category_id' => $request->category_id,
            'description' => $request->description,
            'file_path' => $path,
            'thumbnail_path' => $thumbnailPath,
        ]);

        return back()->with('success', 'Video berhasil diupload');
    }

    public function update(Request $request, Video $video)
    {
        $request->validate(['title' => 'required', 'video' => 'nullable|mimes:mp4,mov,avi|max:51200']);

        if ($request->hasFile('video')) {
            Storage::delete($video->file_path);
            $video->file_path = $request->file('video')->store('videos', 'local');
        }

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }
            $video->thumbnail_path = $request->file('thumbnail')->store('thumbnails', 'public');
            $video->save();
        }

        $video->update($request->only('title', 'category_id', 'description'));
        return back();
    }

    public function destroy(Video $video)
    {
        // Hapus fisik dari storage
        Storage::delete($video->file_path);
        $video->delete();
        return back();
    }

    public function stream($id)
    {
        $video = Video::findOrFail($id);

        if (!Storage::disk('local')->exists($video->file_path)) {
            abort(404, 'File video tidak ditemukan di server.');
        }

        return response()->file(Storage::disk('local')->path($video->file_path));
    }
}
