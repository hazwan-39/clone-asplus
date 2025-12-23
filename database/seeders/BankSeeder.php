<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('banks')->insert([
            'bank_name' => 'AmBank Berhad',
        ]);

        DB::table('banks')->insert([
            'bank_name' => 'Alliance Bank Berhad',
        ]);

        DB::table('banks')->insert([
            'bank_name' => 'Al-Rajhi Banking and Investment Corporation (Malaysia) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Affin Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Agro Bank',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank of China (Malaysia) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank Muamalat Malaysia Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank Islam Malaysia Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank Rakyat Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank Simpanan Nasional Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank of America',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bank of Tokyo-Mitsubishi UFJ (Malaysia) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'BNP Paribas (M) Bhd / BNP Paribas (Islamic)',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'CIMB Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Citibank',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Deutsche Bank (M) Bhd',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Hong Leong Bank Berhad/ Hong Leong Finance',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'HSBC Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Indust & Comm Bank of China (M) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'JP Morgan Chase',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Kuwait Finance House',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Malayan Banking Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Mizuho Bank (M) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'OCBC Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Public Bank Berhad/ Public Finance Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'RHB Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Standard Chartered Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Sumitomo Mitsui Banking Corporation (M) Bhd',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'The Royal Bank of Scotland Bhd',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'United Overseas Bank (M) Bhd',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'China Construction Bank (Malaysia) Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'Bangkok Bank Berhad',
        ]);
        DB::table('banks')->insert([
            'bank_name' => 'MBSB',
        ]);
    }
}
