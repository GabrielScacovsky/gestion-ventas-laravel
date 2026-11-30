<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaClientes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->increments('ID_Cliente');
            $table->string('nombre', 150);
            $table->string('dni', 150)->unique()->nullable();
            $table->string('cuit_cuil', 150)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('telefono', 70)->nullable();;
            $table->string('domicilio', 150)->nullable();
            $table->string('condicionIVA', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clientes');
    }
}
