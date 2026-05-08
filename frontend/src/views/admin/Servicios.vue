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
            <h3 class="panel-title">CATÁLOGO DE SERVICIOS</h3>
            <div class="accent-line"></div>
        </div>

        <div class="header-right" style="display: flex; gap: 12px;">
            <Button label="Nuevo Servicio" icon="pi pi-plus" class="btn-primary" @click="abrirModalNuevo" />
            <Button label="Actualizar" icon="pi pi-refresh" class="btn-secondary" @click="cargarServicios" />
        </div>
    </div>

    <Dialog v-model:visible="mostrarModalNuevo" header="Crear Nuevo Servicio" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre del Servicio <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoServicio.nombre" class="dark-input" placeholder="Ej: Corte Degradado" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Precio (Bs.) <span class="text-red-500">*</span></label>
               <InputText type="number" step="0.01" v-model="nuevoServicio.precio" class="dark-input" placeholder="0.00" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Duración (Minutos) <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoServicio.duracion" class="dark-input" placeholder="Ej: 30" />
            </div>
            <div class="field-group mb-2">
                <label class="font-bold block mb-2">Descripción</label>
                <Textarea v-model="nuevoServicio.descripcion" rows="3" class="dark-input" placeholder="Breve descripción del servicio..." />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalNuevo = false" />
            <Button label="Guardar Servicio" icon="pi pi-check" class="btn-primary" @click="guardarServicio" />
        </template>
    </Dialog>

    <Dialog v-model:visible="mostrarModalEditar" header="Editar Servicio" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre del Servicio</label>
                <InputText v-model="servicioEditando.nombre" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Precio (Bs.)</label>
               <InputText type="number" step="0.01" v-model="servicioEditando.precio" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Duración (Minutos)</label>
                <InputText v-model="servicioEditando.duracion" class="dark-input" />
            </div>
            <div class="field-group mb-2">
                <label class="font-bold block mb-2">Descripción</label>
                <Textarea v-model="servicioEditando.descripcion" rows="3" class="dark-input" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalEditar = false" />
            <Button label="Actualizar Cambios" icon="pi pi-check" class="btn-primary" @click="guardarEdicion" />
        </template>
    </Dialog>

    <div class="table-container glass-panel mt-4">
        <DataTable :value="servicios" :loading="cargando" class="dark-table custom-glass-table"
                   paginator :rows="5" :rowsPerPageOptions="[5, 10, 20]">
            
            <Column header="SERVICIO" style="width: 40%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon">
                            <i class="pi pi-scissors"></i>
                        </div>
                        <div class="service-info">
                            <span class="service-name">{{ slotProps.data.nombre }}</span>
                            <span class="description-text">{{ slotProps.data.descripcion || 'Sin descripción' }}</span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="DURACIÓN" style="width: 20%;">
                <template #body="slotProps">
                    <div class="flex-align-center text-slate-300">
                        <i class="pi pi-clock mr-2 icon-blue"></i>
                        <span>{{ slotProps.data.duracion }} min</span>
                    </div>
                </template>
            </Column>

            <Column header="PRECIO" style="width: 20%;">
                <template #body="slotProps">
                    <span class="gold-text font-bold">Bs. {{ slotProps.data.precio }}</span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 20%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <Button icon="pi pi-pencil" class="btn-icon-edit" @click="abrirModalEditar(slotProps.data)" />
                        <Button icon="pi pi-trash" class="btn-icon-delete" @click="eliminarServicio(slotProps.data.id)" />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useServicios } from '../../composables/useServicios';

const { 
    servicios, cargando, toast, 
    mostrarModalNuevo, nuevoServicio, 
    mostrarModalEditar, servicioEditando,
    cargarServicios, abrirModalNuevo, guardarServicio,
    abrirModalEditar, guardarEdicion, eliminarServicio 
} = useServicios();

onMounted(cargarServicios);
</script>

<style scoped>
.services-content { width: 100%; color: #fff; }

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

/* 🔘 BOTONES */
.btn-primary { background: #1d4ed8 !important; border: none !important; border-radius: 8px !important; font-weight: 700 !important; box-shadow: 0 4px 15px rgba(29, 78, 216, 0.4); }
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; border-radius: 8px !important; }

/* 📊 TABLA GLASSMOPHISM */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); }
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important;}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; padding: 1rem !important; }
:deep(.p-paginator) { background: transparent !important; border: none !important; color: #94a3b8 !important; padding: 1rem 0 0 0 !important;}

/* 👤 CELDA SERVICIO */
.service-cell { display: flex; align-items: center; gap: 15px; }
.service-icon { background: rgba(116, 172, 223, 0.15); color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(116, 172, 223, 0.3); }
.service-info { display: flex; flex-direction: column; gap: 2px; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.description-text { color: #94a3b8; font-size: 0.8rem; }
.icon-blue { color: #74ACDF; }
.gold-text { color: #F1C40F; text-shadow: 0 0 8px rgba(241, 196, 15, 0.3); }

/* 📝 FORMULARIOS MODAL */
.field-group { display: flex; flex-direction: column; align-items: flex-start; width: 100%; }
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; border-radius: 8px !important; width: 100% !important; }
:deep(.p-dialog-header), :deep(.p-dialog-content), :deep(.p-dialog-footer) { background: #0f172a !important; color: #fff !important; }

/* 🛠️ ACCIONES */
.action-buttons { display: flex; gap: 8px; }
:deep(.btn-icon-edit) { background: rgba(245, 158, 11, 0.15) !important; color: #f59e0b !important; border: 1px solid rgba(245, 158, 11, 0.3) !important; }
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: 1px solid rgba(239, 68, 68, 0.3) !important; }
:deep(.btn-icon-edit:hover), :deep(.btn-icon-delete:hover) { transform: scale(1.1); filter: brightness(1.2); }

/* UTILIDADES */
.flex-align-center { display: flex; align-items: center; }
.mr-2 { margin-right: 0.5rem; }

/* 🔤 FUENTE MODERNA PARA LOS MODALES Y FORMULARIOS (LA CORRECCIÓN) */
:deep(.p-dialog), 
:deep(.p-dialog-title), 
.dark-form label, 
.dark-input, 
:deep(.p-inputtext),
:deep(.p-inputnumber-input),
:deep(.p-button) {
    font-family: 'Segoe UI', Inter, system-ui, -apple-system, sans-serif !important;
}

/* Quitar el borde blanco raro al hacer clic (focus) */
:deep(.p-inputtext:enabled:focus) {
    box-shadow: 0 0 0 0.2rem rgba(116, 172, 223, 0.2) !important;
    border-color: #74ACDF !important;
}
</style>