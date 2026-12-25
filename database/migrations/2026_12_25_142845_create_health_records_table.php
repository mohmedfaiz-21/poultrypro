<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{public function up(): void
{
    Schema::create('health_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('chicken_batch_id')->constrained('chicken_batches')->restrictOnDelete();
        $table->foreignId('medicine_id')->nullable()->constrained('medicines')->nullOnDelete();
        $table->date('record_date');
        $table->string('disease_or_symptom', 150);
        $table->text('treatment')->nullable();
        $table->string('dosage', 100)->nullable();
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();
        $table->softDeletes();

        $table->index('record_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('health_records');
}
};
