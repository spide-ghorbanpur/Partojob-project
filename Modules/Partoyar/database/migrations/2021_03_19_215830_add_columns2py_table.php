<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumns2pyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('partoyar_em', function (Blueprint $table) {
          $table->integer('sh')->default(0);
          $table->integer('yeksh')->default(0);
          $table->integer('dosh')->default(0);
          $table->integer('seshanbe')->default(0);
          $table->integer('cheharshanbe')->default(0);
          $table->integer('panjshanbe')->default(0);
          $table->integer('jome')->default(0);
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
