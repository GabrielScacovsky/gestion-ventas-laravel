<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*
Route::get('/', function () {
    return view('welcome');
});*/

Route::get('/', 'LoginController@index');
Route::get('login', 'LoginController@index')->name('login');
Route::post('login', 'LoginController@store')->name('login.store')->middleware('throttle:5,1');
Route::post('salir', 'LoginController@logout')->name('salir');

// Todo lo demás exige haber iniciado sesión (incluye altas, cambios y bajas).
Route::group(['middleware' => 'requiere.login'], function () {

    Route::resource('insumos', 'InsumosController');

    Route::resource('clientes', 'ClientesController');

    Route::resource('proveedores', 'ProveedoresController');

    Route::resource('boletasCompra', 'BoletasCompraController');

    Route::resource('boletasVenta', 'BoletasVentaController');

    Route::resource('presupuestosVenta', 'PresupuestosVentaController');

    Route::resource('cuentaCorrienteVenta', 'CuentaCorrienteVentaController');

    Route::resource('cuentaCorrienteCompra', 'CuentaCorrienteCompraController');

    Route::resource('proformas', 'ProformaController');

    Route::resource('cheques', 'ChequesController');

    Route::resource('configuracion', 'ConfiguracionController');

    Route::get('cta-venta-pdf', 'CuentaCorrienteVentaController@exportPDF')->name('ctaVenta.pdf');

    Route::get('cta-compra-pdf', 'CuentaCorrienteCompraController@exportPDF')->name('ctaCompra.pdf');

    Route::post('cuentaCorrienteVenta/{id}/extra', 'CuentaCorrienteVentaController@guardarExtra')->name('cuentaCorrienteVenta.guardarExtra');

    Route::post('cuentaCorrienteCompra/{id}/extra', 'CuentaCorrienteCompraController@guardarExtra')->name('cuentaCorrienteCompra.guardarExtra');

});
