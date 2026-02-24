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
        Schema::create('partoyar_js', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('title');
            $table->text('slug');
            $table->longText('description')->nullable();
            $table->string('date_from')->nullable();;
            $table->string('date_to')->nullable();;
            $table->string('time_from')->nullable();;
            $table->string('time_to')->nullable();;
            $table->string('price')->nullable();;
            $table->integer('percace')->default(0);;
            $table->integer('status')->default(0);;
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partoyar_js');
    }
};
