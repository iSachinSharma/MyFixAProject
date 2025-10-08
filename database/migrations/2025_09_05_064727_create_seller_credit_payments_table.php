<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerCreditPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_credit_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credit_transaction_id');
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('customer_id');
            $table->decimal('amount', 10, 2);
            $table->decimal('settlement_amount', 10, 2)->nullable();
            $table->enum('settlement_method', ['cash', 'card', 'bank_transfer', 'check', 'other'])->nullable();
            $table->string('settlement_reference')->nullable();
            $table->text('settlement_notes')->nullable();
            $table->unsignedBigInteger('settled_by')->nullable();
            $table->timestamp('settlement_date')->nullable();
            $table->enum('payment_method', ['cash', 'card', 'bank_transfer', 'check', 'other']);
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])->default('pending');
            $table->timestamp('payment_date')->nullable();
            $table->timestamps();

            $table->foreign('credit_transaction_id')->references('id')->on('seller_credit_transactions')->onDelete('cascade');
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('settled_by')->references('id')->on('sellers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_credit_payments');
    }
}
