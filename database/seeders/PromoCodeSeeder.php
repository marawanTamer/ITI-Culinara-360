<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PromoCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\PromoCode::firstOrCreate(
            ['code' => 'WELCOME'],
            [
                'type' => 'percentage',
                'value' => 50,
                'is_active' => true
            ]
        );

        \App\Models\PromoCode::firstOrCreate(
            ['code' => 'SAVE20'],
            [
                'type' => 'percentage',
                'value' => 20,
                'is_active' => true
            ]
        );
    }
}
