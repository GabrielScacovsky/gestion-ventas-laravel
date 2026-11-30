<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProveedores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->increments('ID_Proveedor');
            $table->string('nombre', 150);
            $table->string('cuit_cuil', 150)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('telefono', 70)->nullable();
            $table->string('domicilio', 150)->nullable();
            $table->string('condicionIVA', 100)->nullable();
            $table->double('descuento')->nullable();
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
        Schema::dropIfExists('proveedores');
    }
}
