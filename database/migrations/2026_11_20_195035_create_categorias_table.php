<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
//se crean los campos de categorias 
    public function up() : void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id('id_categoria'); //pk auto incremental
            $table->string('nombre', 100) ->unique;
             $table->text('descripcion')->nullable();
            $table->timestamps();
        });
    }


    public function down()
    {
        Schema::dropIfExists('categorias');
    }
};
