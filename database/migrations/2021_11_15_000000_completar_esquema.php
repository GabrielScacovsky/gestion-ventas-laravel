<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Completa el esquema con las columnas y tablas que el código usa
 * y que las migraciones originales no incluían (proformas, medidas, m2, localidad, etc.).
 */
class CompletarEsquema extends Migration
{
    public function up()
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('localidad', 100)->nullable();
            $table->double('descuento')->nullable();
            $table->string('observaciones', 300)->nullable();
        });

        Schema::table('proveedores', function (Blueprint $table) {
            $table->string('localidad', 100)->nullable();
            $table->double('descuentoReal')->nullable();
            $table->string('observaciones', 300)->nullable();
        });

        foreach (['ventas', 'consultas'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->string('medidas', 50)->nullable();
                $table->double('ancho')->nullable();
                $table->double('m2')->nullable();
            });
        }

        Schema::table('configuraciones', function (Blueprint $table) {
            $table->integer('ultimaProforma')->default(0);
        });

        Schema::table('cheques', function (Blueprint $table) {
            $table->integer('identificacionPropia')->nullable();
        });

        Schema::table('cuentaCorrienteVenta', function (Blueprint $table) {
            $table->integer('numProforma')->nullable();
        });

        Schema::create('proformas', function (Blueprint $table) {
            $table->increments('ID_Proforma');
            $table->integer('FK_ID_Cliente')->unsigned();
            $table->foreign('FK_ID_Cliente')->references('ID_Cliente')->on('clientes');
            $table->integer('numProforma')->unsigned();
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

        Schema::create('proformaItems', function (Blueprint $table) {
            $table->increments('ID_ProformaItem');
            $table->integer('FK_ID_Producto')->unsigned();
            $table->foreign('FK_ID_Producto')->references('ID_Producto')->on('productos');
            $table->integer('FK_ID_Proforma')->unsigned();
            $table->foreign('FK_ID_Proforma')->references('ID_Proforma')->on('proformas');
            $table->string('medidas', 50)->nullable();
            $table->double('ancho')->nullable();
            $table->double('m2')->nullable();
            $table->double('precio')->nullable();
            $table->double('precioOriginal')->nullable();
            $table->integer('tipoLista')->nullable();
            $table->double('tipoIVA')->nullable();
            $table->double('descuento')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('proformaItems');
        Schema::dropIfExists('proformas');

        Schema::table('cuentaCorrienteVenta', function (Blueprint $table) {
            $table->dropColumn('numProforma');
        });

        Schema::table('cheques', function (Blueprint $table) {
            $table->dropColumn('identificacionPropia');
        });

        Schema::table('configuraciones', function (Blueprint $table) {
            $table->dropColumn('ultimaProforma');
        });

        foreach (['ventas', 'consultas'] as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->dropColumn(['medidas', 'ancho', 'm2']);
            });
        }

        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn(['localidad', 'descuentoReal', 'observaciones']);
        });

        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['localidad', 'descuento', 'observaciones']);
        });
    }
}
