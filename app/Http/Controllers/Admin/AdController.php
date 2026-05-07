<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdController extends Controller
{
    /**
     * Menampilkan daftar semua iklan
     */
    public function index()
    {
        $ads = Ad::latest()->get();
        return view('admin.ads.index', compact('ads'));
    }

    /**
     * Form tambah iklan
     */
    public function create()
    {
        return view('admin.ads.create');
    }

    /**
     * Simpan iklan ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'image'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
            'link'       => 'nullable|url',
            'position'   => 'required|in:home_top,sidebar,footer',
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
        ]);

        $data = $request->all();

        // Proses Upload Image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('ads', 'public');
        }

        $data['is_active'] = $request->has('is_active');

        Ad::create($data);

        return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil ditambahkan!');
    }

    /**
     * Form edit iklan
     */
    public function edit(Ad $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    /**
     * Update iklan & Ganti Gambar
     */
    public function update(Request $request, Ad $ad)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'image'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'position' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada file baru yang diupload
            if ($ad->image) {
                Storage::disk('public')->delete($ad->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('ads', 'public');
        } else {
            // Tetap gunakan gambar lama jika tidak upload baru
            $data['image'] = $ad->image;
        }

        $data['is_active'] = $request->has('is_active');

        $ad->update($data);

        return redirect()->route('admin.ads.index')->with('success', 'Iklan berhasil diperbarui!');
    }

    /**
     * Hapus iklan & Gambar dari storage
     */
    public function destroy(Ad $ad)
    {
        if ($ad->image) {
            Storage::disk('public')->delete($ad->image);
        }

        $ad->delete();

        return back()->with('success', 'Iklan berhasil dihapus.');
    }
}
