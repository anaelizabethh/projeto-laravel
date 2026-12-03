<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->decimal('attendance_frequency', 5, 2)->nullable()->after('shift');
            $table->decimal('absence_percentage', 5, 2)->nullable()->after('attendance_frequency');
        });

        Schema::table('attendance_records', function (Blueprint $table) {
            $table->foreignId('subject_id')->nullable()->after('school_class_id')->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('trimester')->nullable()->after('attendance_date');
            $table->string('absence_type', 20)->nullable()->after('trimester');
        });
    }

    public function down(): void
    {
        Schema::table('attendance_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subject_id');
            $table->dropColumn(['trimester', 'absence_type']);
        });

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->dropColumn(['attendance_frequency', 'absence_percentage']);
        });
    }
};
