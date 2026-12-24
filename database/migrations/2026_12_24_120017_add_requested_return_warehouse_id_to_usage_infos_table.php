
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->foreignId('requested_return_warehouse_id')
                ->nullable()
                ->after('return_warehouse_id')
                ->constrained('warehouses')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->dropForeign(['requested_return_warehouse_id']);
            $table->dropColumn('requested_return_warehouse_id');
        });
    }
};
