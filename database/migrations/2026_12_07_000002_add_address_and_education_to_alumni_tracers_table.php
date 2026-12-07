<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni_tracers', function (Blueprint $table) {
            $table->string('address', 255)->nullable()->after('email');
            $table->string('education_level', 60)->nullable()->after('current_status');
        });
    }

    public function down(): void
    {
        Schema::table('alumni_tracers', function (Blueprint $table) {
            $table->dropColumn(['address', 'education_level']);
        });
    }
};
