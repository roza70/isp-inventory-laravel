<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('device_batches', function (Blueprint $table) {
            $table->string('received_from')->nullable()->change();

            $table->foreignId('organization_id')
                ->nullable()
                ->change();

            $table->foreignId('warehouse_id')
                ->nullable()
                ->change();

            $table->unsignedInteger('quantity')
                ->default(1)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('device_batches', function (Blueprint $table) {
            $table->string('received_from')->nullable(false)->change();

            $table->foreignId('organization_id')
                ->nullable(false)
                ->change();

            $table->foreignId('warehouse_id')
                ->nullable(false)
                ->change();

            $table->unsignedInteger('quantity')
                ->default(0)
                ->change();
        });
    }
};
