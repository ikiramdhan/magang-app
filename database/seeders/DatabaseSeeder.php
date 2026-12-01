<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Akun awal. Ganti password setelah login pertama. */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@example.com'], ['name' => 'Admin DIKP', 'password' => 'ganti-password', 'role' => 'admin']);
        $m = User::updateOrCreate(['email' => 'mentor@example.com'], ['name' => 'Mentor 1', 'password' => 'ganti-password', 'role' => 'mentor']);
        $i = User::updateOrCreate(['email' => 'sari@example.com'], [
            'name' => 'Sari Wulandari', 'password' => 'ganti-password', 'role' => 'magang', 'phone' => '081234567800',
            'school' => 'Universitas Contoh', 'start_date' => '2026-09-01', 'end_date' => '2027-02-28',
        ]);
        $m->interns()->syncWithoutDetaching([$i->id]);
    }
}
