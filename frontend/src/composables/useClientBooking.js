import { ref } from 'vue';
import api from '../api/axios';

export function useClientBooking() {
    const barberos = ref([]);
    const servicios = ref([]);
    const misReservas = ref([]);
    const cargando = ref(false);
    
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
            const [resB, resS, resR] = await Promise.all([
                api.get('/public/barberos'),
                api.get('/public/servicios'),
                api.get('/cliente/mis-reservas')
            ]);
            barberos.value = resB.data;
            servicios.value = resS.data;
            misReservas.value = resR.data;
        } catch (error) {
            console.error("Error en el vestuario:", error);
        } finally {
            cargando.value = false;
        }
    };

    const agendarCita = async () => {
        cargando.value = true;
        try {
            // El backend ya sabe quién es el user por el token de Sanctum
            await api.post('/reservas', formulario.value);
            alert("¡Golazo! Tu reserva ha sido agendada.");
            await cargarDatosCliente(); // Recargamos para que aparezca en el historial
            return true;
        } catch (error) {
            alert("Error al agendar. Revisa los campos obligatorios.");
            return false;
        } finally {
            cargando.value = false;
        }
    };

    const cancelarCita = async (id) => {
        if (!confirm("¿Seguro que quieres cancelar tu turno? El barbero ya tenía las tijeras listas...")) return;
        try {
            await api.patch(`/reservas/${id}/estado`, { estado: 'cancelada' });
            await cargarDatosCliente();
        } catch (error) {
            alert("No se pudo cancelar. Quizás el barbero ya confirmó la cita.");
        }
    };

    return { 
        barberos, servicios, misReservas, formulario, cargando, 
        cargarDatosCliente, agendarCita, cancelarCita 
    };
}