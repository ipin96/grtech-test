<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create([
            'name' => 'Gbee Glow Indonesia',
            'email' => 'support@gbeeglow.id',
            'website' => 'https://gbeeglow.id'
        ]);
        Company::create([
            'name' => 'Notocoding Cipta Karya',
            'email' => 'support@notocoding.com',
            'website' => 'https://notocoding.com'
        ]);
    }
}
