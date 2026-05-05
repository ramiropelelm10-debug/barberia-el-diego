<template>
  <div class="dashboard-content">
    
    <div class="welcome-text mb-4">
        <h1>¡Bienvenido, <span class="text-neon-blue">Diego Admin</span>!</h1>
        <p>Visualiza métricas clave del mes en curso conectadas al puerto 8000.</p>
    </div>

    <div class="dashboard-grid-4 mb-4">
        <div class="glass-panel kpi-box highlight-gold">
            <div class="kpi-top">
                <span class="kpi-title">Ingresos del Mes</span>
                <i class="pi pi-money-bill kpi-icon-small"></i>
            </div>
            <h2 class="kpi-value gold-text">Bs. {{ stats.ingresos_mes }}</h2>
            <span class="kpi-trend positive"><i class="pi pi-arrow-up"></i> Dinero real</span>
        </div>

        <div class="glass-panel kpi-box highlight-blue">
            <div class="kpi-top">
                <span class="kpi-title">Nuevas Reservas</span>
                <i class="pi pi-calendar kpi-icon-small"></i>
            </div>
            <h2 class="kpi-value">{{ stats.nuevas_reservas }}</h2>
            <span class="kpi-subtitle text-slate-300">Total del mes</span>
        </div>

        <div class="glass-panel kpi-box highlight-blue">
            <div class="kpi-top">
                <span class="kpi-title">Nuevos Clientes</span>
                <i class="pi pi-user-plus kpi-icon-small"></i>
            </div>
            <h2 class="kpi-value">{{ stats.nuevos_clientes }}</h2>
            <div class="progress-container">
                <span style="font-size: 0.7rem; color: #94a3b8;">Progreso meta:</span>
                <div class="progress-bar-bg"><div class="progress-bar-fill" style="width: 80%;"></div></div>
            </div>
        </div>

        <div class="glass-panel kpi-box highlight-red">
            <div class="kpi-top">
                <span class="kpi-title">Tasa Cancelaciones</span>
                <i class="pi pi-chart-line kpi-icon-small" style="color: #ef4444;"></i>
            </div>
            <h2 class="kpi-value" style="color: #f87171;">{{ stats.tasa_cancelacion }}%</h2>
            <span class="kpi-subtitle text-slate-300">Nivel calculado</span>
        </div>
    </div>

    <div class="dashboard-grid-2">
        <div class="glass-panel chart-box">
            <h3 class="panel-title mb-3">Rendimiento Semanal (Bs.)</h3>
            <div class="placeholder-chart flex-center">
                <i class="pi pi-chart-bar" style="font-size: 4rem; color: rgba(116, 172, 223, 0.3);"></i>
                <p class="text-slate-400 mt-2">Área para gráfica de líneas</p>
            </div>
        </div>

        <div class="glass-panel chart-box">
            <h3 class="panel-title mb-3">Servicio Estrella (Mes Actual)</h3>
            <div class="placeholder-chart flex-center">
                <i class="pi pi-chart-pie" style="font-size: 4rem; color: rgba(241, 196, 15, 0.3);"></i>
                <p class="text-slate-400 mt-2">Área para gráfica circular</p>
            </div>
        </div>
    </div>

    <div class="dashboard-grid-2 mt-4">
        <div class="glass-panel list-box">
            <h3 class="panel-title mb-3"><i class="pi pi-trophy gold-text mr-2"></i> Top Barberos del Mes</h3>
            <div class="list-item">
                <div class="flex items-center gap-3">
                    <span class="rank-num">1</span>
                    <img src="https://i.pravatar.cc/150?img=11" class="avatar-small" alt="Avatar">
                    <span class="font-bold">Maradona</span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 text-sm mr-3">45 cortes</span>
                    <span class="gold-text font-bold">Bs. 2,500</span>
                </div>
            </div>
        </div>

        <div class="glass-panel list-box">
            <h3 class="panel-title mb-3"><i class="pi pi-bell text-neon-blue mr-2"></i> Alertas Facturación Pendiente</h3>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-slate-400 text-left border-b border-slate-700">
                        <th class="pb-2">Cliente</th>
                        <th class="pb-2">Servicio</th>
                        <th class="pb-2">Monto</th>
                        <th class="pb-2 text-right">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b border-slate-800">
                        <td class="py-3">Juan P.</td>
                        <td class="py-3 text-slate-300">Corte y Barba</td>
                        <td class="py-3 font-bold">Bs. 120</td>
                        <td class="py-3 text-right"><span class="badge badge-warning">Por Cobrar</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../api/axios'; // IMPORTANTE: Que esta ruta sea correcta

// Estado inicial en 0
const stats = ref({
    ingresos_mes: 0,
    nuevas_reservas: 0,
    nuevos_clientes: 0,
    tasa_cancelacion: 0
});

const cargando = ref(true);

// Llamamos al Backend
const cargarDatosReales = async () => {
    try {
        cargando.value = true;
        const res = await api.get('/dashboard-stats'); // Pide datos a Laravel
        stats.value = res.data; // Rellena las tarjetas con la base de datos
    } catch (error) {
        console.error("Error al conectar con Laravel:", error);
    } finally {
        cargando.value = false;
    }
};

// Se ejecuta apenas entras al Dashboard
onMounted(() => {
    cargarDatosReales();
});
</script>

<style scoped>
/* BASE DEL CONTENIDO */
.dashboard-content { width: 100%; color: #fff;}
.welcome-text h1 { margin: 0 0 0.5rem; font-size: 2rem; font-weight: 800; color: #fff; }
.welcome-text p { margin: 0 0 1rem 0; color: #94a3b8; font-size: 1rem; }
.text-neon-blue { color: #74ACDF; text-shadow: 0 0 10px rgba(116, 172, 223, 0.8); }

/* SISTEMA DE GRIDS */
.dashboard-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
.dashboard-grid-2 { display: grid; grid-template-columns: 2fr 1.2fr; gap: 1.5rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mt-4 { margin-top: 1.5rem; }
.mr-2 { margin-right: 0.5rem; }
.mr-3 { margin-right: 1rem; }

/* PANELES EFECTO CRISTAL */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s ease, border-color 0.3s ease; }
.glass-panel:hover { border-color: rgba(116, 172, 223, 0.4); transform: translateY(-3px); }

/* ESTILOS DE LOS KPIs */
.kpi-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem; }
.kpi-title { font-size: 0.9rem; color: #cbd5e1; font-weight: 600; }
.kpi-icon-small { font-size: 1.2rem; color: #74ACDF; background: rgba(116,172,223,0.1); padding: 8px; border-radius: 8px; }
.kpi-value { font-size: 2.2rem; font-weight: 900; margin: 0 0 0.5rem 0; color: #fff;}
.kpi-trend { font-size: 0.8rem; font-weight: bold; }
.kpi-trend.positive { color: #4ade80; }
.kpi-subtitle { font-size: 0.8rem; }
.gold-text { color: #F1C40F; text-shadow: 0 0 10px rgba(241, 196, 15, 0.4); }
.highlight-gold { border-top: 3px solid #F1C40F; }
.highlight-blue { border-top: 3px solid #74ACDF; }
.highlight-red { border-top: 3px solid #ef4444; }

/* BARRA DE PROGRESO */
.progress-container { margin-top: 0.5rem; }
.progress-bar-bg { width: 100%; height: 6px; background: rgba(255,255,255,0.1); border-radius: 10px; margin-top: 5px; overflow: hidden; }
.progress-bar-fill { height: 100%; background: #74ACDF; border-radius: 10px; box-shadow: 0 0 10px #74ACDF;}

/* TEXTOS Y TABLAS DENTRO DE LOS PANELES */
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 800; color: #fff; letter-spacing: 0.5px;}
.list-item { display: flex; justify-content: space-between; align-items: center; padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
.list-item:last-child { border-bottom: none; }
.avatar-small { width: 35px; height: 35px; border-radius: 50%; border: 1px solid #74ACDF; }
.rank-num { font-weight: 900; color: #74ACDF; width: 20px; }
.badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; }
.badge-warning { background: rgba(241, 196, 15, 0.15); color: #F1C40F; border: 1px solid #F1C40F; }
.badge-danger { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid #ef4444; }

/* CLASES DE UTILIDAD GENERALES */
.flex { display: flex; } .items-center { align-items: center; } .gap-3 { gap: 1rem; } .text-right { text-align: right; } .font-bold { font-weight: bold; } .w-full { width: 100%; border-collapse: collapse; } .py-3 { padding-top: 0.75rem; padding-bottom: 0.75rem; } .pb-2 { padding-bottom: 0.5rem; } .border-b { border-bottom: 1px solid; } .border-slate-700 { border-color: rgba(255,255,255,0.1); } .border-slate-800 { border-color: rgba(255,255,255,0.05); } .text-slate-300 { color: #cbd5e1; } .text-slate-400 { color: #94a3b8; } .text-sm { font-size: 0.875rem; } .text-left { text-align: left; } .flex-center { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 200px; }
</style>