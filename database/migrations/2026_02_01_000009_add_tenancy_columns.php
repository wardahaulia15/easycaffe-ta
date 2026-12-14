<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Multi-tenant:
     *  - cafes.owner_id : pemilik cafe (role owner). Satu owner boleh punya banyak cafe.
     *  - users.cafe_id  : cafe tempat staf (kasir/dapur) bertugas.
     *  - owner mengelola seluruh data cafe miliknya (menu, kategori, promo, staf).
     */
    public function up()
    {
        Schema::table('cafes', function (Blueprint $table) {
            $table->foreignId('owner_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cafe_id')
                ->nullable()
                ->after('is_active')
                ->constrained('cafes')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cafe_id');
        });

        Schema::table('cafes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('owner_id');
        });
    }
};
