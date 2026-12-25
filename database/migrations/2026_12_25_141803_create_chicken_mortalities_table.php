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
    Schema::create('chicken_mortalities', function (Blueprint $table) {
        $table->id();
        $table->foreignId('chicken_batch_id')->constrained('chicken_batches')->restrictOnDelete();
        $table->date('mortality_date');
        $table->unsignedInteger('quantity');
        $table->string('cause', 150)->nullable();
        $table->text('notes')->nullable();
        $table->foreignId('recorded_by')->constrained('users')->restrictOnDelete();
        $table->timestamps();
        $table->softDeletes();

        $table->index('mortality_date');
    });
}

public function down(): void
{
    Schema::dropIfExists('chicken_mortalities');
}
};
