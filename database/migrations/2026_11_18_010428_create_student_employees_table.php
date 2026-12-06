<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('student_employees')) {
            Schema::create('student_employees', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
                $table->string('employee_id')->nullable()->unique();
                $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        throw new RuntimeException('The student employee schema baseline cannot be rolled back safely.');
    }
};
