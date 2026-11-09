<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class UserSeeder extends Seeder
{
    use Concerns\Upserts;

    public function run(): void
    {
        $now = now();
        $this->upsert('users', ['email' => 'admin@batikayu.id'], ['name' => 'Kurator Ayu', 'password' => Hash::make('password'), 'updated_at' => $now, 'created_at' => $now]);
        $this->upsert('users', ['email' => 'pelanggan@batikayu.id'], ['name' => 'Raka Pratama', 'password' => Hash::make('password'), 'phone' => '081234567890', 'address' => 'Jl. Candi Singhasari No. 12', 'city' => 'Malang', 'postal_code' => '65153', 'updated_at' => $now, 'created_at' => $now]);

        \Spatie\Permission\Models\Role::findOrCreate('admin');
        \Spatie\Permission\Models\Role::findOrCreate('user');
        \App\Models\User::where('email', 'admin@batikayu.id')->firstOrFail()->assignRole('admin');
        \App\Models\User::where('email', 'pelanggan@batikayu.id')->firstOrFail()->assignRole('user');
    }
}
