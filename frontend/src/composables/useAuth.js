import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import api from '../api/axios';

export function useAuth() {
    const router = useRouter();
    const cargando = ref(false);
    
    const form = reactive({ email: '', password: '' });
    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });

    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    const iniciarSesion = async () => {
        if (!form.email || !form.password) {
            mostrarNotificacion("Por favor, completa todos los campos.", "error");
            return;
        }

        cargando.value = true;
        try {
            const res = await api.post('/login', form);
            
            localStorage.setItem('token', res.data.access_token);
            localStorage.setItem('role', res.data.user.role);
            localStorage.setItem('userName', res.data.user.name);
            
            mostrarNotificacion(`Bienvenido, ${res.data.user.name}.`, "success");

            // ⚽ REDIRECCIÓN EXACTA A LAS CANCHAS
            setTimeout(() => {
                const role = res.data.user.role;
                if (role === 'admin') router.push('/admin');
                else if (role === 'barber') router.push('/barber');
                else router.push('/client');
            }, 1000);

        } catch (error) {
            console.error(error);
            mostrarNotificacion("Credenciales incorrectas. ¡Vuelve a intentar!", "error");
        } finally {
            cargando.value = false;
        }
    };

    return { form, cargando, toast, iniciarSesion };
}