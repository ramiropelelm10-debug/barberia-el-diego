<template>
  <div class="dashboard-content pb-10">
    
    <transition name="toast-fade">
      <div v-if="toast?.visible" class="custom-toast" :class="toast.tipo">
        <i :class="toast.icono"></i>
        <span>{{ toast.mensaje }}</span>
      </div>
    </transition>

    <!-- 🏆 CABECERA MENSUAL -->
    <div class="mb-8">
        <h1 class="text-4xl font-black text-white mb-2">¡Bienvenido, <span class="text-[#00AEEF] drop-shadow-[0_0_10px_rgba(0,174,239,0.5)]">Diego Admin</span>!</h1>
        <p class="text-slate-400 text-sm">Visualiza métricas clave y la facturación global de la barbería.</p>
    </div>

    <!-- 📊 KPIs DEL MES -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="card-glass border-l-4 border-[#F2C94C]">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-300 text-xs font-bold uppercase tracking-wider">Ingresos del Mes</span>
                <i class="pi pi-money-bill text-[#F2C94C] bg-[#F2C94C]/10 p-2 rounded-lg text-xl"></i>
            </div>
            <h2 class="text-4xl font-black text-[#F2C94C] drop-shadow-[0_0_8px_rgba(242,201,76,0.5)] mb-1">Bs. {{ stats?.ingresos_mes || 0 }}</h2>
            <span class="text-[#4ade80] text-[10px] font-black uppercase tracking-widest flex items-center gap-1"><i class="pi pi-arrow-up"></i> Dinero real</span>
        </div>
        <div class="card-glass border-l-4 border-[#00AEEF]">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-300 text-xs font-bold uppercase tracking-wider">Nuevas Reservas</span>
                <i class="pi pi-calendar text-[#00AEEF] bg-[#00AEEF]/10 p-2 rounded-lg text-xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white mb-1">{{ stats?.nuevas_reservas || 0 }}</h2>
            <span class="text-slate-400 text-[10px] uppercase font-bold tracking-tighter">Total del mes</span>
        </div>
        <div class="card-glass border-l-4 border-white/40">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-300 text-xs font-bold uppercase tracking-wider">Nuevos Clientes</span>
                <i class="pi pi-user-plus text-white bg-white/10 p-2 rounded-lg text-xl"></i>
            </div>
            <h2 class="text-4xl font-black text-white mb-2">{{ stats?.nuevos_clientes || 0 }}</h2>
            <div class="w-full bg-white/10 h-1.5 rounded-full overflow-hidden"><div class="bg-[#00AEEF] h-full" style="width: 80%;"></div></div>
        </div>
        <div class="card-glass border-l-4 border-red-500">
            <div class="flex justify-between items-start mb-4">
                <span class="text-slate-300 text-xs font-bold uppercase tracking-wider">Tasa Cancelaciones</span>
                <i class="pi pi-chart-line text-red-400 bg-red-400/10 p-2 rounded-lg text-xl"></i>
            </div>
            <h2 class="text-4xl font-black text-red-400 mb-1">{{ stats?.tasa_cancelacion || 0 }}%</h2>
            <span class="text-slate-400 text-[10px] uppercase font-bold tracking-tighter">Nivel calculado</span>
        </div>
    </div>

    <!-- 📉 GRÁFICAS REALES -->
    <div class="grid grid-cols-1 lg:grid-cols-[2fr_1.2fr] gap-6 mb-12">
        <div class="card-glass p-8 flex flex-col">
            <h3 class="text-white font-black text-lg tracking-wide mb-6">Rendimiento Semanal (Bs.)</h3>
            <div class="flex-1 w-full relative min-h-[250px] flex items-center justify-center">
                <Chart v-if="!cargando && chartDataLinea?.labels" type="line" :data="chartDataLinea" :options="opcionesGraficaLinea" class="w-full h-full" />
                <i v-else-if="cargando" class="pi pi-spin pi-spinner text-4xl text-[#00AEEF]"></i>
            </div>
        </div>
        <div class="card-glass p-8 flex flex-col">
            <h3 class="text-white font-black text-lg tracking-wide mb-1">Servicio Estrella</h3>
            <p class="text-[#F2C94C] font-black text-xl mb-6 tracking-widest uppercase"><i class="pi pi-star-fill text-sm"></i> {{ servicioEstrella || 'Cargando...' }}</p>
            <div class="flex-1 w-full relative min-h-[200px] flex items-center justify-center">
                <Chart v-if="!cargando && chartDataPastel?.labels" type="doughnut" :data="chartDataPastel" :options="opcionesGraficaPastel" class="w-[90%] h-[90%]" />
                <i v-else-if="cargando" class="pi pi-spin pi-spinner text-4xl text-[#F2C94C]"></i>
            </div>
        </div>
    </div>

    <!-- 💰 CIERRE DE CAJA DIARIO -->
    <div class="bg-gradient-to-r from-[#00AEEF]/10 to-transparent p-1 rounded-3xl mb-8">
        <div class="backdrop-blur-xl bg-black/60 rounded-[23px] p-8 border border-[#00AEEF]/20">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h2 class="text-3xl font-black text-white flex items-center gap-3">
                        Cierre de <span class="text-[#F2C94C]">Caja Diario</span> <i class="pi pi-wallet text-[#F2C94C]"></i>
                    </h2>
                    <p class="text-slate-400 text-xs mt-1 uppercase tracking-widest">Estadísticas de la jornada seleccionada</p>
                </div>
                <div class="flex items-center gap-3 bg-white/5 border border-white/10 px-4 py-2 rounded-xl">
                    <i class="pi pi-calendar text-[#00AEEF]" :class="{ 'pi-spin pi-spinner text-[#F2C94C]': cargandoCaja }"></i>
                    <Calendar v-model="fechaSeleccionada" dateFormat="dd/mm/yy" :maxDate="new Date()" class="god-calendar" />
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" :class="{ 'opacity-50 pointer-events-none': cargandoCaja }">
                <div class="bg-gradient-to-b from-white/5 to-transparent border border-white/5 rounded-2xl p-6 text-center relative overflow-hidden group hover:border-[#F2C94C]/50 transition-all">
                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] block mb-2">Ingreso Total</span>
                    <h3 class="text-4xl font-black text-white mb-2">Bs. {{ statsCaja?.ingreso_total || 0 }}</h3>
                    <span class="inline-block bg-[#4ade80]/20 text-[#4ade80] text-[9px] px-2 py-1 rounded font-bold uppercase"><i class="pi pi-check"></i> Caja Cerrada</span>
                </div>
                <div class="bg-gradient-to-b from-white/5 to-transparent border border-white/5 rounded-2xl p-6 text-center relative overflow-hidden group hover:border-[#00AEEF]/50 transition-all">
                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] block mb-2">Cortes Realizados</span>
                    <h3 class="text-4xl font-black text-white mb-2">{{ statsCaja?.cortes_realizados || 0 }}</h3>
                    <span class="inline-block bg-[#00AEEF]/20 text-[#00AEEF] text-[9px] px-2 py-1 rounded font-bold uppercase"><i class="pi pi-users"></i> Clientes</span>
                </div>
                <div class="bg-gradient-to-b from-white/5 to-transparent border border-white/5 rounded-2xl p-6 text-center relative overflow-hidden group hover:border-purple-500/50 transition-all">
                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] block mb-2">Barbero MVP</span>
                    <h3 class="text-2xl font-black text-white mb-1 mt-3 truncate w-full">{{ statsCaja?.barbero_mvp?.nombre || '-' }}</h3>
                    <span class="text-purple-400 text-[10px] font-bold uppercase">{{ statsCaja?.barbero_mvp?.cantidad || 0 }} cortes hoy</span>
                </div>
                <div class="bg-gradient-to-b from-white/5 to-transparent border border-white/5 rounded-2xl p-6 text-center relative overflow-hidden group hover:border-emerald-500/50 transition-all">
                    <span class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] block mb-2">Servicio Top</span>
                    <h3 class="text-xl font-black text-white mb-1 mt-4 leading-tight truncate w-full">{{ statsCaja?.servicio_top?.nombre || '-' }}</h3>
                    <span class="text-emerald-400 text-[10px] font-bold uppercase">{{ statsCaja?.servicio_top?.cantidad || 0 }} solicitados</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         🧾 NUEVO: FACTURACIÓN GENERAL ADMIN
         ========================================== -->
    <div class="card-glass p-8 border-t-4 border-[#00AEEF]">
        <div class="flex items-center justify-between mb-8 border-b border-white/5 pb-4">
            <div>
                <h3 class="text-white font-black text-xl tracking-wide mb-1"><i class="pi pi-file-pdf text-[#00AEEF] mr-2"></i> Últimas Facturas Emitidas</h3>
                <p class="text-slate-400 text-xs uppercase tracking-widest">Registro global de recibos en la barbería</p>
            </div>
            <Button icon="pi pi-refresh" class="p-button-rounded bg-transparent border border-[#00AEEF]/50 text-[#00AEEF] hover:bg-[#00AEEF] hover:text-white" v-tooltip="'Actualizar Lista'" />
        </div>

        <!-- Tabla con Datos de Prueba hasta conectar Laravel -->
        <DataTable :value="facturasAdminDemo" class="dark-table" :paginator="true" :rows="5">
            <template #empty>
                <div class="p-10 text-center flex flex-col items-center">
                    <i class="pi pi-inbox text-4xl text-slate-600 mb-3"></i>
                    <span class="text-slate-400 font-bold tracking-widest text-xs uppercase">No hay facturas registradas en el sistema.</span>
                </div>
            </template>
            
            <Column field="nro" header="ID / NRO">
                <template #body="slotProps"><span class="font-black text-[#00AEEF]">#{{ slotProps.data.nro }}</span></template>
            </Column>
            <Column field="cliente" header="CLIENTE">
                <template #body="slotProps"><span class="text-white font-bold">{{ slotProps.data.cliente }}</span></template>
            </Column>
            <Column field="nit" header="NIT / CI">
                <template #body="slotProps"><span class="text-slate-400">{{ slotProps.data.nit }}</span></template>
            </Column>
            <Column field="fecha" header="FECHA Y HORA">
                <template #body="slotProps"><span class="text-slate-300">{{ slotProps.data.fecha }}</span></template>
            </Column>
            <Column field="total" header="MONTO TOTAL">
                <template #body="slotProps"><span class="text-[#F2C94C] font-black">Bs. {{ slotProps.data.total }}</span></template>
            </Column>
            <Column header="ACCIONES" style="text-align: center;">
                <template #body="slotProps">
                    <Button icon="pi pi-download" class="p-button-sm p-button-rounded bg-transparent border border-white/20 text-white hover:bg-white hover:text-black mr-2" v-tooltip="'Descargar'" />
                    <Button icon="pi pi-eye" class="p-button-sm p-button-rounded bg-[#00AEEF]/20 border-none text-[#00AEEF] hover:bg-[#00AEEF] hover:text-white" v-tooltip="'Ver Detalle'" />
                </template>
            </Column>
        </DataTable>
    </div>

  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import Calendar from 'primevue/calendar'; 
import Chart from 'primevue/chart'; 
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import { useAdminDashboard } from '../../composables/useAdminDashboard';

const { 
    stats, servicioEstrella, chartDataLinea, chartDataPastel, cargando, 
    cargarDatosReales, fechaSeleccionada, statsCaja, cargandoCaja, obtenerCierreCaja  
} = useAdminDashboard();

const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });

// 🧾 DATOS DE PRUEBA (FACTURAS ADMIN)
const facturasAdminDemo = ref([
    { nro: '001025', cliente: 'Lionel Messi', nit: '10203040', fecha: '13/06/2026 10:30', total: '150.00' },
    { nro: '001024', cliente: 'Neymar Jr', nit: '1234567011', fecha: '12/06/2026 15:00', total: '120.00' },
    { nro: '001023', cliente: 'Cristiano Ronaldo', nit: '99887766', fecha: '12/06/2026 09:15', total: '80.00' },
    { nro: '001022', cliente: 'Jugador Anónimo', nit: 'S/N', fecha: '11/06/2026 18:45', total: '70.00' }
]);

const opcionesGraficaLinea = ref({
    responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
    scales: {
        x: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8', font: { weight: 'bold' } } },
        y: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8', font: { weight: 'bold' } } }
    }
});

const opcionesGraficaPastel = ref({
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', font: { weight: 'bold', size: 11 }, padding: 15 } } }, cutout: '75%' 
});

onMounted(() => { cargarDatosReales(); obtenerCierreCaja(fechaSeleccionada.value); });
watch(fechaSeleccionada, (nuevaFecha) => { if (nuevaFecha) { obtenerCierreCaja(nuevaFecha); } });
</script>

<style scoped>
.dashboard-content { width: 100%; color: #fff;}
.card-glass {
    background: rgba(4, 9, 18, 0.4); backdrop-filter: blur(20px); border-radius: 1.5rem; padding: 1.5rem;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4); border-right: 1px solid rgba(255, 255, 255, 0.05);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05); border-top: 1px solid rgba(255, 255, 255, 0.05);
    transition: transform 0.3s ease, border-color 0.3s ease;
}
.card-glass:hover { transform: translateY(-4px); background: rgba(4, 9, 18, 0.6); }

/* 📋 TABLA DARK STYLE (Igual que el panel cliente) */
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { 
    background: transparent !important; color: #94a3b8 !important; font-size: 0.65rem !important; 
    font-weight: 900 !important; letter-spacing: 0.15em; border-bottom: 1px solid #1e293b !important; padding: 1rem !important;
}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; transition: background 0.2s ease; border-bottom: 1px solid rgba(255,255,255,0.02) !important;}
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(255,255,255,0.02) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid #1e293b !important; padding: 1.2rem 1rem !important; font-size: 0.9rem; }
:deep(.p-paginator) { background: transparent !important; border: none !important; padding: 1rem 0 0 0 !important; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page) { color: #94a3b8; border-radius: 50%; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page.p-highlight) { background: #00AEEF; color: white; }

:deep(.god-calendar .p-inputtext) { background: transparent !important; border: none !important; color: #fff !important; font-weight: 900 !important; padding: 0 !important; width: 100px !important; box-shadow: none !important; cursor: pointer; }
:deep(.god-calendar .p-inputtext:focus) { outline: none !important; box-shadow: none !important; }
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }
</style>