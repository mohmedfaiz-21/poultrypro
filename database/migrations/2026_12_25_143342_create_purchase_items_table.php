<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('purchase_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('purchase_id')->constrained('purchases')->restrictOnDelete();
        $table->enum('item_type', ['chicken', 'feed', 'medicine', 'equipment']);
        $table->unsignedBigInteger('reference_id')->nullable();
        $table->decimal('quantity', 10, 2);
        $table->decimal('unit_price', 12, 2);
        $table->decimal('subtotal', 12, 2);
        $table->timestamps();

        $table->index(['item_type', 'reference_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('purchase_items');
}
};
