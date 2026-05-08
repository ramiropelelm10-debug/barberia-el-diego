import { ref } from 'vue';
import api from '../api/axios';

export function useBarberAgenda() {
    const citas = ref([]);
    const cargando = ref(false);
    const perfil = ref({ name: '', email: '', phone: '', specialty: '', password: '' });
    const ganancias = ref({ hoy: 0, servicios_completados: 0 });

    // --- 🔍 LÓGICA DEL "VAR" (DETALLES) ---
    const verDetalle = ref(false);
    const citaSeleccionada = ref(null);

    const abrirDetalle = (cita) => {
        citaSeleccionada.value = cita;
        verDetalle.value = true;
    };
    // --------------------------------------

    const cargarDatosBarbero = async () => {
        cargando.value = true;
        try {
            const [resCitas, resUser] = await Promise.all([
                api.get('/barbero/mis-citas'),
                api.get('/user')
            ]);
            citas.value = resCitas.data;
            perfil.value = { ...resUser.data, password: '' };

            // Cálculo rápido de ganancias
            const completadas = citas.value.filter(c => c.estado === 'completada');
            ganancias.value.servicios_completados = completadas.length;
            ganancias.value.hoy = completadas.reduce((acc, c) => acc + (parseFloat(c.monto_cobrado) || 0), 0);
        } catch (error) { console.error("Error", error); }
        finally { cargando.value = false; }
    };

    const cambiarEstadoCita = async (id, nuevoEstado) => {
        try {
            await api.patch(`/reservas/${id}/estado`, { estado: nuevoEstado });
            await cargarDatosBarbero();
            verDetalle.value = false; // Cerramos el modal si estaba abierto
        } catch (error) { alert("Error al cambiar estado"); }
    };

    const guardarPerfil = async () => {
        cargando.value = true;
        try {
            const res = await api.put('/perfil/update', perfil.value);
            localStorage.setItem('userName', res.data.user.name);
            alert("¡Perfil actualizado!");
        } catch (error) { alert("Error al actualizar"); }
        finally { cargando.value = false; }
    };

    // 🚩 No olvides exportar las nuevas piezas:
    return { 
        citas, cargando, perfil, ganancias, 
        verDetalle, citaSeleccionada, // <--- Exportar
        abrirDetalle, cargarDatosBarbero, cambiarEstadoCita, guardarPerfil 
    };
}