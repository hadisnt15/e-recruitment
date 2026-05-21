<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicant_job_applied_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('applicant_job_applied_id')->constrained()->restrictOnDelete();
            $table->foreignId('recruitment_step_id')->constrained('recruitment_steps')->restrictOnDelete();
            $table->string('recruitment_step_status')->default('pending');
            $table->string('recruiter_note')->nullable();
            $table->foreignId('reviewer_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_job_applied_steps');
    }
};
