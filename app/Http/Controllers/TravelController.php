<?php

namespace App\Http\Controllers;

use App\Models\TravelPackage;
use Illuminate\Http\Request;

class TravelController extends Controller
{
    public function index(Request $request)
    {
        $query = TravelPackage::query();

        // Fitur Search - Membersihkan input agar aman
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Fitur Sorting - Memperbaiki sintaks switch yang salah
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'price_low': // Tanda '->' di sini sebelumnya yang bikin error
                    $query->orderBy('current_price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('current_price', 'desc');
                    break;
                case 'latest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->latest();
                    break;
            }
        } else {
            $query->latest();
        }

        // Pagination: Pastikan data pencarian tidak hilang saat pindah halaman
        $packages = $query->paginate(9)->withQueryString();

        return view('public.packages.index', compact('packages'));
    }

    public function show($slug)
    {
        // Cari paket berdasarkan slug, jika tidak ada langsung 404
        $package = TravelPackage::where('slug', $slug)->firstOrFail();

        // Ambil 3 paket lain secara acak sebagai rekomendasi
        $recommendations = TravelPackage::where('id', '!=', $package->id)
                            ->inRandomOrder()
                            ->limit(3)
                            ->get();

        return view('public.packages.show', compact('package', 'recommendations'));
    }
}
