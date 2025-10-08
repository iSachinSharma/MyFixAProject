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
        // Add settled_amount to admin_customer_credits table
        Schema::table('admin_customer_credits', function (Blueprint $table) {
            $table->decimal('settled_amount', 10, 2)->default(0)->after('remaining_amount');
        });

        // Add settled_amount to seller_customer_credits table
        Schema::table('seller_customer_credits', function (Blueprint $table) {
            $table->decimal('settled_amount', 10, 2)->default(0)->after('remaining_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove settled_amount from admin_customer_credits table
        Schema::table('admin_customer_credits', function (Blueprint $table) {
            $table->dropColumn('settled_amount');
        });

        // Remove settled_amount from seller_customer_credits table
        Schema::table('seller_customer_credits', function (Blueprint $table) {
            $table->dropColumn('settled_amount');
        });
    }
};
