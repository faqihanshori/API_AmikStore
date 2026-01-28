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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('game_name');
            $table->string('game_user_id');
            $table->string('zone_id')->nullable();
            $table->string('username')->nullable();
            $table->string('item_name');
            $table->string('item_description')->nullable();
            $table->integer('item_quantity')->default(1);
            $table->decimal('item_price', 12, 2);
            $table->string('payment_method');
            $table->decimal('total_amount', 12, 2);
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->boolean('subscribe_promo')->default(false);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->string('transaction_code')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};
