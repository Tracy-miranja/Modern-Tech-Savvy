<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'computation_method' => fn (Blueprint $t) => $t->enum('computation_method', ['fixed', 'rate', 'formula'])->default('fixed')->after('calculation_basis'),
            'amount' => fn (Blueprint $t) => $t->decimal('amount', 15, 2)->nullable()->after('computation_method'),
            'rate' => fn (Blueprint $t) => $t->decimal('rate', 5, 2)->nullable()->after('amount'),
            'formula' => fn (Blueprint $t) => $t->string('formula')->nullable()->after('rate'),
            'actual_amount' => fn (Blueprint $t) => $t->boolean('actual_amount')->nullable()->default(false)->after('formula'),
            'fraction_to_consider' => fn (Blueprint $t) => $t->enum('fraction_to_consider', ['employee_only', 'employee_and_employer'])->after('actual_amount'),
            'limit' => fn (Blueprint $t) => $t->decimal('limit', 15, 2)->nullable()->after('fraction_to_consider'),
            'round_off' => fn (Blueprint $t) => $t->enum('round_off', ['round_off_up', 'round_off_down'])->after('limit'),
            'decimal_places' => fn (Blueprint $t) => $t->unsignedTinyInteger('decimal_places')->default(2)->after('round_off'),
            'is_statutory' => fn (Blueprint $t) => $t->boolean('is_statutory')->nullable()->default(false)->after('decimal_places'),
            'is_optional' => fn (Blueprint $t) => $t->boolean('is_optional')->nullable()->default(true)->after('is_statutory'),
        ];

        foreach ($columns as $name => $define) {
            if (!Schema::hasColumn('deductions', $name)) {
                Schema::table('deductions', fn (Blueprint $t) => $define($t));
            }
        }
    }

    public function down(): void
    {
    }
};
