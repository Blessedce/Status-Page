<?php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Admin',
    'email' => 'blessedezeala@yahoo.com',
    'password' => Hash::make('password'),
]);


