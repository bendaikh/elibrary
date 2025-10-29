<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waec_questions', function (Blueprint $table) {
            $table->id();
            $table->year('year');
            $table->string('subject');
            $table->enum('type', ['objective', 'theory', 'practical'])->default('objective');
            $table->text('question_text');
            $table->text('answer')->nullable();
            $table->text('explanation')->nullable();
            $table->integer('marks')->default(1);
            $table->string('paper_number')->nullable();
            $table->json('options')->nullable();
            $table->string('correct_option')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waec_questions');
    }
};

