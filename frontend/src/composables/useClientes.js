import { ref } from 'vue';
import api from '../api/axios';

export function useClientes() {
    const clientes = ref([]);
    const cargando = ref(true);

    const mostrarModalNuevo = ref(false);
    const nuevoCliente = ref({ name: '', email: '', telefono: '', password: '' });

    const mostrarModalEditar = ref(false);
    const clienteEditando = ref({ id: null, name: '', email: '', telefono: '' });

    const toast = ref({ visible: false, mensaje: '', tipo: '', icono: '' });
    
    const mostrarNotificacion = (mensaje, tipo) => {
        let icono = tipo === 'success' ? 'pi pi-check-circle' : 'pi pi-times-circle';
        toast.value = { visible: true, mensaje, tipo, icono };
        setTimeout(() => { toast.value.visible = false; }, 3000);
    };

    const cargarClientes = async () => {
        cargando.value = true;
        try {
            const res = await api.get('/clientes');
            // Normaliza la respuesta asegurando que sea un arreglo para evitar errores en la tabla
            clientes.value = Array.isArray(res.data) ? res.data : (res.data.data || []);
        } catch (e) {
            console.error(e);
            mostrarNotificacion("Error al conectar con la base de datos", "error");
            clientes.value = [];
        } finally {
            cargando.value = false;
        }
    };

    const abrirModalNuevo = () => {
        nuevoCliente.value = { name: '', email: '', telefono: '', password: '' };
        mostrarModalNuevo.value = true;
    };

    const guardarCliente = async () => {
        if (!nuevoCliente.value.name || !nuevoCliente.value.email || !nuevoCliente.value.password) {
            mostrarNotificacion("Llena los campos obligatorios.", "error"); return;
        }
        try {
            await api.post('/clientes', nuevoCliente.value);
            mostrarNotificacion("¡Cliente registrado con éxito!", "success");
            mostrarModalNuevo.value = false;
            await cargarClientes();
        } catch (error) {
            let msj = "Error al registrar. Revisa los datos.";
            if (error.response && error.response.status === 422) msj = "El correo electrónico ya está en uso.";
            mostrarNotificacion(msj, "error");
        }
    };

    const abrirModalEditar = (cliente) => {
        clienteEditando.value = { 
            id: cliente.id,
            name: cliente.name,
            email: cliente.email,
            // Obtiene el teléfono del registro persona o del atributo directo
            telefono: cliente.persona?.telefono || cliente.telefono || '' 
        };
        mostrarModalEditar.value = true;
    };

    const guardarEdicion = async () => {
        if (!clienteEditando.value.name || !clienteEditando.value.email) {
            mostrarNotificacion("Nombre y correo son obligatorios.", "error"); return;
        }
        try {
            await api.put(`/clientes/${clienteEditando.value.id}`, clienteEditando.value);
            mostrarNotificacion("¡Datos actualizados correctamente!", "success");
            mostrarModalEditar.value = false;
            await cargarClientes();
        } catch (error) {
            let msj = "Error al actualizar la información.";
            if (error.response && error.response.status === 422) msj = "El correo ya está en uso por otro usuario.";
            mostrarNotificacion(msj, "error");
        }
    };

    const eliminarCliente = async (id) => {
        if(confirm("¿Estás seguro de querer eliminar este registro?")) {
            try {
                await api.delete(`/clientes/${id}`);
                mostrarNotificacion("Cliente eliminado correctamente.", "success");
                await cargarClientes();
            } catch (error) {
                mostrarNotificacion("Error al eliminar el cliente.", "error");
            }
        }
    };

    const verHistorial = () => {
        mostrarNotificacion("El módulo de historial estará disponible en próximas versiones.", "success");
    };

    return {
        clientes, cargando, toast, 
        mostrarModalNuevo, nuevoCliente, 
        mostrarModalEditar, clienteEditando,
        cargarClientes, abrirModalNuevo, guardarCliente,
        abrirModalEditar, guardarEdicion, eliminarCliente, verHistorial
    };
}