<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('governorate_id')->constrained()->restrictOnDelete();
            $table->string('slug')->unique();

            $table->json('name');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->json('address')->nullable();
            $table->json('best_time')->nullable();
            $table->json('opening_hours')->nullable();
            $table->json('visitor_notes')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->unsignedSmallInteger('elevation')->nullable();

            // null = not known, 0 = free
            $table->unsignedInteger('entry_fee')->nullable();
            $table->char('currency', 3)->default('IQD');
            $table->json('season_months')->nullable();
            $table->unsignedSmallInteger('visit_minutes')->nullable();
            $table->string('road_type', 20)->nullable();
            $table->boolean('family_friendly')->nullable();
            $table->boolean('child_friendly')->nullable();
            $table->boolean('car_accessible')->nullable();

            $table->string('phone', 40)->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();

            $table->json('translation_status')->nullable();
            $table->string('status', 20)->default('draft');
            $table->boolean('on_homepage')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'governorate_id']);
        });

        Schema::create('category_destination', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->primary(['category_id', 'destination_id']);
        });

        Schema::create('amenity_destination', function (Blueprint $table) {
            $table->foreignId('amenity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->primary(['amenity_id', 'destination_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amenity_destination');
        Schema::dropIfExists('category_destination');
        Schema::dropIfExists('destinations');
    }
};
