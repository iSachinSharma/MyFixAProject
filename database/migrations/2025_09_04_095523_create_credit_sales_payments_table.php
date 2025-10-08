<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCreditSalesPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('credit_sales_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('admin_id')->nullable(); // For admin sales
            $table->unsignedBigInteger('seller_id')->nullable(); // For seller sales
            $table->decimal('order_amount', 10, 2); // Original order amount
            $table->decimal('payment_amount', 10, 2); // Amount customer paid
            $table->decimal('remaining_amount', 10, 2); // Remaining amount to be paid
            $table->enum('payment_method', ['cash', 'card', 'bank_transfer', 'check', 'other']);
            $table->string('payment_reference')->nullable(); // Transaction ID, receipt number
            $table->text('payment_notes')->nullable();
            $table->enum('status', ['pending', 'partial', 'completed', 'failed'])->default('pending');
            $table->timestamp('payment_date')->nullable();
            $table->timestamps();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('set null');
            
            $table->index(['order_id', 'customer_id']);
            $table->index(['admin_id', 'seller_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('credit_sales_payments');
    }
}
