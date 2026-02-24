<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('file_manager', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('uid')->unsigned()->nullable();
            $table->foreign('uid')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');
            $table->string('disk');
            $table->string('org_name')->nullable();
            $table->string('file_name');
            $table->string('extension');
            $table->string('file_type');
            $table->string('used')->nullable();
            $table->json('sizes')->nullable();
            $table->string('file_size')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_manager');
    }
};
