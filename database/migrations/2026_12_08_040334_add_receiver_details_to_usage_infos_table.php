<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->string('received_by')->nullable()->after('organization_id');
            $table->string('received_by_designation')->nullable()->after('received_by');
            $table->string('received_by_contact', 50)->nullable()->after('received_by_designation');
        });
    }

    public function down(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->dropColumn([
                'received_by',
                'received_by_designation',
                'received_by_contact',
            ]);
        });
    }
};
