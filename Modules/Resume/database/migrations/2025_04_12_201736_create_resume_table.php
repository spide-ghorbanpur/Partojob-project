<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('resume', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('job_title')->nullable();
            $table->string('job_status')->nullable();
            $table->unsignedBigInteger('avatar')->unsigned()->nullable();
            $table->foreign('avatar')->references('id')->on('file_manager')->onDelete('set null');
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('military_status')->nullable();
            $table->unsignedBigInteger('city_id')->nullable();
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
            $table->string('neighborhood')->nullable();
            $table->integer('birth_year')->nullable();
            $table->unsignedBigInteger('salary_id')->unsigned()->nullable();
            $table->foreign('salary_id')->references('id')->on('salary')->onDelete('set null');
            $table->longText('biography')->nullable();
            $table->boolean('disability')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resume');
    }
};
