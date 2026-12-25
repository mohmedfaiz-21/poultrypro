<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('equipment_items', function (Blueprint $table) {
        $table->id();
        $table->string('name', 150);
        $table->string('category', 100)->nullable();
        $table->unsignedInteger('current_stock')->default(0);
        $table->unsignedInteger('reorder_level')->default(0);
        $table->string('unit', 30)->default('pcs');
        $table->enum('condition', ['good', 'repair', 'damaged'])->default('good');
        $table->timestamps();
        $table->softDeletes();
    });
}

public function down(): void
{
    Schema::dropIfExists('equipment_items');
}
};
