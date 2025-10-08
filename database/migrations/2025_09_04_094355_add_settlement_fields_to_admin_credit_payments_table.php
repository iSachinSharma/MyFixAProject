<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSettlementFieldsToAdminCreditPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('admin_credit_payments', function (Blueprint $table) {
            $table->decimal('settlement_amount', 10, 2)->nullable()->after('amount');
            $table->enum('settlement_method', ['cash', 'card', 'bank_transfer', 'check', 'other'])->nullable()->after('settlement_amount');
            $table->string('settlement_reference')->nullable()->after('settlement_method');
            $table->text('settlement_notes')->nullable()->after('settlement_reference');
            $table->unsignedBigInteger('settled_by')->nullable()->after('settlement_notes');
            $table->timestamp('settlement_date')->nullable()->after('settled_by');
            
            $table->foreign('settled_by')->references('id')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admin_credit_payments', function (Blueprint $table) {
            $table->dropForeign(['settled_by']);
            $table->dropColumn([
                'settlement_amount',
                'settlement_method', 
                'settlement_reference',
                'settlement_notes',
                'settled_by',
                'settlement_date'
            ]);
        });
    }
}
