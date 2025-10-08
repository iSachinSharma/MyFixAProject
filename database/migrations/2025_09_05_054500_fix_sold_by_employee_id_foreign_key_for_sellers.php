<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixSoldByEmployeeIdForeignKeyForSellers extends Migration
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
            
            // Remove the foreign key constraint completely since we need to store both seller IDs and employee IDs
            // We'll handle the relationship in the model instead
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
            // Restore the foreign key constraint to admins table
            $table->foreign('sold_by_employee_id')->references('id')->on('admins')->onDelete('set null');
        });
    }
}
