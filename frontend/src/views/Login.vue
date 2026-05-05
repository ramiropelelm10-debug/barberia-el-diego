<template>
    <div class="login-wrapper">
        <!-- VIDEO DE FONDO: Maradona dominando en 4K -->
        <video :src="videoFondo" autoplay loop muted playsinline class="video-background"></video>
        
        <!-- OVERLAY: Casi invisible para que el 10 sea el protagonista -->
        <div class="video-overlay"></div>

        <div class="login-container">
            <div class="glass-card">
                <div class="card-content">
                    <h1 class="title-neon">D10S BARBER</h1>
                    <p class="subtitle">Inicia sesión para entrar a la cancha</p>

                    <div class="form-container">
                        <!-- CAMPO EMAIL -->
                        <div class="input-group">
                            <i class="pi pi-envelope input-icon"></i>
                            <InputText v-model="email" placeholder="Correo Electrónico" class="god-input" />
                        </div>

                        <!-- CAMPO PASSWORD -->
                        <div class="input-group">
                            <i class="pi pi-lock input-icon"></i>
                            <Password v-model="password" :feedback="false" toggleMask placeholder="Contraseña" class="w-full" inputClass="god-input" />
                        </div>

                        <!-- BOTÓN CON GLOW -->
                        <Button label="INGRESAR AHORA" class="btn-god" @click="iniciarSesion" />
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
import { ref } from 'vue';
import api from '../api/axios';
import { useRouter } from 'vue-router';
// Asegúrate de que el video esté en src/assets
import videoFondo from '../assets/bg-diego.mp4'; 

const email = ref('');
const password = ref('');
const router = useRouter();

const iniciarSesion = async () => {
    try {
        const res = await api.post('/login', { email: email.value, password: password.value });
        localStorage.setItem('token', res.data.access_token);
        localStorage.setItem('role', res.data.user.role);
        
        if (res.data.user.role === 'admin') router.push('/admin');
        else if (res.data.user.role === 'barber') router.push('/barber');
        else router.push('/client');
    } catch (error) {
        alert('Credenciales incorrectas. ¡Vuelve a intentar!');
    }
};
</script>

<style scoped>
/* ESTRUCTURA BASE */
.login-wrapper {
    position: relative;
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
    transform: translate(-50%, -50%);
    z-index: 1;
    object-fit: cover;
}

.video-overlay {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle, rgba(0,0,0,0) 0%, rgba(0,0,0,0.6) 100%);
    z-index: 2;
}

.login-container {
    position: relative;
    z-index: 3;
    width: 100%;
    max-width: 360px;
    padding: 20px;
}

/* EL CRISTAL: Aquí está el truco "God" */
.glass-card {
    background: rgba(255, 255, 255, 0.03); /* Casi nada de color */
    backdrop-filter: blur(12px); /* Desenfoque elegante */
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1); /* Borde sutil de cristal */
    border-radius: 30px;
    padding: 40px 30px;
    text-align: center;
    box-shadow: 0 25px 50px rgba(0,0,0,0.5);
}

.title-neon {
    font-size: 1.8rem;
    font-weight: 900;
    color: #fff;
    letter-spacing: 2px;
    margin-bottom: 5px;
    text-shadow: 0 0 10px rgba(0, 198, 255, 0.5);
}

.subtitle {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.85rem;
    margin-bottom: 35px;
}

/* INPUTS: Sin cajas, solo líneas */
.form-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 0;
    color: rgba(255, 255, 255, 0.4);
}

:deep(.god-input) {
    background: transparent !important;
    border: none !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
    border-radius: 0 !important;
    width: 100% !important;
    color: #fff !important;
    padding: 10px 10px 10px 30px !important;
    font-size: 0.95rem;
    transition: 0.3s;
}

:deep(.god-input:focus) {
    border-bottom-color: #00C6FF !important;
    box-shadow: none !important;
}

/* BOTÓN PREMIUM */
.btn-god {
    margin-top: 15px;
    background: linear-gradient(90deg, #0072FF, #00C6FF) !important;
    border: none !important;
    border-radius: 50px !important;
    padding: 15px !important;
    font-weight: 800 !important;
    color: #fff !important;
    box-shadow: 0 10px 20px rgba(0, 114, 255, 0.3) !important;
    transition: 0.3s;
}

.btn-god:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(0, 114, 255, 0.5) !important;
}

.footer-badge {
    margin-top: 30px;
    font-size: 0.65rem;
    color: rgba(255, 255, 255, 0.3);
    letter-spacing: 2px;
    font-weight: bold;
}
</style>