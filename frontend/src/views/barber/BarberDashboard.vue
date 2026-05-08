<template>
  <div class="admin-wrapper dark-theme" :style="{ backgroundImage: `url(${fondoDashboard})` }">
    <div class="bg-vignette"></div>

    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container">
            <img :src="logoDiego" alt="Logo D10S" class="logo-img">
        </div>
        <h2 class="brand-title">D10S BARBER</h2>
        <span class="status-badge">PANEL BARBERO</span>
      </div>
      
      <nav class="sidebar-menu">
        <Button label="Mi Agenda" icon="pi pi-calendar" text 
                :class="['menu-btn', { 'active-link': seccion === 'agenda' }]" 
                @click="seccion = 'agenda'" />
        
        <Button label="Mis Ganancias" icon="pi pi-chart-line" text 
                :class="['menu-btn', { 'active-link': seccion === 'ganancias' }]" 
                @click="seccion = 'ganancias'" />
        
        <Button label="Mi Perfil" icon="pi pi-user-edit" text 
                :class="['menu-btn', { 'active-link': seccion === 'perfil' }]" 
                @click="seccion = 'perfil'" />
      </nav>

      <div class="sidebar-footer">
        <Button label="Salir del Turno" icon="pi pi-power-off" text class="logout-btn w-full" @click="cerrarSesion" />
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <div class="breadcrumb">
            <span class="text-slate-300">Barbero / </span> 
            <strong class="text-white">{{ seccion === 'agenda' ? 'Mi Agenda' : seccion === 'ganancias' ? 'Finanzas' : 'Mi Perfil' }}</strong>
        </div>
        <div class="user-profile">
            <div class="user-info-text">
                <span class="user-name">{{ perfil.name || nombreUsuario }}</span>
                <span class="user-role">{{ perfil.specialty || 'Nivel Profesional' }}</span>
            </div>
            <img src="https://i.pravatar.cc/150?img=12" alt="Barbero" class="avatar-img">
        </div>
      </header>

      <div class="content-padding">
        
        <div v-if="seccion === 'agenda'" class="fadein">
            <div class="welcome-text mb-4">
                <h1>¡A trabajar, <span class="text-neon-blue">{{ primerNombre }}</span>! ✂️</h1>
                <p v-if="citas.length > 0">Tienes {{ citas.length }} citas programadas para hoy.</p>
                <p v-else>No tienes citas para hoy. ¡Día tranquilo!</p>
            </div>

            <div class="table-container glass-panel">
                <h3 class="panel-title mb-3">MI LISTA DE TRABAJO</h3>
                <DataTable :value="citas" :loading="cargando" class="dark-table custom-glass-table">
                    <template #empty>
                        <div class="p-4 text-center text-slate-400">Sin clientes en el radar.</div>
                    </template>

                    <Column header="HORA" style="width: 10%;">
                        <template #body="slotProps">
                            <span class="gold-text font-bold">{{ slotProps.data.hora }}</span>
                        </template>
                    </Column>
                    
                    <Column header="CLIENTE" style="width: 25%;">
                        <template #body="slotProps">
                            <div class="flex-col">
                                <span class="text-white font-bold">{{ slotProps.data.user?.name || 'Cliente' }}</span>
                                <span class="text-slate-400 text-xs">{{ slotProps.data.servicio?.nombre || 'Servicio' }}</span>
                            </div>
                        </template>
                    </Column>

                    <Column header="DETALLES" style="width: 10%;">
                        <template #body="slotProps">
                            <Button icon="pi pi-eye" class="p-button-rounded p-button-info p-button-text" 
                                    @click="abrirDetalle(slotProps.data)" v-tooltip="'Ver Notas y Foto'" />
                        </template>
                    </Column>
                    
                    <Column header="ESTADO" style="width: 15%;">
                        <template #body="slotProps">
                            <Tag :value="slotProps.data.estado?.toUpperCase()" :severity="getSeverity(slotProps.data.estado)" />
                        </template>
                    </Column>
                    
                    <Column header="ACCIONES" style="width: 40%;">
                        <template #body="slotProps">
                            <div class="flex gap-2" v-if="slotProps.data.estado === 'pendiente'">
                                <Button icon="pi pi-check" label="Aceptar" class="p-button-sm p-button-success" 
                                        @click="cambiarEstadoCita(slotProps.data.id, 'confirmada')" />
                                <Button icon="pi pi-times" label="Rechazar" class="p-button-sm p-button-danger p-button-outlined" 
                                        @click="cambiarEstadoCita(slotProps.data.id, 'cancelada')" />
                            </div>
                            
                            <Button v-else-if="slotProps.data.estado === 'confirmada'" 
                                    icon="pi pi-flag-fill" label="Finalizar Corte" 
                                    class="btn-success-small w-full" 
                                    @click="cambiarEstadoCita(slotProps.data.id, 'completada')" />
                            
                            <span v-else-if="slotProps.data.estado === 'completada'" class="text-green-400 font-bold">
                                <i class="pi pi-verified"></i> TRABAJO PAGADO
                            </span>
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <div v-if="seccion === 'ganancias'" class="fadein">
            <div class="welcome-text mb-4">
                <h1>Tus <span class="text-neon-blue">Finanzas</span> 💰</h1>
                <p>Resumen de tu rendimiento en la cancha.</p>
            </div>
            <div class="grid-stats">
                <div class="glass-panel stat-card">
                    <span class="stat-label">INGRESOS HOY</span>
                    <h2 class="gold-text">Bs. {{ ganancias.hoy || 0 }}</h2>
                </div>
                <div class="glass-panel stat-card">
                    <span class="stat-label">TRABAJOS FINALIZADOS</span>
                    <h2 class="text-white text-4xl font-black">{{ ganancias.servicios_completados || 0 }}</h2>
                </div>
            </div>
        </div>

        <div v-if="seccion === 'perfil'" class="fadein">
            <div class="welcome-text mb-4">
                <h1>Configurar <span class="text-neon-blue">Perfil</span> 👤</h1>
            </div>
            <div class="glass-panel profile-card">
                <div class="form-container">
                    <div class="field mb-4">
                        <label>NOMBRE DE PROFESIONAL</label>
                        <InputText v-model="perfil.name" class="god-input w-full" />
                    </div>
                    <div class="field mb-4">
                        <label>ESPECIALIDAD / SLOGAN</label>
                        <InputText v-model="perfil.specialty" placeholder="Ej: Maestro en Barbas y Degradados" class="god-input w-full" />
                    </div>
                    <div class="field mb-4">
                        <label>TELÉFONO DE CONTACTO</label>
                        <InputText v-model="perfil.phone" class="god-input w-full" />
                    </div>
                    <div class="field mb-4">
                        <label>EMAIL (ACCESO)</label>
                        <InputText v-model="perfil.email" class="god-input w-full" />
                    </div>
                    <div class="field mb-4">
                        <label>CAMBIAR CONTRASEÑA (OPCIONAL)</label>
                        <Password v-model="perfil.password" toggleMask :feedback="false" class="w-full" inputClass="god-input w-full" />
                    </div>
                    
                    <Button label="ACTUALIZAR MI FICHA" icon="pi pi-save" class="btn-god w-full mt-2" 
                            @click="guardarPerfil" :loading="cargando" />
                </div>
            </div>
        </div>

      </div>
    </main>

    <Dialog v-model:visible="verDetalle" modal header="ESTRATEGIA DEL CLIENTE" :style="{ width: '35vw' }" class="glass-panel-modal">
        <div v-if="citaSeleccionada" class="p-3 text-center">
            <h3 class="gold-text mb-3">{{ citaSeleccionada.user?.name }}</h3>
            <div class="notas-box mb-4">
                <span class="text-xs text-blue-400 block mb-1 font-bold uppercase tracking-widest">Indicaciones:</span>
                <p class="text-white italic">"{{ citaSeleccionada.notas_cliente || 'El cliente no dejó notas específicas.' }}"</p>
            </div>
            <div v-if="citaSeleccionada.foto_referencia" class="foto-referencia-container mb-4">
                <span class="text-xs text-blue-400 block mb-2 font-bold uppercase tracking-widest">Foto de referencia:</span>
                <img :src="citaSeleccionada.foto_referencia" class="img-referencia" alt="Referencia">
            </div>
            <Button label="ENTENDIDO" class="btn-god w-full" @click="verDetalle = false" />
        </div>
    </Dialog>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useBarberAgenda } from '../../composables/useBarberAgenda';
import logoDiego from '../../assets/logo-diego.png'; 
import fondoDashboard from '../../assets/dasboard-barber.png';

const router = useRouter();
const seccion = ref('agenda'); 

const { 
    citas, cargando, perfil, ganancias, 
    verDetalle, citaSeleccionada, abrirDetalle,
    cargarDatosBarbero, cambiarEstadoCita, guardarPerfil 
} = useBarberAgenda();

const nombreUsuario = localStorage.getItem('userName') || 'Barbero';
const primerNombre = computed(() => (perfil.value.name || nombreUsuario).split(' ')[0]);

const getSeverity = (estado) => {
    if (!estado) return 'warning';
    switch (estado.toLowerCase()) {
        case 'completada': return 'success';
        case 'pendiente': return 'warning';
        case 'confirmada': return 'info';
        case 'cancelada': return 'danger';
        default: return 'warning';
    }
};

const cerrarSesion = () => {
    localStorage.clear();
    router.push('/');
};

onMounted(cargarDatosBarbero);
</script>

<style scoped>
.active-link { 
    background: linear-gradient(90deg, rgba(29, 78, 216, 0.4), transparent) !important; 
    border-left: 4px solid #74ACDF !important; 
    color: #fff !important; 
}

.grid-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; }
.stat-card { text-align: center; border: 1px solid rgba(241, 196, 15, 0.2) !important; padding: 30px !important;}
.stat-label { letter-spacing: 2px; color: #74ACDF; font-weight: 900; font-size: 0.7rem; text-transform: uppercase; }

.fadein { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

/* 👤 ESTILOS DE PERFIL (Tu captura) */
.profile-card {
    max-width: 550px;
    padding: 45px !important;
    backdrop-filter: blur(25px) !important;
}

.field label {
    display: block;
    font-size: 0.75rem !important;
    letter-spacing: 2px;
    margin-bottom: 8px;
    color: #F1C40F;
    font-weight: 900;
    text-transform: uppercase;
}

.form-container {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

/* Estilos base */
.admin-wrapper { display: flex; min-height: 100vh; background-color: #010409; background-size: cover; background-position: center top; background-attachment: fixed; font-family: 'Segoe UI', sans-serif; color: #fff; margin: -8px; position: relative; }
.bg-vignette { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(1, 4, 9, 0.3) 0%, rgba(1, 4, 9, 0.8) 100%); z-index: 0; }
.sidebar { width: 260px; background: rgba(4, 9, 18, 0.85); border-right: 1px solid rgba(116, 172, 223, 0.1); display: flex; flex-direction: column; z-index: 2; backdrop-filter: blur(12px); }
.sidebar-header { padding: 2.5rem 1rem 1rem; text-align: center; }
.logo-container { width: 90px; height: 90px; margin: 0 auto 1.2rem; border-radius: 50%; overflow: hidden; background: #fff; padding: 10px; border: 3px solid #74ACDF; }
.logo-img { width: 100%; height: 100%; object-fit: contain; }
.brand-title { font-size: 1.2rem; font-weight: 900; letter-spacing: 1px; color: #fff; }
.status-badge { color: #4ade80; font-size: 0.65rem; font-weight: 700; letter-spacing: 2px; }
.sidebar-menu { flex: 1; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
:deep(.menu-btn) { color: #cbd5e1 !important; font-weight: 600 !important; justify-content: flex-start !important; }
.sidebar-footer { padding: 1.5rem; }
.logout-btn { color: #ef4444 !important; font-weight: bold !important; }
.main-area { flex: 1; display: flex; flex-direction: column; z-index: 2; }
.topbar { padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center; }
.avatar-img { width: 35px; height: 35px; border-radius: 50%; border: 2px solid #74ACDF; }
.user-info-text { display: flex; flex-direction: column; text-align: right;}
.user-name { font-weight: 700; font-size: 0.85rem; }
.user-role { font-size: 0.7rem; color: #74ACDF; }
.content-padding { padding: 1rem 3rem; }
.text-neon-blue { color: #74ACDF; text-shadow: 0 0 10px rgba(116, 172, 223, 0.8); }
.glass-panel { background: rgba(4, 9, 18, 0.6); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px); }
.gold-text { color: #F1C40F; font-weight: 900; font-size: 2rem; }
.btn-success-small { background: #22c55e !important; border: none !important; font-size: 0.8rem !important; padding: 0.5rem 1rem !important; color: #fff !important; font-weight: bold !important;}

:deep(.god-input) {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 8px !important;
    color: #fff !important;
    padding: 12px !important;
    transition: 0.3s;
}

:deep(.god-input:focus) {
    border-color: #74ACDF !important;
    background: rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 0 15px rgba(116, 172, 223, 0.3) !important;
}

.btn-god {
    background: linear-gradient(90deg, #0072FF, #00C6FF) !important;
    border: none !important;
    padding: 15px !important;
    border-radius: 12px !important;
    font-weight: 900 !important;
    letter-spacing: 1px;
    box-shadow: 0 10px 20px rgba(0, 114, 255, 0.3) !important;
}

:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; border-bottom: 1px solid rgba(116, 172, 223, 0.2) !important; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
</style>