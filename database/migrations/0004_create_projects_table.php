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
        Schema::create('projects', function (Blueprint $table) {
            $table->id('proj_id');
            $table->string('proj_name', 120);
            $table->string('proj_description', 300);
            $table->enum('proj_status', ['planned', 'active', 'completed']);
            $table->enum('proj_type', ['public', 'private']);
            $table->string('proj_access_code', 100);
            $table->date('proj_start_date');
            $table->date('proj_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
