import { ref } from 'vue';
import api from '../api/axios';
import Swal from 'sweetalert2'; // ¡El VAR y los Goles!

export function useBarberAgenda() {
    const citas = ref([]);
    const cargando = ref(false);
    
    const perfil = ref({ 
        name: '', 
        specialty: '', 
        phone: '', 
        email: '', 
        password: '' 
    });
    
    // 💰 AQUÍ ESTÁ LA CAJA FUERTE
    const ganancias = ref({ 
        hoy: 0, 
        servicios_completados: 0 
    });
    
    const verDetalle = ref(false);
    const citaSeleccionada = ref(null);

    // 🧮 LÓGICA DE CONTABILIDAD: Calcula el dinero exacto
    const calcularGanancias = () => {
        // Obtenemos la fecha exacta de HOY
        const dateObj = new Date();
        const year = dateObj.getFullYear();
        const month = String(dateObj.getMonth() + 1).padStart(2, '0');
        const day = String(dateObj.getDate()).padStart(2, '0');
        const hoyStr = `${year}-${month}-${day}`;

        // 1. Filtramos TODAS las citas de HOY que estén COMPLETADAS
        const citasCompletadasHoy = citas.value.filter(
            cita => cita.fecha === hoyStr && cita.estado === 'completada'
        );

        // 2. Contamos la cantidad de partidos ganados (cortes hechos)
        ganancias.value.servicios_completados = citasCompletadasHoy.length;

        // 3. ⚽ EL GOLAZO: Sumamos el PRECIO de cada servicio completado
        ganancias.value.hoy = citasCompletadasHoy.reduce((total, cita) => {
            // Buscamos el precio del servicio (ej. "60.00") y lo sumamos
            const precio = parseFloat(cita.servicio?.precio || 0);
            return total + precio;
        }, 0);
    };

    // 🔄 CARGA INICIAL DE DATOS
    const cargarDatosBarbero = async () => {
        cargando.value = true;
        try {
            // 1. Cargamos datos del Barbero
            const resUser = await api.get('/user');
            perfil.value = { ...perfil.value, ...resUser.data };

            // 2. Cargamos su agenda (citas)
            const resCitas = await api.get('/barbero/mis-citas');
            citas.value = resCitas.data;

            // 3. 🧮 LLAMAMOS AL CONTADOR para que actualice la taquilla
            calcularGanancias();

        } catch (error) {
            console.error("Error al cargar la agenda del barbero:", error);
        } finally {
            cargando.value = false;
        }
    };

    // 🚥 CAMBIAR EL ESTADO DE LA CITA
    const cambiarEstadoCita = async (id, nuevoEstado) => {
        cargando.value = true;
        try {
            // Le avisamos a Laravel del nuevo estado
            await api.patch(`/reservas/${id}/estado`, { estado: nuevoEstado });
            
            // 🏆 ALERTAS PREMIUM DEPENDIENDO DE LA JUGADA
            if (nuevoEstado === 'confirmada') {
                Swal.fire({ title: '¡A la cancha! ⚽', text: 'Reserva aceptada.', icon: 'success', background: '#0b1121', color: '#fff', confirmButtonColor: '#22c55e' });
            } else if (nuevoEstado === 'completada') {
                Swal.fire({ title: '¡Trabajo Pagado! 💰', text: 'El dinero se sumó a tu taquilla.', icon: 'success', background: '#0b1121', color: '#fff', confirmButtonColor: '#F2C94C' });
            } else if (nuevoEstado === 'cancelada') {
                Swal.fire({ title: 'Tarjeta Roja 🟥', text: 'Cita rechazada.', icon: 'info', background: '#0b1121', color: '#fff', confirmButtonColor: '#ef4444' });
            }

            // 🔄 Recargamos los datos para que el número de Bs. se actualice inmediatamente en la pantalla
            await cargarDatosBarbero();
            
        } catch (error) {
            Swal.fire({ title: 'Error del VAR ❌', text: 'No se pudo cambiar el estado.', icon: 'error', background: '#0b1121', color: '#fff' });
        } finally {
            cargando.value = false;
        }
    };

    // 📸 VER DETALLES (Foto y Notas)
    const abrirDetalle = (cita) => {
        citaSeleccionada.value = cita;
        verDetalle.value = true;
    };

    // 📝 ACTUALIZAR PERFIL
    const guardarPerfil = async () => {
        cargando.value = true;
        try {
            await api.put('/perfil/update', perfil.value);
            Swal.fire({ title: '¡Contrato Renovado! 📝', text: 'Perfil actualizado con éxito.', icon: 'success', background: '#0b1121', color: '#fff', confirmButtonColor: '#3b82f6' });
            await cargarDatosBarbero();
        } catch (error) {
            Swal.fire({ title: 'Error ❌', text: 'No se pudieron actualizar los datos.', icon: 'error', background: '#0b1121', color: '#fff' });
        } finally {
            cargando.value = false;
        }
    };

    return {
        citas, cargando, perfil, ganancias, verDetalle, citaSeleccionada,
        cargarDatosBarbero, cambiarEstadoCita, abrirDetalle, guardarPerfil
    };
}