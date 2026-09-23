<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Enums\RoleEnum;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
       public function run(): void
{
        $now = Carbon::now();

        // 1. User Administrator
        $administrator = User::firstOrCreate([
            'email' => 'admin@gmail.com',
        ], [
            'name'       => 'Administrator',
            'email'      => 'admin@gmail.com',
            'role'       => RoleEnum::ADMINISTRATOR,
            'whatsapp'   => '081234567890',
            'instansi'   => 'Archive System',
            'pekerjaan'  => 'Admin',
            'password'   => Hash::make('password'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $administrator->assignRole(RoleEnum::ADMINISTRATOR);

        $mahasiswa = User::firstOrCreate([
            'email' => 'mahasiswa@gmail.com',
        ], [
            'name'       => 'Mahasiswa Demo',
            'email'      => 'mahasiswa@gmail.com',
            'role'       => RoleEnum::MAHASISWA,
            'whatsapp'   => '081234567891',
            'instansi'   => 'Universitas Brawijaya',
            'pekerjaan'  => 'Mahasiswa',
            'password'   => Hash::make('password'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $mahasiswa->assignRole(RoleEnum::MAHASISWA);

        $customer = User::firstOrCreate([
            'email' => 'customer@gmail.com',
        ], [
            'name'       => 'Customer Demo',
            'email'      => 'customer@gmail.com',
            'role'       => RoleEnum::CUSTOMER,
            'whatsapp'   => '081234567892',
            'instansi'   => 'PT Utama Karya',
            'pekerjaan'  => 'Karyawan',
            'password'   => Hash::make('password'),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $customer->assignRole(RoleEnum::CUSTOMER);
    }
}
