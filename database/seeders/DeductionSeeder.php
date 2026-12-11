<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DeductionSeeder extends Seeder
{
    public function run()
    {

        $businessId = DB::table('businesses')->where('id', 1)->value('id');

        if (!$businessId) {
            $this->command?->warn('DeductionSeeder skipped: business #1 does not exist.');
            return;
        }

        DB::table('deductions')->truncate();

        $deductions = [
            [
                'name' => 'Uzima Sacco Contribution',
                'description' => 'Monthly contribution to Uzima Sacco.',
                'calculation_basis' => 'basic_pay',

                'amount' => 2000.00,
                'rate' => null,
            ],
            [
                'name' => 'Harambee Sacco Contribution',
                'description' => 'Monthly contribution to Harambee Sacco.',
                'calculation_basis' => 'basic_pay',

                'amount' => 1500.00,
                'rate' => null,
            ],
            [
                'name' => 'Union Dues',
                'description' => 'Trade union membership dues.',
                'calculation_basis' => 'basic_pay',

                'rate' => 2.00,
            ],
            [
                'name' => 'Stima Sacco Contribution',
                'description' => 'Monthly contribution to Stima Sacco.',
                'calculation_basis' => 'gross_pay',

                'amount' => 3000.00,
                'rate' => null,
            ],
        ];

       foreach ($deductions as $deduction) {
    DB::table('deductions')->insert([
        'business_id' => $businessId,
        'name' => $deduction['name'],
        'slug' => Str::slug($deduction['name']),
        'description' => $deduction['description'],
        'calculation_basis' => $deduction['calculation_basis'],
        'rate' => $deduction['rate'],
        'decimal_places' => 2,
        'is_optional' => true,
        'created_by' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

    }
}
