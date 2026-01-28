<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('topup_transactions', function (Blueprint $table) {
            $table->id();
            
            // Game information
            $table->string('game_name'); // Mobile Legends, Free Fire, Roblox, etc.
            
            // User game account information
            $table->string('game_user_id'); // ID Pengguna game (contoh: 12345)
            $table->string('zone_id')->nullable(); // ID Zona/Server (contoh: 1224) - nullable karena tidak semua game butuh
            $table->string('username')->nullable(); // Username yang tampil di game
            
            // Product/item information  
            $table->string('item_name'); // Nama item yang dibeli (contoh: 100 Berlian)
            $table->string('item_description')->nullable(); // Deskripsi item (contoh: 50+50 isi ulang pertama)
            $table->integer('item_quantity')->default(1); // Jumlah item
            $table->decimal('item_price', 12, 2); // Harga item
            
            // Payment information
            $table->string('payment_method'); // GoPay, Dana, QRIS, Transfer Bank, ShopeePay, OVO
            $table->decimal('total_amount', 12, 2); // Total yang harus dibayar
            
            // Customer contact (optional)
            $table->string('email')->nullable(); // Email untuk bukti pembayaran
            $table->string('phone')->nullable(); // Nomor telepon (opsional)
            $table->boolean('subscribe_promo')->default(false); // Subscribe untuk berita dan promosi
            
            // Transaction status
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->string('transaction_code')->unique()->nullable(); // Kode unik transaksi
            
            // Foreign key to users table (optional - if user is logged in)
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('topup_transactions');
    }
};
