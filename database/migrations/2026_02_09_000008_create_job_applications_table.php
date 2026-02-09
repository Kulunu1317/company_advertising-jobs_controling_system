<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('job_applications')) {
            Schema::create('job_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('job_id')->constrained()->cascadeOnDelete();
                $table->foreignId('employee_profile_id')->constrained()->cascadeOnDelete();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('email');
                $table->string('phone_number', 30);
                $table->string('cv_path');
                $table->text('message')->nullable();
                $table->string('status', 20)->default('submitted');
                $table->timestamps();

                $table->unique(['job_id', 'employee_profile_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
