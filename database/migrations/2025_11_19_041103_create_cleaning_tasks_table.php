<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trx.cleaning_tasks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cleaning_object_id');
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->date('task_date');
            $table->integer('shift_number');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'incomplete'])->default('pending');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('cleaning_object_id')->references('id')->on('opr.cleaning_objects')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('mst.employees')->onDelete('set null');
            $table->index('cleaning_object_id');
            $table->index('employee_id');
            $table->index(['task_date', 'shift_number']);
            $table->index(['task_date', 'status']);
            $table->index(['employee_id', 'task_date', 'status']);
            $table->index(['cleaning_object_id', 'task_date', 'shift_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trx.cleaning_tasks');
    }
};

