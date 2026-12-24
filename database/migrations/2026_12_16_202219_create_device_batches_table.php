<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_batches', function (Blueprint $table) {
            $table->id();

            // Selected product model
            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            // Common details for all devices in this batch
            $table->enum('condition', ['new', 'old']);
            $table->unsignedInteger('quantity');

            $table->string('received_from');

            $table->foreignId('organization_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('contact_number', 30)->nullable();

            $table->foreignId('warehouse_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('received_date');
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_batches');
    }
};
