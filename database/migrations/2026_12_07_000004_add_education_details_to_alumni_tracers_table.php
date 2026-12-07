<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_tracers', function (Blueprint $table) {
            $table->string('education_institution', 150)->nullable()->after('education_level');
            $table->string('education_major', 150)->nullable()->after('education_institution');
        });
    }

    public function down(): void
    {
        Schema::table('alumni_tracers', function (Blueprint $table) {
            $table->dropColumn(['education_institution', 'education_major']);
        });
    }
};
