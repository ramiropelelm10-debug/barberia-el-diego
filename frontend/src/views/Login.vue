<template>
    <div class="login-wrapper">
        <video :src="videoFondo" autoplay loop muted playsinline class="video-background"></video>
        
        <div class="video-overlay"></div>

        <transition name="toast-fade">
            <div v-if="toast.visible" class="custom-toast" :class="toast.tipo">
                <i :class="toast.icono"></i>
                <span>{{ toast.mensaje }}</span>
            </div>
        </transition>

        <div class="login-container">
            <div class="glass-card">
                <div class="card-content">
                    <div class="logo-box">
                        <img :src="logoDiego" alt="D10S Logo" class="logo-login">
                    </div>

                    <h1 class="title-neon">D10S BARBER</h1>
                    <p class="subtitle">Inicia sesión para entrar a la cancha</p>

                    <div class="form-container">
                        <div class="input-group">
                            <i class="pi pi-envelope input-icon"></i>
                            <InputText v-model="form.email" placeholder="Correo Electrónico" class="god-input" @keyup.enter="iniciarSesion" />
                        </div>

                        <div class="input-group">
                            <i class="pi pi-lock input-icon"></i>
                            <Password v-model="form.password" :feedback="false" toggleMask placeholder="Contraseña" class="w-full" inputClass="god-input" @keyup.enter="iniciarSesion" />
                        </div>

                        <Button 
                            :label="cargando ? 'ENTRANDO...' : 'INGRESAR AHORA'" 
                            :icon="cargando ? 'pi pi-spin pi-spinner' : 'pi pi-sign-in'"
                            class="btn-god" 
                            @click="iniciarSesion" 
                            :disabled="cargando"
                        />

                        <div class="auth-links">
                            <a href="#" class="link-god">¿Olvidaste tu contraseña?</a>
                            <div class="divider"></div>
                            <span class="text-slate-400">¿Eres nuevo? </span>
                            <a href="#" class="link-god highlight">Regístrate aquí</a>
                        </div>
                    </div>

                    <div class="footer-badge">
                        <span>ESTILO MARADONA v2.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import videoFondo from '../assets/bg-diego.mp4'; 
import logoDiego from '../assets/logo-diego.png'; // 👈 Asegúrate de tenerlo en assets
import { useAuth } from '../composables/useAuth';

// Importamos la lógica del composable que separamos
const { form, cargando, toast, iniciarSesion } = useAuth();
</script>

<style scoped>
/* 🏟️ ESTRUCTURA TOTAL DEL CAMPO */
.login-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #000;
}

.video-background {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translate(-50%, -50%);
    z-index: 0;
    object-fit: cover;
}

.video-overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.8) 100%);
    z-index: 1;
}

.login-container {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 400px;
    padding: 20px;
}

/* 💎 EL CRISTAL (Glassmorphism) */
.glass-card {
    background: rgba(255, 255, 255, 0.05); 
    backdrop-filter: blur(20px); 
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.15); 
    border-radius: 35px;
    padding: 40px 40px; /* Ajustado para el logo */
    text-align: center;
    box-shadow: 0 25px 60px rgba(0,0,0,0.8);
}

.logo-box {
    margin-bottom: 20px;
}

.logo-login {
    width: 80px;
    height: 80px;
    filter: drop-shadow(0 0 10px rgba(0, 198, 255, 0.5));
}

.title-neon {
    font-family: 'Segoe UI', sans-serif !important;
    font-size: 2.2rem;
    font-weight: 900;
    color: #fff;
    letter-spacing: 3px;
    margin-bottom: 5px;
    text-shadow: 0 0 15px rgba(0, 198, 255, 0.8);
}

.subtitle {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.9rem;
    margin-bottom: 40px;
    letter-spacing: 1px;
}

/* ⌨️ INPUTS ESTILO "GOD" */
.form-container {
    display: flex;
    flex-direction: column;
    gap: 30px;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 0;
    color: #00C6FF;
    font-size: 1.2rem;
    z-index: 5;
}

:deep(.god-input) {
    background: transparent !important;
    border: none !important;
    border-bottom: 2px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 0 !important;
    width: 100% !important;
    color: #fff !important;
    padding: 12px 10px 12px 40px !important;
    font-size: 1.05rem !important;
    transition: all 0.4s ease;
}

:deep(.god-input:focus) {
    border-bottom-color: #00C6FF !important;
    background: rgba(255, 255, 255, 0.03) !important;
    box-shadow: none !important;
}

/* 🚀 BOTÓN DE ALTA GAMA */
.btn-god {
    margin-top: 10px;
    background: linear-gradient(90deg, #0072FF, #00C6FF) !important;
    border: none !important;
    border-radius: 50px !important;
    padding: 18px !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 2px !important;
    box-shadow: 0 10px 30px rgba(0, 114, 255, 0.5) !important;
    transition: all 0.3s ease;
}

.btn-god:hover:not(:disabled) {
    transform: translateY(-4px);
    box-shadow: 0 15px 40px rgba(0, 114, 255, 0.7) !important;
}

/* 🔗 LINKS DE AUTENTICACIÓN */
.auth-links {
    margin-top: 15px;
    font-size: 0.8rem;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.link-god {
    color: rgba(255, 255, 255, 0.5);
    text-decoration: none;
    transition: 0.3s;
}

.link-god:hover {
    color: #00C6FF;
}

.link-god.highlight {
    color: #00C6FF;
    font-weight: 800;
}

.footer-badge {
    margin-top: 40px;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.25);
    letter-spacing: 4px;
    font-weight: 900;
}

/* 🔔 TOAST FIX & ANIMATIONS */
.custom-toast { 
    position: fixed; top: 30px; right: 30px; padding: 1rem 2rem; border-radius: 15px; 
    display: flex; align-items: center; gap: 12px; font-weight: 700; z-index: 1000; 
    backdrop-filter: blur(15px); color: #fff; border: 1px solid rgba(255,255,255,0.1);
}
.custom-toast.success { background: rgba(34, 197, 94, 0.3); border-color: #22c55e; }
.custom-toast.error { background: rgba(239, 68, 68, 0.3); border-color: #ef4444; }

.toast-fade-enter-active { animation: toast-in 0.5s; }
.toast-fade-leave-active { animation: toast-in 0.5s reverse; }

@keyframes toast-in {
    0% { transform: translateX(100%); opacity: 0; }
    70% { transform: translateX(-10px); }
    100% { transform: translateX(0); opacity: 1; }
}
</style>