<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaVentas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->increments('ID_Venta');
            $table->integer('FK_ID_Producto')->unsigned();
            $table->foreign('FK_ID_Producto')->references('ID_Producto')->on('productos');
            $table->integer('FK_ID_BoletaVenta')->unsigned();
            $table->foreign('FK_ID_BoletaVenta')->references('ID_BoletaVenta')->on('boletasVenta');
            $table->double('precio')->nullable();
            $table->double('precioOriginal')->nullable();
            $table->integer('tipoLista')->nullable();
            $table->double('tipoIVA')->nullable();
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
        Schema::dropIfExists('ventas');
    }
}
