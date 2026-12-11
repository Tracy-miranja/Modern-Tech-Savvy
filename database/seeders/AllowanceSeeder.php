<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AllowanceSeeder extends Seeder
{

    public function run()
    {

        $businessId = \App\Models\Business::where('slug', config('business.main_slug'))->value('id')
            ?? \App\Models\Business::query()->value('id');

        if (!$businessId) {
            $this->command?->warn('AllowanceSeeder skipped: no business exists yet.');
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('allowances')->truncate();

        $allowances = [
            [
                'business_id' => $businessId,
                'name' => 'Housing Allowance',
                'type' => 'fixed',
                'calculation_basis' => 'basic_pay',
                'amount' => 15000.00,
                'rate' => null,
                'is_taxable' => true,
                'applies_to' => 'all',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => $businessId,
                'name' => 'Transport Allowance',
                'type' => 'fixed',
                'calculation_basis' => 'basic_pay',
                'amount' => 5000.00,
                'rate' => null,
                'is_taxable' => true,
                'applies_to' => 'all',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => $businessId,
                'name' => 'Meal Allowance',
                'type' => 'fixed',
                'calculation_basis' => 'basic_pay',
                'amount' => 3000.00,
                'rate' => null,
                'is_taxable' => false,
                'applies_to' => 'specific',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => $businessId,
                'name' => 'Performance Bonus',
                'type' => 'rate',
                'calculation_basis' => 'basic_pay',
                'amount' => null,
                'rate' => 10.00,
                'is_taxable' => true,
                'applies_to' => 'specific',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => $businessId,
                'name' => 'Overtime Allowance',
                'type' => 'rate',
                'calculation_basis' => 'gross_pay',
                'amount' => null,
                'rate' => 15.00,
                'is_taxable' => true,
                'applies_to' => 'specific',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'business_id' => $businessId,
                'name' => 'Medical Allowance',
                'type' => 'fixed',
                'calculation_basis' => 'basic_pay',
                'amount' => 7000.00,
                'rate' => null,
                'is_taxable' => false,
                'applies_to' => 'all',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($allowances as $allowance) {
            DB::table('allowances')->insert([
                'business_id' => $allowance['business_id'],
                'name' => $allowance['name'],
                'slug' => Str::slug($allowance['name']),
                'type' => $allowance['type'],
                'calculation_basis' => $allowance['calculation_basis'],
                'amount' => $allowance['amount'],
                'rate' => $allowance['rate'],
                'is_taxable' => $allowance['is_taxable'],
                'applies_to' => $allowance['applies_to'],
                'created_at' => $allowance['created_at'],
                'updated_at' => $allowance['updated_at'],
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
