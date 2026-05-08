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
            <h3 class="panel-title">NÓMINA DE BARBEROS</h3>
            <div class="accent-line"></div>
        </div>

        <div class="header-right" style="display: flex; gap: 12px;">
            <Button label="Fichar Barbero" icon="pi pi-plus" class="btn-primary" @click="abrirModalNuevo" />
            <Button label="Actualizar" icon="pi pi-refresh" class="btn-secondary" @click="cargarBarberos" />
        </div>
    </div>

    <Dialog v-model:visible="mostrarModalNuevo" header="Fichar Nuevo Barbero" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre Completo <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoBarbero.name" class="dark-input" placeholder="Ej: Lionel Messi" />
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Correo Electrónico <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoBarbero.email" type="email" class="dark-input" placeholder="correo@ejemplo.com" />
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Teléfono / WhatsApp</label>
                <InputText v-model="nuevoBarbero.telefono" class="dark-input" placeholder="77788899" />
            </div>

            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Especialidad <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoBarbero.specialty" class="dark-input" placeholder="Ej: Fade & Barba" />
            </div>

            <div class="field-group mb-2">
                <label class="font-bold block mb-2">Contraseña Inicial <span class="text-red-500">*</span></label>
                <InputText v-model="nuevoBarbero.password" type="password" class="dark-input" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalNuevo = false" />
            <Button label="Guardar Barbero" icon="pi pi-check" class="btn-primary" @click="guardarBarbero" />
        </template>
    </Dialog>

    <Dialog v-model:visible="mostrarModalEditar" header="Editar Perfil" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form mt-2">
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Nombre Completo</label>
                <InputText v-model="barberoEditando.name" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Correo Electrónico</label>
                <InputText v-model="barberoEditando.email" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Teléfono / WhatsApp</label>
                <InputText v-model="barberoEditando.telefono" class="dark-input" />
            </div>
            <div class="field-group mb-4">
                <label class="font-bold block mb-2">Especialidad</label>
                <InputText v-model="barberoEditando.specialty" class="dark-input" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="mostrarModalEditar = false" />
            <Button label="Actualizar" icon="pi pi-check" class="btn-primary" @click="guardarEdicion" />
        </template>
    </Dialog>

    <div class="table-container glass-panel mt-4">
        <DataTable :value="barberos" :loading="cargando" class="dark-table custom-glass-table"
                   paginator :rows="5" :rowsPerPageOptions="[5, 10, 20, 50]">
            
            <Column header="#" style="width: 5%;">
                <template #body="slotProps">
                    <span style="color: #74ACDF; font-weight: bold;">{{ slotProps.index + 1 }}</span>
                </template>
            </Column>
            
            <Column header="BARBERO" style="width: 40%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon"><i class="pi pi-star-fill" style="color: #F1C40F;"></i></div>
                        <div class="service-info">
                            <span class="service-name">{{ slotProps.data.name }}</span>
                            <span class="duration-text">
                              <i class="pi pi-envelope"></i>
                              {{ slotProps.data.email }}
                            </span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="ESPECIALIDAD" style="width: 30%;">
                <template #body="slotProps">
                    <span class="badge-specialty">
                        {{ slotProps.data.specialty || 'General' }}
                    </span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 25%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <Button icon="pi pi-pencil" class="btn-icon-edit" @click="abrirModalEditar(slotProps.data)" />
                        <Button icon="pi pi-trash" class="btn-icon-delete" @click="eliminarBarbero(slotProps.data.id)" />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useBarberos } from '../../composables/useBarberos';

const { 
    barberos, cargando, toast, 
    mostrarModalNuevo, nuevoBarbero, 
    mostrarModalEditar, barberoEditando,
    cargarBarberos, abrirModalNuevo, guardarBarbero,
    abrirModalEditar, guardarEdicion, eliminarBarbero 
} = useBarberos();

onMounted(cargarBarberos);
</script>

<style scoped>
.services-content { width: 100%; color: #fff; }

/* 🔔 NOTIFICACIONES */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

/* 🎯 HEADER */
.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; color: #fff; letter-spacing: 1px;}
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; }

/* 🔘 BOTONES */
.btn-primary { background: #1d4ed8 !important; border: none !important; border-radius: 8px !important; font-weight: 700 !important; box-shadow: 0 4px 15px rgba(29, 78, 216, 0.4); }
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; border-radius: 8px !important; }

/* 📝 MODALES (ESTRUCTURA VERTICAL) */
:deep(.p-dialog-header), :deep(.p-dialog-content), :deep(.p-dialog-footer) { background: #0f172a !important; color: #fff !important; }
.field-group { display: flex; flex-direction: column; align-items: flex-start; width: 100%; }
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; border-radius: 8px !important; padding: 0.8rem !important; width: 100% !important; }

/* 📊 TABLA GLASS */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); }
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; padding: 1rem !important; }
:deep(.p-paginator) { background: transparent !important; border: none !important; color: #94a3b8 !important; }

/* 👤 CELDA BARBERO */
.service-cell { display: flex; align-items: center; gap: 15px; }
.service-icon { background: rgba(116, 172, 223, 0.1); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
.service-info { display: flex; flex-direction: column; gap: 4px; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.duration-text { color: #94a3b8; font-size: 0.8rem; display: flex; align-items: center; gap: 6px; }

/* 🏷️ ESPECIALIDAD */
.badge-specialty { background: rgba(241, 196, 15, 0.1); color: #F1C40F; border: 1px solid rgba(241, 196, 15, 0.3); padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.75rem; font-weight: 700; }

/* 🛠️ ACCIONES */
.action-buttons { display: flex; gap: 8px; }
:deep(.btn-icon-edit) { background: rgba(245, 158, 11, 0.15) !important; color: #f59e0b !important; border: 1px solid rgba(245, 158, 11, 0.3) !important; }
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: 1px solid rgba(239, 68, 68, 0.3) !important; }
</style>