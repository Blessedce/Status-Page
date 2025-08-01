<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
    'name' => 'Admin',
    'email' => 'blessedezeala@yahoo.com',
    'password' => Hash::make('password'),
]);
        $this->call([
            ResourceTypeSeeder::class,
        ]);
    }
}
