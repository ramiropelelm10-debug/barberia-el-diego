<template>
  <div class="admin-wrapper dark-theme" :style="{ backgroundImage: `url(${fondoDashboard})` }">
    <div class="bg-vignette"></div>

    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container">
            <img :src="logoDiego" alt="Logo D10S" class="logo-img">
        </div>
        <h2 class="brand-title">D10S BARBER</h2>
        <span class="status-badge client-badge">ZONA HINCHA</span>
      </div>
      
      <nav class="sidebar-menu">
        <Button label="Sacar Turno" icon="pi pi-plus-circle" text 
                :class="['menu-btn', { 'active-link': seccion === 'reservar' }]" @click="seccion = 'reservar'" />
        
        <Button label="Mis Partidos" icon="pi pi-history" text 
                :class="['menu-btn', { 'active-link': seccion === 'historial' }]" @click="seccion = 'historial'" />
        
        <Button label="Mi Perfil" icon="pi pi-user" text 
                :class="['menu-btn', { 'active-link': seccion === 'perfil' }]" @click="seccion = 'perfil'" />
      </nav>

      <div class="sidebar-footer">
        <Button label="Salir del Estadio" icon="pi pi-power-off" text class="logout-btn w-full" @click="cerrarSesion" />
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <div class="breadcrumb">
            <span class="text-slate-300">Cliente / </span> 
            <strong class="text-white">{{ seccion.toUpperCase() }}</strong>
        </div>
        <div class="user-profile">
            <div class="user-info-text">
                <span class="user-name">{{ userProfile.name || 'Hincha' }}</span>
                <span class="user-role">Cliente Titular</span>
            </div>
            <img src="https://i.pravatar.cc/150?img=33" alt="Avatar" class="avatar-img">
        </div>
      </header>

      <div class="content-padding">
        
        <div v-if="seccion === 'reservar'" class="fadein">
            <div class="welcome-text mb-5">
                <h1 class="main-title">¡Prepara tu <span class="text-neon-blue">Mejor Jugada</span>! ✂️</h1>
                <p class="subtitle-text">Reserva con tu barbero favorito y elige tu estilo único.</p>
            </div>

            <div class="grid-booking">
                <div class="glass-panel booking-card">
                    <div class="form-container">
                        <div class="field">
                            <label>1. ¿QUÉ CORTE HACEMOS? (SERVICIO)</label>
                            <Dropdown v-model="formulario.servicio_id" :options="servicios" optionLabel="nombre" optionValue="id" 
                                      placeholder="Selecciona un servicio" class="god-input w-full" />
                        </div>
                        
                        <div class="field">
                            <label>2. ELIGE A TU 10 (BARBERO)</label>
                            <Dropdown v-model="formulario.barbero_id" :options="barberos" optionLabel="name" optionValue="id" 
                                      placeholder="Selecciona a tu barbero" class="god-input w-full" />
                        </div>

                        <div class="flex gap-3">
                            <div class="field flex-1">
                                <label>3. FECHA</label>
                                <Calendar v-model="formulario.fecha" dateFormat="yy-mm-dd" :minDate="new Date()" 
                                          class="god-input w-full" placeholder="Selecciona día" />
                            </div>
                            <div class="field flex-1">
                                <label>4. HORA</label>
                                <InputMask v-model="formulario.hora" mask="99:99" placeholder="00:00" class="god-input w-full" />
                            </div>
                        </div>

                        <div class="field">
                            <label>5. NOTAS Y FOTO DE REFERENCIA (URL)</label>
                            <Textarea v-model="formulario.notas_cliente" rows="2" placeholder="Ej: Degradado bajo, no tocar arriba..." 
                                      class="god-input w-full mb-3" />
                            <InputText v-model="formulario.foto_referencia" placeholder="Pega la URL de la foto de tu estilo" 
                                       class="god-input w-full" />
                        </div>

                        <Button label="CONFIRMAR RESERVA" icon="pi pi-check-circle" class="btn-god w-full mt-2" 
                                @click="confirmar" :loading="cargando" />
                    </div>
                </div>

                <div class="glass-panel price-display">
                    <span class="gold-text text-xs font-bold uppercase tracking-widest">Inversión en tu Estilo</span>
                    <h2 class="text-white text-6xl font-black mt-2">Bs. {{ precioSeleccionado }}</h2>
                    <p class="text-slate-400 text-xs mt-4 italic">* El pago se realiza en la barbería al terminar.</p>
                </div>
            </div>
        </div>

        <div v-if="seccion === 'historial'" class="fadein">
            <div class="welcome-text mb-4">
                <h1>Tu <span class="text-neon-blue">Historial</span> 🏟️</h1>
            </div>
            <div class="table-container glass-panel">
                <DataTable :value="misReservas" :loading="cargando" class="dark-table">
                    <template #empty><div class="p-4 text-center text-slate-500">Aún no has agendado ningún partido.</div></template>
                    <Column field="fecha" header="FECHA" style="width: 20%"></Column>
                    <Column field="hora" header="HORA" style="width: 15%"></Column>
                    <Column field="servicio.nombre" header="SERVICIO" style="width: 25%"></Column>
                    <Column field="barbero.name" header="BARBERO" style="width: 20%"></Column>
                    <Column header="ESTADO" style="width: 20%">
                        <template #body="slotProps">
                            <div class="flex align-items-center">
                                <Tag :value="slotProps.data.estado.toUpperCase()" :severity="getSeverity(slotProps.data.estado)" />
                                <Button v-if="slotProps.data.estado === 'pendiente'" 
                                        icon="pi pi-times" 
                                        class="p-button-rounded p-button-danger p-button-text ml-2" 
                                        @click="cancelarCita(slotProps.data.id)" />
                            </div>
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <div v-if="seccion === 'perfil'" class="fadein">
            <div class="glass-panel" style="max-width: 600px;">
                <h3 class="gold-text mb-4 uppercase font-bold tracking-widest">Mi Ficha Personal</h3>
                <div class="form-container">
                    <div class="field mb-3">
                        <label class="text-xs gold-text font-bold">NOMBRE</label>
                        <InputText v-model="userProfile.name" class="god-input w-full" />
                    </div>
                    <div class="field mb-3">
                        <label class="text-xs gold-text font-bold">TELÉFONO</label>
                        <InputText v-model="userProfile.phone" class="god-input w-full" />
                    </div>
                    <Button label="ACTUALIZAR DATOS" icon="pi pi-save" class="btn-god w-full mt-3" />
                </div>
            </div>
        </div>

      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRouter } from 'vue-router';
import { useClientBooking } from '../../composables/useClientBooking';
import logoDiego from '../../assets/logo-diego.png'; 
import fondoDashboard from '../../assets/dasboard-barber.png';

const router = useRouter();
const seccion = ref('reservar');

// Cargamos la lógica desde el JS
const { 
    barberos, servicios, misReservas, formulario, userProfile, cargando, 
    cargarDatosCliente, agendarCita, cancelarCita 
} = useClientBooking();

const nombreUsuario = localStorage.getItem('userName') || 'Hincha';

const precioSeleccionado = computed(() => {
    const s = servicios.value.find(x => x.id === formulario.value.servicio_id);
    return s ? s.precio : 0;
});

const confirmar = async () => {
    const exito = await agendarCita();
    if (exito) seccion.value = 'historial';
};

const getSeverity = (estado) => {
    switch (estado.toLowerCase()) {
        case 'completada': return 'success';
        case 'pendiente': return 'warning';
        case 'confirmada': return 'info';
        case 'cancelada': return 'danger';
        default: return 'warning';
    }
};

const cerrarSesion = () => { localStorage.clear(); router.push('/'); };

onMounted(cargarDatosCliente);
</script>

<style scoped>
/* 🏟️ LAYOUT BASE */
.admin-wrapper { 
    display: flex; 
    min-height: 100vh; 
    background-size: cover; 
    background-position: center top; 
    background-attachment: fixed; 
    position: relative; 
    margin: -8px; 
    background-color: #010409;
}

.bg-vignette { 
    position: absolute; 
    inset: 0; 
    background: linear-gradient(rgba(1, 4, 9, 0.5), rgba(1, 4, 9, 0.95)); 
    z-index: 0; 
}

/* 🚩 SIDEBAR */
.sidebar { 
    width: 260px; 
    background: rgba(4, 9, 18, 0.85); 
    z-index: 2; 
    backdrop-filter: blur(15px); 
    display: flex; 
    flex-direction: column; 
    border-right: 1px solid rgba(116, 172, 223, 0.1);
}

.sidebar-header { padding: 2.5rem 1rem 1rem; text-align: center; }
.logo-container { width: 85px; height: 85px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; background: #fff; padding: 8px; border: 2px solid #74ACDF; }
.logo-img { width: 100%; height: 100%; object-fit: contain; }
.brand-title { font-size: 1.1rem; font-weight: 900; color: #fff; letter-spacing: 2px; }
.client-badge { color: #00C6FF !important; border: 1px solid #00C6FF; padding: 2px 10px; border-radius: 20px; font-size: 0.6rem; font-weight: 900; }

.sidebar-menu { flex: 1; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
:deep(.menu-btn) { color: #cbd5e1 !important; justify-content: flex-start !important; font-weight: 600 !important; }
.active-link { background: rgba(29, 78, 216, 0.3) !important; border-left: 4px solid #74ACDF !important; color: #fff !important; }

.main-area { flex: 1; display: flex; flex-direction: column; z-index: 2; position: relative; }
.content-padding { padding: 2rem 4rem; }

/* 💎 GLASSMOPRHISM */
.glass-panel { 
    background: rgba(4, 9, 18, 0.65); 
    border: 1px solid rgba(116, 172, 223, 0.15); 
    border-radius: 25px; 
    padding: 2rem; 
    backdrop-filter: blur(25px); 
}

/* 📅 SECCIÓN RESERVA */
.grid-booking { display: grid; grid-template-columns: 1.6fr 1fr; gap: 30px; align-items: start; }
.booking-card { padding: 35px !important; }
.price-display { text-align: center; padding: 50px !important; border: 1px solid rgba(241, 196, 15, 0.2) !important; }

.main-title { font-size: 2.5rem; font-weight: 900; color: #fff; }
.subtitle-text { color: rgba(255,255,255,0.6); font-size: 1.1rem; }

/* ⌨️ FORMULARIOS */
.field label { 
    display: block; 
    font-size: 0.75rem; 
    color: #F1C40F; 
    font-weight: 900; 
    margin-bottom: 10px; 
    letter-spacing: 1px;
}

:deep(.god-input) { 
    background: rgba(255, 255, 255, 0.05) !important; 
    border: 1px solid rgba(255, 255, 255, 0.1) !important; 
    border-radius: 12px !important; 
    color: #fff !important; 
    padding: 12px !important;
}

:deep(.god-input:focus) { border-color: #74ACDF !important; background: rgba(255, 255, 255, 0.1) !important; }

.btn-god { 
    background: linear-gradient(90deg, #0072FF, #00C6FF) !important; 
    border: none !important; 
    border-radius: 50px !important; 
    font-weight: 900 !important; 
    padding: 18px !important;
    box-shadow: 0 10px 20px rgba(0, 114, 255, 0.3) !important;
}

/* ✨ OTROS */
.gold-text { color: #F1C40F; }
.text-neon-blue { color: #74ACDF; text-shadow: 0 0 10px rgba(116, 172, 223, 0.8); }
.topbar { padding: 1.5rem 4rem; display: flex; justify-content: space-between; align-items: center; }
.avatar-img { width: 40px; height: 40px; border-radius: 50%; border: 2px solid #74ACDF; }
.fadein { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { background: transparent !important; color: #74ACDF !important; font-size: 0.75rem; }
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; color: #fff !important; }
</style>