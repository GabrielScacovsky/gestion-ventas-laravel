<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaBoletasVenta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boletasVenta', function (Blueprint $table) {
            $table->increments('ID_BoletaVenta');
            $table->integer('FK_ID_Cliente')->unsigned();
            $table->foreign('FK_ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->integer('numBoletaVenta')->unsigned()->default(0);
            $table->integer('numPresupuestoVenta')->unsigned()->nullable();
            $table->string('numFactura', 40)->nullable();
            $table->date('fecha')->nullable();
            $table->string('operario', 40)->nullable();
            $table->double('porcentajeIVA')->nullable();
            $table->double('adelanto')->nullable();
            $table->double('descuento')->nullable();
            $table->double('resto')->nullable();
            $table->double('total')->nullable();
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
        Schema::dropIfExists('boletasVenta');
    }
}
