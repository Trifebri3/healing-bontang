<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PopularDestination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PopularDestinationController extends Controller
{
    /**
     * Menampilkan daftar destinasi di halaman admin.
     */
    public function index()
    {
        $destinations = PopularDestination::orderBy('order', 'asc')->get();
        return view('admin.destinations.index', compact('destinations'));
    }

    /**
     * Menampilkan form tambah destinasi.
     */
    public function create()
    {
        return view('admin.destinations.create');
    }

    /**
     * Menyimpan data destinasi baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image'       => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'order'       => 'nullable|integer',
            'is_active'   => 'boolean'
        ]);

        $data = $request->all();

        // Upload Gambar
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Slug otomatis dihandle oleh boot() di Model,
        // tapi jika ingin manual: $data['slug'] = Str::slug($request->name);

        PopularDestination::create($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit destinasi.
     */
    public function edit(PopularDestination $destination)
    {
        return view('admin.destinations.edit', compact('destination'));
    }

    /**
     * Memperbarui data destinasi.
     */
    public function update(Request $request, PopularDestination $destination)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:500',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'order'       => 'nullable|integer',
            'is_active'   => 'boolean'
        ]);

        $data = $request->all();

        // Handle Update Gambar
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($destination->image) {
                Storage::disk('public')->delete($destination->image);
            }
            $data['image'] = $request->file('image')->store('destinations', 'public');
        }

        // Update slug jika nama berubah
        $data['slug'] = Str::slug($request->name);

        $destination->update($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi berhasil diperbarui!');
    }

    /**
     * Menghapus destinasi.
     */
    public function destroy(PopularDestination $destination)
    {
        if ($destination->image) {
            Storage::disk('public')->delete($destination->image);
        }

        $destination->delete();

        return back()->with('success', 'Destinasi berhasil dihapus!');
    }
}
