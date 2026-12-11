<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('reliefs', 'location_id') || $this->hasLocationForeign()) {
            return;
        }

        Schema::table('reliefs', function (Blueprint $table) {
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        if (!$this->hasLocationForeign()) {
            return;
        }

        Schema::table('reliefs', function (Blueprint $table) {
            $table->dropForeign(['location_id']);
        });
    }

    private function hasLocationForeign(): bool
    {
        return collect(Schema::getForeignKeys('reliefs'))
            ->contains(fn ($fk) => $fk['columns'] === ['location_id']);
    }
};
