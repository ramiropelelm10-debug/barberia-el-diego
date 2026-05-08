import { ref } from 'vue';
import api from '../api/axios'; // IMPORTANTE: Que esta ruta sea correcta

export function useAdminDashboard() {
    // Estado inicial en 0 para las tarjetas
    const stats = ref({
        ingresos_mes: 0,
        nuevas_reservas: 0,
        nuevos_clientes: 0,
        tasa_cancelaciones: 0 // 🛠️ CORRECCIÓN: Le agregué la "es" al final para que coincida exacto con lo que envía Laravel
    });

    // 📈 LO QUE FALTABA: Variables reactivas listas para cuando armemos las gráficas
    const chartRendimiento = ref({}); // Para la gráfica de líneas (Rendimiento Semanal)
    const chartServicioEstrella = ref({}); // Para la gráfica circular (Servicios populares)

    const cargando = ref(true);

    // Sistema de Notificaciones (opcional para el dashboard, pero útil para errores)
    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'error' ? 'pi pi-times-circle' : 'pi pi-info-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    // Llamamos al Backend para pedir las métricas
    const cargarDatosReales = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/dashboard-stats'); // Pide datos a Laravel
            
            // 🛠️ LO QUE FALTABA: Un mapeo seguro. Si un dato viene vacío de la BD, le ponemos 0 para que no crashee la vista
            stats.value = {
                ingresos_mes: res.data.ingresos_mes || 0,
                nuevas_reservas: res.data.nuevas_reservas || 0,
                nuevos_clientes: res.data.nuevos_clientes || 0,
                tasa_cancelaciones: res.data.tasa_cancelaciones || 0
            };
            
        } catch (error) {
            console.error("Error al conectar con Laravel:", error);
            mostrarNotificacion("Error al cargar las métricas del panel.", "error");
        } finally {
            cargando.value = false;
        }
    };

    return {
        stats,
        chartRendimiento,      // ➕ Retornamos la variable para la gráfica 1
        chartServicioEstrella, // ➕ Retornamos la variable para la gráfica 2
        cargando,
        toast,
        cargarDatosReales
    };
}