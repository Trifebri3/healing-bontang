<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TravelPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TravelPackageController extends Controller
{
    public function index()
    {
        $packages = TravelPackage::latest()->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'duration'      => 'required|string',
            'current_price' => 'required|numeric',
            'old_price'     => 'nullable|numeric',
            'image'         => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        TravelPackage::create($data);
        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diterbitkan! ✨');
    }

    public function edit($id)
    {
        $package = TravelPackage::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, $id)
    {
        $package = TravelPackage::findOrFail($id);

        $request->validate([
            'name'          => 'required|string|max:255',
            'duration'      => 'required|string',
            'current_price' => 'required|numeric',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($package->image) {
                Storage::disk('public')->delete($package->image);
            }
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        $package->update($data);
        return redirect()->route('admin.packages.index')->with('success', 'Paket wisata berhasil diperbarui! 🔄');
    }

    public function destroy($id)
    {
        $package = TravelPackage::findOrFail($id);
        if ($package->image) {
            Storage::disk('public')->delete($package->image);
        }
        $package->delete();
        return back()->with('success', 'Paket telah dihapus dari sistem.');
    }
}
