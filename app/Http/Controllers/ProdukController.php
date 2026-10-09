<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        // 1. Verifikasi hanya mengambil produk milik user yang sedang login
        $query = Product::where('user_id', auth()->id());

        // 2. Filter Search
        if ($request->filled('search')) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                if (is_numeric($search)) {
                    $q->where('id', $search);
                }
                
                $q->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        $totalPublished = Product::where('user_id', auth()->id())
                                ->where('is_published', true)
                                ->count();

        $totalDraft = Product::where('user_id', auth()->id())
                             ->where('is_published', false)
                             ->count();

        return view('frontend.admin.produk.index', compact('products', 'totalPublished', 'totalDraft'));
    }

    public function create()
    {
        return view('frontend.admin.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'author'         => 'nullable|string|max:255',
            'designer_instagram' => 'nullable|string|max:255',
            'price'          => 'required|numeric',
            'stock'          => 'required|integer',
            'images'         => 'required|array|min:1|max:3', 
            'images.*'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'year_made'      => 'nullable|integer',
            'is_published'   => 'nullable',
            'completeness'   => 'nullable|string|max:255',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                if ($image) {
                    $images[] = $image->store('products', 'public');
                }
            }
        }

        Product::create([
            'user_id'         => Auth::id(), 
            'name'            => $request->name,
            'author'          => $request->author,
            'designer_instagram' => $request->designer_instagram,
            'description'     => $request->description,
            'year_made'       => $request->year_made,
            'color'           => $request->color,
            'occasion'        => $request->occasion,
            'completeness'    => $request->completeness,
            'measure_bust'    => $request->measure_bust,
            'measure_waist'   => $request->measure_waist,
            'measure_hip'     => $request->measure_hip,
            'measure_length'  => $request->measure_length,
            'price'           => $request->price,
            'materials'       => $request->materials,
            'stock'           => $request->stock,
            'status'          => 'approved', 
            'is_published'    => $request->boolean('is_published'), 
            'images'          => $images,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('frontend.admin.produk.update', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name'         => 'required|string|max:255',
            'designer_instagram' => 'nullable|string|max:255',
            'price'        => 'required|numeric',
            'stock'        => 'required|integer',
            'images.*'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'completeness' => 'nullable|string|max:255',
        ]);

        $data = $request->except('images'); 
        $data['is_published'] = $request->boolean('is_published');

        $currentImages = is_string($product->images) ? json_decode($product->images, true) : ($product->images ?? []);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $newFile) {
                if ($newFile) {
                    if (isset($currentImages[$index]) && Storage::disk('public')->exists($currentImages[$index])) {
                        Storage::disk('public')->delete($currentImages[$index]);
                    }

                    $path = $newFile->store('products', 'public');
                    $currentImages[$index] = $path;
                }
            }
            
            ksort($currentImages);
            $data['images'] = array_values($currentImages);
        }

        $product->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar terkait di storage
        if ($product->images) {
            $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
            foreach ($images as $img) {
                if (Storage::disk('public')->exists($img)) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $product->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil dihapus.');
    }
}