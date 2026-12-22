<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Admin', 'kasir' => 'Kasir'] as $role => $nama) {
            $user = User::firstOrNew(['email' => "$role@beautystock.test"]);
            $user->forceFill([
                'name' => $nama,
                'password' => Hash::make('beautystock123'), // password contoh, disimpan sebagai hash
                'role' => $role,
            ])->save();
        }
    }
}
