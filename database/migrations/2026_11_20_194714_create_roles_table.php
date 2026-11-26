<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    //definimos los atributos de la tabla roles
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id('id_rol');//pk auto incremental
             $table->string('nombre', 50);
             $table->string('descripcion', 250)->nullable();
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('roles');
    }
};

