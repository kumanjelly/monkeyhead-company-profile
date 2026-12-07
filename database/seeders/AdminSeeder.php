<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@monkeyhead.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
            ]
        );

        CompanyProfile::firstOrCreate(['id' => 1], [
            'name' => 'Monkey Head Coffee & Roasters',
            'tagline' => 'Freshly roasted, honestly brewed.',
            'about' => 'Isi deskripsi tentang Monkey Head Coffee & Roasters.',
            'vision' => 'Isi visi.',
            'mission' => 'Isi misi.',
            'address' => 'Isi alamat',
            'phone' => '08xxxxxxxxxx',
            'email' => 'hello@monkeyhead.test',
            'opening_hours' => '08.00 - 22.00',
        ]);
    }
}