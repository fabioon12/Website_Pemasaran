<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;


class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'approved')
            ->where('is_published', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }

        if ($request->filled('occasion')) {
            $query->where('occasion', $request->occasion);
        }

        if ($request->filled('materials')) {
            $query->where('materials', 'like', "%{$request->materials}%");
        }

        if ($request->filled('year')) {
            $query->where('year_made', $request->year);
        }


        $colors = Product::whereNotNull('color')->distinct()->pluck('color');
        $occasions = Product::whereNotNull('occasion')->distinct()->pluck('occasion');
        $materials = Product::whereNotNull('materials')->distinct()->pluck('materials');
        $years = Product::whereNotNull('year_made')->distinct()->orderBy('year_made', 'desc')->pluck('year_made');

        $products = $query->latest()->paginate(12);

        return view('frontend.mahasiswa.catalog.index', compact(
            'products', 
            'colors', 
            'occasions', 
            'materials', 
            'years'
        ));
    }
    public function show($id)
    {
        $product = Product::where('status', 'approved')
            ->where('is_published', true)
            ->findOrFail($id);

        return view('frontend.mahasiswa.catalog.show', compact('product'));
    }
}
