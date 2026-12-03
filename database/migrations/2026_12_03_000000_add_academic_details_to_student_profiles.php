<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('course', 160)->nullable()->after('registration_number');
            $table->string('grade_level', 80)->nullable()->after('course');
            $table->string('shift', 30)->nullable()->after('grade_level');
        });
    }

    public function down(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['course', 'grade_level', 'shift']);
        });
    }
};
