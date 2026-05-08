<template>
  <div class="services-content">
    
    <transition name="toast-fade">
      <div v-if="toast.visible" class="custom-toast" :class="toast.tipo">
        <i :class="toast.icono"></i>
        <span>{{ toast.mensaje }}</span>
      </div>
    </transition>

    <div class="dashboard-header">
        <div class="header-left">
            <h3 class="panel-title">MÓDULO DE REPORTES</h3>
            <div class="accent-line"></div>
        </div>
        
        <div class="header-right" style="display: flex; gap: 12px;">
            <Button label="Exportar a Excel" icon="pi pi-file-excel" class="btn-success" @click="descargarExcel" />
            <Button label="Descargar PDF" icon="pi pi-file-pdf" class="btn-danger" @click="descargarPDF" />
        </div>
    </div>

    <div class="glass-panel mt-4 mb-4 filter-container">
        <div class="filter-group">
            <div class="field-group">
                <label class="filter-label">Desde:</label>
                <input type="date" v-model="fechas.inicio" class="dark-input date-input">
            </div>
            <div class="field-group">
                <label class="filter-label">Hasta:</label>
                <input type="date" v-model="fechas.fin" class="dark-input date-input">
            </div>
            <Button label="Buscar" icon="pi pi-search" class="btn-primary search-btn" @click="buscarReportes" />
        </div>

        <div class="total-display">
            <span class="total-label">INGRESOS DEL PERIODO:</span>
            <h2 class="gold-text total-value">Bs. {{ totalGenerado }}</h2>
        </div>
    </div>

    <div class="table-container glass-panel">
        <DataTable :value="reportes" :loading="cargando" class="dark-table custom-glass-table" 
                   paginator :rows="10" :rowsPerPageOptions="[10, 20, 50]">
            
            <template #empty>
                <div class="p-5 text-center text-slate-400">
                    <i class="pi pi-search-minus mb-2" style="font-size: 2rem;"></i>
                    <p>No se encontraron ingresos en el rango de fechas seleccionado.</p>
                </div>
            </template>

            <Column header="FECHA REGISTRO" style="width: 20%;">
                <template #body="slotProps">
                    <span class="text-slate-300 font-bold">
                        <i class="pi pi-calendar mr-2 text-blue-400"></i>
                        {{ new Date(slotProps.data.created_at).toLocaleDateString() }}
                    </span>
                </template>
            </Column>

            <Column header="DETALLE DE VENTA" style="width: 35%;">
                <template #body="slotProps">
                    <div class="flex-col">
                        <span class="text-white font-bold">{{ slotProps.data.user?.name || 'Cliente Particular' }}</span>
                        <span class="text-slate-400 text-xs">{{ slotProps.data.servicio?.nombre || 'Venta General' }}</span>
                    </div>
                </template>
            </Column>

            <Column header="BARBERO" style="width: 25%;">
                <template #body="slotProps">
                    <span class="text-slate-300">
                        <i class="pi pi-star-fill text-yellow-500 mr-1" style="font-size: 0.8rem;"></i>
                        {{ slotProps.data.barbero?.name || 'Cualquiera' }}
                    </span>
                </template>
            </Column>

            <Column header="TOTAL COBRADO" style="width: 20%;">
                <template #body="slotProps">
                    <span class="text-green-400 font-black" style="font-size: 1.1rem;">
                        Bs. {{ slotProps.data.monto_cobrado || 0 }}
                    </span>
                </template>
            </Column>
        </DataTable>
    </div>

  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useReportes } from '../../composables/useReportes';

const { 
    reportes, totalGenerado, cargando, fechas, toast, 
    buscarReportes, descargarExcel, descargarPDF 
} = useReportes();

// Al entrar a la pantalla, cargamos los datos por defecto
onMounted(buscarReportes);
</script>

<style scoped>
.services-content { width: 100%; color: #fff;}

/* 🔔 NOTIFICACIONES */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; backdrop-filter: blur(10px); color: #fff; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 10px 30px rgba(0,0,0,0.5);}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border-color: #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border-color: #ef4444; color: #f87171; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

/* 🎯 HEADER */
.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; letter-spacing: 1px; }
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; }

/* 🔍 FILTROS */
.filter-container { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; }
.filter-group { display: flex; gap: 15px; align-items: flex-end; }
.field-group { display: flex; flex-direction: column; gap: 5px; }
.filter-label { font-size: 0.75rem; color: #94a3b8; font-weight: 800; text-transform: uppercase; }
.date-input { width: 160px; height: 42px; border-radius: 8px !important; }

/* 💰 TOTAL BOX */
.total-display { text-align: right; background: rgba(0,0,0,0.25); padding: 10px 25px; border-radius: 12px; border: 1px solid rgba(241, 196, 15, 0.2); }
.total-label { font-size: 0.7rem; color: #94a3b8; font-weight: 900; letter-spacing: 1px; }
.total-value { margin-top: 2px; }

/* 📊 TABLA GLASS */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); }
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important;}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; padding: 1rem !important; }
:deep(.p-paginator) { background: transparent !important; border: none !important; color: #94a3b8 !important; }

/* 🎨 BOTONES */
.btn-primary { background: #1d4ed8 !important; border: none !important; font-weight: bold !important; height: 42px; }
.btn-success { background: rgba(16, 185, 129, 0.15) !important; border: 1px solid #10b981 !important; color: #34d399 !important; font-weight: 900 !important;}
.btn-danger { background: rgba(239, 68, 68, 0.15) !important; border: 1px solid #ef4444 !important; color: #f87171 !important; font-weight: 900 !important;}
.btn-success:hover { background: #10b981 !important; color: #fff !important; }
.btn-danger:hover { background: #ef4444 !important; color: #fff !important; }

/* 👤 UTILIDADES */
.flex-col { display: flex; flex-direction: column; }
.gold-text { color: #F1C40F; text-shadow: 0 0 10px rgba(241, 196, 15, 0.3); }
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; padding: 0.5rem 1rem !important; outline: none; }

/* 🔤 FUERZA DE TIPOGRAFÍA (Respeta los íconos) */
h1, h2, h3, p, span, label, input, :deep(.p-button-label) {
    font-family: 'Segoe UI', Inter, system-ui, -apple-system, sans-serif !important;
}
</style>

<style>
@media print {
    /* Ocultar elementos innecesarios en papel */
    .sidebar, .topbar, .btn-success, .btn-danger, .search-btn, .p-paginator, .custom-toast, .filter-group { 
        display: none !important; 
    }
    
    /* Fondo blanco para el PDF */
    body, .admin-wrapper, .services-content { 
        background: white !important; 
        color: black !important;
    }
    .bg-vignette { display: none !important; }

    /* Ajustar paneles para impresión */
    .glass-panel { 
        background: transparent !important; 
        border: none !important; 
        box-shadow: none !important; 
        padding: 0 !important;
    }

    /* Caja del Total en el PDF */
    .total-display {
        background: #f8fafc !important; 
        border: 2px solid #000 !important;
        color: black !important;
        text-align: center !important;
        margin-bottom: 20px !important;
        padding: 10px !important;
        border-radius: 8px !important;
    }

    /* Texto negro para lectura clara */
    .text-white, .text-slate-300, .text-slate-400, .gold-text, .total-label, .filter-label, .text-green-400 { 
        color: black !important; 
        text-shadow: none !important;
    }
    
    /* Tabla oficial de contabilidad */
    .dark-table, .p-datatable-tbody > tr, .p-datatable-thead > tr > th { 
        color: black !important; 
        border-color: #000 !important;
    }
    .p-datatable-thead > tr > th { 
        background-color: #e2e8f0 !important; 
        font-weight: bold !important; 
        border-bottom: 2px solid black !important;
    }
    .p-datatable-tbody > tr > td { border-bottom: 1px solid #ccc !important; }

    /* Título del documento */
    .panel-title { 
        color: black !important; 
        text-align: center !important; 
        font-size: 26px !important; 
        font-weight: bold !important; 
        margin-bottom: 20px !important;
    }
    .header-left { width: 100% !important; }
    .accent-line { display: none !important; }
}
</style>