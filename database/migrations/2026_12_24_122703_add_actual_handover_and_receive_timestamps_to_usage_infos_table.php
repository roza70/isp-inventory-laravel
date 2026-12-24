<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->timestamp('actual_issued_at')
                ->nullable()
                ->after('issue_approved_at');

            $table->timestamp('actual_returned_at')
                ->nullable()
                ->after('return_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->dropColumn([
                'actual_issued_at',
                'actual_returned_at',
            ]);
        });
    }
};
