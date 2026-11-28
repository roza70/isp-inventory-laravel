<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('router_transactions', function (Blueprint $table) {
            $table->foreignId('usage_info_id')
                ->nullable()
                ->after('device_id')
                ->constrained('usage_infos')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('router_transactions', function (Blueprint $table) {
            $table->dropForeign(['usage_info_id']);
            $table->dropColumn('usage_info_id');
        });
    }
};
