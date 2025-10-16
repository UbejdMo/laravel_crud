<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up()
    {
        Schema::create('artetmarciale', function (Blueprint $table) {
            $table->id();
            $table->string("garat_umamp");
            $table->string("renditja_umamp");
            $table->string("lajmet_umamp");
     
        });
    }


    public function down()
    {
        Schema::dropIfExists('artetmarciale');
    }
};