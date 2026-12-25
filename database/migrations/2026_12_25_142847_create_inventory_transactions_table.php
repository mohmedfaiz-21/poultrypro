<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('inventory_transactions', function (Blueprint $table) {
        $table->id();
        $table->enum('item_type', ['medicine', 'equipment']);
        $table->unsignedBigInteger('item_id');
        $table->enum('transaction_type', ['purchase', 'consumption', 'adjustment']);
        $table->decimal('quantity', 10, 2);
        $table->decimal('unit_price', 12, 2)->default(0);
        $table->date('transaction_date');
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();

        $table->index(['item_type', 'item_id']);
        $table->index('transaction_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('inventory_transactions');
}
};
