<template>
  <div class="admin-wrapper dark-theme" :style="{ backgroundImage: `url(${fondoDashboard})` }">
    <div class="bg-vignette"></div>

    <!-- 🚩 SIDEBAR: EL BANQUILLO -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container glow-blue">
            <img :src="logoDiego" alt="Logo D10S" class="logo-img">
        </div>
        <h2 class="brand-title">D10S BARBER</h2>
        <span class="status-badge bg-blue-900/50 text-[#74ACDF] px-3 py-1 rounded-full mt-2 inline-block border border-[#74ACDF]/30">
            <i class="pi pi-shield mr-1"></i> PANEL BARBERO
        </span>
      </div>
      
      <nav class="sidebar-menu">
        <Button label="Mi Agenda" icon="pi pi-calendar" text 
                :class="['menu-btn', { 'active-link': seccion === 'agenda' }]" 
                @click="seccion = 'agenda'" />
        
        <Button label="Mis Ganancias" icon="pi pi-ticket" text 
                :class="['menu-btn', { 'active-link': seccion === 'ganancias' }]" 
                @click="seccion = 'ganancias'" />
        
        <Button label="Mi Perfil" icon="pi pi-user" text 
                :class="['menu-btn', { 'active-link': seccion === 'perfil' }]" 
                @click="seccion = 'perfil'" />
      </nav>

      <div class="sidebar-footer">
        <Button label="Cerrar Sesión" icon="pi pi-sign-out" text class="logout-btn w-full transition-all hover:bg-red-500/10 hover:text-red-400" @click="cerrarSesion" />
      </div>
    </aside>

    <!-- 🏟️ MAIN AREA: EL CÉSPED -->
    <main class="main-area">
      <header class="topbar glass-header">
        <div class="breadcrumb text-[11px] font-black tracking-[0.2em] uppercase">
            <span class="text-slate-500">Panel / </span> 
            <strong class="text-[#74ACDF]">{{ seccion === 'agenda' ? 'Mi Agenda' : seccion === 'ganancias' ? 'Finanzas' : 'Mi Perfil' }}</strong>
        </div>
        <div class="user-profile flex items-center gap-3">
            <div class="user-info-text text-right">
                <span class="user-name text-white font-black uppercase tracking-wider text-sm">{{ perfil.name || nombreUsuario }}</span>
                <span class="user-role text-[#F2C94C] text-[10px] font-bold tracking-widest uppercase"><i class="pi pi-star-fill text-[9px]"></i> {{ perfil.specialty || 'BARBERO ESTRELLA' }}</span>
            </div>
            <div class="w-10 h-10 rounded-full border-2 border-[#74ACDF] overflow-hidden shadow-[0_0_15px_rgba(116,172,223,0.5)]">
                <img src="https://i.pravatar.cc/150?img=12" alt="Barbero" class="w-full h-full object-cover">
            </div>
        </div>
      </header>

      <div class="content-padding overflow-y-auto custom-scrollbar h-full pb-20">
        
        <!-- 📅 SECCIÓN 1: MIS PARTIDOS (AGENDA) -->
        <div v-if="seccion === 'agenda'" class="fadein">
            <div class="welcome-text mb-8 border-l-4 border-[#74ACDF] pl-4">
                <h1 class="text-4xl font-black text-white tracking-tight">¡A trabajar, <span class="text-[#74ACDF]">{{ primerNombre }}</span>! ✂️</h1>
                <p class="text-slate-400 text-sm mt-1" v-if="citas.length > 0">Tienes <strong class="text-white">{{ citas.length }}</strong> reservas en tu lista de hoy.</p>
                <p class="text-slate-400 text-sm mt-1" v-else>No hay reservas programadas por ahora.</p>
            </div>

            <div class="table-container glass-panel shadow-[0_15px_40px_-15px_rgba(0,0,0,0.8)] border border-white/5">
                <div class="flex justify-between items-center mb-6 border-b border-white/5 pb-4">
                    <h3 class="text-[#F2C94C] font-black text-xs tracking-[0.2em] uppercase m-0"><i class="pi pi-users mr-2"></i> LISTA DE TRABAJO</h3>
                </div>
                
                <DataTable :value="citas" :loading="cargando" class="dark-table custom-glass-table">
                    <template #empty>
                        <div class="p-10 text-center flex flex-col items-center justify-center">
                            <i class="pi pi-calendar-times text-4xl text-slate-600 mb-3"></i>
                            <span class="text-slate-400 font-bold tracking-widest text-xs uppercase">Agenda vacía</span>
                        </div>
                    </template>

                    <!-- HORA -->
                    <Column header="HORA" style="width: 12%;">
                        <template #body="slotProps">
                            <div class="bg-black/50 border border-white/10 rounded-md px-2 py-1 inline-block text-center shadow-inner">
                                <span class="text-[#74ACDF] font-black text-lg tracking-wider">{{ slotProps.data.hora.substring(0,5) }}</span>
                            </div>
                        </template>
                    </Column>
                    
                    <!-- CLIENTE Y CORTE -->
                    <Column header="CLIENTE Y CORTE" style="width: 30%;">
                        <template #body="slotProps">
                            <div class="flex flex-col">
                                <span class="text-white font-black uppercase text-sm tracking-wide">{{ slotProps.data.user?.name || 'Jugador Anónimo' }}</span>
                                <span class="text-[#00ffcc] text-[10px] font-bold tracking-widest uppercase mt-0.5"><i class="pi pi-tag text-[8px]"></i> {{ slotProps.data.servicio?.nombre || 'Corte Clásico' }}</span>
                            </div>
                        </template>
                    </Column>

                    <!-- FOTO / NOTAS -->
                    <Column header="FOTO / NOTAS" style="width: 10%; text-align: center;">
                        <template #body="slotProps">
                            <Button icon="pi pi-image" class="p-button-rounded bg-transparent border border-[#74ACDF]/50 text-[#74ACDF] hover:bg-[#74ACDF] hover:text-white transition-all shadow-[0_0_10px_rgba(116,172,223,0.2)]" 
                                    @click="abrirDetalle(slotProps.data)" v-tooltip="'Ver Foto y Notas'" />
                        </template>
                    </Column>
                    
                    <!-- ESTADO -->
                    <Column header="ESTADO" style="width: 15%;">
                        <template #body="slotProps">
                            <Tag :value="slotProps.data.estado?.toUpperCase()" :severity="getSeverity(slotProps.data.estado)" class="font-black tracking-widest text-[9px] px-3 py-1" />
                        </template>
                    </Column>
                    
                    <!-- ACCIONES CLARAS -->
                    <Column header="ACCIONES" style="width: 33%;">
                        <template #body="slotProps">
                            <!-- 1. SI ESTÁ PENDIENTE: ACEPTAR O RECHAZAR -->
                            <div class="flex gap-2" v-if="slotProps.data.estado === 'pendiente'">
                                <Button icon="pi pi-check" label="ACEPTAR" class="p-button-sm bg-[#22c55e] border-none text-white font-black tracking-wider text-[10px] hover:bg-[#16a34a] shadow-[0_0_15px_rgba(34,197,94,0.4)] flex-1" 
                                        @click="cambiarEstadoCita(slotProps.data.id, 'confirmada')" />
                                        
                                <Button icon="pi pi-times" label="RECHAZAR" class="p-button-sm bg-transparent border border-red-500 text-red-500 font-black tracking-wider text-[10px] hover:bg-red-500 hover:text-white transition-all flex-1" 
                                        @click="cambiarEstadoCita(slotProps.data.id, 'cancelada')" />
                            </div>
                            
                            <!-- 2. SI YA FUE ACEPTADA: COMPLETAR Y COBRAR -->
                            <Button v-else-if="slotProps.data.estado === 'confirmada'" 
                                    icon="pi pi-dollar" label="COMPLETAR Y COBRAR" 
                                    class="w-full bg-gradient-to-r from-[#F2C94C] to-[#F2994A] border-none text-black font-black tracking-widest text-[10px] hover:scale-[1.02] transition-transform shadow-[0_0_20px_rgba(242,201,76,0.4)]" 
                                    @click="cambiarEstadoCita(slotProps.data.id, 'completada')" />
                            
                            <!-- 3. SI YA SE COMPLETÓ: MENSAJE FIJO -->
                            <div v-else-if="slotProps.data.estado === 'completada'" class="bg-green-500/10 border border-green-500/30 rounded-lg px-3 py-2 text-center w-full">
                                <span class="text-[#4ade80] font-black text-[10px] uppercase tracking-[0.2em]">
                                    <i class="pi pi-check-circle mr-1"></i> TRABAJO FINALIZADO
                                </span>
                            </div>
                            
                            <!-- 4. SI FUE CANCELADA: MENSAJE FIJO -->
                            <div v-else-if="slotProps.data.estado === 'cancelada'" class="bg-red-500/10 border border-red-500/30 rounded-lg px-3 py-2 text-center w-full">
                                <span class="text-red-400 font-black text-[10px] uppercase tracking-[0.2em]">
                                    <i class="pi pi-ban mr-1"></i> CANCELADA
                                </span>
                            </div>
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <!-- 💰 SECCIÓN 2: LA TAQUILLA (GANANCIAS) -->
        <div v-if="seccion === 'ganancias'" class="fadein">
            <div class="welcome-text mb-8 border-l-4 border-[#F2C94C] pl-4">
                <h1 class="text-4xl font-black text-white tracking-tight">Mis <span class="text-[#F2C94C]">Ganancias</span> 💰</h1>
                <p class="text-slate-400 text-sm mt-1">Resumen oficial de los ingresos del día.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="glass-panel border-t-4 border-[#F2C94C] flex flex-col items-center justify-center p-10 relative overflow-hidden">
                    <i class="pi pi-money-bill absolute -right-4 -bottom-4 text-[10rem] text-[#F2C94C]/5"></i>
                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-[0.3em] mb-2 z-10">RECAUDACIÓN HOY</span>
                    <h2 class="text-6xl font-black text-[#F2C94C] z-10 tracking-tighter"><span class="text-3xl">Bs.</span>{{ ganancias.hoy || 0 }}</h2>
                </div>
                
                <div class="glass-panel border-t-4 border-[#74ACDF] flex flex-col items-center justify-center p-10 relative overflow-hidden">
                    <i class="pi pi-scissors absolute -right-4 -bottom-4 text-[10rem] text-[#74ACDF]/5"></i>
                    <span class="text-slate-400 font-bold text-[10px] uppercase tracking-[0.3em] mb-2 z-10">CORTES COMPLETADOS</span>
                    <h2 class="text-white text-6xl font-black z-10 tracking-tighter">{{ ganancias.servicios_completados || 0 }}</h2>
                </div>
            </div>
        </div>

        <!-- 👤 SECCIÓN 3: MI CAMISETA (PERFIL) -->
        <div v-if="seccion === 'perfil'" class="fadein">
            <div class="welcome-text mb-8 border-l-4 border-purple-500 pl-4">
                <h1 class="text-4xl font-black text-white tracking-tight">Mi <span class="text-purple-400">Perfil</span> 📝</h1>
                <p class="text-slate-400 text-sm mt-1">Actualiza tus datos y especialidad.</p>
            </div>
            
            <div class="glass-panel max-w-2xl border border-white/5 shadow-2xl">
                <div class="flex flex-col gap-6 p-2">
                    <div class="flex flex-col">
                        <label class="text-[#74ACDF] font-black text-[10px] uppercase tracking-[0.2em] mb-2">NOMBRE COMPLETO</label>
                        <InputText v-model="perfil.name" class="god-input w-full" />
                    </div>
                    <div class="flex flex-col">
                        <label class="text-[#74ACDF] font-black text-[10px] uppercase tracking-[0.2em] mb-2">ESPECIALIDAD</label>
                        <InputText v-model="perfil.specialty" placeholder="Ej: Maestro en Degradados" class="god-input w-full" />
                    </div>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex flex-col flex-1">
                            <label class="text-[#74ACDF] font-black text-[10px] uppercase tracking-[0.2em] mb-2">TELÉFONO</label>
                            <InputText v-model="perfil.phone" class="god-input w-full" />
                        </div>
                        <div class="flex flex-col flex-1">
                            <label class="text-[#74ACDF] font-black text-[10px] uppercase tracking-[0.2em] mb-2">EMAIL</label>
                            <InputText v-model="perfil.email" class="god-input w-full" />
                        </div>
                    </div>
                    <div class="flex flex-col border-t border-white/10 pt-6 mt-2">
                        <label class="text-red-400 font-black text-[10px] uppercase tracking-[0.2em] mb-2"><i class="pi pi-lock text-[9px]"></i> NUEVA CONTRASEÑA</label>
                        <Password v-model="perfil.password" toggleMask :feedback="false" class="w-full" inputClass="god-input w-full" placeholder="Solo si deseas cambiarla..." />
                    </div>
                    
                    <Button label="GUARDAR CAMBIOS" icon="pi pi-save" 
                            class="mt-6 bg-gradient-to-r from-[#74ACDF] to-[#0052D4] hover:scale-[1.01] transition-transform border-none rounded-xl font-black py-4 text-white uppercase tracking-[0.15em] flex justify-center shadow-[0_10px_20px_-10px_rgba(116,172,223,0.8)]" 
                            @click="guardarPerfil" :loading="cargando" />
                </div>
            </div>
        </div>

      </div>
    </main>

    <!-- 📺 MODAL PARA VER FOTO Y NOTAS -->
    <Dialog v-model:visible="verDetalle" modal :style="{ width: '450px' }" :closable="false" class="var-modal">
        <template #header>
            <div class="w-full text-center border-b border-white/10 pb-3">
                <span class="text-[#74ACDF] font-black text-xs tracking-[0.3em] uppercase flex items-center justify-center gap-2">
                    <i class="pi pi-camera"></i> FOTO Y NOTAS DEL CLIENTE
                </span>
            </div>
        </template>

        <div v-if="citaSeleccionada" class="p-2 pt-4 flex flex-col items-center text-center">
            <h3 class="text-2xl font-black text-white mb-1 tracking-tight">{{ citaSeleccionada.user?.name }}</h3>
            <span class="bg-[#74ACDF]/10 text-[#74ACDF] px-3 py-1 rounded-md text-[10px] font-bold tracking-widest uppercase border border-[#74ACDF]/20 mb-6">
                {{ citaSeleccionada.servicio?.nombre }}
            </span>
            
            <div class="w-full bg-[#0a0f1c] border border-white/5 rounded-xl p-5 mb-5 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-[#F2C94C]"></div>
                <span class="text-[10px] text-slate-500 block mb-2 font-black uppercase tracking-[0.2em] text-left">Instrucciones del Cliente:</span>
                <p class="text-slate-300 italic text-left text-sm m-0 border-l-2 border-white/10 pl-3">
                    "{{ citaSeleccionada.notas_cliente || 'El cliente no dejó ninguna nota. ¡Haz tu magia!' }}"
                </p>
            </div>

            <div v-if="citaSeleccionada.foto_referencia" class="w-full mb-2">
                <span class="text-[10px] text-slate-500 block mb-3 font-black uppercase tracking-[0.2em] text-left"><i class="pi pi-image"></i> Foto de Referencia:</span>
                <div class="rounded-xl overflow-hidden border-2 border-white/10 shadow-[0_10px_30px_rgba(0,0,0,0.5)] bg-black/50 p-2">
                    <img :src="'http://127.0.0.1:8000/storage/' + citaSeleccionada.foto_referencia" class="w-full h-auto object-contain max-h-[350px] rounded-lg" alt="Referencia del corte">
                </div>
            </div>
        </div>

        <template #footer>
            <Button label="CERRAR FOTO" class="w-full bg-white/5 text-white hover:bg-white/10 border-none font-black tracking-widest text-[10px] py-4" @click="verDetalle = false" />
        </template>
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
/* ==========================================================================
   🌑 TEMA ESTADIO (DARK MODE PREMIUM)
   ========================================================================== */
.admin-wrapper { display: flex; min-height: 100vh; background-color: #010409; background-size: cover; background-position: center top; background-attachment: fixed; font-family: 'Inter', system-ui, sans-serif; color: #fff; margin: -8px; position: relative; }
.bg-vignette { position: absolute; inset: 0; background: linear-gradient(to bottom, rgba(1, 4, 9, 0.4) 0%, rgba(1, 4, 9, 0.95) 100%); z-index: 0; pointer-events: none;}

/* 🚩 SIDEBAR */
.sidebar { width: 260px; background: rgba(2, 5, 10, 0.95); border-right: 1px solid rgba(255, 255, 255, 0.05); display: flex; flex-direction: column; z-index: 2; box-shadow: 15px 0 30px rgba(0,0,0,0.5); }
.sidebar-header { padding: 3rem 1.5rem 1.5rem; text-align: center; }
.glow-blue { box-shadow: 0 0 25px rgba(116, 172, 223, 0.15); }
.logo-container { width: 100px; height: 100px; margin: 0 auto 1.5rem; border-radius: 50%; overflow: hidden; background: transparent; padding: 5px; border: 1px solid rgba(255,255,255,0.1); }
.logo-img { width: 100%; height: 100%; object-fit: contain; border-radius: 50%; }
.brand-title { font-size: 1.3rem; font-weight: 900; letter-spacing: 2px; color: #fff; margin: 0;}
.sidebar-menu { flex: 1; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.8rem; }
.sidebar-footer { padding: 2rem; border-top: 1px solid rgba(255,255,255,0.05); }

/* Botones de menú */
:deep(.menu-btn) { 
    color: #94a3b8 !important; 
    font-weight: 700 !important; 
    justify-content: flex-start !important; 
    padding: 1rem 1.5rem !important;
    border-radius: 12px !important;
    transition: all 0.3s ease !important;
    font-size: 0.85rem !important;
    letter-spacing: 0.5px;
}
:deep(.menu-btn:hover) { background: rgba(255,255,255,0.05) !important; color: #fff !important; }
.active-link { 
    background: #0a1120 !important; 
    border: 1px solid rgba(116, 172, 223, 0.2) !important;
    color: #74ACDF !important; 
    box-shadow: inset 0 0 20px rgba(116, 172, 223, 0.05);
}

/* 🏟️ MAIN ÁREA */
.main-area { flex: 1; display: flex; flex-direction: column; z-index: 2; height: 100vh; overflow: hidden; }
.glass-header { padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center; background: transparent; border-bottom: 1px solid rgba(255,255,255,0.03); }
.content-padding { padding: 2.5rem 3rem; }

/* 🃏 TARJETAS DE CRISTAL (Paneles) */
.glass-panel { background: linear-gradient(145deg, rgba(13, 17, 28, 0.95), rgba(7, 10, 15, 0.98)); border-radius: 20px; padding: 2rem; backdrop-filter: blur(20px); }

/* 📝 INPUTS MODERNOS */
:deep(.god-input.p-inputtext), :deep(.god-input .p-inputtext), :deep(.god-input.p-password input) {
    background-color: #0b1121 !important; 
    border: 1px solid #1e293b !important; 
    color: #f8fafc !important; 
    border-radius: 0.75rem !important; 
    padding: 1rem 1.2rem !important; 
    font-size: 0.9rem !important;
    transition: all 0.3s ease !important;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.5) !important; 
}
:deep(.god-input.p-inputtext:focus), :deep(.god-input .p-inputtext:focus), :deep(.god-input.p-password input:focus) {
    border-color: #74ACDF !important;
    background-color: #0f172a !important;
    box-shadow: 0 0 0 2px rgba(116, 172, 223, 0.2), inset 0 2px 4px rgba(0,0,0,0.5) !important;
    outline: none !important;
}

/* 📋 TABLA */
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { 
    background: #0f172a !important; 
    color: #94a3b8 !important; 
    font-size: 0.65rem !important; 
    font-weight: 900 !important;
    letter-spacing: 0.2em;
    border-bottom: 1px solid #1e293b !important; 
    padding: 1rem !important;
}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; transition: background 0.2s ease; border-bottom: 1px solid rgba(255,255,255,0.02) !important;}
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(255,255,255,0.02) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) {
    border-bottom: 1px solid #1e293b !important;
    padding: 1.2rem 1rem !important;
}

/* 📺 MODAL DE FOTOS */
:deep(.var-modal .p-dialog-content) { background: #040914 !important; color: white !important; }
:deep(.var-modal .p-dialog-header) { background: #040914 !important; border-bottom: none !important; padding: 1.5rem 1.5rem 0 1.5rem !important;}
:deep(.var-modal .p-dialog-footer) { background: #040914 !important; border-top: none !important; padding: 0 1.5rem 1.5rem 1.5rem !important;}

/* Animaciones y Scroll */
.fadein { animation: fadeIn 0.4s ease-out forwards; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #74ACDF; }
</style>