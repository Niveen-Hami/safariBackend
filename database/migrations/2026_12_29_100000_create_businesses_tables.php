<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('group', 20);
            $table->json('name');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('governorate_id')->constrained()->restrictOnDelete();
            $table->string('slug')->unique();

            $table->json('name');
            $table->json('summary')->nullable();
            $table->json('description')->nullable();
            $table->json('address')->nullable();
            $table->json('opening_hours')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('map_url', 500)->nullable();

            $table->unsignedTinyInteger('price_level')->nullable();
            $table->boolean('family_friendly')->nullable();
            $table->boolean('is_recommended')->default(false);

            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();

            $table->json('translation_status')->nullable();
            $table->string('status', 20)->default('draft');
            $table->date('verified_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'governorate_id']);
            $table->index(['latitude', 'longitude']);
        });

        // Only the exceptions: everything else is matched by distance.
        Schema::create('business_destination', function (Blueprint $table) {
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->boolean('is_hidden')->default(false);
            $table->primary(['business_id', 'destination_id', 'is_hidden']);
        });

        Schema::create('business_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->date('day');
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('directions')->default(0);
            $table->unique(['business_id', 'day']);
        });

        Schema::create('business_requests', function (Blueprint $table) {
            $table->id();
            $table->string('business_name', 120);
            $table->foreignId('business_type_id')->constrained()->restrictOnDelete();
            $table->foreignId('governorate_id')->constrained()->restrictOnDelete();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->text('description');
            $table->string('address', 190)->nullable();
            $table->string('map_url', 500)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('website')->nullable();
            $table->string('contact_name', 100);
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->string('locale', 5);
            $table->string('status', 20)->default('new')->index();
            $table->text('notes')->nullable();
            $table->foreignId('business_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_requests');
        Schema::dropIfExists('business_stats');
        Schema::dropIfExists('business_destination');
        Schema::dropIfExists('businesses');
        Schema::dropIfExists('business_types');
    }
};
