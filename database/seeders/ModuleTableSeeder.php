<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Sample data for modules
        $data = [
            [
                'module_name' => 'Transaction',
                'description' => 'Description for Transaction module.',
            ],
            [
                'module_name' => 'Accounting',
                'description' => 'Description for Accounting module.',
            ],
            [
                'module_name' => 'Dashboard',
                'description' => 'Description for Dashboard module.',
            ],
            [
                'module_name' => 'Contact',
                'description' => 'Description for Contact module.',
            ],
            [
                'module_name' => 'Reporting',
                'description' => 'Description for Reporting module.',
            ],
            [
                'module_name' => 'Invoice',
                'description' => 'Description for Invoice module.',
            ],
            [
                'module_name' => 'Quotations',
                'description' => 'Description for Quotations module.',
            ],
            [
                'module_name' => 'Product',
                'description' => 'Description for Product module.',
            ],
            [
                'module_name' => 'Tax',
                'description' => 'Description for Tax module.',
            ],
            [
                'module_name' => 'Zakat',
                'description' => 'Description for Zakat module.',
            ],
            [
                'module_name' => 'Mobile Apps',
                'description' => 'Description for Mobile Apps module.',
            ],
            [
                'module_name' => 'Classroom',
                'description' => 'Description for Classroom module.',
            ],
            [
                'module_name' => 'Receipt',
                'description' => 'Description for Receipt module.',
            ],
            [
                'module_name' => 'Purchase Bill',
                'description' => 'Description for Purchase Bill module.',
            ],
            [
                'module_name' => 'Purchase Order',
                'description' => 'Description for Purchase Order module.',
            ],
        ];

        // Insert data into the "modules" table
        DB::table('modules')->insert($data);
    }
}
