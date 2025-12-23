<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemTypesTableSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id'              => 1,
                'code'            => null,
                'name'            => 'Assets',
                'description'     => null,
                'normal_balance'  => null,
                'created_at'      => null,
                'updated_at'      => null,
                'deleted_at'      => null,
                'team_id'         => null,
            ],
            [
                'id'              => 2,
                'code'            => null,
                'name'            => 'Liabilities',
                'description'     => null,
                'normal_balance'  => null,
                'created_at'      => null,
                'updated_at'      => null,
                'deleted_at'      => null,
                'team_id'         => null,
            ],
            [
                'id'              => 3,
                'code'            => null,
                'name'            => 'Equity',
                'description'     => null,
                'normal_balance'  => null,
                'created_at'      => null,
                'updated_at'      => null,
                'deleted_at'      => null,
                'team_id'         => null,
            ],
            [
                'id'              => 4,
                'code'            => null,
                'name'            => 'Revenue',
                'description'     => null,
                'normal_balance'  => null,
                'created_at'      => null,
                'updated_at'      => null,
                'deleted_at'      => null,
                'team_id'         => null,
            ],
            [
                'id'              => 5,
                'code'            => null,
                'name'            => 'Expenses',
                'description'     => null,
                'normal_balance'  => null,
                'created_at'      => null,
                'updated_at'      => null,
                'deleted_at'      => null,
                'team_id'         => null,
            ],
        ];

        DB::table('system_types')->insert($data);
    }
}
