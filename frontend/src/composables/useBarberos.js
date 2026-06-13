import { ref } from 'vue';
import api from '../api/axios'; // Ajusta la ruta según tu estructura

export function useBarberos() {
    const barberos = ref([]);
    const cargando = ref(true);

    // Estados de Modales
    const mostrarModalNuevo = ref(false);
    const nuevoBarbero = ref({ name: '', email: '', telefono: '', password: '', specialty: '' });
    const mostrarModalEditar = ref(false);
    const barberoEditando = ref({ id: null, name: '', email: '', telefono: '', specialty: '' });

    // Configuración del sistema de alertas (Toast)
    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    // --- OPERACIONES CRUD PRINCIPALES ---

    const cargarBarberos = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/barberos');
            barberos.value = res.data;
        } catch (e) {
            mostrarNotificacion("Error al conectar con la base de datos", "error");
        } finally {
            cargando.value = false;
        }
    };

    const abrirModalNuevo = () => {
        nuevoBarbero.value = { name: '', email: '', telefono: '', password: '', specialty: '' };
        mostrarModalNuevo.value = true;
    };

    const guardarBarbero = async () => {
        try {
            await api.post('/barberos', nuevoBarbero.value);
            mostrarNotificacion("Barbero registrado con éxito.", "success");
            mostrarModalNuevo.value = false;
            await cargarBarberos();
        } catch (error) {
            let msj = "Error al registrar.";
            if (error.response && error.response.status === 422) msj = "El correo ya está en uso.";
            mostrarNotificacion(msj, "error");
        }
    };

    const abrirModalEditar = (barbero) => {
        barberoEditando.value = { 
            id: barbero.id,
            name: barbero.name,
            email: barbero.email,
            specialty: barbero.specialty,
            telefono: barbero.persona ? barbero.persona.telefono : '' 
        };
        mostrarModalEditar.value = true;
    };

    const guardarEdicion = async () => {
        try {
            await api.put(`/barberos/${barberoEditando.value.id}`, barberoEditando.value);
            mostrarNotificacion("¡Datos actualizados!", "success");
            mostrarModalEditar.value = false;
            await cargarBarberos();
        } catch (error) {
            mostrarNotificacion("Error al actualizar.", "error");
        }
    };

    const eliminarBarbero = async (id) => {
        if (confirm("¿Estás seguro de eliminar el registro de este barbero?")) {
            try {
                await api.delete(`/barberos/${id}`);
                mostrarNotificacion("Barbero eliminado correctamente.", "success");
                await cargarBarberos();
            } catch (error) {
                mostrarNotificacion("Error al eliminar.", "error");
            }
        }
    };

    // Expone los estados y funciones para su uso en la vista
    return {
        barberos, cargando, toast, 
        mostrarModalNuevo, nuevoBarbero, 
        mostrarModalEditar, barberoEditando,
        cargarBarberos, abrirModalNuevo, guardarBarbero,
        abrirModalEditar, guardarEdicion, eliminarBarbero
    };
}