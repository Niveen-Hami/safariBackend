<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('experiences', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->json('packing')->nullable();
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->string('difficulty', 20)->nullable();
            $table->json('season_months')->nullable();
            $table->json('translation_status')->nullable();
            $table->string('status', 20)->default('draft');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('destination_experience', function (Blueprint $table) {
            $table->foreignId('experience_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->primary(['experience_id', 'destination_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_experience');
        Schema::dropIfExists('experiences');
    }
};
