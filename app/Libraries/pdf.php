<?php
namespace App\Libraries;

use setasign\Fpdi\Fpdi;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use DateTime;

class PDF{

    function crearPresupuestoVenta($presupuestoVenta, $valorDolar){
        ob_start();

        $cliente = $presupuestoVenta[0]->nombreCliente;
        $cliente = utf8_decode($cliente);
        $fecha = date_format(new DateTime($presupuestoVenta[0]->fecha), 'd-m-Y');
        $numPresupuesto = $presupuestoVenta[0]->numPresupuestoVenta;
        $porcentajeIVA = $presupuestoVenta[0]->porcentajeIVA;
        $total = $presupuestoVenta[0]->total;

        //$descuento = $presupuestoVenta[0]->descuento;
        //$domicilio = $presupuestoVenta[0]->domicilio;
        //$domicilio = utf8_decode($domicilio);
        //$telefono = $presupuestoVenta[0]->telefono;
        //$cuit = $presupuestoVenta[0]->cuit_cuil;
        //$factura = $presupuestoVenta[0]->numFactura;
        //$resto = $presupuestoVenta[0]->resto;
        //$adelanto = $presupuestoVenta[0]->adelanto;
        //$maxPag = 1;


        require_once('fpdf/fpdf.php');
        require_once('fpdi2/src/autoload.php');
        // initiate FPDI
        //$pdf = new Fpdi();

        $pdf = new FPDI();


        // add a page
        $pdf->AddPage("L");
        // set the source file
        $pdf->setSourceFile(public_path().'/pdf/PlantillaBoleta.pdf');

        // importamos la pagina correspondiente
        $tplIdx = $pdf->importPage(1);


        // use the imported page and place it at position 0,0 with a width of 100 mm
        $pdf->useTemplate($tplIdx, 0, 0, 297, 210, true);

        #Establecemos el margen inferior:
        $pdf->SetAutoPageBreak(true,12.7);

        // now write some text above the imported page
        $pdf->SetFont('times');

        //num presupuesto venta
        $pdf->SetFont('Times', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 16);
        $pdf->Write(1, "Presupuesto de Venta: ".$numPresupuesto);
        //pag 2
        $pdf->SetXY(120, 118);
        $pdf->Write(1, "Presupuesto de Venta ".$numPresupuesto);

        //fecha
        $pdf->SetFont('Times', 'B', 10);
        $pdf->SetXY(28, 14.2);
        $pdf->Write(1, $fecha);
        //pag 2
        $pdf->SetXY(28, 115.8);
        $pdf->Write(1, $fecha);

        //cliente
        $pdf->SetXY(28, 18.9);
        //$pdf->Write(1, $cliente);
        $pdf->Write(1, $cliente);
        //pag 2
        $pdf->SetXY(28, 120.4);
        $pdf->Write(1, $cliente);

        /*
        //domicilio
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(33.3, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));
        //pag 2
        $pdf->SetXY(171, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));

        //telefono
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));
        //pag 2
        $pdf->SetXY(258, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));

        //num factura
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(91.7, 19.3);
        $pdf->Write(1, $factura);

        //Cuit
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(28, 63.3);
        $pdf->Write(1, $cuit);

        //Pie de Pagina
        $pdf->SetFontSize(11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(186, -16);
        $pdf->Write(1, utf8_decode("Pág. 1"));
        */

        $comienzoNombre = 32.8;
        $comienzoNombreBis = 134.4;
        $sumaCantidades = 0;
        $sumaM2 = 0;
        $sumaTotales = 0;



        for($i = 0; $i < sizeof($presupuestoVenta);$i++) {

            $nombreCorto = mb_strimwidth($presupuestoVenta[$i]->nombreProducto." - ".$presupuestoVenta[$i]->modelo, 0, 28, "...");
            $nombreFinal = utf8_decode($nombreCorto);
            $medidas = $presupuestoVenta[$i]->medidas;
            $largo = explode("x", $medidas)[0];
            $alto = explode("x", $medidas)[1];
            $ancho = $presupuestoVenta[$i]->ancho;
            $cantidad = $presupuestoVenta[$i]->insumoCant;
            $m2 = $presupuestoVenta[$i]->m2;
            $superficie = $m2/$cantidad;
            $tipoIVA = $presupuestoVenta[$i]->tipoIVA;
            $precioOriginal = ($presupuestoVenta[$i]->precioOriginal) + $presupuestoVenta[$i]->precioOriginal * $tipoIVA /100;
            $precioCantidad = $m2 * $precioOriginal;
            $descuentoPorcentualUnitario = $presupuestoVenta[$i]->descuentoUnitario;
            if ($descuentoPorcentualUnitario != 0)
            {
                $descuentoUnitario = $precioCantidad / 100 * $descuentoPorcentualUnitario;
            }
            else{
                $descuentoUnitario = 0;
            }
            $importe = $precioCantidad - $descuentoUnitario;
            $sumaCantidades = $sumaCantidades + $cantidad;
            $sumaM2 = $sumaM2 + $m2;
            $sumaTotales = $sumaTotales + $importe;

            //Configuramos los proximos textos
            $pdf->SetFont('Times', '', 10);

            //Descripcion
            $pdf->SetXY(13.2, $comienzoNombre);
            $pdf->Write(1, $nombreFinal);
            //pag 2
            $pdf->SetXY(13.2, $comienzoNombreBis);
            $pdf->Write(1, $nombreFinal);

            //Largo
            $pdf->SetXY(72, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(72, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');

            //Alto
            $pdf->SetXY(87, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(87, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');

            //Ancho
            $pdf->SetXY(101.8, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(101.8, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');

            //Superficie
            $pdf->SetXY(117.5, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(117.5, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');

            //Cantidad
            $pdf->SetXY(133, $comienzoNombre);
            $pdf->MultiCell(14,1,$cantidad,0,'C');
            //pag 2
            $pdf->SetXY(133, $comienzoNombreBis);
            $pdf->MultiCell(14,1,$cantidad,0,'C');

            //M2
            $pdf->SetXY(145.5, $comienzoNombre);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(145.5, $comienzoNombreBis);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');

            //Precio M2
            $pdf->SetXY(165, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(165, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');

            //Precio Cantidad
            $pdf->SetXY(190.5, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(190.5, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');

            //Descuento Porcentual Unitario
            $pdf->SetXY(215, $comienzoNombre);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');
            //pag 2
            $pdf->SetXY(215, $comienzoNombreBis);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');

            //Descuento Unitario
            $pdf->SetXY(233, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(233, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');

            //Importe
            $pdf->SetXY(259, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');


            $comienzoNombre = $comienzoNombre + 4.06;
            $comienzoNombreBis = $comienzoNombreBis + 4.06;
        }

        //Cantidades Totales
        $pdf->SetXY(133, 81.5);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');
        //pag 2
        $pdf->SetXY(133, 183.2);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');

        //Suma M2
        $pdf->SetXY(145.5, 81.5);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(145.5, 183.2);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');


        $IVANominal = $sumaTotales * $porcentajeIVA / 100;

        //Configuramos los proximos textos
        $pdf->SetFont("Times", "B", 10);

        //Precio Dolar
        $pdf->SetXY(13, 81.5);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(13, 183.2);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');

        //Subtotal
        $pdf->SetXY(259, 81.5);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(259, 183.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');

        if ($porcentajeIVA != 0){

            //Porcentual IVA Total
            $pdf->SetXY(259, 85.5);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');
            //pag 2
            $pdf->SetXY(259, 187.2);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');

            //Nominal IVA Total
            $pdf->SetXY(259, 89.5);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, 191.2);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
        }

        //Total
        $pdf->SetXY(259, 93.7);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');
        //$pdf->Write(1, "$".number_format($total, 0, ',', '.'));
        //pag 2
        $pdf->SetXY(259, 195.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');


        //$pdf->AutoPrint(true);
        $pdf->Output();
        ob_end_flush();
    }

    function crearBoletaVenta($boletaVenta, $valorDolar){
        ob_start();

        $cliente = $boletaVenta[0]->nombreCliente;
        $cliente = utf8_decode($cliente);
        $fecha = date_format(new DateTime($boletaVenta[0]->fecha), 'd-m-Y');
        $numBoleta = $boletaVenta[0]->numBoletaVenta;
        $porcentajeIVA = $boletaVenta[0]->porcentajeIVA;
        $total = $boletaVenta[0]->total;

        //$descuento = $boletaVenta[0]->descuento;
        //$domicilio = $boletaVenta[0]->domicilio;
        //$domicilio = utf8_decode($domicilio);
        //$telefono = $boletaVenta[0]->telefono;
        //$cuit = $boletaVenta[0]->cuit_cuil;
        //$factura = $boletaVenta[0]->numFactura;
        //$resto = $boletaVenta[0]->resto;
        //$adelanto = $boletaVenta[0]->adelanto;
        //$maxPag = 1;


        require_once('fpdf/fpdf.php');
        require_once('fpdi2/src/autoload.php');
        // initiate FPDI
        //$pdf = new Fpdi();

        $pdf = new FPDI();


        // add a page
        $pdf->AddPage("L");
        // set the source file
        $pdf->setSourceFile(public_path().'/pdf/PlantillaBoleta.pdf');

        // importamos la pagina correspondiente
        $tplIdx = $pdf->importPage(1);


        // use the imported page and place it at position 0,0 with a width of 100 mm
        $pdf->useTemplate($tplIdx, 0, 0, 297, 210, true);

        #Establecemos el margen inferior:
        $pdf->SetAutoPageBreak(true,12.7);

        // now write some text above the imported page
        $pdf->SetFont('times');

        //num boleta venta
        $pdf->SetFont('Times', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 16);
        $pdf->Write(1, "Boleta de Venta: ".$numBoleta);
        //pag 2
        $pdf->SetXY(120, 118);
        $pdf->Write(1, "Boleta de Venta ".$numBoleta);

        //fecha
        $pdf->SetFont('Times', 'B', 10);
        $pdf->SetXY(28, 14.2);
        $pdf->Write(1, $fecha);
        //pag 2
        $pdf->SetXY(28, 115.8);
        $pdf->Write(1, $fecha);

        //cliente
        $pdf->SetXY(28, 18.9);
        //$pdf->Write(1, $cliente);
        $pdf->Write(1, $cliente);
        //pag 2
        $pdf->SetXY(28, 120.4);
        $pdf->Write(1, $cliente);

        /*
        //domicilio
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(33.3, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));
        //pag 2
        $pdf->SetXY(171, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));

        //telefono
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));
        //pag 2
        $pdf->SetXY(258, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));

        //num factura
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(91.7, 19.3);
        $pdf->Write(1, $factura);

        //Cuit
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(28, 63.3);
        $pdf->Write(1, $cuit);

        //Pie de Pagina
        $pdf->SetFontSize(11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(186, -16);
        $pdf->Write(1, utf8_decode("Pág. 1"));
        */

        $comienzoNombre = 32.8;
        $comienzoNombreBis = 134.4;
        $sumaCantidades = 0;
        $sumaM2 = 0;
        $sumaTotales = 0;



        for($i = 0; $i < sizeof($boletaVenta);$i++) {

            $nombreCorto = mb_strimwidth($boletaVenta[$i]->nombreProducto." - ".$boletaVenta[$i]->modelo, 0, 28, "...");
            $nombreFinal = utf8_decode($nombreCorto);
            $medidas = $boletaVenta[$i]->medidas;
            $largo = explode("x", $medidas)[0];
            $alto = explode("x", $medidas)[1];
            $ancho = $boletaVenta[$i]->ancho;
            $cantidad = $boletaVenta[$i]->insumoCant;
            $m2 = $boletaVenta[$i]->m2;
            $superficie = $m2/$cantidad;
            $tipoIVA = $boletaVenta[$i]->tipoIVA;
            $precioOriginal = ($boletaVenta[$i]->precioOriginal) + $boletaVenta[$i]->precioOriginal * $tipoIVA /100;
            $precioCantidad = $m2 * $precioOriginal;
            $descuentoPorcentualUnitario = $boletaVenta[$i]->descuentoUnitario;
            if ($descuentoPorcentualUnitario != 0)
            {
                $descuentoUnitario = $precioCantidad / 100 * $descuentoPorcentualUnitario;
            }
            else{
                $descuentoUnitario = 0;
            }
            $importe = $precioCantidad - $descuentoUnitario;
            $sumaCantidades = $sumaCantidades + $cantidad;
            $sumaM2 = $sumaM2 + $m2;
            $sumaTotales = $sumaTotales + $importe;

            //Configuramos los proximos textos
            $pdf->SetFont('Times', '', 10);

            //Descripcion
            $pdf->SetXY(13.2, $comienzoNombre);
            $pdf->Write(1, $nombreFinal);
            //pag 2
            $pdf->SetXY(13.2, $comienzoNombreBis);
            $pdf->Write(1, $nombreFinal);

            //Largo
            $pdf->SetXY(72, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(72, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');

            //Alto
            $pdf->SetXY(87, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(87, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');

            //Ancho
            $pdf->SetXY(101.8, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(101.8, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');

            //Superficie
            $pdf->SetXY(117.5, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(117.5, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');

            //Cantidad
            $pdf->SetXY(133, $comienzoNombre);
            $pdf->MultiCell(14,1,$cantidad,0,'C');
            //pag 2
            $pdf->SetXY(133, $comienzoNombreBis);
            $pdf->MultiCell(14,1,$cantidad,0,'C');

            //M2
            $pdf->SetXY(145.5, $comienzoNombre);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(145.5, $comienzoNombreBis);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');

            //Precio M2
            $pdf->SetXY(165, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(165, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');

            //Precio Cantidad
            $pdf->SetXY(190.5, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(190.5, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');

            //Descuento Porcentual Unitario
            $pdf->SetXY(215, $comienzoNombre);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');
            //pag 2
            $pdf->SetXY(215, $comienzoNombreBis);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');

            //Descuento Unitario
            $pdf->SetXY(233, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(233, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');

            //Importe
            $pdf->SetXY(259, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');


            $comienzoNombre = $comienzoNombre + 4.06;
            $comienzoNombreBis = $comienzoNombreBis + 4.06;
        }

        //Cantidades Totales
        $pdf->SetXY(133, 81.5);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');
        //pag 2
        $pdf->SetXY(133, 183.2);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');

        //Suma M2
        $pdf->SetXY(145.5, 81.5);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(145.5, 183.2);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');


        $IVANominal = $sumaTotales * $porcentajeIVA / 100;

        //Configuramos los proximos textos
        $pdf->SetFont("Times", "B", 10);


        //Precio Dolar
        $pdf->SetXY(13, 81.5);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(13, 183.2);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');

        //Subtotal
        $pdf->SetXY(259, 81.5);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(259, 183.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');

        if ($porcentajeIVA != 0){

            //Porcentual IVA Total
            $pdf->SetXY(259, 85.5);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');
            //pag 2
            $pdf->SetXY(259, 187.2);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');

            //Nominal IVA Total
            $pdf->SetXY(259, 89.5);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, 191.2);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
        }

        //Total
        $pdf->SetXY(259, 93.7);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');
        //$pdf->Write(1, "$".number_format($total, 0, ',', '.'));
        //pag 2
        $pdf->SetXY(259, 195.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');


        //$pdf->AutoPrint(true);
        $pdf->Output();
        ob_end_flush();
    }

    function crearProforma($proforma, $valorDolar){
        ob_start();

        $cliente = $proforma[0]->nombreCliente;
        $cliente = utf8_decode($cliente);
        $fecha = date_format(new DateTime($proforma[0]->fecha), 'd-m-Y');
        $numProforma = $proforma[0]->numProforma;
        $porcentajeIVA = $proforma[0]->porcentajeIVA;
        $total = $proforma[0]->total;

        //$descuento = $proforma[0]->descuento;
        //$domicilio = $proforma[0]->domicilio;
        //$domicilio = utf8_decode($domicilio);
        //$telefono = $proforma[0]->telefono;
        //$cuit = $proforma[0]->cuit_cuil;
        //$factura = $proforma[0]->numFactura;
        //$resto = $proforma[0]->resto;
        //$adelanto = $proforma[0]->adelanto;
        //$maxPag = 1;


        require_once('fpdf/fpdf.php');
        require_once('fpdi2/src/autoload.php');
        // initiate FPDI
        //$pdf = new Fpdi();

        $pdf = new FPDI();


        // add a page
        $pdf->AddPage("L");
        // set the source file
        $pdf->setSourceFile(public_path().'/pdf/PlantillaBoleta.pdf');

        // importamos la pagina correspondiente
        $tplIdx = $pdf->importPage(1);


        // use the imported page and place it at position 0,0 with a width of 100 mm
        $pdf->useTemplate($tplIdx, 0, 0, 297, 210, true);

        #Establecemos el margen inferior:
        $pdf->SetAutoPageBreak(true,12.7);

        // now write some text above the imported page
        $pdf->SetFont('times');

        //num proforma
        $pdf->SetFont('Times', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 16);
        $pdf->Write(1, "Proforma: ".$numProforma);
        //pag 2
        $pdf->SetXY(120, 118);
        $pdf->Write(1, "Proforma ".$numProforma);

        //fecha
        $pdf->SetFont('Times', 'B', 10);
        $pdf->SetXY(28, 14.2);
        $pdf->Write(1, $fecha);
        //pag 2
        $pdf->SetXY(28, 115.8);
        $pdf->Write(1, $fecha);

        //cliente
        $pdf->SetXY(28, 18.9);
        //$pdf->Write(1, $cliente);
        $pdf->Write(1, $cliente);
        //pag 2
        $pdf->SetXY(28, 120.4);
        $pdf->Write(1, $cliente);

        /*
        //domicilio
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(33.3, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));
        //pag 2
        $pdf->SetXY(171, 53);
        $pdf->Write(1, mb_strimwidth($domicilio, 0, 48, "..."));

        //telefono
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(120, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));
        //pag 2
        $pdf->SetXY(258, 48);
        $pdf->Write(1, mb_strimwidth($telefono, 0, 12, "..."));

        //num factura
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(91.7, 19.3);
        $pdf->Write(1, $factura);

        //Cuit
        $pdf->SetFontSize(12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(28, 63.3);
        $pdf->Write(1, $cuit);

        //Pie de Pagina
        $pdf->SetFontSize(11);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(186, -16);
        $pdf->Write(1, utf8_decode("Pág. 1"));
        */

        $comienzoNombre = 32.8;
        $comienzoNombreBis = 134.4;
        $sumaCantidades = 0;
        $sumaM2 = 0;
        $sumaTotales = 0;



        for($i = 0; $i < sizeof($proforma);$i++) {

            $nombreCorto = mb_strimwidth($proforma[$i]->nombreProducto." - ".$proforma[$i]->modelo, 0, 28, "...");
            $nombreFinal = utf8_decode($nombreCorto);
            $medidas = $proforma[$i]->medidas;
            $largo = explode("x", $medidas)[0];
            $alto = explode("x", $medidas)[1];
            $ancho = $proforma[$i]->ancho;
            $cantidad = $proforma[$i]->insumoCant;
            $m2 = $proforma[$i]->m2;
            $superficie = $m2/$cantidad;
            $tipoIVA = $proforma[$i]->tipoIVA;
            $precioOriginal = ($proforma[$i]->precioOriginal) + $proforma[$i]->precioOriginal * $tipoIVA /100;
            $precioCantidad = $m2 * $precioOriginal;
            $descuentoPorcentualUnitario = $proforma[$i]->descuentoUnitario;
            if ($descuentoPorcentualUnitario != 0)
            {
                $descuentoUnitario = $precioCantidad / 100 * $descuentoPorcentualUnitario;
            }
            else{
                $descuentoUnitario = 0;
            }
            $importe = $precioCantidad - $descuentoUnitario;
            $sumaCantidades = $sumaCantidades + $cantidad;
            $sumaM2 = $sumaM2 + $m2;
            $sumaTotales = $sumaTotales + $importe;

            //Configuramos los proximos textos
            $pdf->SetFont('Times', '', 10);

            //Descripcion
            $pdf->SetXY(13.2, $comienzoNombre);
            $pdf->Write(1, $nombreFinal);
            //pag 2
            $pdf->SetXY(13.2, $comienzoNombreBis);
            $pdf->Write(1, $nombreFinal);

            //Largo
            $pdf->SetXY(72, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(72, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($largo, 2, ',', '.'),0,'C');

            //Alto
            $pdf->SetXY(87, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(87, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($alto, 2, ',', '.'),0,'C');

            //Ancho
            $pdf->SetXY(101.8, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(101.8, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($ancho, 2, ',', '.'),0,'C');

            //Superficie
            $pdf->SetXY(117.5, $comienzoNombre);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(117.5, $comienzoNombreBis);
            $pdf->MultiCell(17,1,number_format($superficie, 2, ',', '.'),0,'C');

            //Cantidad
            $pdf->SetXY(133, $comienzoNombre);
            $pdf->MultiCell(14,1,$cantidad,0,'C');
            //pag 2
            $pdf->SetXY(133, $comienzoNombreBis);
            $pdf->MultiCell(14,1,$cantidad,0,'C');

            //M2
            $pdf->SetXY(145.5, $comienzoNombre);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(145.5, $comienzoNombreBis);
            $pdf->MultiCell(20,1,number_format($m2, 2, ',', '.'),0,'C');

            //Precio M2
            $pdf->SetXY(165, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(165, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioOriginal, 2, ',', '.'),0,'C');

            //Precio Cantidad
            $pdf->SetXY(190.5, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(190.5, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($precioCantidad, 2, ',', '.'),0,'C');

            //Descuento Porcentual Unitario
            $pdf->SetXY(215, $comienzoNombre);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');
            //pag 2
            $pdf->SetXY(215, $comienzoNombreBis);
            $pdf->MultiCell(18,1,$descuentoPorcentualUnitario."%",0,'C');

            //Descuento Unitario
            $pdf->SetXY(233, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(233, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($descuentoUnitario, 2, ',', '.'),0,'C');

            //Importe
            $pdf->SetXY(259, $comienzoNombre);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, $comienzoNombreBis);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($importe, 0, ',', '.'),0,'C');


            $comienzoNombre = $comienzoNombre + 4.06;
            $comienzoNombreBis = $comienzoNombreBis + 4.06;
        }

        //Cantidades Totales
        $pdf->SetXY(133, 81.5);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');
        //pag 2
        $pdf->SetXY(133, 183.2);
        $pdf->MultiCell(14,1,$sumaCantidades,0,'C');

        //Suma M2
        $pdf->SetXY(145.5, 81.5);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(145.5, 183.2);
        $pdf->MultiCell(20,1,number_format($sumaM2, 2, ',', '.'),0,'C');


        $IVANominal = $sumaTotales * $porcentajeIVA / 100;

        //Configuramos los proximos textos
        $pdf->SetFont("Times", "B", 10);


        //Precio Dolar
        $pdf->SetXY(13, 81.5);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(13, 183.2);
        $pdf->Write(1,utf8_decode("Cotización del Dolar:  $").number_format($valorDolar, 0, ',', '.'),0,'C');

        //Subtotal
        $pdf->SetXY(259, 81.5);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');
        //pag 2
        $pdf->SetXY(259, 183.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($sumaTotales, 0, ',', '.'),0,'C');

        if ($porcentajeIVA != 0){

            //Porcentual IVA Total
            $pdf->SetXY(259, 85.5);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');
            //pag 2
            $pdf->SetXY(259, 187.2);
            $pdf->MultiCell(24,1,$porcentajeIVA,0,'C');

            //Nominal IVA Total
            $pdf->SetXY(259, 89.5);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
            //pag 2
            $pdf->SetXY(259, 191.2);
            $pdf->Write(1, "$");
            $pdf->MultiCell(24,1,number_format($IVANominal, 0, ',', '.'),0,'C');
        }

        //Total
        $pdf->SetXY(259, 93.7);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');
        //$pdf->Write(1, "$".number_format($total, 0, ',', '.'));
        //pag 2
        $pdf->SetXY(259, 195.2);
        $pdf->Write(1, "$");
        $pdf->MultiCell(24,1,number_format($total, 0, ',', '.'),0,'C');


        //$pdf->AutoPrint(true);
        $pdf->Output();
        ob_end_flush();
    }

}