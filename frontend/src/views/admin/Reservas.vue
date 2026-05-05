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
            <h3 class="panel-title">GESTIÓN DE CITAS Y RESERVAS</h3>
            <div class="accent-line"></div>
        </div>

        <div class="header-right">
            <Button label="Actualizar Tablero" icon="pi pi-refresh" class="btn-secondary" @click="cargarReservas" />
        </div>
    </div>

    <div class="table-container glass-panel">
        <!-- ⚽ ¡AQUÍ ESTÁ LA MAGIA DE LA PAGINACIÓN! Agregamos: paginator, rows y rowsPerPageOptions -->
        <DataTable :value="reservas" :loading="cargando" class="dark-table custom-glass-table"
                   paginator :rows="5" :rowsPerPageOptions="[5, 10, 20, 50]">
            
            <Column header="#" style="width: 5%;">
                <template #body="slotProps">
                    <span style="color: #74ACDF; font-weight: bold;">{{ slotProps.index + 1 }}</span>
                </template>
            </Column>
            
            <Column header="CLIENTE" style="width: 25%;">
                <template #body="slotProps">
                    <div class="service-cell">
                        <div class="service-icon">
                            <i class="pi pi-user"></i>
                        </div>
                        <div class="service-info">
                            <!-- Verificamos que el usuario exista para no dar error 500 en frontend -->
                            <span class="service-name">{{ slotProps.data.user ? slotProps.data.user.name : 'Cliente sin nombre' }}</span>
                        </div>
                    </div>
                </template>
            </Column>

            <Column header="SERVICIO" style="width: 20%;">
                <template #body="slotProps">
                    <span style="color: #e2e8f0; font-weight: 500;">
                        {{ slotProps.data.servicio ? slotProps.data.servicio.nombre : 'Servicio no encontrado' }}
                    </span>
                </template>
            </Column>

            <Column header="FECHA Y HORA" style="width: 20%;">
                <template #body="slotProps">
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        <span class="price-text"><i class="pi pi-calendar" style="font-size: 0.8rem; margin-right: 5px;"></i>{{ slotProps.data.fecha }}</span>
                        <span class="duration-text"><i class="pi pi-clock" style="font-size: 0.8rem; margin-right: 5px;"></i>{{ slotProps.data.hora }}</span>
                    </div>
                </template>
            </Column>

            <Column header="ESTADO" style="width: 15%;">
                <template #body="slotProps">
                    <span :class="['badge-estado', slotProps.data.estado ? slotProps.data.estado.toLowerCase() : 'pendiente']">
                        {{ slotProps.data.estado ? slotProps.data.estado.toUpperCase() : 'PENDIENTE' }}
                    </span>
                </template>
            </Column>

            <Column header="ACCIONES" style="width: 15%;">
                <template #body="slotProps"> 
                    <div class="action-buttons">
                        
                        <!-- Botón CONFIRMAR: Solo se ve si está 'pendiente' -->
                        <Button v-if="slotProps.data.estado === 'pendiente'" 
                                icon="pi pi-check" 
                                class="btn-icon-restore" 
                                v-tooltip.top="'Confirmar'" 
                                @click="cambiarEstado(slotProps.data.id, 'confirmada')" />

                        <!-- Botón COMPLETAR: Solo se ve si está 'confirmada' -->
                        <Button v-if="slotProps.data.estado === 'confirmada'" 
                                icon="pi pi-flag-fill" 
                                class="btn-icon-complete" 
                                v-tooltip.top="'Marcar como Completada'" 
                                @click="cambiarEstado(slotProps.data.id, 'completada')" />

                        <!-- Botón CANCELAR: Solo se ve si NO está cancelada ni completada -->
                        <Button v-if="slotProps.data.estado !== 'cancelada' && slotProps.data.estado !== 'completada'" 
                                icon="pi pi-times" 
                                class="btn-icon-delete" 
                                v-tooltip.top="'Cancelar'" 
                                @click="cambiarEstado(slotProps.data.id, 'cancelada')" />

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

const reservas = ref([]);
const cargando = ref(true);

const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
const mostrarNotificacion = (mensaje, tipo) => {
    let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
    toast.value = { visible: true, mensaje, tipo, icono };
    setTimeout(() => { toast.value.visible = false; }, 3000);
};

const cargarReservas = async () => {
  cargando.value = true;
  try {
    const res = await api.get('/reservas');
    reservas.value = res.data; 
  } catch (e) {
    console.error("Error al cargar citas:", e);
    mostrarNotificacion("Error al conectar con la base de datos", "error");
  } finally {
    cargando.value = false;
  }
};

onMounted(cargarReservas);

const cambiarEstado = async (id, nuevoEstado) => {
  try {
    await api.patch(`/reservas/${id}/estado`, { estado: nuevoEstado });
    
    let msj = '';
    if (nuevoEstado === 'confirmada') msj = '¡Turno confirmado con éxito!';
    else if (nuevoEstado === 'completada') msj = '¡Corte finalizado! Preparando facturación.';
    else msj = 'Turno cancelado.';

    mostrarNotificacion(msj, nuevoEstado === 'cancelada' ? 'error' : 'success');
    
    cargarReservas(); 
  } catch (error) {
    mostrarNotificacion("Hubo un problema al cambiar el estado.", "error");
  }
};
</script>

<style scoped>
.services-content { width: 100%; color: #fff; }

/* SISTEMA DE NOTIFICACIONES */
.custom-toast { position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; border-radius: 12px; display: flex; align-items: center; gap: 10px; font-weight: 700; z-index: 10000; box-shadow: 0 10px 30px rgba(0,0,0,0.5); backdrop-filter: blur(10px); color: #fff;}
.custom-toast.success { background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #4ade80; }
.custom-toast.error { background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #f87171; }
.custom-toast i { font-size: 1.5rem; }
.toast-fade-enter-active, .toast-fade-leave-active { transition: all 0.5s ease; }
.toast-fade-enter-from, .toast-fade-leave-to { opacity: 0; transform: translateY(-30px); }

/* ENCABEZADOS Y BOTONES */
.dashboard-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 1.5rem; }
.header-left { display: flex; flex-direction: column; }
.accent-line { width: 45px; height: 3px; background-color: #1d4ed8; border-radius: 5px; margin-top: 0.5rem; transition: background-color 0.3s; }
.panel-title { margin: 0; font-size: 1.1rem; font-weight: 900; color: #fff; letter-spacing: 1px;}
.btn-secondary { background: rgba(148, 163, 184, 0.2) !important; border: 1px solid #94a3b8 !important; color: #fff !important; padding: 0.7rem 1.5rem !important; border-radius: 8px !important; font-weight: 700 !important; }

/* TABLA DATATABLE CUSTOM DARK/GLASS */
.glass-panel { background: rgba(4, 9, 18, 0.55); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }

:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; border: none !important; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; padding: 1rem !important; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { padding: 1rem !important; border: none !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; }
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(116, 172, 223, 0.05) !important; }

/* 🔢 ESTILOS PARA LA PAGINACIÓN (DARK MODE) */
:deep(.p-paginator) { background: transparent !important; border: none !important; color: #cbd5e1 !important; padding: 1rem 0 0 0 !important; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page) { background: transparent !important; color: #cbd5e1 !important; border-radius: 8px !important; margin: 0 0.2rem; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page.p-highlight) { background: rgba(116, 172, 223, 0.2) !important; color: #74ACDF !important; font-weight: bold !important; border: 1px solid rgba(116, 172, 223, 0.4) !important;}
:deep(.p-paginator .p-paginator-first), :deep(.p-paginator .p-paginator-prev), :deep(.p-paginator .p-paginator-next), :deep(.p-paginator .p-paginator-last) { color: #cbd5e1 !important; background: transparent !important; }
:deep(.p-paginator .p-paginator-first:hover), :deep(.p-paginator .p-paginator-prev:hover), :deep(.p-paginator .p-paginator-next:hover), :deep(.p-paginator .p-paginator-last:hover), :deep(.p-paginator .p-paginator-pages .p-paginator-page:hover:not(.p-highlight)) { background: rgba(255, 255, 255, 0.1) !important; color: #fff !important; }
:deep(.p-dropdown.p-component) { background: rgba(4, 9, 18, 0.8) !important; border: 1px solid rgba(116, 172, 223, 0.3) !important; color: #fff !important; }

/* ESTILOS DE CELDAS */
.service-cell { display: flex; align-items: center; gap: 1.2rem; }
.service-icon { background: rgba(116, 172, 223, 0.1); color: #74ACDF; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.1rem;}
.service-info { display: flex; flex-direction: column; color: #fff; }
.service-name { font-weight: 700; font-size: 0.95rem; }
.price-text { color: #74ACDF; font-weight: 700; font-size: 0.95rem; }
.duration-text { color: #cbd5e1; font-size: 0.9rem; font-weight: 500; }

/* ETIQUETAS DE ESTADO (LOS COLORES DEL SEMÁFORO) */
.badge-estado { padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; }
.badge-estado.pendiente { background: rgba(245, 158, 11, 0.15); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.3); }
.badge-estado.confirmada { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3); }
.badge-estado.cancelada { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
.badge-estado.completada { background: rgba(59, 130, 246, 0.15); color: #3b82f6; border: 1px solid rgba(59, 130, 246, 0.3); }

/* BOTONES DE ACCIÓN */
.action-buttons { display: flex; gap: 0.5rem; }
:deep(.btn-icon-restore) { background: rgba(34, 197, 94, 0.15) !important; color: #22c55e !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-delete) { background: rgba(239, 68, 68, 0.15) !important; color: #ef4444 !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-complete) { background: rgba(59, 130, 246, 0.15) !important; color: #3b82f6 !important; border: none !important; border-radius: 8px !important; width: 35px !important; height: 35px !important;}
:deep(.btn-icon-restore:hover), :deep(.btn-icon-delete:hover), :deep(.btn-icon-complete:hover) { transform: scale(1.1); transition: transform 0.2s; }
</style>