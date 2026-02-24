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
        Schema::create('job_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resume_id')->unsigned()->nullable();
            $table->foreign('resume_id')->references('id')->on('resume')->onDelete('cascade');
            $table->string('job_title');
            $table->string('company_name')->nullable();
            $table->string('from_year');
            $table->string('from_month');
            $table->string('to_year')->nullable();
            $table->string('to_month')->nullable();
            $table->string('on_working')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_history');
    }
};
