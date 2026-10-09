<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Booking;
use App\Models\ProductComment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function show($id)
    {
        $product = Product::with(['comments.user'])
            ->where('status', 'approved')
            ->where('is_published', true)
            ->findOrFail($id);

        return view('frontend.user.booking', compact('product'));
    }
    public function storeComment(Request $request, $productId)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'rating'  => 'nullable|integer|min:1|max:5',
        ]);

        $product = Product::findOrFail($productId);

        ProductComment::create([
            'product_id' => $product->id,
            'user_id'    => Auth::id(),
            'content'    => $request->content,
            'rating'     => $request->rating ?? 5,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil ditambahkan!');
    }
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'end_date'   => 'required|date|after:start_date',
            'duration'   => 'required|integer|min:1|max:4',
            'occasion'   => 'required|string|max:255',
            'venue'      => 'required|string|max:255',
            'voucher_code' => 'nullable|string', 
        ]);

        if ($product->stock <= 0) {
            return back()->with('error', 'Sorry, this archive is currently unavailable (Out of Stock).');
        }

        $totalPrice = $product->price * $request->duration;
        $appliedVoucher = null;

        if ($request->filled('voucher_code') && strtoupper($request->voucher_code) === 'CFKUY') {
            $totalPrice = 0;
            $appliedVoucher = 'CFKUY';
        }

        try {
            DB::transaction(function () use ($request, $product, $totalPrice, $appliedVoucher) {
                
                Booking::create([
                    'user_id'     => Auth::id(),
                    'product_id'  => $product->id,
                    'start_date'  => $request->start_date, 
                    'end_date'    => $request->end_date,
                    'duration'    => $request->duration,
                    'total_price' => $totalPrice,
                    'voucher_code' => $appliedVoucher, 
                    'status'      => 'pending',
                    'occasion'    => $request->occasion,
                    'venue'       => $request->venue,
                ]);

                $product->decrement('stock', 1);
            });

            return redirect()->route('customer.rental.index')
                    ->with('success', $totalPrice == 0 
                        ? 'Booking berhasil dengan Voucher Gratis! Menunggu persetujuan admin.' 
                        : 'Booking berhasil! Menunggu persetujuan admin.');

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function index()
    {
        $bookings = Booking::where('user_id', Auth::id())->with('product')->latest()->paginate(5);;
        return view('frontend.user.rental', compact('bookings'));
    }
    public function showBooking($id)
    {
        $booking = Booking::with('product')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('frontend.user.rentaldetail', compact('booking'));
    }
    public function updateStatus(Request $request, $id, $status)
    {
        $booking = Booking::findOrFail($id);
        $booking->status = $status;
        $booking->save();

        if ($status == 'approved') {
            $product = $booking->product;
            $product->is_available = false;
            $product->save();
        }
        
        if ($status == 'returned') {
            $product = $booking->product;
            $product->is_available = true;
            $product->save();
        }

        return back()->with('success', 'Status updated and product availability synchronized.');
    }


    public function submitPayment(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $booking = Booking::findOrFail($id);

        if ($request->hasFile('payment_proof')) {
            if ($booking->payment_proof) {
                Storage::disk('public')->delete($booking->payment_proof);
            }
            $path = $request->file('payment_proof')->store('payments', 'public');

            $booking->update([
                'payment_proof' => $path,
                'payment_status' => 'verifying' 
            ]);
           
        }

        return back()->with('success', 'Payment proof uploaded. Please wait for verification.');
    }
}
