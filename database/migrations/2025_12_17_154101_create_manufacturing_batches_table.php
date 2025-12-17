<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('manufacturing_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cut_batch_id')->constrained()->cascadeOnDelete();
            $table->string('process_type'); // برجر / سجق / كفتة
            $table->decimal('input_weight', 8, 2);
            $table->decimal('output_weight', 8, 2);
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('manufactured_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_batches');
    }
};
