<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('reference')->unique();
            $table->enum('type', ['lost', 'found']);
            $table->enum('status', ['open', 'claimed', 'returned'])
                ->default('open');

            $table->string('title');
            $table->date('reported_date');
            $table->string('location');
            $table->string('specific_spot')->nullable();
            $table->text('description');
            $table->string('image_path')->nullable();

            $table->text('verification_question')->nullable();
            $table->text('verification_answer')->nullable();

            $table->timestamps();

            $table->index(['type', 'status']);
            $table->index('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};