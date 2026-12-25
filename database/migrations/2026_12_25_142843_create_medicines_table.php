<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('medicines', function (Blueprint $table) {
        $table->id();
        $table->string('name', 150);
        $table->string('category', 100)->nullable();
        $table->string('unit', 30)->default('ml'); // ml, bottle, tablet, dose
        $table->decimal('current_stock', 10, 2)->default(0);
        $table->decimal('reorder_level', 10, 2)->default(0);
        $table->decimal('unit_cost', 12, 2)->default(0);
        $table->date('expiry_date')->nullable();
        $table->timestamps();
        $table->softDeletes();

        $table->index('expiry_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('medicines');
}};
