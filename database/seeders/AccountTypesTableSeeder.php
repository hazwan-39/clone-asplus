<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountTypesTableSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id'                => 1,
                'code'              => null,
                'name'              => 'Current assets',
                'description'       => null,
                'classification'    => 'Operation',
                'created_at'        => null,
                'updated_at'        => '2023-10-04 18:40:27',
                'deleted_at'        => null,
                'system_type_id'    => 1,
            ],
            [
                'id'                => 2,
                'code'              => null,
                'name'              => 'Non Current Assets',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 1,
            ],
            [
                'id'                => 3,
                'code'              => null,
                'name'              => 'Current Liabilities',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 2,
            ],
            [
                'id'                => 4,
                'code'              => null,
                'name'              => 'Non-current liabilities',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 2,
            ],
            [
                'id'                => 5,
                'code'              => null,
                'name'              => 'Owner Equity',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 3,
            ],
            [
                'id'                => 6,
                'code'              => null,
                'name'              => 'Revenue',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 4,
            ],
            [
                'id'                => 7,
                'code'              => null,
                'name'              => 'Other Income',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 4,
            ],
            [
                'id'                => 8,
                'code'              => null,
                'name'              => 'Expenses',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 5,
            ],
            [
                'id'                => 9,
                'code'              => null,
                'name'              => 'Cost of Sales',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 5,
            ],
            [
                'id'                => 10,
                'code'              => null,
                'name'              => 'Taxation',
                'description'       => null,
                'classification'    => null,
                'created_at'        => null,
                'updated_at'        => null,
                'deleted_at'        => null,
                'system_type_id'    => 5,
            ],
        ];

        DB::table('account_types')->insert($data);
    }
}
