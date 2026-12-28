<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('subject');
            $table->unsignedTinyInteger('rating');
            $table->text('body')->nullable();
            $table->string('locale', 5);
            $table->string('status', 20)->default('pending')->index();
            $table->string('reject_reason')->nullable();
            $table->text('reply')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'subject_type', 'subject_id']);
        });

        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->morphs('subject');
            $table->string('kind', 10);
            $table->string('path');
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->string('caption', 190)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->string('reject_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->morphs('subject');
            $table->string('reason', 20);
            $table->text('note')->nullable();
            $table->timestamp('handled_at')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
        Schema::dropIfExists('contributions');
        Schema::dropIfExists('reviews');
    }
};
