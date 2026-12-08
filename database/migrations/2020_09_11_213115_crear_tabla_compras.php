<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCompras extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->increments('ID_Compra');
            $table->integer('FK_ID_Producto')->unsigned();
            $table->foreign('FK_ID_Producto')->references('ID_Producto')->on('productos');
            $table->integer('FK_ID_BoletaCompra')->unsigned();
            $table->foreign('FK_ID_BoletaCompra')->references('ID_BoletaCompra')->on('boletasCompra');
            $table->double('precio')->nullable();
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
        Schema::dropIfExists('compras');
    }
}
