<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaPresupuestosVenta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('presupuestosVenta', function (Blueprint $table) {
            $table->increments('ID_PresupuestoVenta');
            $table->integer('FK_ID_Cliente')->unsigned();
            $table->foreign('FK_ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->integer('numPresupuestoVenta')->unsigned();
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
        Schema::dropIfExists('presupuestosVenta');
    }
}
