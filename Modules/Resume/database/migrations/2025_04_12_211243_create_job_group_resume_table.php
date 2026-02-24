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
        Schema::create('job_group_resume', function (Blueprint $table) {
            $table->unsignedBigInteger('resume_id');
            $table->foreign('resume_id')->references('id')->on('resume')->onDelete('cascade');

            $table->unsignedBigInteger('job_group_id');
            $table->foreign('job_group_id')->references('id')->on('job_group')->onDelete('cascade');

            $table->primary(['resume_id', 'job_group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_group_resume');
    }
};
