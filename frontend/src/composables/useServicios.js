import { ref } from 'vue';
import api from '../api/axios';

export function useServicios() {
    const servicios = ref([]);
    const cargando = ref(true);

    const mostrarModalNuevo = ref(false);
    const nuevoServicio = ref({ nombre: '', descripcion: '', precio: '', duracion: '' });
    
    const mostrarModalEditar = ref(false);
    const servicioEditando = ref({ id: null, nombre: '', descripcion: '', precio: '', duracion: '' });

    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    const cargarServicios = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/servicios');
            servicios.value = res.data;
        } catch (e) {
            mostrarNotificacion("Error al conectar con la base de datos", "error");
        } finally {
            cargando.value = false;
        }
    };

    const abrirModalNuevo = () => {
        nuevoServicio.value = { nombre: '', descripcion: '', precio: '', duracion: '' };
        mostrarModalNuevo.value = true;
    };

    const guardarServicio = async () => {
        try {
            await api.post('/servicios', nuevoServicio.value);
            mostrarNotificacion("¡Servicio creado con éxito!", "success");
            mostrarModalNuevo.value = false;
            await cargarServicios();
        } catch (error) {
            mostrarNotificacion("Error al registrar servicio.", "error");
        }
    };

    const abrirModalEditar = (servicio) => {
        servicioEditando.value = { ...servicio };
        mostrarModalEditar.value = true;
    };

    const guardarEdicion = async () => {
        try {
            await api.put(`/servicios/${servicioEditando.value.id}`, servicioEditando.value);
            mostrarNotificacion("¡Servicio actualizado!", "success");
            mostrarModalEditar.value = false;
            await cargarServicios();
        } catch (error) {
            mostrarNotificacion("Error al actualizar.", "error");
        }
    };

    const eliminarServicio = async (id) => {
        if(confirm("¿Seguro que deseas enviar este servicio al VAR (Papelera)?")) {
            try {
                await api.delete(`/servicios/${id}`);
                mostrarNotificacion("Servicio eliminado.", "success");
                await cargarServicios();
            } catch (error) {
                mostrarNotificacion("Error al eliminar.", "error");
            }
        }
    };

    return {
        servicios, cargando, toast, 
        mostrarModalNuevo, nuevoServicio, 
        mostrarModalEditar, servicioEditando,
        cargarServicios, abrirModalNuevo, guardarServicio,
        abrirModalEditar, guardarEdicion, eliminarServicio
    };
}