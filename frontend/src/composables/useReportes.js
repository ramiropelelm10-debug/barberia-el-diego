import { ref } from 'vue';
import api from '../api/axios';

export function useReportes() {
    const reportes = ref([]);
    const totalGenerado = ref(0);
    const cargando = ref(false);
    
    const fechas = ref({ inicio: '', fin: '' });
    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });

    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    const buscarReportes = async () => {
        cargando.value = true;
        try {
            const res = await api.post('/reportes/general', fechas.value);
            reportes.value = res.data.facturas;
            totalGenerado.value = res.data.total;
        } catch (error) {
            const msjError = error.response?.data?.mensaje_error || "Error de conexión con el servidor.";
            mostrarNotificacion("Falla técnica: " + msjError, "error");
        } finally {
            cargando.value = false;
        }
    };

    // Método para compilar y descargar los reportes en formato CSV (Excel)
    const descargarExcel = () => {
        if (reportes.value.length === 0) {
            mostrarNotificacion("No hay datos para exportar", "error");
            return;
        }

        mostrarNotificacion("Descargando archivo Excel...", "success");

        // Construye las columnas o cabecera del archivo CSV
        let csvContent = "data:text/csv;charset=utf-8,";
        csvContent += "Fecha Registro,Cliente,Servicio,Barbero,Total Cobrado (Bs)\n";

        // Itera sobre el conjunto de reservas e inserta la información por fila
        reportes.value.forEach(row => {
            const fecha = new Date(row.created_at).toLocaleDateString();
            const cliente = row.user ? row.user.name : 'Cliente Particular';
            const servicio = row.servicio ? row.servicio.nombre : 'Venta General';
            const barbero = row.barbero ? row.barbero.name : 'Cualquiera';
            const monto = row.monto_cobrado || 0;

            // Concatena el texto con el formato necesario para el CSV
            csvContent += `"${fecha}","${cliente}","${servicio}","${barbero}","${monto}"\n`;
        });

        // Ejecuta la descarga automática dentro del navegador del cliente
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "Reporte_D10S_Barber.csv");
        document.body.appendChild(link); 
        link.click();
        document.body.removeChild(link);
    };

    const descargarPDF = () => {
        if (reportes.value.length === 0) {
            mostrarNotificacion("No hay datos para exportar", "error");
            return;
        }
        // Minimiza el mensaje de notificación para evitar que aparezca en el documento impreso
        mostrarNotificacion("Preparando PDF...", "success");
        setTimeout(() => toast.value.visible = false, 100); 

        setTimeout(() => {
            window.print();
        }, 500);
    };

    return {
        reportes, totalGenerado, cargando, fechas, toast,
        buscarReportes, descargarExcel, descargarPDF
    };
}
