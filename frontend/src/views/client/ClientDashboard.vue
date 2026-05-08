<template>
  <div class="admin-wrapper dark-theme" :style="{ backgroundImage: `url(${fondoDashboard})` }">
    <div class="bg-vignette"></div>

    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container"><img :src="logoDiego" class="logo-img"></div>
        <h2 class="brand-title">D10S BARBER</h2>
        <span class="status-badge client-badge">ZONA HINCHA</span>
      </div>
      <nav class="sidebar-menu">
        <Button label="Sacar Turno" icon="pi pi-plus-circle" text :class="['menu-btn', { 'active-link': seccion === 'reservar' }]" @click="seccion = 'reservar'" />
        <Button label="Mis Reservas" icon="pi pi-history" text :class="['menu-btn', { 'active-link': seccion === 'historial' }]" @click="seccion = 'historial'" />
        <Button label="Mi Ficha" icon="pi pi-user" text :class="['menu-btn', { 'active-link': seccion === 'perfil' }]" @click="seccion = 'perfil'" />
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
                <span class="user-role">Cliente VIP</span>
            </div>
            <img src="https://i.pravatar.cc/150?img=33" alt="Avatar" class="avatar-img">
        </div>
      </header>

      <div class="content-padding">
        
        <div v-if="seccion === 'reservar'" class="fadein">
            <div class="welcome-text-container mb-5">
                <h1 class="main-title">¡Prepara tu <span class="text-neon-blue">Mejor Jugada</span>! ✂️</h1>
                <p class="subtitle-text">Reserva con tu barbero favorito y elige tu estilo único.</p>
            </div>

            <div class="grid-booking">
                <div class="glass-panel booking-card">
                    <div class="form-container">
                        <div class="field">
                            <label>1. ¿QUÉ CORTE HACEMOS? (SERVICIO)</label>
                            <Dropdown v-model="formulario.servicio_id" :options="servicios" optionLabel="nombre" optionValue="id" placeholder="Selecciona un servicio" class="god-input w-full" />
                        </div>
                        <div class="field">
                            <label>2. ELIGE A TU 10 (BARBERO)</label>
                            <Dropdown v-model="formulario.barbero_id" :options="barberos" optionLabel="name" optionValue="id" placeholder="¿Quién te atiende?" class="god-input w-full" />
                        </div>
                        <div class="flex gap-3">
                            <div class="field flex-1">
                                <label>3. FECHA</label>
                                <Calendar v-model="formulario.fecha" dateFormat="yy-mm-dd" :minDate="new Date()" class="god-input w-full" />
                            </div>
                            <div class="field flex-1">
                                <label>4. HORA</label>
                                <InputMask v-model="formulario.hora" mask="99:99" placeholder="00:00" class="god-input w-full" />
                            </div>
                        </div>
                        <div class="field">
                            <label>5. NOTAS Y FOTO DE REFERENCIA</label>
                            <Textarea v-model="formulario.notas_cliente" rows="2" placeholder="Ej: Degradado bajo..." class="god-input w-full mb-3" />
                            <InputText v-model="formulario.foto_referencia" placeholder="URL de la foto de referencia" class="god-input w-full" />
                        </div>
                        <Button label="CONFIRMAR RESERVA" icon="pi pi-check-circle" class="btn-god w-full mt-2" @click="confirmar" :loading="cargando" />
                    </div>
                </div>

                <div class="glass-panel price-display">
                    <span class="gold-text text-xs font-bold uppercase tracking-widest">Inversión en Estilo</span>
                    <h2 class="text-white text-6xl font-black mt-2">Bs. {{ precioSeleccionado }}</h2>
                    <p class="text-slate-400 text-xs mt-4 italic">* El pago se realiza en la barbería al terminar.</p>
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
const { barberos, servicios, misReservas, formulario, userProfile, cargando, cargarDatosCliente, agendarCita } = useClientBooking();

const precioSeleccionado = computed(() => {
    const s = servicios.value.find(x => x.id === formulario.value.servicio_id);
    return s ? s.precio : 0;
});

const confirmar = async () => {
    const exito = await agendarCita();
    if (exito) seccion.value = 'historial';
};

const cerrarSesion = () => { localStorage.clear(); router.push('/'); };
onMounted(cargarDatosCliente);
</script>

<style scoped>
.admin-wrapper { display: flex; min-height: 100vh; background-size: cover; background-position: center top; background-attachment: fixed; position: relative; margin: -8px; }
.bg-vignette { position: absolute; inset: 0; background: linear-gradient(rgba(1, 4, 9, 0.5), rgba(1, 4, 9, 0.95)); z-index: 0; }
.sidebar { width: 260px; background: rgba(4, 9, 18, 0.85); z-index: 2; backdrop-filter: blur(15px); display: flex; flex-direction: column; }
.main-area { flex: 1; display: flex; flex-direction: column; z-index: 2; }
.content-padding { padding: 1rem 4rem; }
.welcome-text-container { margin-top: 1.5rem; }

/* 💎 GLASSMOPRHISM REFORZADO */
.glass-panel { background: rgba(4, 9, 18, 0.6); border: 1px solid rgba(116, 172, 223, 0.15); border-radius: 20px; padding: 2.5rem; backdrop-filter: blur(25px); }
.grid-booking { display: grid; grid-template-columns: 1.7fr 1fr; gap: 30px; align-items: start; }
.price-display { text-align: center; padding: 50px !important; border: 1px solid rgba(241, 196, 15, 0.2) !important; }

/* ⌨️ INPUTS (CORRECCIÓN DE VISIBILIDAD) */
.field label { display: block; font-size: 0.75rem; color: #F1C40F; font-weight: 900; margin-bottom: 10px; letter-spacing: 1px; }
:deep(.god-input) { background: rgba(255, 255, 255, 0.05) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; border-radius: 10px !important; color: #fff !important; padding: 12px !important; }
:deep(.p-dropdown-label), :deep(.p-inputtext) { color: #fff !important; }

.btn-god { background: linear-gradient(90deg, #0072FF, #00C6FF) !important; border: none !important; border-radius: 50px !important; font-weight: 900 !important; padding: 18px !important; }
.gold-text { color: #F1C40F; }
.text-neon-blue { color: #74ACDF; text-shadow: 0 0 10px rgba(116, 172, 223, 0.8); }
.active-link { background: rgba(29, 78, 216, 0.3) !important; border-left: 4px solid #74ACDF !important; color: #fff !important; }
.fadein { animation: fadeIn 0.4s ease-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>