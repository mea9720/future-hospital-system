<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'المشرف العام',
            'email' => 'super@p-future.com',
            'phone' => '0000000000',
            'password' => \Illuminate\Support\Facades\Hash::make('super123'),
            'role' => 'super_admin',
            'hospital_id' => null,
        ]);
    }
}
