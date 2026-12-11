<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employee_payroll_details')) {
            return;
        }

        Schema::create('employee_payroll_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id')->index('employee_id');
            $table->unsignedBigInteger('business_id')->nullable();
            $table->boolean('has_insurance')->nullable()->default(false);
            $table->decimal('insurance_premium', 15, 2)->nullable();
            $table->boolean('has_mortgage')->nullable()->default(false);
            $table->decimal('mortgage_interest', 15, 2)->nullable();
            $table->boolean('has_hosp')->nullable()->default(false);
            $table->decimal('hosp_deposit', 15, 2)->nullable();
            $table->boolean('has_helb')->nullable()->default(false);
            $table->boolean('has_disability_exemption')->nullable()->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_payroll_details');
    }
};
