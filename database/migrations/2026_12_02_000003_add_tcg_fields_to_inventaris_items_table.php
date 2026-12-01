<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventaris_items', function (Blueprint $table) {
            $table->string('set_booster')->nullable()->after('kategori');
            $table->string('rarity')->nullable()->after('set_booster');
            $table->string('tipe_kartu')->nullable()->after('rarity');
        });
    }

    public function down(): void
    {
        Schema::table('inventaris_items', function (Blueprint $table) {
            $table->dropColumn(['set_booster', 'rarity', 'tipe_kartu']);
        });
    }
};
