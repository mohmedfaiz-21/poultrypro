<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('vaccinations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('chicken_batch_id')->constrained('chicken_batches')->restrictOnDelete();
        $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
        $table->string('vaccine_name', 150)->nullable();
        $table->date('scheduled_date');
        $table->date('administered_date')->nullable();
        $table->enum('status', ['pending', 'completed', 'missed'])->default('pending');
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->softDeletes();

        $table->index(['scheduled_date', 'status']);
    });
}

public function down(): void
{
    Schema::dropIfExists('vaccinations');
}
};
