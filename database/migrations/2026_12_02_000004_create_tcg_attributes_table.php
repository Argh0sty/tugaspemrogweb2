<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tcg_attributes', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // kategori | set_booster | rarity
            $table->string('name');
            $table->timestamps();

            $table->unique(['type', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tcg_attributes');
    }
};
