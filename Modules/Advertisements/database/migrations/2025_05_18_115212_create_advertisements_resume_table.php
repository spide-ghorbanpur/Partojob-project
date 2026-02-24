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
        Schema::create('advertisements_resume', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('advertisements_id')->unsigned()->nullable();
            $table->foreign('advertisements_id')->references('id')->on('advertisements')->onDelete('cascade');
            $table->unsignedBigInteger('resume_id')->unsigned()->nullable();
            $table->foreign('resume_id')->references('id')->on('resume')->onDelete('cascade');
            $table->string('status')->default('not-reviewed');

            $table->integer('viewed')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements_resume');
    }
};
