<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class ProdukController extends Controller
{
public function index(Request $request)
    {
        $query = Product::where('user_id', Auth::id());

        // Fitur pencarian berdasarkan nama atau ID
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                if (is_numeric($search)) {
                    $q->where('id', $search);
                }
                $q->orWhere('name', 'like', '%' . $search . '%');
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();


        $totalApproved = Product::where('user_id', Auth::id())->where('status', 'approved')->count();
        $totalPending  = Product::where('user_id', Auth::id())->where('status', 'pending')->count();
        $totalRejected = Product::where('user_id', Auth::id())->where('status', 'rejected')->count();

        return view('frontend.mahasiswa.produk.index', compact('products', 'totalApproved', 'totalPending', 'totalRejected'));
    }

 
    public function create()
    {
        return view('frontend.mahasiswa.produk.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'author'         => 'nullable|string|max:255',
            'price'          => 'required|numeric',
            'stock'          => 'required|integer',
            'images'         => 'required|array|min:1|max:3',
            'images.*'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'year_made'      => 'nullable|integer',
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
            'description'     => $request->description,
            'year_made'       => $request->year_made,
            'color'           => $request->color,
            'occasion'        => $request->occasion,
            'size_label'      => $request->size_label ?? 'M',
            'completeness'    => $request->completeness,
            'measure_bust'    => $request->measure_bust,
            'measure_waist'   => $request->measure_waist,
            'measure_hip'     => $request->measure_hip,
            'measure_length'  => $request->measure_length,
            'price'           => $request->price,
            'materials'       => $request->materials,
            'stock'           => $request->stock,
            'is_published'    => true,
            'status'          => 'pending', 
            'images'          => $images,
        ]);

        return redirect()->route('mahasiswa.produk.index')
            ->with('success', 'Produk berhasil diajukan! Menunggu persetujuan Admin.');
    }


    public function edit($id)
    {
        // Pastikan hanya bisa mengedit produk miliknya sendiri
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        return view('frontend.mahasiswa.produk.update', compact('product'));
    }


    public function update(Request $request, $id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'price'        => 'required|numeric',
            'stock'        => 'required|integer',
            'images.*'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'completeness' => 'nullable|string|max:255',
        ]);

        $data = $request->except('images');


        $data['status'] = 'pending';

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

        return redirect()->route('mahasiswa.produk.index')
            ->with('success', 'Produk berhasil diperbarui dan diajukan ulang ke Admin!');
    }


    public function destroy($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        if ($product->images) {
            $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
            foreach ($images as $img) {
                Storage::disk('public')->delete($img);
            }
        }

        $product->delete();

        return redirect()->route('mahasiswa.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
