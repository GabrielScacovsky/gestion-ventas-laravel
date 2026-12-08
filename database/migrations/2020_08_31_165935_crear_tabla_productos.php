<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProductos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->increments('ID_Producto');
            $table->integer('FK_ID_Proveedor')->unsigned();
            $table->foreign('FK_ID_Proveedor')->references('ID_Proveedor')->on('proveedores');
            $table->string('nombre', 150)->nullable();
            $table->string('modelo', 150)->nullable();
            $table->string('tipoInsumo', 100)->nullable();
            $table->string('subcategoria1', 100)->nullable();
            $table->string('subcategoria2', 100)->nullable();
            $table->double('costo')->nullable();
            $table->double('precio1')->nullable();
            $table->double('precio2')->nullable();
            $table->double('precio3')->nullable();
            $table->double('descuento')->nullable();
            $table->integer('tipoMoneda');
            $table->string('descripcion', 300)->nullable();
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
        Schema::dropIfExists('productos');
    }
}
