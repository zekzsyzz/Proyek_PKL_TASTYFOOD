<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $items = News::latest()->get();

        return response()->json([
            'status' => true,
            'data'   => $items,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:12288'],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('news', 'public');
        }

        $news = News::create([
            'user_id'   => $request->user()->id,
            'judul'     => $validated['judul'],
            'slug'      => Str::slug($validated['judul']) . '-' . Str::lower(Str::random(4)),
            'deskripsi' => $validated['deskripsi'],
            'gambar'    => $gambarPath,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berita berhasil ditambahkan.',
            'data'    => $news,
        ], 201);
    }

    public function show(News $news)
    {
        return response()->json([
            'status' => true,
            'data'   => $news,
        ]);
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:12288'],
        ]);

        $gambarPath = $news->gambar;
        if ($request->hasFile('gambar')) {
            if ($news->gambar && Storage::disk('public')->exists($news->gambar)) {
                Storage::disk('public')->delete($news->gambar);
            }
            $gambarPath = $request->file('gambar')->store('news', 'public');
        }

        $news->update([
            'judul'     => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'gambar'    => $gambarPath,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berita berhasil diperbarui.',
            'data'    => $news->fresh(),
        ]);
    }

    public function destroy(News $news)
    {
        if ($news->gambar && Storage::disk('public')->exists($news->gambar)) {
            Storage::disk('public')->delete($news->gambar);
        }

        $news->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Berita berhasil dihapus.',
        ]);
    }
}
