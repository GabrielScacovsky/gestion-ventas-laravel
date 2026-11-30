<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCuentaCorrienteVenta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cuentaCorrienteVenta', function (Blueprint $table) {
            $table->increments('ID_CuentaCorrienteVenta');
            $table->integer('FK_ID_Cliente')->unsigned();
            $table->foreign('FK_ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->integer('numBoletaVenta')->nullable();
            $table->integer('numBoletaVentaFisica')->nullable();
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
        Schema::dropIfExists('cuentaCorrienteVenta');
    }
}
