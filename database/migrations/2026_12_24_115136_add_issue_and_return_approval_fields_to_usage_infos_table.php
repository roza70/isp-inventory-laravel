<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->enum('issue_approval_status', [
                'pending',
                'approved',
                'rejected',
            ])->default('pending');

            $table->foreignId('issue_approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('issue_approved_at')->nullable();
            $table->text('issue_approval_remarks')->nullable();

            $table->enum('return_approval_status', [
                'pending',
                'approved',
                'rejected',
            ])->nullable();

            $table->foreignId('return_approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('return_approved_at')->nullable();
            $table->text('return_approval_remarks')->nullable();
        });

        // Preserve existing issue records.
        DB::table('usage_infos')->update([
            'issue_approval_status' => 'approved',
        ]);

        // Preserve existing completed returns.
        DB::table('usage_infos')
            ->whereNotNull('return_date')
            ->update([
                'return_approval_status' => 'approved',
            ]);
    }

    public function down(): void
    {
        Schema::table('usage_infos', function (Blueprint $table) {
            $table->dropForeign(['issue_approved_by']);
            $table->dropForeign(['return_approved_by']);

            $table->dropColumn([
                'issue_approval_status',
                'issue_approved_by',
                'issue_approved_at',
                'issue_approval_remarks',
                'return_approval_status',
                'return_approved_by',
                'return_approved_at',
                'return_approval_remarks',
            ]);
        });
    }
};
