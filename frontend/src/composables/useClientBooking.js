import { ref } from 'vue';
import api from '../api/axios';
import Swal from 'sweetalert2'; // 🏆 EL NUEVO FICHAJE PARA LAS ALERTAS

export function useClientBooking() {
    const barberos = ref([]);
    const servicios = ref([]);
    const misReservas = ref([]);
    const cargando = ref(false);
    
    // Datos del perfil del cliente
    const userProfile = ref({ 
        id: null,
        name: '', 
        email: '', 
        phone: '' 
    });

    // Datos de la nueva reserva
    const formulario = ref({
        servicio_id: null,
        barbero_id: null,
        fecha: null,
        hora: '',
        notas_cliente: '',
        foto_referencia: null 
    });

    const horasOcupadas = ref([]);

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
        } catch (error) { 
            console.error("Error al cargar los datos:", error); 
        } finally { 
            cargando.value = false; 
        }
    };

    const cargarHorasOcupadas = async (barbero_id, fecha) => {
        try {
            const res = await api.get(`/reservas/ocupadas?barbero_id=${barbero_id}&fecha=${fecha}`);
            horasOcupadas.value = res.data;
        } catch (error) {
            console.error("Error al obtener horas ocupadas", error);
            horasOcupadas.value = [];
        }
    };

    const agendarCita = async () => {
        if (!formulario.value.servicio_id || !formulario.value.barbero_id || !formulario.value.fecha || !formulario.value.hora) {
            // 🟨 TARJETA AMARILLA
            Swal.fire({
                title: '¡TARJETA AMARILLA! 🟨',
                text: 'Faltan jugadores en la cancha. Completa los campos obligatorios antes de patear.',
                background: '#0b1121',
                color: '#ffffff',
                confirmButtonColor: '#F2C94C',
                confirmButtonText: 'Entendido, DT'
            });
            return false;
        }

        cargando.value = true;
        try {
            const formData = new FormData();
            formData.append('servicio_id', formulario.value.servicio_id);
            formData.append('barbero_id', formulario.value.barbero_id);
            formData.append('fecha', formulario.value.fecha);
            formData.append('hora', formulario.value.hora);
            
            if (formulario.value.notas_cliente) {
                formData.append('notas_cliente', formulario.value.notas_cliente);
            }
            if (formulario.value.foto_referencia) {
                formData.append('foto_referencia', formulario.value.foto_referencia);
            }

            await api.post('/reservas', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            
            // ⚽ EL GOLAZO (Reemplaza el alert feo)
            Swal.fire({
                title: '¡GOLAZO! ⚽',
                html: 'Tu reserva ha sido agendada con éxito.<br><br><span style="color:#00ffcc; font-weight:900; letter-spacing: 2px;">¡TE ESPERAMOS EN LA CANCHA!</span>',
                icon: 'success',
                background: '#0b1121', // Fondo oscuro del panel
                color: '#ffffff',
                confirmButtonColor: '#3b82f6',
                confirmButtonText: 'LISTO PARA JUGAR',
                customClass: {
                    popup: 'border border-[#3b82f6] shadow-[0_0_30px_rgba(59,130,246,0.3)] rounded-3xl'
                }
            });
            
            // Limpiar formulario
            formulario.value = { servicio_id: null, barbero_id: null, fecha: null, hora: '', notas_cliente: '', foto_referencia: null };
            
            await cargarDatosCliente(); 
            return true;
        } catch (error) {
            // 🟥 EL VAR ANULA EL GOL
            Swal.fire({
                title: '¡EL VAR DICE NO! 🟥',
                text: 'Error al agendar. Revisa la disponibilidad del barbero o el tamaño de tu foto.',
                icon: 'error',
                background: '#0b1121',
                color: '#ffffff',
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'REVISAR LA JUGADA'
            });
            return false;
        } finally { 
            cargando.value = false; 
        }
    };

    const cancelarCita = async (id) => {
        // 🔄 PEDIR CAMBIO (Alert interactivo)
        Swal.fire({
            title: '¿Pedir Cambio? 🔄',
            text: "¿Estás seguro de que deseas anular tu reserva?",
            icon: 'warning',
            showCancelButton: true,
            background: '#0b1121',
            color: '#ffffff',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#3b82f6',
            confirmButtonText: 'Sí, cancelar 🟥',
            cancelButtonText: 'No, seguir jugando ⚽',
            customClass: {
                popup: 'border border-red-500/30 rounded-3xl'
            }
        }).then(async (result) => {
            if (result.isConfirmed) {
                cargando.value = true;
                try {
                    await api.patch(`/reservas/${id}/cancelar-propia`); 
                    Swal.fire({
                        title: '¡Sustitución! 🔄',
                        text: 'Tu reserva ha sido anulada correctamente.',
                        icon: 'success',
                        background: '#0b1121',
                        color: '#ffffff',
                        confirmButtonColor: '#3b82f6'
                    });
                    await cargarDatosCliente();
                } catch (error) {
                    const msg = error.response?.data?.mensaje || "No se pudo cancelar.";
                    Swal.fire({ title: '¡Falta!', text: msg, icon: 'error', background: '#0b1121', color: '#ffffff', confirmButtonColor: '#ef4444' });
                } finally {
                    cargando.value = false;
                }
            }
        });
    };

    const actualizarPerfil = async () => {
        cargando.value = true;
        try {
            await api.put('/perfil/update', userProfile.value);
            Swal.fire({
                title: '¡Ficha Técnica Actualizada! 📋',
                text: 'Tus datos están listos para la nueva temporada.',
                icon: 'success',
                background: '#0b1121',
                color: '#ffffff',
                confirmButtonColor: '#3b82f6'
            });
            await cargarDatosCliente();
        } catch (error) {
            Swal.fire({ title: 'Error ❌', text: 'Error al actualizar tus datos.', icon: 'error', background: '#0b1121', color: '#ffffff', confirmButtonColor: '#ef4444' });
        } finally {
            cargando.value = false;
        }
    };

    return { 
        barberos, servicios, misReservas, formulario, userProfile, cargando,
        horasOcupadas, cargarHorasOcupadas, cargarDatosCliente, agendarCita, 
        cancelarCita, actualizarPerfil
    };
}