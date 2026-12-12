<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('slug', 100)->unique();
            $t->text('description');
            $t->integer('sort_order');
        });

        Schema::create('ecosystems', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100)->unique();
            $t->string('slug', 100)->unique();
            $t->string('image_path')->nullable();
            $t->string('location', 200)->nullable();
            $t->string('climate', 150)->nullable();
            $t->string('temperature_range', 100)->nullable();
            $t->text('description');
            $t->text('characteristics');
            $t->text('flora');
            $t->text('fauna');
            $t->text('environment_conditions');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('simulations', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('slug', 100)->unique();
            $t->foreignId('ecosystem_id')->nullable()->constrained()->restrictOnDelete();
            $t->string('kind', 30)->nullable();      // null = simulasi khusus (file JS sendiri)
            $t->json('config')->nullable();          // konfigurasi mesin simulasi
            $t->integer('sort_order')->default(0);
            $t->text('description');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('simulation_parameters', function (Blueprint $t) {
            $t->id();
            $t->foreignId('simulation_id')->constrained()->restrictOnDelete();
            $t->string('param_key', 50);
            $t->string('label', 100);
            $t->string('unit', 20)->nullable();
            $t->decimal('min_value', 8, 2);
            $t->decimal('max_value', 8, 2);
            $t->decimal('step_value', 8, 2);
            $t->decimal('default_value', 8, 2);
            $t->unique(['simulation_id', 'param_key']);
        });

        Schema::create('materials', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->foreignId('ecosystem_id')->nullable()->constrained()->restrictOnDelete();
            $t->foreignId('simulation_id')->nullable()->constrained()->restrictOnDelete();
            $t->string('title', 150);
            $t->string('slug', 150)->unique();
            $t->longText('content');
            $t->string('image_path')->nullable();
            $t->integer('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('quizzes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('material_id')->unique()->constrained()->restrictOnDelete();
            $t->string('title', 150);
            $t->text('description')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('quiz_questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('quiz_id')->constrained()->cascadeOnDelete();
            $t->text('question');
            $t->string('option_a', 255);
            $t->string('option_b', 255);
            $t->string('option_c', 255);
            $t->string('option_d', 255);
            $t->char('correct_option', 1);
            $t->text('explanation');
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('experiments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('simulation_id')->constrained()->restrictOnDelete();
            $t->string('title', 100);
            $t->string('notes', 500)->nullable();
            $t->json('parameters');
            $t->json('result_summary');
            $t->timestamp('created_at');
        });

        Schema::create('quiz_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $t->unsignedTinyInteger('score');
            $t->unsignedSmallInteger('correct_count');
            $t->unsignedSmallInteger('total_questions');
            $t->json('answers');
            $t->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['quiz_attempts', 'experiments', 'quiz_questions', 'quizzes', 'materials',
            'simulation_parameters', 'simulations', 'ecosystems', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
