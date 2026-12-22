<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'campus_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('campus_id', 50)->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'department')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('department')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 30)->nullable();
            });
        }

        $hasUniqueCampusId = collect(Schema::getIndexes('users'))->contains(
            fn (array $index): bool => $index['unique'] && $index['columns'] === ['campus_id']
        );

        if (! $hasUniqueCampusId) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('campus_id');
            });
        }
    }

    public function down(): void
    {
        // These columns may have existed before the migration was applied.
    }
};
