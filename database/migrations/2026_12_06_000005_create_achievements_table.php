<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('student_name');
            $table->string('student_class')->nullable();
            $table->string('category'); // akademik, non_akademik
            $table->string('level'); // kabupaten, provinsi, nasional, internasional
            $table->string('rank');
            $table->integer('year');
            $table->json('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('achievements');
    }
};
