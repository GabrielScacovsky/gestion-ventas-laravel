<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaBoletasCompra extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('boletasCompra', function (Blueprint $table) {
            $table->increments('ID_BoletaCompra');
            $table->integer('FK_ID_Proveedor')->unsigned();
            $table->foreign('FK_ID_Proveedor')->references('ID_Proveedor')->on('proveedores');
            $table->integer('numBoletaCompra')->unsigned();
            $table->string('numFactura', 40)->nullable();
            $table->date('fecha')->nullable();
            $table->string('operario', 40)->nullable();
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
        Schema::dropIfExists('boletasCompra');
    }
}
