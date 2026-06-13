import { createRouter, createWebHistory } from 'vue-router';

// 🚨 IMPORTACIONES EXACTAS BASADAS EN TUS CARPETAS REALES
import Login from '../views/Login.vue'; 
import AdminLayout from '../views/admin/AdminLayout.vue';
import AdminDashboard from '../views/admin/AdminDashboard.vue'; 
import BarberDashboard from '../views/barber/BarberDashboard.vue';  
import ClientDashboard from '../views/client/ClientDashboard.vue';  

const routes = [
  { 
      path: '/', 
      name: 'Login', 
      component: Login 
  },
  
  // 👑 NIVEL 1: ADMINISTRADOR (Diego)
  { 
    path: '/admin', 
    component: AdminLayout, 
    meta: { requiresAuth: true, role: 'admin' }, 
    children: [
        {
            path: '', 
            name: 'Dashboard Central', 
            component: AdminDashboard, // 👈 Ahora usa tu archivo real: AdminDashboard.vue
        },
        {
            path: 'servicios', 
            name: 'Catálogo de Servicios', 
            component: () => import('../views/admin/Servicios.vue'),
        },
        {
            path: 'reservas', 
            name: 'Gestión de Reservas', 
            component: () => import('../views/admin/Reservas.vue'),
        },
        {
            path: 'clientes', 
            name: 'Cartera de Clientes', 
            component: () => import('../views/admin/Clientes.vue'),
        },
        {
            path: 'barberos', 
            name: 'Nómina de Barberos', 
            component: () => import('../views/admin/Barberos.vue'),
        },
        {
            path: 'reportes', 
            name: 'Módulo de Reportes', 
            component: () => import('../views/admin/Reportes.vue'),
        }
    ]
  },

  // ✂️ NIVEL 2: BARBERO (Staff)
  { 
    path: '/barber', 
    name: 'BarberDashboard', 
    component: BarberDashboard, 
    meta: { requiresAuth: true, role: 'barber' }
  },

  // 👤 NIVEL 3: CLIENTE (Tribuna VIP)
  { 
    path: '/client', 
    name: 'ClientDashboard', 
    component: ClientDashboard, 
    meta: { requiresAuth: true, role: 'client' }
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

// 🛡️ EL GUARDIA DE SEGURIDAD (Revisa Token y Rol)
router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('token');
    const role = localStorage.getItem('role');

    // 1. Si la ruta requiere estar logueado y no hay token: ¡Afuera!
    if (to.meta.requiresAuth && !token) {
        alert('Tarjeta Roja 🟥: Por favor, inicia sesión primero.');
        return next('/'); 
    }

    // 2. Si la ruta es para un rol específico y el usuario tiene otro: ¡Acceso denegado!
    if (to.meta.role && to.meta.role !== role) {
        console.warn(`El sistema detectó rol: '${role}', pero esta pantalla requiere: '${to.meta.role}'`);
        alert('No tienes permisos tácticos para entrar a esta zona del campo.');
        return next('/'); 
    }

    next();
});

export default router;