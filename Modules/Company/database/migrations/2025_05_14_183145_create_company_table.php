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
        Schema::create('company', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('slug')->nullable();
            $table->unsignedBigInteger('avatar')->unsigned()->nullable();
            $table->foreign('avatar')->references('id')->on('file_manager')->onDelete('set null');
            $table->unsignedBigInteger('cover')->unsigned()->nullable();
            $table->foreign('cover')->references('id')->on('file_manager')->onDelete('set null');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->longText('biography')->nullable();
            $table->longText('culture')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->string('personnel')->nullable();
            $table->longText('facilities')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company');
    }
};
