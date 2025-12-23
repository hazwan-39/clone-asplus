<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndustriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $industries = [
            'Retail',
            'Manufacturing',
            'Services (e.g. consulting, legal, accounting firms)',
            'Construction',
            'Real Estate',
            'Healthcare',
            'Hospitality',
            'Transportation and Logistics',
            'Information Technology',
            'Education',
            'Non-Profit Organizations',
            'Automotive',
            'Agriculture',
            'Media and Entertainment',
            'Telecommunications',
            'Energy and Utilities',
            'Finance and Insurance',
            'Professional Services (e.g. advertising, marketing, design)',
            'Wholesale and Distribution',
            'Food and Beverage',
        ];

        foreach ($industries as $industry) {
            DB::table('industries')->insert([
                'name' => $industry,
            ]);
        }
    }
}

