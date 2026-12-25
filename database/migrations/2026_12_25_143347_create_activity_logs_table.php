<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 public function up(): void
{
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        $table->string('action', 50); // created, updated, deleted, restored, login
        $table->string('module', 50); // chicken_batches, sales, expenses, etc.
        $table->unsignedBigInteger('record_id')->nullable();
        $table->text('description')->nullable();
        $table->timestamp('created_at')->useCurrent();

        $table->index(['module', 'record_id']);
        $table->index('created_at');
    });
}

public function down(): void
{
    Schema::dropIfExists('activity_logs');
}
};
