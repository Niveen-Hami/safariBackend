<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daily totals only. Nothing about the visitor is stored.
        Schema::create('destination_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->date('day');
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('directions')->default(0);

            $table->unique(['destination_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_stats');
    }
};
