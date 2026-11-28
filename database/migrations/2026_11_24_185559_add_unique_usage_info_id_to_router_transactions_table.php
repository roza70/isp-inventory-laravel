<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('router_transactions', function (Blueprint $table) {
            $table->unique(
                'usage_info_id',
                'router_transactions_usage_info_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('router_transactions', function (Blueprint $table) {
            $table->dropUnique(
                'router_transactions_usage_info_id_unique'
            );
        });
    }
};