<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kategori = $request->kategori;

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->when($kategori, function ($query) use ($kategori) {
                if ($kategori == 'favorit') {
                    return $query->where('is_favorite', 1);
                }

                return $query->whereHas('category', function ($q) use ($kategori) {
                    $q->where('name', 'like', '%' . $kategori . '%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('katalog.index', compact('products', 'search', 'kategori'));
    }

    public function dashboard()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        return view('customer.dashboard', compact('products'));
    }
}