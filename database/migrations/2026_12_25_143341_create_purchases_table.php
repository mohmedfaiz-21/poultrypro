<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
{
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->string('purchase_number', 50)->unique();
        $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
        $table->date('purchase_date');
        $table->decimal('total_amount', 12, 2)->default(0);
        $table->decimal('amount_paid', 12, 2)->default(0);
        $table->enum('payment_status', ['paid', 'partial', 'pending'])->default('pending');
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();
        $table->softDeletes();

        $table->index('purchase_date');
        $table->index('payment_status');
    });
}

public function down(): void
{
    Schema::dropIfExists('purchases');
}
};
