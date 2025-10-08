<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCreditSettledTypeToAdminCreditTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE admin_credit_transactions MODIFY COLUMN type ENUM('credit_given', 'credit_used', 'credit_expired', 'credit_cancelled', 'credit_settled')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE admin_credit_transactions MODIFY COLUMN type ENUM('credit_given', 'credit_used', 'credit_expired', 'credit_cancelled')");
    }
}
