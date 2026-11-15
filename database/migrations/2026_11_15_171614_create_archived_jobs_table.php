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
        Schema::create('archived_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('sproutgigs_job_id');
            $table->string('status')->index();
            $table->json('job');
            $table->json('analytics')->nullable();
            $table->timestamp('synced_at');
            $table->timestamps();
            $table->unique(['user_id', 'sproutgigs_job_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archived_jobs');
    }
};
