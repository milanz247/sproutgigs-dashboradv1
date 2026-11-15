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
        Schema::create('dynamic_pool_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dynamic_endpoint_id')->constrained()->cascadeOnDelete();
            $table->text('value');
            $table->string('task_id')->nullable()->index();
            $table->timestamp('reserved_at')->nullable();
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_pool_items');
    }
};
