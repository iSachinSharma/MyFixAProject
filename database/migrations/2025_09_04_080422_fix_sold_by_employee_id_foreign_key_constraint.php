<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixSoldByEmployeeIdForeignKeyConstraint extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['sold_by_employee_id']);
            
            // Add the correct foreign key constraint to admins table
            $table->foreign('sold_by_employee_id')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop the correct foreign key constraint
            $table->dropForeign(['sold_by_employee_id']);
            
            // Restore the original foreign key constraint to seller_employees table
            $table->foreign('sold_by_employee_id')->references('id')->on('seller_employees')->onDelete('set null');
        });
    }
}
