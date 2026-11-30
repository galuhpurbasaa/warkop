<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('transaction_payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
        $table->string('order_number')->nullable(); // Untuk referensi order_id Midtrans jika split
        $table->string('payer_name')->default('Pembayar');
        $table->string('payment_method'); // tunai, transfer, qris, midtrans
        $table->integer('amount');        // Porsi tagihan pembayar ini
        $table->integer('paid_amount');   // Uang yang diserahkan
        $table->integer('change_amount')->default(0);
        $table->string('status')->default('success'); // pending, success, failed
        $table->string('snap_token')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_payments');
    }
};
