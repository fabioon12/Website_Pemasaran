<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Enums\RoleEnum;

class registercontroller extends Controller
{
    public function index()
    {
        return view('auth.register');
    }
    public function store(Request $request)
    {
    $request->validate([
        'name'      => 'required|string|max:255',
        'email'     => 'required|string|email|max:255|unique:users',
        'role'      => ['required', 'string', Rule::in(RoleEnum::roles())], // Validasi role sesuai RoleEnum
        'whatsapp'   => 'required|string|max:20', 
        'instansi'  => 'required|string|max:255',
        'pekerjaan' => 'required|string',
        'password'  => 'required|string|min:8|confirmed',
        'avatar'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $avatarPath = null;
    if ($request->hasFile('avatar')) {
        $avatarPath = $request->file('avatar')->store('avatars', 'public');
    }

    $user = User::create([
        'name'      => $request->name,
        'email'     => $request->email,
        'role'      => $request->role, // Simpan kolom role ke database
        'whatsapp'  => $request->whatsapp,  
        'instansi'  => $request->instansi,  
        'pekerjaan' => $request->pekerjaan, 
        'password'  => Hash::make($request->password),
        'avatar'    => $avatarPath, 
    ]);


    $user->assignRole($request->role);

    Auth::login($user);


    if ($user->role === RoleEnum::MAHASISWA) {
        return redirect()->route('mahasiswa.home.index')->with([
            'success' => 'Akun Mahasiswa berhasil dibuat. Selamat datang, ' . $user->name . '!',
        ]);
    }

    return redirect()->route('customer.catalog.index')->with([
        'success' => 'Akun berhasil dibuat. Selamat datang, ' . $user->name . '!',
    ]);
    }
}
