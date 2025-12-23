<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountCategoriesTableSeeder2 extends Seeder
{
   public function run()
    {
        $data1 = ["Tax Receivables", "Amount due from related company", "Amount due from director/shareholder", "Allowance for bad debt", "Other Current Assets"];

        foreach ($data1 as $category1) {
            DB::table('account_categories')->insert([
                'name' => $category1,
                'account_type_id' => 1,
            ]);
        }

        $data2 = ["Investment Property", "Accumulated Amortisation of NCA", "Investment in subsidiary", "Goodwill", "Other Investments", "Intangible Assets", "Assets Held for Sale", "Right of use asset", "Other Non-Current Assets", "Deferred Tax Assets"];

        foreach ($data2 as $category2) {
            DB::table('account_categories')->insert([
                'name' => $category2,
                'account_type_id' => 2,
            ]);
        }

        $data3 = ["Tax Payable", "Amount due to related company"];

        foreach ($data3 as $category3) {
            DB::table('account_categories')->insert([
                'name' => $category3,
                'account_type_id' => 3,
            ]);
        }

        $data4 = ["Other Long Term Liabilities"];

        foreach ($data4 as $category4) {
            DB::table('account_categories')->insert([
                'name' => $category4,
                'account_type_id' => 4,
            ]);
        }

        $data5 = ["Dividend"];

        foreach ($data5 as $category5) {
            DB::table('account_categories')->insert([
                'name' => $category5,
                'account_type_id' => 5,
            ]);
        }

        $data7 = ["Non-cash income"];

        foreach ($data7 as $category7) {
            DB::table('account_categories')->insert([
                'name' => $category7,
                'account_type_id' => 7,
            ]);
        }

        $data8 = ["Other non-cash expenses", "Other Administrative Expenses"];

        foreach ($data8 as $category8) {
            DB::table('account_categories')->insert([
                'name' => $category8,
                'account_type_id' => 8,
            ]);
        }

        $data9 = ["Raw Material", "Overhead", "Depreciation of Property Plant & Equipment", "Other non-cash cost of sales"];

        foreach ($data9 as $category9) {
            DB::table('account_categories')->insert([
                'name' => $category9,
                'account_type_id' => 9,
            ]);
        }

    }
}
