import { ref } from 'vue';
import api from '../api/axios';

export function useClientBooking() {
    const barberos = ref([]);
    const servicios = ref([]);
    const misReservas = ref([]);
    const cargando = ref(false);
    const userProfile = ref({ name: '', email: '', phone: '' });

    const formulario = ref({
        servicio_id: null,
        barbero_id: null,
        fecha: null,
        hora: '',
        notas_cliente: '',
        foto_referencia: ''
    });

    const cargarDatosCliente = async () => {
        cargando.value = true;
        try {
            const [resB, resS, resR, resU] = await Promise.all([
                api.get('/public/barberos'),
                api.get('/public/servicios'),
                api.get('/cliente/mis-reservas'),
                api.get('/user')
            ]);
            barberos.value = resB.data;
            servicios.value = resS.data;
            misReservas.value = resR.data;
            userProfile.value = resU.data;
        } catch (error) { console.error("Error al cargar datos:", error); }
        finally { cargando.value = false; }
    };

    const agendarCita = async () => {
        if (!formulario.value.servicio_id || !formulario.value.barbero_id) {
            alert("Selecciona servicio y barbero.");
            return false;
        }
        cargando.value = true;
        try {
            await api.post('/reservas', formulario.value);
            alert("¡Turno agendado! Nos vemos en la barbería.");
            await cargarDatosCliente();
            return true;
        } catch (error) {
            alert("Error al agendar. Revisa la disponibilidad.");
            return false;
        } finally { cargando.value = false; }
    };

    return { 
        barberos, servicios, misReservas, formulario, userProfile, 
        cargando, cargarDatosCliente, agendarCita 
    };
}