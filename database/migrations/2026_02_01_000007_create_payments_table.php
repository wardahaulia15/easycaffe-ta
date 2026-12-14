<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            $table->enum('method', ['cash', 'transfer'])->default('transfer');
            $table->decimal('amount', 10, 2);

            // Untuk metode transfer: customer upload bukti, menunggu verifikasi.
            // Untuk metode cash: langsung bisa ditandai 'verified' oleh kasir.
            $table->string('proof_image')->nullable();

            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->comment('Kasir/Owner yang memverifikasi pembayaran');
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
