<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('production_records', function (Blueprint $table) {
        $table->id();
        $table->foreignId('chicken_batch_id')->constrained('chicken_batches')->restrictOnDelete();
        $table->date('production_date');
        $table->unsignedInteger('good_eggs')->default(0);
        $table->unsignedInteger('damaged_eggs')->default(0);
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();
        $table->softDeletes();

        $table->index('production_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('production_records');
}
};
