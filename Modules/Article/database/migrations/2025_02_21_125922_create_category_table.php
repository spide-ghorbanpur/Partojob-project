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
        Schema::create('category', function (Blueprint $table) {
            $table->id();
            $table->text('title');
            $table->string('slug', 255)->unique();
            $table->unsignedBigInteger('parent')->nullable();
            $table->foreign('parent')->references('id')->on('category')->onUpdate('cascade')->onDelete('set null');
            $table->longText('description')->nullable();
            $table->bigInteger('thumbnail')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category');
    }
};
