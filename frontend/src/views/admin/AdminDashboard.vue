<template>
  <div class="dashboard-content">
    
    <transition name="toast-fade">
      <div v-if="toast.visible" class="custom-toast" :class="toast.tipo">
        <i :class="toast.icono"></i>
        <span>{{ toast.mensaje }}</span>
      </div>
    </transition>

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
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useAdminDashboard } from '../../composables/useAdminDashboard';

const { stats, cargando, toast, cargarDatosReales } = useAdminDashboard();

onMounted(() => {
    cargarDatosReales();
});
</script>

<style scoped>
/* Tus mismos estilos intactos */
.dashboard-content { width: 100%; color: #fff;}

/* Notificación */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

.welcome-text h1 { margin: 0 0 0.5rem; font-size: 2rem; font-weight: 800; color: #fff; }
.welcome-text p { margin: 0 0 1rem 0; color: #94a3b8; font-size: 1rem; }
.text-neon-blue { color: #74ACDF; text-shadow: 0 0 10px rgba(116, 172, 223, 0.8); }

.dashboard-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
.dashboard-grid-2 { display: grid; grid-template-columns: 2fr 1.2fr; gap: 1.5rem; }
.mb-4 { margin-bottom: 1.5rem; }
.mb-3 { margin-bottom: 1rem; }
.mt-4 { margin-top: 1.5rem; }

.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); transition: transform 0.3s ease, border-color 0.3s ease; }
.glass-panel:hover { border-color: rgba(116, 172, 223, 0.4); transform: translateY(-3px); }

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

.progress-container { margin-top: 0.5rem; }
.progress-bar-bg { width: 100%; height: 6px; background: rgba(255,255,255,0.1); border-radius: 10px; margin-top: 5px; overflow: hidden; }
.progress-bar-fill { height: 100%; background: #74ACDF; border-radius: 10px; box-shadow: 0 0 10px #74ACDF;}

.panel-title { margin: 0; font-size: 1.1rem; font-weight: 800; color: #fff; letter-spacing: 0.5px;}
.flex-center { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 200px; }
.text-slate-400 { color: #94a3b8; }
</style>