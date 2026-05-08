import { createRouter, createWebHistory } from 'vue-router';
import Login from '../views/Login.vue';

// 1. ¡CORREGIDO! Ahora apunta a donde realmente guardaste el Layout
import AdminLayout from '../views/admin/AdminLayout.vue';

const routes = [
  { 
      path: '/', 
      name: 'Login', 
      component: Login 
  },
  { 
    path: '/admin', 
    component: AdminLayout, 
    meta: { requiresAuth: true, role: 'admin' }, 
    children: [
        {
            path: '', 
            name: 'Dashboard Central', 
            // 2. Apuntamos al archivo que ya tienes creado ahí
            component: () => import('../views/admin/AdminDashboard.vue'),
        },
        {
            path: 'servicios', 
            name: 'Catálogo de Servicios', 
            // 3. ¡OJO! Tienes que crear este archivo vacío en esa misma carpeta
            component: () => import('../views/admin/Servicios.vue'),
        },
        // ⚽ Gestión de Citas/Reservas
        {
            path: 'reservas', 
            name: 'Gestión de Reservas', 
            component: () => import('../views/admin/Reservas.vue'),
        },
        // ⚽ Cartera de Clientes 
        {
            path: 'clientes', 
            name: 'Cartera de Clientes', 
            component: () => import('../views/admin/Clientes.vue'),
        },
        // ⚽ Nómina de Barberos
        {
            path: 'barberos', 
            name: 'Nómina de Barberos', 
            component: () => import('../views/admin/Barberos.vue'),
        },
        // ⚽ ¡NUEVO JUGADOR: MÓDULO DE REPORTES!
        {
            path: 'reportes', 
            name: 'Módulo de Reportes', 
            component: () => import('../views/admin/Reportes.vue'),
        }
    ]
  },
  { 
    path: '/barber', 
    name: 'BarberDashboard', 
    component: () => import('../views/barber/BarberDashboard.vue'),
    meta: { requiresAuth: true, role: 'barber' }
  },
  { 
    path: '/client', 
    name: 'ClientDashboard', 
    component: () => import('../views/client/ClientDashboard.vue'),
    meta: { requiresAuth: true, role: 'client' }
  }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

// 🛡️ EL GUARDIA DE SEGURIDAD
router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('token');
    const role = localStorage.getItem('role');

    if (to.meta.requiresAuth && !token) {
        alert('Acceso denegado. Por favor, inicia sesión.');
        return next('/'); 
    }

    if (to.meta.role && to.meta.role !== role) {
        alert('No tienes permisos para ver esta página.');
        return next('/'); 
    }

    next();
});

export default router;