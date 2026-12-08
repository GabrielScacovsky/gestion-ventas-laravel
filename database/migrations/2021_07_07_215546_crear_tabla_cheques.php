<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCheques extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cheques', function (Blueprint $table) {
            $table->increments('ID_Cheque');
            $table->integer('FK_ID_Cliente')->unsigned();
            $table->foreign('FK_ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->string('banco', 150)->nullable();
            $table->string('numCheque', 50)->nullable();
            $table->double('importe')->nullable();
            $table->string('observaciones', 300)->nullable();
            $table->date('fechaEntrada')->nullable();
            $table->date('fechaCheque')->nullable();
            $table->date('fechaSalida')->nullable();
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
        Schema::dropIfExists('cheques');
    }
}
