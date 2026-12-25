<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    

   public function up(): void
{
    Schema::create('sale_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sale_id')->constrained('sales')->restrictOnDelete();
        $table->enum('item_type', ['chicken', 'eggs', 'manure', 'other']);
        $table->foreignId('chicken_batch_id')->nullable()->constrained('chicken_batches')->nullOnDelete();
        $table->decimal('quantity', 10, 2);
        $table->decimal('unit_price', 12, 2);
        $table->decimal('subtotal', 12, 2);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('sale_items');
}
};
