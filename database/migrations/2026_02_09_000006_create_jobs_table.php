<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('jobs')) {
            Schema::create('jobs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_profile_id')->constrained()->cascadeOnDelete();
                $table->string('job_name');
                $table->string('job_type', 30);
                $table->string('modality', 30);
                $table->string('country', 100);
                $table->string('salary', 50);
                $table->date('posted_at');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
