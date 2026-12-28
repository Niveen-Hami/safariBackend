<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // The homepage choice is an ordered list now, not a mark on each place.
        $picks = DB::table('destinations')->where('on_homepage', true)->orderBy('id')->limit(6)->pluck('id');

        if ($picks->isNotEmpty()) {
            DB::table('settings')->insert(['key' => 'picks', 'value' => $picks->toJson(), 'created_at' => now(), 'updated_at' => now()]);
        }

        Schema::table('destinations', fn (Blueprint $table) => $table->dropColumn('on_homepage'));
    }

    public function down(): void
    {
        Schema::table('destinations', fn (Blueprint $table) => $table->boolean('on_homepage')->default(false));
        Schema::dropIfExists('settings');
    }
};
