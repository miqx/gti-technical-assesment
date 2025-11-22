<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enum\TaskStatuses;
use App\Enum\TaskPriority;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id()->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', TaskStatuses::values())->default(TaskStatuses::PENDING->value);
            $table->enum('priority', TaskPriority::values())->default(TaskPriority::MEDIUM->value);
            $table->date('due_date')->nullable();
            $table->unsignedBigInteger('assigned_to')->nullable();
            $table->foreign('assigned_to')->references('id')->on('users');
            $table->timestamps();
            $table->integer('version')->default(1);
            $table->json('metadata')->nullable();
            $table->softDeletes();

            $table->fullText(['title', 'description']);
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
