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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->text('frage');
            $table->string('antwort_a', 500);
            $table->string('antwort_b', 500);
            $table->string('antwort_c', 500);
            $table->string('antwort_d', 500);
            $table->enum('richtige_antwort', ['A', 'B', 'C', 'D']);
            $table->enum('schwierigkeit', ['einfach', 'mittel', 'schwer'])->default('mittel');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
