<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddScopeColumnsToKpisTable extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('kpis', 'business_id')) {
            return;
        }

        Schema::table('kpis', function (Blueprint $table) {
            $table->unsignedBigInteger('business_id')->nullable()->after('comparison_operator');
            $table->unsignedBigInteger('location_id')->nullable()->after('business_id');
            $table->unsignedBigInteger('employee_id')->nullable()->after('location_id');

            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade');
            $table->foreign('location_id')->references('id')->on('locations')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('kpis', function (Blueprint $table) {
            $table->dropForeign(['business_id']);
            $table->dropForeign(['location_id']);
            $table->dropForeign(['employee_id']);
            $table->dropColumn(['business_id', 'location_id', 'employee_id']);
        });
    }
}
