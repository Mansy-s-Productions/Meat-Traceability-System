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
        Schema::create('manufacturing_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturing_batch_id')->constrained()->cascadeOnDelete();
            $table->enum('step_name', ['preparation', 'forming', 'cooling', 'packaging']);
            $table->integer('step_order')->default(1);
            $table->integer('duration_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('operator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_steps');
    }
};
