<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerCreditTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('seller_customer_credit_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->decimal('amount', 24, 3)->default(0);
            $table->enum('type', ['credit_given', 'credit_used', 'credit_expired', 'credit_cancelled'])->default('credit_given');
            $table->string('transaction_id')->unique();
            $table->text('description')->nullable();
            $table->decimal('balance_before', 24, 3)->default(0);
            $table->decimal('balance_after', 24, 3)->default(0);
            $table->timestamps();

            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('seller_customer_credit_id')->references('id')->on('seller_customer_credits')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->index(['seller_id', 'customer_id']);
            $table->index(['transaction_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_credit_transactions');
    }
}
