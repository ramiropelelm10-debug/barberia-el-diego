<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura D10S Barber</title>
    <style>
        /* ⚙️ CONFIGURACIÓN BLINDADA PARA DOMPDF */
        @page { margin: 0px; }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif !important;
            margin: 0;
            /* Aquí controlamos que nada se salga de los bordes (Arriba/Abajo 40px, Lados 50px) */
            padding: 40px 50px; 
            color: #ffffff;
        }

        /* 🖼️ FONDO CLAVADO A LA PARED */
        #bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1000;
        }

        table { width: 100%; border-collapse: collapse; font-family: 'Helvetica', 'Arial', sans-serif !important; }
        td, th { vertical-align: middle; }

        .text-gray { color: #94a3b8; }
        
        /* 🏆 CABECERA */
        .brand-title { 
            font-size: 50px; 
            font-weight: bold; 
            margin: 0; 
            letter-spacing: 2px; 
            color: #ffffff; 
        }
        .brand-subtitle { font-size: 13px; color: #3b82f6; letter-spacing: 3px; text-transform: uppercase; margin-top: 5px; }
        .divider { border-bottom: 1px solid #1e3a8a; margin-top: 25px; margin-bottom: 35px; }
        
        /* 👤 INFO CLIENTE */
        .info-label { color: #3b82f6; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .info-value { color: #ffffff; font-size: 14px; font-weight: normal; }
        
        /* 📦 CAJAS DE CRISTAL OSCURO */
        .glass-panel {
            background-color: #040811; 
            border: 1px solid #1e3a8a;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        /* ✂️ TABLA SERVICIOS */
        .services-table th {
            color: #ffffff; font-size: 11px; text-transform: uppercase;
            text-align: left; padding: 15px 20px; border-bottom: 1px solid #1e3a8a;
        }
        .services-table td { padding: 15px 20px; font-size: 14px; color: #e2e8f0; }
        
        /* 💰 CAJA TOTAL */
        .total-box {
            background-color: #040811;
            border: 1px solid #1e3a8a;
            border-radius: 8px;
            padding: 15px;
        }
        .total-label { color: #ffffff; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .total-amount { color: #3b82f6; font-size: 38px; font-weight: bold; display: block; margin-top: 5px; }
        
        /* 👟 FOOTER FIJO AL FONDO */
        .footer-box {
            position: fixed;
            bottom: 40px;
            left: 50px;
            right: 50px;
            background-color: #040811;
            border: 1px solid #1e3a8a;
            border-radius: 8px;
            padding: 15px 20px;
        }
    </style>
</head>
<body>

    <!-- FONDO -->
    <img src="{{ public_path('factura/bg-estadio.png') }}" id="bg-image" />
    
    <!-- 1. CABECERA -->
    <table>
        <tr>
            <td width="15%" style="text-align: left;">
                <img src="{{ public_path('factura/logo-circular.png') }}" width="90" alt="Logo">
            </td>
            <td width="85%" style="padding-left: 15px;">
                <h1 class="brand-title">D10S BARBER</h1>
                <div class="brand-subtitle">— RECIBO OFICIAL DE SERVICIO —</div>
            </td>
        </tr>
    </table>
    
    <div class="divider"></div>
    
    <!-- 2. INFO DEL CLIENTE -->
    <table style="margin-bottom: 35px;">
        <tr>
            <td width="50%">
                <table style="line-height: 2.5;">
                    <tr>
                        <td width="25%"><span class="info-label">CLIENTE:</span></td>
                        <td width="75%"><span class="info-value">{{ $factura->razon_social }}</span></td>
                    </tr>
                    <tr>
                        <td><span class="info-label">NIT / CI:</span></td>
                        <td><span class="info-value text-gray">{{ $factura->nit_ci }}</span></td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table style="line-height: 2.5;">
                    <tr>
                        <td width="50%" style="text-align: right;"><span class="info-label">FACTURA NRO:</span></td>
                        <td width="50%" style="text-align: right;"><span class="info-value text-gray">#{{ str_pad($factura->nro_factura, 6, '0', STR_PAD_LEFT) }}</span></td>
                    </tr>
                    <tr>
                        <td style="text-align: right;"><span class="info-label">FECHA:</span></td>
                        <td style="text-align: right;"><span class="info-value text-gray">{{ \Carbon\Carbon::parse($factura->created_at)->format('d/m/Y H:i') }}</span></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    
    <!-- 3. TABLA DE SERVICIOS -->
    <div class="glass-panel">
        <table class="services-table">
            <thead>
                <tr>
                    <th width="45%">SERVICIO REALIZADO</th>
                    <th width="35%">BARBERO A CARGO</th>
                    <th width="20%" style="text-align: right;">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>{{ $factura->reserva->servicio->nombre ?? 'Servicio de Barbería' }}</td>
                    <td>{{ $factura->reserva->barbero->name ?? 'Staff D10S' }}</td>
                    <td style="text-align: right; color: #ffffff; font-weight: bold;">Bs. {{ number_format($factura->total, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <!-- 4. TOTAL A PAGAR (Usamos tabla oculta para empujar a la derecha) -->
    <table style="width: 100%;">
        <tr>
            <td width="55%"></td> <!-- Este espacio empuja la caja a la derecha -->
            <td width="45%">
                <div class="total-box">
                    <table style="width: 100%;">
                        <tr>
                            <td style="text-align: right; padding-right: 15px;">
                                <span class="total-label">TOTAL A PAGAR:</span><br>
                                <span class="total-amount">Bs. {{ number_format($factura->total, 2) }}</span>
                            </td>
                            <td width="40" style="border-left: 1px solid #1e3a8a; padding-left: 15px; text-align: center;">
                                <img src="{{ public_path('factura/icono-tijeras.png') }}" width="35" alt="Tijeras">
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
    
    <!-- 5. FOOTER -->
    <div class="footer-box">
        <table>
            <tr>
                <td width="10%" style="text-align: center;">
                    <img src="{{ public_path('factura/escudo-10.png') }}" width="35" alt="10">
                </td>
                <td width="50%" style="border-right: 1px solid #1e3a8a; padding-right: 15px; padding-left: 15px;">
                    <span style="color: #ffffff; font-size: 11px; font-style: italic;">"La pelota no se mancha, y tu estilo tampoco."</span><br>
                    <span style="color: #3b82f6; font-size: 10px;">- Diego Armando Maradona</span>
                </td>
                <td width="40%" style="padding-left: 20px;">
                    <span style="color: #ffffff; font-size: 11px;">Gracias por preferir D10S Barber.</span><br>
                    <span style="color: #94a3b8; font-size: 9px;">Documento emitido automáticamente.</span>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>