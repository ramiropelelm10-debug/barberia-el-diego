<template>
  <div class="services-content">
    
    <transition name="toast-fade">
      <div v-if="toast.visible" class="custom-toast" :class="toast.tipo">
        <i :class="toast.icono"></i>
        <span>{{ toast.mensaje }}</span>
      </div>
    </transition>

    <div v-if="animacionGol" class="gol-overlay">
        <div class="pelota-animada">⚽</div>
        <h1 class="texto-gol">¡ELIMINADO AL ÁNGULO!</h1>
    </div>

    <div class="dashboard-header">
        <div class="header-left">
            <h3 class="panel-title">{{ viendoPapelera ? 'PAPELERA DE RECICLAJE' : 'CATÁLOGO DE SERVICIOS' }}</h3>
            <div class="accent-line" :style="viendoPapelera ? 'background-color: #ef4444;' : ''"></div>
        </div>

        <div class="header-right" style="display: flex; gap: 10px;">
            <Button 
                :label="viendoPapelera ? 'Ver Activos' : 'Ver Papelera'" 
                :icon="viendoPapelera ? 'pi pi-list' : 'pi pi-trash'" 
                :class="viendoPapelera ? 'btn-secondary' : 'btn-danger-outline'" 
                @click="togglePapelera" 
            />
            <Button v-if="!viendoPapelera" label="Agregar Servicio" icon="pi pi-plus-circle" class="btn-primary-neon" @click="abrirModalNuevo" />
        </div>
    </div>

    <div class="table-container glass-panel">
        <DataTable :value="servicios" :loading="cargando" class="dark-table custom-glass-table">
            <Column header="#" style="width: 5%;">
                <template #body="slotProps">
                    <span style="color: #74ACDF; font-weight: bold;">{{ slotProps.index + 1 }}</span>
                </template>
            </Column>
            
            <Column header="SERVICIO" style="width: 40%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon" :style="viendoPapelera ? 'color: #ef4444; background: rgba(239,68,68,0.1)' : ''">
                            <i class="pi pi-scissors" v-if="slotProps.data.nombre.toLowerCase().includes('corte')"></i>
                            <i class="pi pi-user" v-else></i>
                        </div>
                        <div class="service-info">
                            <span class="service-name" :style="viendoPapelera ? 'text-decoration: line-through; color: #94a3b8;' : ''">{{ slotProps.data.nombre }}</span>
                            <span class="service-desc">Corte clásico o moderno</span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="PRECIO (Bs.)" style="width: 20%;">
                <template #body="slotProps">
                    <span class="price-text">Bs. {{ parseFloat(slotProps.data.precio).toFixed(2) }}</span>
                </template>
            </Column>

            <Column header="DURACIÓN (MIN)" style="width: 20%;">
                <template #body="slotProps">
                    <span class="duration-text"><i class="pi pi-clock" style="margin-right: 8px;"></i> {{ slotProps.data.duracion }} min</span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 15%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        <template v-if="!viendoPapelera">
                            <Button icon="pi pi-pencil" class="btn-icon-edit" @click="abrirModalEditar(slotProps.data)" />
                            <Button icon="pi pi-trash" class="btn-icon-delete" @click="abrirModalEliminar(slotProps.data.id)" />
                        </template>
                        <template v-else>
                            <Button icon="pi pi-refresh" class="btn-icon-restore" @click="restaurarServicio(slotProps.data.id)" />
                        </template>
                    </div>
                </template>
            </Column>
        </DataTable>
    </div>

    <Dialog v-model:visible="mostrarModal" modal :header="editando ? 'Editar Servicio' : 'Nuevo Servicio'" :style="{ width: '30rem' }" class="dark-modal">
      <div class="form-grid">
        <div class="field">
          <label>Nombre del Servicio</label>
          <InputText v-model="nuevoServicio.nombre" class="w-full custom-input" placeholder="Ej. Corte La Mano de Dios" />
        </div>
        <div class="field-group">
            <div class="field">
                <label>Precio (Bs.)</label>
                <InputText v-model="nuevoServicio.precio" class="w-full custom-input" placeholder="0.00" />
            </div>
            <div class="field">
                <label>Minutos</label>
                <!-- EL CAMPO ESTÁ PERFECTO: Manda 'duracion' al backend -->
                <InputText v-model="nuevoServicio.duracion" class="w-full custom-input" placeholder="30" />
            </div>
        </div>
      </div>
      <template #footer>
        <Button label="Cancelar" text class="text-slate-300" @click="mostrarModal = false" />
        <Button label="Guardar" icon="pi pi-check" class="btn-primary-neon" @click="guardarServicio" />
      </template>
    </Dialog>

    <Dialog v-model:visible="mostrarConfirmacion" modal header="Confirmar Tarjeta Roja" :style="{ width: '25rem' }" class="dark-modal error-modal">
      <div style="text-align: center; padding: 1rem 0;">
        <i class="pi pi-exclamation-triangle" style="font-size: 3rem; color: #ef4444; margin-bottom: 1rem;"></i>
        <p style="color: #fff; font-size: 1.1rem;">¿Estás seguro de que quieres mandar este servicio a la banca (papelera)?</p>
      </div>
      <template #footer>
        <Button label="Cancelar" text class="text-slate-300" @click="mostrarConfirmacion = false" />
        <Button label="¡Eliminar!" icon="pi pi-trash" class="btn-danger" @click="ejecutarEliminacion" />
      </template>
    </Dialog>

  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '../../api/axios'; 

const servicios = ref([]);
const cargando = ref(true);

const viendoPapelera = ref(false);
const mostrarModal = ref(false);
const mostrarConfirmacion = ref(false);
const animacionGol = ref(false);
const editando = ref(false);
const servicioId = ref(null);
const servicioAEliminar = ref(null);

// LA VARIABLE ESTÁ PERFECTA: Utiliza 'duracion'
const nuevoServicio = ref({ nombre: '', precio: '', duracion: '' });

const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
const mostrarNotificacion = (mensaje, tipo) => {
    let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
    toast.value = { visible: true, mensaje, tipo, icono };
    setTimeout(() => { toast.value.visible = false; }, 3000);
};

const cargarServicios = async () => {
  cargando.value = true;
  try {
    const endpoint = viendoPapelera.value ? '/servicios/papelera' : '/servicios';
    const res = await api.get(endpoint);
    servicios.value = res.data.sort((a, b) => a.id - b.id); 
  } catch (e) {
    console.error("Error al cargar:", e);
  } finally {
    cargando.value = false;
  }
};

onMounted(cargarServicios);

const togglePapelera = () => {
    viendoPapelera.value = !viendoPapelera.value;
    cargarServicios();
};

const abrirModalNuevo = () => {
    editando.value = false;
    servicioId.value = null;
    nuevoServicio.value = { nombre: '', precio: '', duracion: '' };
    mostrarModal.value = true;
};

const abrirModalEditar = (servicio) => {
    editando.value = true;
    servicioId.value = servicio.id;
    nuevoServicio.value = { nombre: servicio.nombre, precio: servicio.precio, duracion: servicio.duracion };
    mostrarModal.value = true;
};

const abrirModalEliminar = (id) => {
    servicioAEliminar.value = id;
    mostrarConfirmacion.value = true;
};

const guardarServicio = async () => {
  try {
    if (editando.value) {
        await api.put(`/servicios/${servicioId.value}`, nuevoServicio.value);
        mostrarNotificacion("¡Servicio actualizado al estilo del 10!", "success");
    } else {
        await api.post('/servicios', nuevoServicio.value);
        mostrarNotificacion("¡Nuevo servicio creado con éxito!", "success");
    }
    mostrarModal.value = false;
    cargarServicios();
  } catch (error) {
    mostrarNotificacion("Error al guardar. Revisa los datos.", "error");
  }
};

const ejecutarEliminacion = async () => {
    mostrarConfirmacion.value = false;
    animacionGol.value = true; 
    try {
        await api.delete(`/servicios/${servicioAEliminar.value}`);
        setTimeout(() => {
            animacionGol.value = false;
            mostrarNotificacion("¡Servicio mandado a la banca!", "success");
            cargarServicios(); 
        }, 2000);
    } catch (error) {
        animacionGol.value = false;
        mostrarNotificacion("Hubo un problema al eliminar.", "error");
    }
};

const restaurarServicio = async (id) => {
    try {
        await api.post(`/servicios/${id}/restaurar`);
        mostrarNotificacion("¡Jugador de vuelta en la cancha!", "success");
        cargarServicios();
    } catch (error) {
        mostrarNotificacion("Error al intentar restaurar.", "error");
    }
};
</script>

<style scoped>
.services-content { width: 100%; color: #fff; }

/* SISTEMA DE NOTIFICACIONES Y ANIMACION */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; }
.custom-toast i { font-size: 1.5rem; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

.gol-overlay { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(1, 4, 9, 0.9); z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; backdrop-filter: blur(8px); }
.pelota-animada { font-size: 6rem; animation: shootBall 1.5s cubic-bezier(0.25, 1, 0.5, 1) forwards; }
.texto-gol { font-size: 4rem; font-weight: 900; color: #F1C40F; text-shadow: 0 0 30px rgba(241, 196, 15, 0.8); margin-top: 1rem; opacity: 0; animation: fadeInOut 2s ease forwards; }

@keyframes shootBall { 0% { transform: translate(-400px, 400px) rotate(0deg) scale(0.5); opacity: 0; } 30% { opacity: 1; } 100% { transform: translate(0, 0) rotate(1080deg) scale(2); opacity: 1; } }
@keyframes fadeInOut { 0% { opacity: 0; transform: scale(0.8); } 30% { opacity: 1; transform: scale(1.1); } 80% { opacity: 1; transform: scale(1); } 100% { opacity: 0; transform: scale(0.9); } }

/* ENCABEZADOS Y BOTONES */
.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.header-left { display: flex; flex-direction: column; }
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; transition: background-color 0.3s; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; color: #fff; letter-spacing: 1px;}

.btn-primary-neon { background: #1d4ed8 !important; border: none !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; color: #fff !important; transition: all 0.3s; }
.btn-primary-neon:hover { background: #2563eb !important; }
.btn-danger-outline { background: rgba(239, 68, 68, 0.1) !important; border: 1px solid #ef4444 !important; color: #ef4444 !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; }
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; }
.btn-danger { background: #ef4444 !important; border: none !important; color: #fff !important; font-weight: bold !important; }

/* TABLA DATATABLE CUSTOM DARK/GLASS */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }

:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; border: none !important; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { padding: 1rem !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(116, 172, 223, 0.05) !important; }

.service-cell { display: flex; align-items: center; gap: 1.2rem; }
.service-icon { background: rgba(116, 172, 223, 0.1); color: #74ACDF; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; transition: all 0.3s;}
.service-info { display: flex; flex-direction: column; color: #fff; }
.service-name { font-weight: 700; font-size: 0.95rem; transition: all 0.3s;}
.service-desc { font-size: 0.8rem; color: #94a3b8; }
.price-text { color: #74ACDF; font-weight: 700; font-size: 0.95rem; }
.duration-text { color: #cbd5e1; font-size: 0.9rem; font-weight: 500; }

.action-buttons { display: flex; gap: 0.5rem; }
:deep(.btn-icon-edit) { background: rgba(116, 172, 223, 0.15) !important; color: #74ACDF !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-restore) { background: rgba(34, 197, 94, 0.15) !important; color: #22c55e !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-edit:hover), :deep(.btn-icon-delete:hover), :deep(.btn-icon-restore:hover) { transform: scale(1.1); transition: transform 0.2s; }

/* MODALES */
:deep(.dark-modal .p-dialog-header), :deep(.dark-modal .p-dialog-content), :deep(.dark-modal .p-dialog-footer) { background: #040912 !important; color: #fff !important; border: none !important; }
:deep(.dark-modal .p-dialog-header) { border-bottom: 1px solid rgba(116,172,223,0.1) !important; }
.form-grid { display: flex; flex-direction: column; gap: 1.5rem; padding-top: 1.5rem;}
.field-group { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
label { font-size: 0.9rem; color: #cbd5e1; margin-bottom: 0.5rem; display: block; font-weight: 600; }
:deep(.custom-input) { background: #161c27 !important; border: 1px solid rgba(116,172,223,0.2) !important; color: #fff !important; border-radius: 8px !important; padding: 0.8rem !important; }
:deep(.custom-input:focus) { border-color: #74ACDF !important; box-shadow: 0 0 10px rgba(116,172,223,0.2) !important; }
</style>