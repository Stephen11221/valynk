<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $columns = [
            'user_id',
            'institution_program_id',
            'institution_student_id',
            'title',
            'provider',
            'parent_name',
            'starts_at',
            'status',
            'attendance',
        ];
        $missingColumns = array_values(array_filter(
            $columns,
            fn (string $column): bool => ! Schema::hasColumn('institution_appointments', $column),
        ));
        $requiredColumns = ['user_id', 'title', 'starts_at', 'status'];

        if (array_intersect($requiredColumns, $missingColumns) !== [] && DB::table('institution_appointments')->exists()) {
            throw new RuntimeException('Cannot repair institution_appointments because required columns are missing and the table contains records.');
        }

        $addIndex = ! Schema::hasIndex('institution_appointments', ['user_id', 'starts_at']);

        Schema::table('institution_appointments', function (Blueprint $table) use ($missingColumns, $addIndex): void {
            if (in_array('user_id', $missingColumns, true)) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            }

            if (in_array('institution_program_id', $missingColumns, true)) {
                $table->foreignId('institution_program_id')->nullable()->constrained()->nullOnDelete();
            }

            if (in_array('institution_student_id', $missingColumns, true)) {
                $table->foreignId('institution_student_id')->nullable()->constrained()->nullOnDelete();
            }

            if (in_array('title', $missingColumns, true)) {
                $table->string('title', 180);
            }

            if (in_array('provider', $missingColumns, true)) {
                $table->string('provider', 180)->nullable();
            }

            if (in_array('parent_name', $missingColumns, true)) {
                $table->string('parent_name', 180)->nullable();
            }

            if (in_array('starts_at', $missingColumns, true)) {
                $table->dateTime('starts_at');
            }

            if (in_array('status', $missingColumns, true)) {
                $table->string('status', 20);
            }

            if (in_array('attendance', $missingColumns, true)) {
                $table->string('attendance', 20)->nullable();
            }

            if ($addIndex) {
                $table->index(['user_id', 'starts_at']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        throw new RuntimeException('This schema repair cannot be rolled back safely because restored columns may contain appointment data.');
    }
};
