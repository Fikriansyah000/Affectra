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
        Schema::create('affective_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('session_id')->constrained('sessions_asesmen')->cascadeOnDelete();
            $table->enum('level', ['receiving', 'responding', 'valuing', 'organization', 'characterization']);
            $table->enum('confidence', ['tinggi', 'sedang', 'rendah']);
            $table->text('summary');
            $table->text('evidence')->nullable();
            $table->text('raw_analysis')->nullable();
            $table->unique(['student_id', 'session_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affective_mappings');
    }
};
