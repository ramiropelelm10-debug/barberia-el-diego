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
            <h3 class="panel-title">CARTERA DE CLIENTES</h3>
            <div class="accent-line"></div>
        </div>

        <div class="header-right" style="display: flex; gap: 12px;">
            <Button label="Nuevo Cliente" icon="pi pi-user-plus" class="btn-primary" @click="abrirModalNuevo" />
            <Button label="Actualizar" icon="pi pi-refresh" class="btn-secondary" @click="cargarClientes" />
        </div>
    </div>

    <Dialog v-model:visible="mostrarModalNuevo" header="Registrar Nuevo Cliente" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre Completo <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoCliente.name" class="dark-input" placeholder="Ej: Juan Pérez" />
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Correo Electrónico <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoCliente.email" type="email" class="dark-input" placeholder="correo@ejemplo.com" />
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Teléfono / WhatsApp</label>
                <InputText v-model="nuevoCliente.telefono" class="dark-input" placeholder="77700000" />
            </div>

            <div class="field-group mb-2">
                <label class="font-bold block mb-2">Contraseña <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoCliente.password" type="password" class="dark-input" placeholder="Contraseña de acceso" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalNuevo = false" />
            <Button label="Guardar Cliente" icon="pi pi-check" class="btn-primary" @click="guardarCliente" />
        </template>
    </Dialog>

    <Dialog v-model:visible="mostrarModalEditar" header="Editar Perfil del Cliente" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre Completo <span class="text-red-500">*</span></label>
                <InputText v-model="clienteEditando.name" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Correo Electrónico <span class="text-red-500">*</span></label>
                <InputText v-model="clienteEditando.email" type="email" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Teléfono / WhatsApp</label>
                <InputText v-model="clienteEditando.telefono" class="dark-input" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalEditar = false" />
            <Button label="Actualizar" icon="pi pi-check" class="btn-primary" @click="guardarEdicion" />
        </template>
    </Dialog>

    <div class="table-container glass-panel mt-4">
        <DataTable :value="clientes" :loading="cargando" class="dark-table custom-glass-table" paginator :rows="10" :rowsPerPageOptions="[10, 20, 50]">
            
            <Column header="CLIENTE" style="width: 35%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon"><i class="pi pi-user"></i></div>
                        <div class="service-info">
                            <span class="service-name">{{ slotProps.data?.name || 'Usuario' }}</span>
                            <span class="duration-text"><i class="pi pi-envelope mr-1"></i>{{ slotProps.data?.email || 'Sin correo' }}</span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="TELÉFONO" style="width: 20%;">
                <template #body="slotProps">
                    <span class="text-slate-300">
                        <i class="pi pi-whatsapp mr-2" style="color: #4ade80;"></i>
                        {{ slotProps.data?.persona?.telefono || slotProps.data?.telefono || 'Sin registro' }}
                    </span>
                </template>
            </Column>

            <Column header="MIEMBRO DESDE" style="width: 20%;">
                <template #body="slotProps">
                    <span class="text-slate-400 font-bold" style="font-size: 0.85rem;">
                        <i class="pi pi-calendar mr-1"></i>
                        {{ slotProps.data?.created_at ? new Date(slotProps.data.created_at).toLocaleDateString() : 'N/A' }}
                    </span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 25%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <Button icon="pi pi-history" class="btn-icon-history" v-tooltip.top="'Ver Historial'" @click="verHistorial" />
                        <Button icon="pi pi-pencil" class="btn-icon-edit" v-tooltip.top="'Editar'" @click="abrirModalEditar(slotProps.data)" />
                        <Button icon="pi pi-trash" class="btn-icon-delete" v-tooltip.top="'Eliminar'" @click="eliminarCliente(slotProps.data.id)" />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useClientes } from '../../composables/useClientes';

const { 
    clientes, cargando, toast, 
    mostrarModalNuevo, nuevoCliente, 
    mostrarModalEditar, clienteEditando,
    cargarClientes, abrirModalNuevo, guardarCliente,
    abrirModalEditar, guardarEdicion, eliminarCliente, verHistorial
} = useClientes();

onMounted(cargarClientes);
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
:deep(.custom-glass-table .p-datatable-tbody > tr:hover) { background: rgba(116, 172, 223, 0.08) !important; transition: background 0.3s ease; }

/* 👤 CELDA INFO */
.service-cell { display: flex; align-items: center; gap: 15px; }
.service-icon { background: rgba(116, 172, 223, 0.15); color: #fff; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(116, 172, 223, 0.3); }
.service-info { display: flex; flex-direction: column; gap: 2px; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.duration-text { color: #94a3b8; font-size: 0.8rem; }

/* 🛠️ BOTONES DE ACCIÓN DINÁMICOS */
.action-buttons { display: flex; gap: 8px; }
:deep(.btn-icon-history) { background: rgba(56, 189, 248, 0.15) !important; color: #38bdf8 !important; border: 1px solid rgba(56, 189, 248, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-edit) { background: rgba(245, 158, 11, 0.15) !important; color: #f59e0b !important; border: 1px solid rgba(245, 158, 11, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #f87171 !important; border: 1px solid rgba(239, 68, 68, 0.3) !important; width: 35px !important; height: 35px !important; }
:deep(.btn-icon-history:hover), :deep(.btn-icon-edit:hover), :deep(.btn-icon-delete:hover) { transform: scale(1.1); filter: brightness(1.2); }

/* UTILIDADES Y FORMULARIOS */
.field-group { display: flex; flex-direction: column; align-items: flex-start; width: 100%; }
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; border-radius: 8px !important; width: 100% !important; padding: 0.75rem !important; outline: none; }
.dark-input:focus { border-color: #74ACDF !important; box-shadow: 0 0 0 0.2rem rgba(116, 172, 223, 0.2) !important; }

/* 🔤 FUERZA DE TIPOGRAFÍA CORREGIDA */
:deep(.p-dialog), :deep(.p-dialog-title), .dark-form label, .dark-input, :deep(.p-button-label) {
    font-family: 'Segoe UI', Inter, system-ui, -apple-system, sans-serif !important;
}
:deep(.p-dialog-header), :deep(.p-dialog-content), :deep(.p-dialog-footer) { background: #0f172a !important; color: #fff !important; }
</style>