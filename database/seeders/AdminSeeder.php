<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Admin::updateOrCreate(
            ['email' => 'admin@geblinks.test'],
            ['name' => 'Admin Geblinks', 'password' => Hash::make('admin123')]
        );

        if (CompanyProfile::count() === 0) {
            CompanyProfile::create([
                'name'      => 'Geblinks',
                'tagline'   => 'toko aksesoris lucu dan cantik',
                'about'     => 'Toko aksesoris',
                'phone'     => '0129843238',
            ]);
        }
    }
}
