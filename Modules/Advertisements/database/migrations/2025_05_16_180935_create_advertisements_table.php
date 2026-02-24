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
        Schema::create('advertisements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unsigned()->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('company_id')->unsigned()->nullable();
            $table->foreign('company_id')->references('id')->on('company')->onDelete('cascade');
            $table->text('title');
            $table->string('slug');
            $table->unsignedBigInteger('job_group_id')->unsigned()->nullable();
            $table->foreign('job_group_id')->references('id')->on('job_group')->onDelete('set null');
            $table->unsignedBigInteger('contract_type_id')->unsigned()->nullable();
            $table->foreign('contract_type_id')->references('id')->on('contract_type')->onDelete('set null');
            $table->unsignedBigInteger('city_id')->unsigned()->nullable();
            $table->foreign('city_id')->references('id')->on('cities')->onDelete('set null');
            $table->unsignedBigInteger('work_experience_id')->unsigned()->nullable()->default(1);
            $table->foreign('work_experience_id')->references('id')->on('work_experience')->onDelete('set null');
            $table->unsignedBigInteger('salary_id')->unsigned()->nullable();
            $table->foreign('salary_id')->references('id')->on('salary')->onDelete('set null');
            $table->unsignedBigInteger('education_id')->unsigned()->nullable()->default(1);
            $table->foreign('education_id')->references('id')->on('education')->onDelete('set null');
            $table->string('gender')->default('1');
            $table->unsignedBigInteger('military_id')->unsigned()->nullable()->default(1);
            $table->foreign('military_id')->references('id')->on('military')->onDelete('set null');
            $table->longText('description');
            $table->string('status');
            $table->string('payments_status')->default(0);
            $table->integer('renew_count')->default(0);
            $table->string('published_at')->nullable();
            $table->string('expire_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advertisements');
    }
};
