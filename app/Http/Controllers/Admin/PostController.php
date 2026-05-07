<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|max:255',
            'category'     => 'required',
            'image'        => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'excerpt'      => 'required|max:500',
            'content'      => 'required',
            'published_at' => 'required|date',
            'read_time'    => 'nullable|integer'
        ]);

        $data = $request->all();

        // Handle Slug
        $data['slug'] = Str::slug($request->title);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // Handle Meta JSON (Contoh: author atau tags)
        $data['meta_json'] = [
            'author' => auth()->user()->name ?? 'Admin',
            'tags'   => explode(',', $request->tags) // Input tags dipisah koma
        ];

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diterbitkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'        => 'required|max:255',
            'category'     => 'required',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'excerpt'      => 'required|max:500',
            'content'      => 'required',
            'published_at' => 'required|date',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
