<?php

namespace App\Http\Controllers\landingpage;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CataloglandingController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query()
            ->withCount('bookings') 
            ->where('is_published', true);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }
        if ($request->filled('occasion')) {
            $query->where('occasion', $request->occasion);
        }
        if ($request->filled('materials')) {
            $query->where('materials', $request->materials);
        }
        if ($request->filled('year')) {
            $query->where('year_made', $request->year);
        }

        $products = $query->latest()->paginate(5);

        $colors = Product::distinct()->pluck('color')->filter()->sort();
        $occasions = Product::distinct()->pluck('occasion')->filter()->sort();
        $materials = Product::distinct()->pluck('materials')->filter()->sort(); 
        $years = Product::distinct()->pluck('year_made')->filter()->sortDesc();

        return view('landingpage.catalog', compact('products', 'colors', 'occasions', 'materials', 'years'));
    }
    public function show($id)
    {
        // Cari produk berdasarkan ID yang dipublish
        $product = Product::where('id', $id)
            ->where('is_published', true)
            ->firstOrFail();

        // Rekomendasi Produk Terkait (Berdasarkan Occasion atau Color yang sama)
        $relatedProducts = Product::where('is_published', true)
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('occasion', $product->occasion)
                    ->orWhere('color', $product->color);
            })
            ->take(4)
            ->get();

        return view('landingpage.show', compact('product', 'relatedProducts'));
    }
}
