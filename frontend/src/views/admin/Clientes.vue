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

        <div class="header-right" style="display: flex; gap: 10px;">
            <Button label="Nuevo Cliente" icon="pi pi-plus" class="btn-primary" @click="abrirModalNuevo" />
            <Button label="Actualizar Tablero" icon="pi pi-refresh" class="btn-secondary" @click="cargarClientes" />
        </div>
    </div>

    <Dialog v-model:visible="mostrarModalNuevo" header="Fichar Nuevo Cliente" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form">
            <div class="field mt-3">
                <label for="name">Nombre Completo <span class="text-red-500">*</span></label>
                <InputText id="name" v-model="nuevoCliente.name" class="dark-input" autocomplete="off" placeholder="Ej: Juan Pérez" />
            </div>
            <div class="field mt-3">
                <label for="email">Correo Electrónico <span class="text-red-500">*</span></label>
                <InputText id="email" type="email" v-model="nuevoCliente.email" class="dark-input" autocomplete="off" />
            </div>
            <div class="field mt-3">
                <label for="telefono">Teléfono / WhatsApp</label>
                <InputText id="telefono" v-model="nuevoCliente.telefono" class="dark-input" autocomplete="off" />
            </div>
            <div class="field mt-3">
                <label for="password">Contraseña Inicial <span class="text-red-500">*</span></label>
                <InputText id="password" type="password" v-model="nuevoCliente.password" class="dark-input" autocomplete="new-password" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="cerrarModalNuevo" />
            <Button label="Guardar Cliente" icon="pi pi-check" class="btn-primary" @click="guardarCliente" />
        </template>
    </Dialog>

    <Dialog v-model:visible="mostrarModalEditar" header="Editar Información" :modal="true" class="dark-dialog" :style="{ width: '450px' }">
        <div class="p-fluid dark-form">
            <div class="field mt-3">
                <label for="edit-name">Nombre Completo <span class="text-red-500">*</span></label>
                <InputText id="edit-name" v-model="clienteEditando.name" class="dark-input" autocomplete="off" />
            </div>
            <div class="field mt-3">
                <label for="edit-email">Correo Electrónico <span class="text-red-500">*</span></label>
                <InputText id="edit-email" type="email" v-model="clienteEditando.email" class="dark-input" autocomplete="off" />
            </div>
            <div class="field mt-3">
                <label for="edit-telefono">Teléfono / WhatsApp</label>
                <InputText id="edit-telefono" v-model="clienteEditando.telefono" class="dark-input" autocomplete="off" />
            </div>
        </div>
        <template #footer>
            <Button label="Cancelar" icon="pi pi-times" class="btn-secondary" text @click="cerrarModalEditar" />
            <Button label="Guardar Cambios" icon="pi pi-check" class="btn-primary" @click="guardarEdicion" />
        </template>
    </Dialog>

    <div class="table-container glass-panel mt-4">
        <DataTable :value="clientes" :loading="cargando" class="dark-table custom-glass-table"
                   paginator :rows="5" :rowsPerPageOptions="[5, 10, 20, 50]">
            
            <Column header="#" style="width: 5%;">
                <template #body="slotProps">
                    <span style="color: #74ACDF; font-weight: bold;">{{ slotProps.index + 1 }}</span>
                </template>
            </Column>
            
            <Column header="CLIENTE" style="width: 30%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon"><i class="pi pi-user"></i></div>
                        <div class="service-info">
                            <span class="service-name">{{ slotProps.data.name }}</span>
                            <span class="duration-text" style="font-size: 0.8rem;"><i class="pi pi-envelope" style="margin-right: 4px;"></i>{{ slotProps.data.email }}</span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="TELÉFONO" style="width: 20%;">
                <template #body="slotProps">
                    <span style="color: #e2e8f0; font-weight: 500;">
                        <i class="pi pi-phone" style="margin-right: 5px; color: #74ACDF; font-size: 0.8rem;"></i>
                        {{ slotProps.data.telefono || 'No registrado' }}
                    </span>
                </template>
            </Column>

            <Column header="MIEMBRO DESDE" style="width: 25%;">
                <template #body="slotProps">
                    <span class="price-text">
                        <i class="pi pi-calendar-plus" style="margin-right: 5px; font-size: 0.9rem;"></i>
                        {{ slotProps.data.created_at ? slotProps.data.created_at.substring(0, 10) : 'Desconocido' }}
                    </span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 20%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <Button icon="pi pi-pencil" class="btn-icon-edit" v-tooltip.top="'Editar información'" @click="abrirModalEditar(slotProps.data)" />
                        <Button icon="pi pi-history" class="btn-icon-complete" v-tooltip.top="'Ver historial'" @click="verHistorial" />
                        <Button icon="pi pi-trash" class="btn-icon-delete" v-tooltip.top="'Eliminar cliente'" @click="eliminarCliente(slotProps.data.id)" />
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../api/axios'; 

const clientes = ref([]);
const cargando = ref(true);

const mostrarModalNuevo = ref(false);
const nuevoCliente = ref({ name: '', email: '', telefono: '', password: '' });

// ⚽ Variables para Editar
const mostrarModalEditar = ref(false);
const clienteEditando = ref({ id: null, name: '', email: '', telefono: '' });

const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
const mostrarNotificacion = (mensaje, tipo) => {
    let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-info-circle';
    if(tipo === 'error') icono = 'pi pi-times-circle';
    toast.value = { visible: true, mensaje, tipo, icono };
    setTimeout(() => { toast.value.visible = false; }, 3000);
};

const cargarClientes = async () => {
  cargando.value = true;
  try {
    const res = await api.get('/clientes');
    clientes.value = res.data; 
  } catch (e) {
    mostrarNotificacion("Error al conectar con la base de datos", "error");
  } finally {
    cargando.value = false;
  }
};

onMounted(cargarClientes);

// 📝 Lógica NUEVO Cliente
const abrirModalNuevo = () => {
    nuevoCliente.value = { name: '', email: '', telefono: '', password: '' };
    mostrarModalNuevo.value = true;
};
const cerrarModalNuevo = () => { mostrarModalNuevo.value = false; };
const guardarCliente = async () => {
    if (!nuevoCliente.value.name || !nuevoCliente.value.email || !nuevoCliente.value.password) {
        mostrarNotificacion("Llena los campos obligatorios.", "error"); return;
    }
    try {
        await api.post('/clientes', nuevoCliente.value);
        mostrarNotificacion("¡Cliente registrado!", "success");
        cerrarModalNuevo();
        cargarClientes(); 
    } catch (error) {
        mostrarNotificacion("Error al registrar. Revisa los datos.", "error");
    }
};

// ✏️ Lógica EDITAR Cliente
const abrirModalEditar = (cliente) => {
    // Copiamos los datos del cliente seleccionado al formulario de edición
    clienteEditando.value = { ...cliente };
    mostrarModalEditar.value = true;
};
const cerrarModalEditar = () => { mostrarModalEditar.value = false; };
const guardarEdicion = async () => {
    if (!clienteEditando.value.name || !clienteEditando.value.email) {
        mostrarNotificacion("Nombre y correo son obligatorios.", "error"); return;
    }
    try {
        await api.put(`/clientes/${clienteEditando.value.id}`, clienteEditando.value);
        mostrarNotificacion("¡Datos actualizados correctamente!", "success");
        cerrarModalEditar();
        cargarClientes();
    } catch (error) {
        mostrarNotificacion("Error al actualizar.", "error");
    }
};

// 🗑️ Lógica ELIMINAR Cliente
const eliminarCliente = async (id) => {
    // Pedimos confirmación antes de sacar la tarjeta roja
    if(confirm("¿Estás seguro de querer eliminar este cliente? Esta acción no se puede deshacer.")) {
        try {
            await api.delete(`/clientes/${id}`);
            mostrarNotificacion("Cliente eliminado del sistema.", "success");
            cargarClientes();
        } catch (error) {
            mostrarNotificacion("Error al eliminar el cliente.", "error");
        }
    }
};

// 🕒 Lógica HISTORIAL
const verHistorial = () => {
    mostrarNotificacion("El módulo de historial estará disponible próximamente 🚀", "success");
};
</script>

<style scoped>
/* (MANTÉN TODOS TUS ESTILOS ANTERIORES AQUÍ. Solo agregaré la clase para el botón naranja de Editar) */
.services-content { width: 100%; color: #fff; }
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; }
.custom-toast i { font-size: 1.5rem; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.header-left { display: flex; flex-direction: column; }
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; color: #fff; letter-spacing: 1px;}
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; }
.btn-primary { background: #1d4ed8 !important; border: none !important; color: #fff !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; box-shadow: 0 4px 15px rgba(29, 78, 216, 0.4); transition: transform 0.2s;}
.btn-primary:hover { transform: translateY(-2px); }

:deep(.dark-dialog .p-dialog-header) { background: #0f172a !important; color: #fff !important; border-bottom: 1px solid rgba(116, 172, 223, 0.2); padding: 1.5rem;}
:deep(.dark-dialog .p-dialog-content) { background: #0f172a !important; color: #cbd5e1 !important; padding: 1.5rem;}
:deep(.dark-dialog .p-dialog-footer) { background: #0f172a !important; border-top: 1px solid rgba(116, 172, 223, 0.2); padding: 1rem 1.5rem;}
.dark-form label { color: #cbd5e1; font-weight: 600; font-size: 0.9rem; margin-bottom: 0.5rem; display: block;}
.dark-input { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; padding: 0.8rem !important; border-radius: 8px !important;}
.dark-input:focus { border-color: #74ACDF !important; box-shadow: 0 0 0 2px rgba(116, 172, 223, 0.2) !important; }

.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; border: none !important; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { padding: 1rem !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(116, 172, 223, 0.05) !important; }

:deep(.p-paginator) { background: transparent !important; border: none !important; color: #cbd5e1 !important; padding: 1rem 0 0 0 !important; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page) { background: transparent !important; color: #cbd5e1 !important; border-radius: 8px !important; margin: 0 0.2rem; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page.p-highlight) { background: rgba(116, 172, 223, 0.2) !important; color: #74ACDF !important; font-weight: bold !important; border: 1px solid rgba(116, 172, 223, 0.4) !important;}
:deep(.p-paginator .p-paginator-first), :deep(.p-paginator .p-paginator-prev), :deep(.p-paginator .p-paginator-next), :deep(.p-paginator .p-paginator-last) { color: #cbd5e1 !important; background: transparent !important; }
:deep(.p-paginator .p-paginator-first:hover), :deep(.p-paginator .p-paginator-prev:hover), :deep(.p-paginator .p-paginator-next:hover), :deep(.p-paginator .p-paginator-last:hover), :deep(.p-paginator .p-paginator-pages .p-paginator-page:hover:not(.p-highlight)) { background: rgba(255, 255, 255, 0.1) !important; color: #fff !important; }

.service-cell { display: flex; align-items: center; gap: 1.2rem; }
.service-icon { background: rgba(116, 172, 223, 0.1); color: #74ACDF; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;}
.service-info { display: flex; flex-direction: column; color: #fff; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.duration-text { color: #cbd5e1; font-size: 0.9rem; font-weight: 500; }
.action-buttons { display: flex; gap: 0.5rem; }

/* ⚽ ESTILOS DE LOS 3 BOTONES DE ACCIÓN */
:deep(.btn-icon-complete) { background: rgba(59, 130, 246, 0.15) !important; color: #3b82f6 !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-edit) { background: rgba(245, 158, 11, 0.15) !important; color: #f59e0b !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;} /* Naranja para editar */

:deep(.btn-icon-complete:hover), :deep(.btn-icon-delete:hover), :deep(.btn-icon-edit:hover) { transform: scale(1.1); transition: transform 0.2s; }
</style>