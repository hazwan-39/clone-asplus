<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class PackageTableSeeder extends Seeder
{
    public function run()
    {
        // $package = [
        //     [
        //         'id'             => 1,
        //         'name'           => 'Lifetime',
        //         'type' => 'paid',
        //         'modules' => $jsonSelectedModules,
        //     ],
        //     [
        //         'id'             => 2,
        //         'name'           => 'Free',
        //         'type' => 'free',
        //         'modules' => $jsonSelectedModules,
        //     ],
        // ];
        $packages = [
            [
                'name' => 'Starter',
                'type' => 'paid',
                'modules' => [],
                'price' => 49,
                'annual_price' => 294,
                'max_employee' => 2,
                'storage_size' => 5
            ],
            [
                'name' => 'Essential',
                'type' => 'paid',
                'modules' => [],
                'price' => 89,
                'annual_price' => 427,
                'max_employee' => 0,
                'storage_size' => 20
            ],
            [
                'name' => 'Lifetime',
                'type' => 'paid',
                'modules' => [],
                'price' => 854,
                'annual_price' => 854,
                'max_employee' => 0,
                'storage_size' => 20,
                //'is_lifetime' => 1
            ]
        ];
        $pkgModules = [
            ['Transaction', 'Accounting', 'Dashboard', 'Contact', 'Reporting', 'Invoice', 'Quotations', 'Receipts', 'Purchase Bill',
            'Purchase Order'],
            []
        ];

        foreach($packages as $k => $pkg){
            $mdlQue = Module::query();
            if(isset($pkgModules[$k]) && !empty($pkgModules[$k])){
                $mdlQue->whereIn('module_name', $pkgModules[$k]);
            }
            $modules = $mdlQue->pluck('module_name', 'id')->toArray();

            // Get the selected module IDs and names
            $selectedModules = collect($modules)
            ->filter() // Remove unchecked checkboxes
            ->mapWithKeys(function ($value, $key) {
            return [$key => ['id' => true, 'name' => $value]];
            });

            // Convert the associative array to JSON
            $jsonSelectedModules = $selectedModules->toJson();
            $pkg['modules'] = $jsonSelectedModules;
            Package::updateOrCreate(
                ['name' => $pkg['name']],
                $pkg
            );
        }
    }
}