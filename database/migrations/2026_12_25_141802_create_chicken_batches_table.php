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
    Schema::create('chicken_batches', function (Blueprint $table) {
        $table->id();
        $table->string('batch_code', 50)->unique();
        $table->string('breed', 100);
        $table->enum('type', ['broiler', 'layer', 'dual'])->default('broiler');
        $table->unsignedInteger('initial_quantity');
        $table->unsignedInteger('current_quantity');
        $table->date('purchase_date');
        $table->decimal('purchase_cost', 12, 2)->default(0);
        $table->enum('status', ['active', 'sold', 'completed'])->default('active');
        $table->text('notes')->nullable();
        $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();
        $table->softDeletes();

        $table->index(['status', 'type']);
        $table->index('purchase_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('chicken_batches');
}
};
