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
        Schema::create('contact_type_resume', function (Blueprint $table) {
            $table->unsignedBigInteger('resume_id');
            $table->foreign('resume_id')->references('id')->on('resume')->onDelete('cascade');

            $table->unsignedBigInteger('contract_type_id');
            $table->foreign('contract_type_id')->references('id')->on('contract_type')->onDelete('cascade');

            $table->primary(['resume_id', 'contract_type_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_type_resume');
    }
};
