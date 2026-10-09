<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {

        $query = Product::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'mahasiswa');
            })
            ->where('status', 'approved'); 

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $products = $query->latest()->paginate(10)->withQueryString();

        return view('frontend.admin.mahasiswa.index', compact('products'));
    }


    public function review(Request $request)
    {

        $query = Product::with('user')
            ->whereHas('user', function ($q) {
                $q->where('role', 'mahasiswa');
            })
            ->where('status', 'pending');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $pendingProducts = $query->latest()->paginate(10)->withQueryString();

        return view('frontend.admin.mahasiswa.review', compact('pendingProducts'));
    }
    public function reviewdetail($id)
    {
        $product = Product::with('user')->findOrFail($id);


        return view('frontend.admin.mahasiswa.review-show', compact('product'));
    }
    public function show($id)
    {
        $product = Product::with('user')->findOrFail($id);

        return view('frontend.admin.mahasiswa.show', compact('product'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'status'       => 'approved',
            'is_published' => true, 
        ]);

        return redirect()->back()->with('success', 'Produk mahasiswa berhasil disetujui & dipublikasikan.');
    }


    public function reject(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'status'       => 'rejected',
            'is_published' => false,
        ]);

        return redirect()->back()->with('success', 'Produk mahasiswa telah ditolak.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if (!empty($product->images)) {
            $images = is_array($product->images) ? $product->images : json_decode($product->images, true);
            if (is_array($images)) {
                foreach ($images as $image) {
                    if (Storage::disk('public')->exists($image)) {
                        Storage::disk('public')->delete($image);
                    }
                }
            }
        }

        $product->delete();

        return redirect()->back()->with('success', 'Produk mahasiswa berhasil dihapus.');
    }
}
