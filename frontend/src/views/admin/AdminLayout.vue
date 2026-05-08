<template>
  <div class="admin-wrapper dark-theme" :style="{ backgroundImage: `url(${fondoDashboard})` }">
    <div class="bg-vignette"></div>

    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="logo-container">
            <img :src="logoDiego" alt="Logo D10S" class="logo-img">
        </div>
        <h2 class="brand-title">D10S BARBER</h2>
        <span class="status-badge">PANEL OFICIAL</span>
      </div>
      
      <nav class="sidebar-menu">
        <Button label="Dashboard" icon="pi pi-home" text class="menu-btn" :class="{ 'active-link': route.path === '/admin' }" @click="irA('/admin')" />
        
        <Button label="Barberos" icon="pi pi-users" text class="menu-btn" :class="{ 'active-link': route.path === '/admin/barberos' }" @click="irA('/admin/barberos')" />
        
        <Button label="Servicios" icon="pi pi-briefcase" text class="menu-btn" :class="{ 'active-link': route.path === '/admin/servicios' }" @click="irA('/admin/servicios')" />
        <Button label="Reservas" icon="pi pi-calendar" text class="menu-btn" :class="{ 'active-link': route.path === '/admin/reservas' }" @click="irA('/admin/reservas')" />
        <Button label="Clientes" icon="pi pi-user" text class="menu-btn" :class="{ 'active-link': route.path === '/admin/clientes' }" @click="irA('/admin/clientes')" />
        
        <Button label="Reportes" icon="pi pi-chart-line" text class="menu-btn" :class="{ 'active-link': route.path === '/admin/reportes' }" @click="irA('/admin/reportes')" />
        
        <Button label="Configuración" icon="pi pi-cog" text class="menu-btn" />
      </nav>

      <div class="sidebar-footer">
        <Button label="Cerrar Sesión" icon="pi pi-power-off" text class="logout-btn w-full" @click="cerrarSesion" />
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <div class="breadcrumb" style="display: flex; align-items: center; gap: 15px;">
            <i class="pi pi-bars" style="font-size: 1.2rem; cursor: pointer; color: #fff;"></i>
            <div>
                <span class="text-slate-300">Admin / </span> <strong class="text-white">{{ route.name || 'Panel' }}</strong>
            </div>
        </div>
        <div class="user-profile">
            <img src="https://i.pravatar.cc/150?img=11" alt="Admin" class="avatar-img">
            <div class="user-info-text">
                <span class="user-name">Diego Admin</span>
                <span class="user-role">Administrador</span>
            </div>
            <i class="pi pi-chevron-down ml-2" style="font-size: 0.8rem; color: #fff;"></i>
        </div>
      </header>

      <div class="content-padding">
        <router-view></router-view>
      </div>
    </main>
  </div>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router';
import logoDiego from '../../assets/logo-diego.png'; 
import fondoDashboard from '../../assets/dasboard-barber.png';

const route = useRoute();
const router = useRouter();

const irA = (ruta) => {
    router.push(ruta);
};

const cerrarSesion = () => {
  localStorage.clear();
  router.push('/');
};
</script>

<style scoped>
.admin-wrapper { display: flex; min-height: 100vh; background-color: #010409; background-size: cover; background-position: center top; background-attachment: fixed; font-family: 'Segoe UI', sans-serif; color: #fff; margin: -8px; position: relative; }
.bg-vignette { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to bottom, rgba(1, 4, 9, 0.4) 0%, rgba(1, 4, 9, 0.9) 100%); z-index: 0; }

.sidebar { width: 260px; background: rgba(4, 9, 18, 0.85); border-right: 1px solid rgba(116, 172, 223, 0.1); display: flex; flex-direction: column; z-index: 2; backdrop-filter: blur(12px); }
.sidebar-header { padding: 2.5rem 1rem 1rem; text-align: center; }
.logo-container { width: 110px; height: 110px; margin: 0 auto 1.2rem; border-radius: 50%; overflow: hidden; background: #fff; padding: 10px; border: 3px solid #74ACDF; box-shadow: 0 0 20px rgba(116, 172, 223, 0.4); }
.logo-img { width: 100%; height: 100%; object-fit: contain; }
.brand-title { font-size: 1.4rem; font-weight: 900; letter-spacing: 1.5px; margin: 0; color: #fff; text-shadow: 0 0 10px rgba(116,172,223,0.5); }
.status-badge { color: #F1C40F; font-size: 0.7rem; font-weight: 700; letter-spacing: 2.5px; }

.sidebar-menu { flex: 1; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
:deep(.menu-btn) { color: #cbd5e1 !important; font-weight: 600 !important; justify-content: flex-start !important; }
:deep(.menu-btn:hover) { color: #fff !important; background: rgba(116, 172, 223, 0.1) !important; transform: translateX(3px); transition: all 0.2s; }
.active-link { background: #1d4ed8 !important; color: #fff !important; border-radius: 8px !important;}
.sidebar-footer { padding: 1.5rem; border-top: 1px solid rgba(255, 255, 255, 0.05); }
.logout-btn { color: #ef4444 !important; font-weight: bold !important; font-size: 1rem !important; }

.main-area { flex: 1; display: flex; flex-direction: column; z-index: 2; }
.topbar { padding: 1.5rem 3rem; display: flex; justify-content: space-between; align-items: center; background: transparent; border-bottom: none; }
.text-slate-300 { color: #94a3b8; font-size: 0.9rem; }
.text-white { color: #fff; font-weight: 700; font-size: 0.9rem; }
.user-profile { display: flex; align-items: center; gap: 12px; cursor: pointer; }
.avatar-img { width: 35px; height: 35px; border-radius: 50%; border: 2px solid #74ACDF; } 
.user-info-text { display: flex; flex-direction: column; line-height: 1.2; color: #fff; text-align: right;}
.user-name { font-weight: 700; font-size: 0.85rem; } 
.user-role { font-size: 0.7rem; color: #74ACDF; } 
.content-padding { padding: 1rem 3rem 3rem 3rem; }
</style>