<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('cafe_id')->constrained()->onDelete('cascade');
            $table->foreignId('promo_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('handled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->comment('Kasir yang memproses order ini');

            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_price', 10, 2);

            $table->enum('status', [
                'pending',    // baru dibuat, menunggu konfirmasi kasir
                'confirmed',  // dikonfirmasi kasir
                'processing', // sedang disiapkan
                'ready',      // siap diambil/diantar
                'completed',  // selesai
                'cancelled',  // dibatalkan
            ])->default('pending');

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
