<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Factura;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FacturaController extends Controller
{
    // 👑 1. ADMIN: Ver todas las facturas del sistema
    public function indexAdmin()
    {
        $facturas = Factura::with(['reserva.servicio', 'reserva.barbero', 'user'])
                            ->orderBy('id', 'desc')
                            ->get();

        return response()->json($facturas);
    }

    // 👤 2. CLIENTE: Ver solo sus propias facturas
    public function indexClient(Request $request)
    {
        $facturas = Factura::where('user_id', $request->user()->id)
                            ->with(['reserva.servicio', 'reserva.barbero'])
                            ->orderBy('id', 'desc')
                            ->get();

        return response()->json($facturas);
    }

    // 📄 3. AMBOS: Descargar el PDF
    public function descargarPdf($id)
    {
        // Buscamos la factura con toda la información de las tablas unidas
        $factura = Factura::with(['reserva.servicio', 'reserva.barbero'])->findOrFail($id);

        // Cargamos la vista de HTML que creamos antes, y le pasamos los datos
        $pdf = Pdf::loadView('pdf.factura', compact('factura'));

        // Generamos el archivo para descargar
        return $pdf->download('D10S_Factura_'.$factura->nro_factura.'.pdf');
    }
}