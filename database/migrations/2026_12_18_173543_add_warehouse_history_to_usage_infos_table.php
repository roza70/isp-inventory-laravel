<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->foreignId('from_warehouse_id')
                ->nullable()
                ->after('organization_id')
                ->constrained('warehouses')
                ->nullOnDelete();

            $table->foreignId('return_warehouse_id')
                ->nullable()
                ->after('from_warehouse_id')
                ->constrained('warehouses')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->dropForeign(['from_warehouse_id']);
            $table->dropForeign(['return_warehouse_id']);

            $table->dropColumn([
                'from_warehouse_id',
                'return_warehouse_id',
            ]);
        });
    }
};