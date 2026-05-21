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
        Schema::create('psychotest_choices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('psychotest_id')->constrained()->restrictOnDelete();
            $table->enum('choice', ['a','b','c','d','e']);
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psychotest_choices');
    }
};
