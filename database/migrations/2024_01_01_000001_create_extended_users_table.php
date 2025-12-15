<?php
// database/migrations/2024_01_01_000001_create_extended_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'teacher', 'admin'])->default('student');
            $table->string('student_id')->nullable()->unique();
            $table->string('employee_id')->nullable()->unique();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('contact_number')->nullable();
            $table->string('department')->nullable();
            $table->boolean('is_observer')->default(false);
            $table->timestamp('last_login')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'student_id', 'employee_id', 'status', 
                'contact_number', 'department', 'is_observer', 'last_login'
            ]);
        });
    }
};
