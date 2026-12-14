<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Kategori milik satu cafe (multi-tenant): owner hanya mengelola kategori cafe-nya.
            $table->foreignId('cafe_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('slug');
            $table->timestamps();

            $table->unique(['cafe_id', 'slug']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('categories');
    }
};
