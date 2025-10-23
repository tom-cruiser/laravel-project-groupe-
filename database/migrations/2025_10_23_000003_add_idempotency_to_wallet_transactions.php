<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->string('idempotency_key')->nullable()->after('meta');
            $table->unique(['wallet_id', 'idempotency_key']);
        });
    }

    public function down()
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropUnique(['wallet_transactions_wallet_id_idempotency_key_unique']);
            $table->dropColumn('idempotency_key');
        });
    }
};
