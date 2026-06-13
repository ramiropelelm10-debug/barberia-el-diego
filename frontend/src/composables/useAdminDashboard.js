import { ref } from 'vue';
import api from '../api/axios';

export function useAdminDashboard() {
    // =========================================================
    // 1. VARIABLES PARA ESTADÍSTICAS GENERALES Y GRÁFICAS
    // =========================================================
    const stats = ref({
        ingresos_mes: 0,
        nuevas_reservas: 0,
        nuevos_clientes: 0,
        tasa_cancelacion: 0
    });
    const servicioEstrella = ref('Cargando...');
    const chartDataLinea = ref({});
    const chartDataPastel = ref({});
    const cargando = ref(false);

    // =========================================================
    // 2. VARIABLES PARA EL CIERRE DE CAJA DIARIO
    // =========================================================
    const fechaSeleccionada = ref(new Date()); // Por defecto carga la fecha de hoy
    const cargandoCaja = ref(false);
    const statsCaja = ref({
        ingreso_total: 0,
        cortes_realizados: 0,
        barbero_mvp: { nombre: '-', cantidad: 0 },
        servicio_top: { nombre: '-', cantidad: 0 }
    });

    // =========================================================
    // 3. FUNCIÓN: CARGAR ESTADÍSTICAS GENERALES (Mensual/Gráficas)
    // =========================================================
    const cargarDatosReales = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/dashboard-stats');
            const data = res.data;

            // Llenamos las tarjetas superiores
            stats.value = {
                ingresos_mes: data.ingresos_mes || 0,
                nuevas_reservas: data.reservas_mes || 0,
                nuevos_clientes: data.nuevos_clientes || 0,
                tasa_cancelacion: data.tasa_cancelaciones || 0
            };

            // Llenamos el nombre del mejor servicio
            servicioEstrella.value = data.servicio_estrella || 'Sin datos';

            // 📈 Llenamos los datos para la Gráfica de Líneas
            if (data.rendimiento_semanal) {
                chartDataLinea.value = {
                    labels: data.rendimiento_semanal.labels,
                    datasets: [{
                        label: 'Ingresos (Bs.)',
                        data: data.rendimiento_semanal.data,
                        fill: true,
                        borderColor: '#00AEEF',
                        backgroundColor: 'rgba(0, 174, 239, 0.2)',
                        tension: 0.4
                    }]
                };
            }

            // 🥧 Llenamos los datos para la Gráfica Circular
            if (data.grafica_servicios) {
                chartDataPastel.value = {
                    labels: data.grafica_servicios.labels,
                    datasets: [{
                        data: data.grafica_servicios.data,
                        backgroundColor: ['#F2C94C', '#00AEEF', '#ef4444'],
                        hoverBackgroundColor: ['#f1c40f', '#0099cc', '#dc2626'],
                        borderWidth: 0
                    }]
                };
            }

        } catch (error) {
            console.error("Error cargando estadísticas generales:", error);
        } finally {
            cargando.value = false;
        }
    };

    // =========================================================
    // 4. FUNCIÓN: CARGAR CIERRE DE CAJA DIARIO (Por Fecha)
    // =========================================================
    const obtenerCierreCaja = async (fecha) => {
        cargandoCaja.value = true;
        try {
            // Transformamos la fecha a formato de base de datos "YYYY-MM-DD"
            const fechaFormateada = fecha.toISOString().split('T')[0];
            
            const res = await api.get(`/admin/dashboard/caja?fecha=${fechaFormateada}`);
            
            // Asignamos los datos recibidos (o valores por defecto si viene vacío)
            statsCaja.value = {
                ingreso_total: res.data.ingreso_total || 0,
                cortes_realizados: res.data.cortes_realizados || 0,
                barbero_mvp: res.data.barbero_mvp || { nombre: '-', cantidad: 0 },
                servicio_top: res.data.servicio_top || { nombre: '-', cantidad: 0 }
            };
        } catch (error) {
            console.error("Error al obtener la recaudación del día:", error);
        } finally {
            cargandoCaja.value = false;
        }
    };

    // Exportamos todas las variables y funciones para usarlas en la vista
    return { 
        // Datos y funciones Generales
        stats, 
        servicioEstrella, 
        chartDataLinea, 
        chartDataPastel, 
        cargando, 
        cargarDatosReales,
        
        // Datos y funciones de Caja
        fechaSeleccionada,
        statsCaja,
        cargandoCaja,
        obtenerCierreCaja
    };
}