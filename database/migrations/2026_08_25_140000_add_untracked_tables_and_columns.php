<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createTables();

        $this->addMissing('allowances', [
            'is_employer_contribution' => fn (Blueprint $t) => $t->boolean('is_employer_contribution')->nullable()->default(false),
        ]);

        $this->addMissing('applicants', [
            'fullname' => fn (Blueprint $t) => $t->string('fullname')->nullable()->after('user_id'),
        ]);

        $this->addMissing('employee_payrolls', [
            'allowances' => fn (Blueprint $t) => $t->json('allowances')->nullable()->after('deductions'),
        ]);

        $this->addMissing('interviews', [
            'status' => fn (Blueprint $t) => $t->string('status')->default('scheduled')->after('meeting_link'),
        ]);

        $this->addMissing('job_posts', [
            'status' => fn (Blueprint $t) => $t->string('status')->default('draft')->after('created_by'),
            'closing_date' => fn (Blueprint $t) => $t->date('closing_date')->nullable()->after('status'),
            'is_public' => fn (Blueprint $t) => $t->boolean('is_public')->default(false)->after('closing_date'),
        ]);

        $this->addMissing('reliefs', [
            'description' => fn (Blueprint $t) => $t->text('description')->nullable()->after('slug'),
        ]);

        $this->addMissing('warnings', [
            'case_id' => fn (Blueprint $t) => $t->string('case_id')->nullable()->unique()->after('id'),
            'category' => fn (Blueprint $t) => $t->string('category')->default('misconduct')->after('business_id'),
            'offence' => fn (Blueprint $t) => $t->text('offence')->nullable()->after('category'),
            'reported_by_name' => fn (Blueprint $t) => $t->string('reported_by_name')->nullable()->after('offence'),
            'stage' => fn (Blueprint $t) => $t->string('stage')->default('informal_action')->after('reported_by_name'),
            'hearing_date' => fn (Blueprint $t) => $t->date('hearing_date')->nullable()->after('stage'),
            'decision_outcome' => fn (Blueprint $t) => $t->string('decision_outcome')->default('pending')->after('hearing_date'),
            'appeal_status' => fn (Blueprint $t) => $t->string('appeal_status')->nullable()->after('decision_outcome'),
        ]);
    }

    public function down(): void
    {
    }

    private function createTables(): void
    {
        if (!Schema::hasTable('campaigns')) {
            Schema::create('campaigns', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id');
                $table->string('name');
                $table->string('utm_source');
                $table->string('utm_medium');
                $table->string('utm_campaign');
                $table->string('target_url')->nullable();
                $table->date('start_date');
                $table->date('end_date')->nullable();
                $table->enum('status', ['active', 'inactive', 'completed'])->nullable()->default('active');
                $table->boolean('has_survey')->default(false);
                $table->json('survey_config')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('contact_submissions')) {
            Schema::create('contact_submissions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id');
                $table->string('first_name', 100);
                $table->string('last_name', 100);
                $table->string('email');
                $table->string('phone', 20);
                $table->string('company_name')->nullable();
                $table->string('country', 100);
                $table->string('inquiry_type', 50);
                $table->text('message');
                $table->string('source')->nullable();
                $table->string('utm_source')->nullable();
                $table->string('utm_medium')->nullable();
                $table->string('utm_campaign')->nullable();
                $table->enum('status', ['new', 'contacted', 'qualified', 'closed'])->nullable()->default('new');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('leads')) {
            Schema::create('leads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('contact_submission_id')->nullable();
                $table->unsignedBigInteger('campaign_id')->nullable();
                $table->string('name');
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->string('company_name')->nullable();
                $table->string('country')->nullable();
                $table->json('survey_responses')->nullable();
                $table->enum('status', ['new', 'contacted', 'qualified', 'converted', 'lost'])->nullable()->default('new');
                $table->string('label')->nullable();
                $table->string('source')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('lead_activities')) {
            Schema::create('lead_activities', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('activity_type');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payroll_settings')) {
            Schema::create('payroll_settings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->integer('year');
                $table->integer('month');
                $table->json('allowances')->nullable();
                $table->json('deductions')->nullable();
                $table->json('reliefs')->nullable();
                $table->json('overtime')->nullable();
                $table->json('loans')->nullable();
                $table->json('advances')->nullable();
                $table->decimal('absenteeism_charge', 10, 2)->nullable()->default(0);
                $table->timestamps();
                $table->unique(['employee_id', 'year', 'month'], 'unique_employee_year_month');
            });
        }
    }

    private function addMissing(string $table, array $columns): void
    {
        foreach ($columns as $name => $define) {
            if (!Schema::hasColumn($table, $name)) {
                Schema::table($table, fn (Blueprint $t) => $define($t));
            }
        }
    }
};
