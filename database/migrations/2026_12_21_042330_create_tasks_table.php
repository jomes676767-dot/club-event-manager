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
        Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable()
        ->constrained('users')->restrictOnDelete();
    $table->foreignId('event_id')->nullable()
        ->constrained('events')->cascadeOnDelete();
    $table->string('name');
    $table->text('description')->nullable();
    $table->date('due_date')->nullable();
    $table->boolean('status')->nullable()
        ->comment('NULL: Not started, 0: In progress, 1: Completed');
    $table->unsignedTinyInteger('priority')->default(1)
        ->comment('1: Low, 2: Medium, 3: High');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
