<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        $organizations = [
            ['org_type' => 'branch', 'code' => 'BR-MAIN', 'name' => 'CSU Main Campus Branch'],
            ['org_type' => 'branch', 'code' => 'BR-AMP', 'name' => 'Ampayon Hub Branch'],
            ['org_type' => 'supplier', 'code' => 'SUP-ROAST', 'name' => 'Mindanao Craft Roasters'],
            ['org_type' => 'supplier', 'code' => 'SUP-DAIRY', 'name' => 'Butuan Fresh Dairy & Syrups'],
        ];

        foreach ($organizations as $org) {
            Organization::updateOrCreate(['code' => $org['code']], $org);
        }
    }
}
