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
            <h3 class="panel-title">GESTIÓN DE RESERVAS</h3>
            <div class="accent-line"></div>
        </div>

        <div class="header-right" style="display: flex; gap: 12px;">
            <Button label="Nueva Reserva" icon="pi pi-plus" class="btn-primary" @click="abrirModalNuevo" />
            <Button label="Actualizar" icon="pi pi-refresh" class="btn-secondary" @click="cargarReservas" />
        </div>
    </div>

    <Dialog v-model:visible="mostrarModalNuevo" header="Agendar Nueva Cita" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Cliente <span class="text-red-500">*</span></label>
                <select v-model="nuevaReserva.user_id" class="dark-input custom-select">
                    <option value="" disabled>Selecciona un cliente</option>
                    <option v-for="cliente in clientesDisponibles" :key="cliente.id" :value="cliente.id">
                        {{ cliente.name }}
                    </option>
                </select>
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Barbero</label>
                <select v-model="nuevaReserva.barbero_id" class="dark-input custom-select">
                    <option value="">Cualquier barbero disponible</option>
                    <option v-for="barbero in barberosDisponibles" :key="barbero.id" :value="barbero.id">
                        {{ barbero.name }}
                    </option>
                </select>
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Servicio <span class="text-red-500">*</span></label>
                <select v-model="nuevaReserva.servicio_id" class="dark-input custom-select">
                    <option value="" disabled>Elige un servicio</option>
                    <option v-for="servicio in serviciosDisponibles" :key="servicio.id" :value="servicio.id">
                        {{ servicio.nombre }} (Bs. {{ servicio.precio }})
                    </option>
                </select>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;" class="mb-4">
                <div class="field-group">
                    <label class="font-bold block mb-2">Fecha <span class="text-red-500">*</span></label>
                    <InputText type="date" v-model="nuevaReserva.fecha" class="dark-input" />
                </div>
                <div class="field-group">
                    <label class="font-bold block mb-2">Hora Exacta <span class="text-red-500">*</span></label>
                    <select v-model="nuevaReserva.hora" class="dark-input custom-select">
                        <option value="" disabled>--:--</option>
                        <option value="09:00:00">09:00</option>
                        <option value="10:00:00">10:00</option>
                        <option value="11:00:00">11:00</option>
                        <option value="12:00:00">12:00</option>
                        <option value="13:00:00">13:00</option>
                        <option value="14:00:00">14:00</option>
                        <option value="15:00:00">15:00</option>
                        <option value="16:00:00">16:00</option>
                        <option value="17:00:00">17:00</option>
                        <option value="18:00:00">18:00</option>
                        <option value="19:00:00">19:00</option>
                        <option value="20:00:00">20:00</option>
                        <option value="21:00:00">21:00</option>
                    </select>
                </div>
            </div>

        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalNuevo = false" />
            <Button label="Agendar Cita" icon="pi pi-calendar-plus" class="btn-primary" @click="guardarReserva" />
        </template>
    </Dialog>

    <div class="table-container glass-panel mt-4">
        <DataTable :value="reservas" :loading="cargando" class="dark-table custom-glass-table" paginator :rows="10" :rowsPerPageOptions="[10, 20, 50]">
            <Column header="FECHA Y HORA" style="width: 20%;">
                <template #body="slotProps">
                    <div class="flex-align-center">
                        <i class="pi pi-calendar mr-2 icon-blue"></i>
                        <div class="flex-col">
                            <span class="font-bold text-white">{{ slotProps.data.fecha || 'Sin Fecha' }}</span>
                            <span class="gold-text font-bold" style="font-size: 0.85rem;">{{ slotProps.data.hora || '--:--' }}</span>
                        </div>
                    </div>
                </template>
            </Column>
            <Column header="CLIENTE" style="width: 25%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon"><i class="pi pi-user"></i></div>
                        <div class="service-info">
                            <span class="service-name">{{ slotProps.data.user ? slotProps.data.user.name : 'Cliente Anónimo' }}</span>
                        </div>
                    </div>
                </template>
            </Column>
            <Column header="BARBERO / SERVICIO" style="width: 25%;">
                <template #body="slotProps">
                    <div class="service-info">
                        <span class="service-name" style="color: #cbd5e1;">
                            <i class="pi pi-star-fill" style="color: #F1C40F; font-size: 0.7rem; margin-right: 4px;"></i>
                            {{ slotProps.data.barbero ? slotProps.data.barbero.name : 'Cualquiera' }}
                        </span>
                        <span class="description-text">{{ slotProps.data.servicio ? slotProps.data.servicio.nombre : 'Servicio General' }}</span>
                    </div>
                </template>
            </Column>
            <Column header="ESTADO" style="width: 15%;">
                <template #body="slotProps">
                    <span :class="['badge-status', getStatusClass(slotProps.data.estado)]">
                        {{ slotProps.data.estado ? slotProps.data.estado.toUpperCase() : 'PENDIENTE' }}
                    </span>
                </template>
            </Column>
            <Column header="ACCIONES" style="width: 15%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <template v-if="!slotProps.data.estado || slotProps.data.estado === 'pendiente'">
                            <Button icon="pi pi-check" class="btn-icon-success" v-tooltip.top="'Confirmar Reserva'" @click="cambiarEstado(slotProps.data.id, 'confirmada')" />
                            <Button icon="pi pi-times" class="btn-icon-delete" v-tooltip.top="'Cancelar Reserva'" @click="cambiarEstado(slotProps.data.id, 'cancelada')" />
                        </template>
                        <template v-else-if="slotProps.data.estado === 'confirmada'">
                            <Button icon="pi pi-check-circle" class="btn-icon-complete" v-tooltip.top="'Marcar como Completada'" @click="cambiarEstado(slotProps.data.id, 'completada')" />
                            <Button icon="pi pi-times" class="btn-icon-delete" v-tooltip.top="'Cancelar Cita'" @click="cambiarEstado(slotProps.data.id, 'cancelada')" />
                        </template>
                        <Button icon="pi pi-trash" class="btn-icon-dark" v-tooltip.top="'Eliminar Registro'" @click="eliminarReserva(slotProps.data.id)" />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useReservas } from '../../composables/useReservas';

const { 
    reservas, cargando, toast, 
    mostrarModalNuevo, nuevaReserva, 
    clientesDisponibles, barberosDisponibles, serviciosDisponibles,
    cargarReservas, abrirModalNuevo, guardarReserva, cambiarEstado, eliminarReserva 
} = useReservas();

onMounted(cargarReservas);

const getStatusClass = (estado) => {
    if (!estado) return 'status-pendiente';
    switch(estado.toLowerCase()) {
        case 'confirmada': return 'status-confirmado';
        case 'completada': return 'status-completado';
        case 'cancelada': return 'status-cancelado';
        default: return 'status-pendiente';
    }
};
</script>

<style scoped>
.services-content { width: 100%; color: #fff; }

/* 🔔 NOTIFICACIONES */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; backdrop-filter: blur(10px); color: #fff; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 10px 30px rgba(0,0,0,0.5);}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border-color: #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border-color: #ef4444; color: #f87171; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

/* 🎯 HEADER Y BOTONES */
.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; letter-spacing: 1px; }
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; }
.btn-primary { background: #1d4ed8 !important; color: #ffffff !important; border: none !important; border-radius: 8px !important; font-weight: 700 !important; box-shadow: 0 4px 15px rgba(29, 78, 216, 0.4); }
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; border-radius: 8px !important; }

/* 📊 TABLA GLASS */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); }
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important;}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; padding: 1rem !important; }
:deep(.p-paginator) { background: transparent !important; border: none !important; color: #94a3b8 !important; }

/* 👤 CELDA INFO */
.service-cell { display: flex; align-items: center; gap: 15px; }
.service-icon { background: rgba(116, 172, 223, 0.15); color: #fff; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(116, 172, 223, 0.3); }
.service-info { display: flex; flex-direction: column; gap: 2px; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.description-text { color: #94a3b8; font-size: 0.8rem; }
.icon-blue { color: #74ACDF; }
.gold-text { color: #F1C40F; }

/* 🏷️ BADGES DE ESTADOS */
.badge-status { padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.7rem; font-weight: 800; display: inline-block; letter-spacing: 0.5px; }
.status-pendiente { background: rgba(245, 158, 11, 0.15); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3); }
.status-confirmado { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.3); }
.status-completado { background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); }
.status-cancelado { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }

/* 🛠️ BOTONES DE ACCIÓN DINÁMICOS */
.action-buttons { display: flex; gap: 8px; }
:deep(.btn-icon-success) { background: rgba(56, 189, 248, 0.15) !important; color: #38bdf8 !important; border: 1px solid rgba(56, 189, 248, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-complete) { background: rgba(16, 185, 129, 0.15) !important; color: #10b981 !important; border: 1px solid rgba(16, 185, 129, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #f87171 !important; border: 1px solid rgba(239, 68, 68, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-dark) { background: rgba(148, 163, 184, 0.1) !important; color: #94a3b8 !important; border: 1px solid rgba(148, 163, 184, 0.2) !important; width: 35px !important; height: 35px !important; }

/* UTILIDADES Y SELECT NATIVO */
.flex-align-center { display: flex; align-items: center; }
.flex-col { display: flex; flex-direction: column; }
.mr-2 { margin-right: 0.5rem; }
.field-group { display: flex; flex-direction: column; align-items: flex-start; width: 100%; }

/* Estilos para el select nativo y los inputs */
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; border-radius: 8px !important; width: 100% !important; padding: 0.75rem !important; outline: none; }
.custom-select { appearance: none; -webkit-appearance: none; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2374ACDF%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto; cursor: pointer; }
.custom-select option { background: #0f172a; color: #fff; padding: 10px; }
.custom-select:focus, .dark-input:focus { border-color: #74ACDF !important; box-shadow: 0 0 0 0.2rem rgba(116, 172, 223, 0.2) !important; }

/* 🔤 FUERZA DE TIPOGRAFÍA CORREGIDA (Evita romper PrimeIcons) */
:deep(.p-dialog), :deep(.p-dialog-title), .dark-form label, .dark-input, .custom-select, :deep(.p-button-label) {
    font-family: 'Segoe UI', Inter, system-ui, -apple-system, sans-serif !important;
}
:deep(.p-dialog-header), :deep(.p-dialog-content), :deep(.p-dialog-footer) { background: #0f172a !important; color: #fff !important; }
</style>