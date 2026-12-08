<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCuentaCorrienteCompra extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuentaCorrienteCompra', function (Blueprint $table) {
            $table->increments('ID_CuentaCorrienteCompra');
            $table->integer('FK_ID_Proveedor')->unsigned();
            $table->foreign('FK_ID_Proveedor')->references('ID_Proveedor')->on('proveedores');
            $table->integer('numBoletaCompra')->nullable();
            $table->integer('numBoletaCompraFisica')->nullable();
            $table->string('numFactura', 40)->nullable();
            $table->string('descripcion', 120)->nullable();
            $table->double('aporte')->nullable();
            $table->double('deuda')->nullable();
            $table->date('fecha')->nullable();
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
        Schema::dropIfExists('cuentaCorrienteCompra');
    }
}
