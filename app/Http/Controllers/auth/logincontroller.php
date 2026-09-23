<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Enums\RoleEnum;

class logincontroller extends Controller
{
    public function index()
    {
        return view('auth.login');
    }
    public function store(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));


        $request->session()->regenerate();


        if ($user->hasRole(RoleEnum::ADMINISTRATOR)) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang kembali, Admin!');
        }

  
        if ($user->hasRole(RoleEnum::MAHASISWA)) {
            return redirect()->intended(route('mahasiswa.home.index'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }


        if ($user->hasRole(RoleEnum::CUSTOMER)) {
            return redirect()->intended(route('customer.catalog.index'))
                ->with('success', 'Senang melihatmu kembali, ' . $user->name . '!');
        }

        // Jika role tidak terdaftar di sistem
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors(['email' => 'Role pengguna tidak memiliki akses.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Kamu telah berhasil keluar.');
    }
}
