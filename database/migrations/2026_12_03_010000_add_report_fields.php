<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('category', 80)->default('formacao_geral_basica')->after('description');
        });

        Schema::table('grades', function (Blueprint $table) {
            $table->unsignedTinyInteger('trimester')->nullable()->after('assessment');
        });
    }

    public function down(): void
    {
        Schema::table('grades', function (Blueprint $table) {
            $table->dropColumn('trimester');
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }
};
