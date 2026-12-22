<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->string('claim_ref')->unique();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('item_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->text('verification_answer');
            $table->string('campus_id', 50);
            $table->string('lost_timeframe', 255);
            $table->text('proof_description');
            $table->string('proof_image_path')->nullable();

            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected'])
                ->default('pending');
            $table->enum('reviewer_decision', ['approve', 'reject', 'more_info'])
                ->nullable();
            $table->text('reviewer_note')->nullable();
            $table->string('rejection_reason', 1000)->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['user_id', 'item_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
