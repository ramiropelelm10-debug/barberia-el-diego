import { ref } from 'vue';
import api from '../api/axios';

export function useReservas() {
    const reservas = ref([]);
    const cargando = ref(true);

    // Arreglos que almacenan las opciones para los campos de selección (selects)
    const clientesDisponibles = ref([]);
    const barberosDisponibles = ref([]);
    const serviciosDisponibles = ref([]);

    // Variables reactivas para el estado de creación y control de notificaciones
    const mostrarModalNuevo = ref(false);
    const nuevaReserva = ref({ user_id: '', barbero_id: '', servicio_id: '', fecha: '', hora: '' });
    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });

    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    const cargarReservas = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/reservas');
            reservas.value = res.data;
        } catch (e) {
            mostrarNotificacion("Error al cargar la agenda", "error");
        } finally {
            cargando.value = false;
        }
    };

    const cargarListas = async () => {
        try {
            const [resClientes, resBarberos, resServicios] = await Promise.all([
                api.get('/clientes'),
                api.get('/barberos'),
                api.get('/servicios')
            ]);
            clientesDisponibles.value = resClientes.data;
            barberosDisponibles.value = resBarberos.data;
            serviciosDisponibles.value = resServicios.data;
        } catch (e) {
            console.error("Error cargando listas", e);
        }
    };

    const abrirModalNuevo = async () => {
        await cargarListas();
        nuevaReserva.value = { user_id: '', barbero_id: '', servicio_id: '', fecha: '', hora: '', estado: 'pendiente' };
        mostrarModalNuevo.value = true;
    };

    const guardarReserva = async () => {
        try {
            await api.post('/reservas', nuevaReserva.value);
            mostrarNotificacion("¡Reserva agendada con éxito!", "success");
            mostrarModalNuevo.value = false;
            await cargarReservas();
        } catch (error) {
            mostrarNotificacion("Error al guardar la reserva.", "error");
        }
    };

    const cambiarEstado = async (id, nuevoEstado) => {
        try {
            await api.patch(`/reservas/${id}/estado`, { estado: nuevoEstado });
            mostrarNotificacion(`Cita marcada como: ${nuevoEstado}`, "success");
            await cargarReservas();
        } catch (error) {
            mostrarNotificacion("Error al cambiar estado.", "error");
        }
    };

    const eliminarReserva = async (id) => {
        if(confirm("¿Estás seguro de querer cancelar y eliminar esta reserva?")) {
            try {
                await api.delete(`/reservas/${id}`);
                mostrarNotificacion("Reserva eliminada.", "success");
                await cargarReservas();
            } catch (error) {
                mostrarNotificacion("Error al eliminar.", "error");
            }
        }
    };

    return {
        reservas, cargando, toast, 
        mostrarModalNuevo, nuevaReserva, 
        clientesDisponibles, barberosDisponibles, serviciosDisponibles,
        cargarReservas, abrirModalNuevo, guardarReserva, cambiarEstado, eliminarReserva
    };
}