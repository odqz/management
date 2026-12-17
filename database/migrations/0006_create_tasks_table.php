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
            $table->id('task_id');
            $table->foreignId('project_id')->constrained('projects', 'proj_id')->onDelete('cascade');
            $table->foreignId('position_id')->constrained('positions', 'pos_id')->onDelete('cascade');
            $table->string('task_name', 80);
            $table->text('task_description');
            $table->enum('task_status', ['plan', 'design', 'development', 'testing', 'review', 'complete']); 
            $table->date('task_issue_date');
            $table->date('task_finish_date')->nullable();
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
