<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alumni_tracers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->integer('graduation_year');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('current_status'); // kuliah, kerja, wirausaha, pesantren, lainnya
            $table->string('institution_name')->nullable();
            $table->string('major_or_role')->nullable();
            $table->json('testimonial')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alumni_tracers');
    }
};
