<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Package;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            PermissionsTableSeeder::class,
            RolesTableSeeder::class,
            PermissionRoleTableSeeder::class,
            UsersTableSeeder::class,
            RoleUserTableSeeder::class,
            ModuleTableSeeder::class,
            PackageTableSeeder::class,
            SystemTypesTableSeeder::class,
            AccountTypesTableSeeder::class,
            AccountCategoriesTableSeeder::class,
            AccountDefaultSeederTable::class,
            BankSeeder::class,
            CountrySeeder::class,
            IndustriesTableSeeder::class,
        ]);
    }
}
