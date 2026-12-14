<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->after('cafe_id')
                ->constrained()
                ->nullOnDelete();
            $table->boolean('is_available')->default(true)->after('is_recommended');
        });

        // Kolom 'category' (string bebas) digantikan oleh relasi category_id.
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down()
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('category')->default('coffee');
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn('is_available');
        });
    }
};
