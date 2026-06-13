<template>
  <div class="flex h-screen bg-[#060b14] font-sans text-white overflow-hidden">
    
    <!-- 🚩 SIDEBAR (EL BANQUILLO) -->
    <aside class="w-[280px] bg-[#02050a] flex flex-col border-r border-white/5 relative z-20 shadow-[10px_0_30px_rgba(0,0,0,0.5)]">
      
      <!-- Logo -->
      <div class="pt-10 px-4 pb-6 flex flex-col items-center relative z-10">
        <div class="w-[100px] h-[100px] mb-4 rounded-full p-1 border-2 border-[#3b82f6]/40 shadow-[0_0_20px_rgba(59,130,246,0.2)]">
            <img :src="logoDiego" alt="Logo D10S" class="w-full h-full rounded-full object-contain">
        </div>
        <h2 class="text-xl font-black tracking-[2px] mb-1">D10S BARBER</h2>
        <span class="text-[#3b82f6] text-[10px] font-black uppercase tracking-[0.2em]">Zona Hincha</span>
      </div>
      
      <!-- Menú -->
      <nav class="flex-1 px-5 flex flex-col gap-3 mt-4 relative z-10">
        <Button label="Sacar Turno" icon="pi pi-calendar-plus" text 
                :class="['menu-btn', seccion === 'reservar' ? 'active-link' : 'inactive-link']" 
                @click="seccion = 'reservar'" />
        
        <Button label="Mis Partidos" icon="pi pi-history" text 
                :class="['menu-btn', seccion === 'historial' ? 'active-link' : 'inactive-link']" 
                @click="seccion = 'historial'" />

        <!-- 🧾 BOTÓN: MIS FACTURAS -->
        <Button label="Mis Facturas" icon="pi pi-file-pdf" text 
                :class="['menu-btn', seccion === 'facturas' ? 'active-link' : 'inactive-link']" 
                @click="seccion = 'facturas'" />
        
        <Button label="Mi Ficha" icon="pi pi-user" text 
                :class="['menu-btn', seccion === 'perfil' ? 'active-link' : 'inactive-link']" 
                @click="seccion = 'perfil'" />
      </nav>

      <!-- Fondo del Estadio en el Sidebar -->
      <div class="absolute bottom-0 left-0 w-full h-[300px] z-0 pointer-events-none opacity-40 bg-cover bg-top" :style="{ backgroundImage: `url(${sidebarEstadio})` }">
        <div class="absolute inset-0 bg-gradient-to-t from-[#02050a] via-[#02050a]/80 to-transparent"></div>
      </div>

      <!-- Botón Salir -->
      <div class="p-6 mt-auto relative z-10">
        <Button label="Salir del Estadio" icon="pi pi-sign-out" text class="logout-btn w-full justify-start font-bold text-[#4ade80] hover:text-green-300 hover:bg-green-500/10 rounded-xl py-3 gap-3 transition-all text-sm" @click="cerrarSesion" />
      </div>
    </aside>

    <!-- 🏟️ MAIN AREA (LA CANCHA) -->
    <main class="flex-1 flex flex-col relative overflow-hidden bg-cover bg-center" :style="{ backgroundImage: `url(${fondoDashboard})` }">
      <!-- Overlay oscuro encima del Diego -->
      <div class="absolute inset-0 bg-[#060b14]/85 z-0 backdrop-blur-[2px]"></div>

      <!-- Cabecera Topbar -->
      <header class="relative z-10 px-12 py-6 flex justify-between items-center border-b border-white/5 bg-transparent">
        <div class="flex items-center gap-4 text-slate-400 font-bold text-xs uppercase tracking-[0.2em]">
            <i class="pi pi-bars text-white cursor-pointer text-lg hover:text-[#3b82f6] transition-colors"></i>
            <span>Cliente / <strong class="text-[#3b82f6]">{{ seccion.toUpperCase() }}</strong></span>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex flex-col text-right">
                <span class="font-black text-white text-sm tracking-wider">{{ userProfile.name || 'Neymar' }}</span>
                <span class="text-[9px] text-[#3b82f6] font-black uppercase tracking-[0.2em]">Cliente Titular</span>
            </div>
            <!-- 📸 Avatar Mini (Dinámico) -->
            <img :src="avatarUsuario" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white/10 object-cover">
        </div>
      </header>

      <!-- Contenido Principal Deslizable -->
      <div class="relative z-10 flex-1 overflow-y-auto px-12 pt-8 pb-12 custom-scrollbar">
        
        <!-- ==========================================
             📅 SECCIÓN 1: RESERVAR
             ========================================== -->
        <div v-if="seccion === 'reservar'" class="animate-fadein max-w-7xl mx-auto">
            
            <div class="mb-10">
                <h1 class="text-4xl font-black text-white mb-2 tracking-tight">¡Prepara tu <span class="text-[#3b82f6] drop-shadow-[0_0_15px_rgba(59,130,246,0.4)]">Mejor Jugada!</span></h1>
                <p class="text-slate-400 text-sm">Reserva con tu barbero favorito y elige tu estilo único.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_350px] gap-8">
                
                <!-- 📋 PANEL IZQUIERDO -->
                <div class="premium-card p-8">
                    <div class="flex items-center gap-3 mb-8 border-b border-white/5 pb-5">
                        <i class="pi pi-calendar-plus text-slate-400 text-xl"></i>
                        <span class="text-white text-sm font-black uppercase tracking-[0.2em]">Detalles de la Reserva</span>
                    </div>

                    <div class="flex flex-col gap-8">
                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <span class="step-circle">1</span>
                                <label class="step-label">¿Qué corte hacemos? (Servicio)</label>
                            </div>
                            <Dropdown v-model="formulario.servicio_id" :options="servicios" optionLabel="nombre" optionValue="id" placeholder="Selecciona un servicio" class="god-input w-full" />
                        </div>

                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <span class="step-circle">2</span>
                                <label class="step-label">Elige a tu 10 (Barbero)</label>
                            </div>
                            <Dropdown v-model="formulario.barbero_id" :options="barberos" optionLabel="name" optionValue="id" placeholder="¿Quién te atiende?" class="god-input w-full" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="step-circle">3</span>
                                    <label class="step-label">Fecha</label>
                                </div>
                                <Calendar v-model="formulario.fecha" dateFormat="dd/mm/yy" :minDate="new Date()" class="god-input w-full" placeholder="Selecciona el día" />
                            </div>
                            <div>
                                <div class="flex items-center gap-3 mb-3">
                                    <span class="step-circle">4</span>
                                    <label class="step-label">Hora Exacta</label>
                                </div>
                                <Dropdown v-model="formulario.hora" :options="horasDisponibles" optionLabel="hora" optionValue="hora" placeholder="Selecciona la hora" class="god-input w-full" :disabled="!formulario.fecha || !formulario.barbero_id" optionDisabled="ocupada" emptyMessage="Elige Barbero y Fecha">
                                    <template #option="slotProps">
                                        <div :class="slotProps.option.ocupada ? 'text-slate-600 line-through' : 'text-white'">
                                            <i class="pi" :class="slotProps.option.ocupada ? 'pi-lock text-slate-600 mr-2' : 'pi-clock text-[#3b82f6] mr-2'"></i>
                                            {{ slotProps.option.hora }} 
                                        </div>
                                    </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div>
                            <div class="flex items-center gap-3 mb-3">
                                <span class="step-circle">5</span>
                                <label class="step-label">Notas y Referencia (Opcional)</label>
                            </div>
                            <Textarea v-model="formulario.notas_cliente" rows="3" placeholder="Ej: Degradado bajo, no tocar arriba..." class="god-input w-full mb-4" />
                            
                            <div class="relative w-full">
                                <input type="file" id="foto_corte" accept="image/*" @change="manejarSubidaFotoCorte" class="hidden" />
                                <label for="foto_corte" class="upload-area">
                                    <i class="pi" :class="nombreFotoCorte ? 'pi-check-circle text-[#4ade80] text-3xl' : 'pi-cloud-upload text-[#3b82f6] text-3xl'"></i>
                                    <div class="flex flex-col items-center mt-2">
                                        <span :class="nombreFotoCorte ? 'text-[#4ade80] font-bold' : 'text-slate-400 font-bold text-sm'">
                                            {{ nombreFotoCorte || 'Sube una foto desde tu PC (Opcional)' }}
                                        </span>
                                        <span v-if="!nombreFotoCorte" class="text-slate-600 text-[10px] mt-1">Formatos: JPG, PNG. Máx. 5MB</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <Button label="CONFIRMAR JUGADA" icon="pi pi-check" 
                                class="btn-primary-gradient mt-4" 
                                @click="confirmar" :loading="cargando" :disabled="!formulario.hora" />
                    </div>
                </div>

                <!-- 💰 PANEL DERECHO -->
                <div class="premium-card p-8 flex flex-col">
                    <div class="flex items-center justify-between mb-8 border-b border-white/5 pb-5">
                        <span class="text-white text-sm font-black uppercase tracking-[0.2em]">Inversión</span>
                        <i class="pi pi-wallet text-slate-400 text-xl"></i>
                    </div>

                    <div class="flex flex-col gap-6 mb-8 flex-1">
                        <div class="summary-item">
                            <div class="flex items-center gap-3 text-slate-400"><i class="pi pi-scissors text-[#3b82f6]"></i> <span class="text-xs font-bold uppercase tracking-widest">Servicio</span></div>
                            <span class="text-white font-black text-sm text-right truncate max-w-[120px]">{{ servicioSeleccionadoNombre || '-' }}</span>
                        </div>
                        <div class="summary-item">
                            <div class="flex items-center gap-3 text-slate-400"><i class="pi pi-user text-[#3b82f6]"></i> <span class="text-xs font-bold uppercase tracking-widest">Barbero</span></div>
                            <span class="text-white font-black text-sm text-right truncate max-w-[120px]">{{ barberoSeleccionadoNombre || '-' }}</span>
                        </div>
                        <div class="summary-item">
                            <div class="flex items-center gap-3 text-slate-400"><i class="pi pi-calendar text-[#3b82f6]"></i> <span class="text-xs font-bold uppercase tracking-widest">Fecha</span></div>
                            <span class="text-white font-black text-sm text-right">{{ fechaSeleccionadaMostrar || '-' }}</span>
                        </div>
                        <div class="summary-item">
                            <div class="flex items-center gap-3 text-slate-400"><i class="pi pi-clock text-[#3b82f6]"></i> <span class="text-xs font-bold uppercase tracking-widest">Hora</span></div>
                            <span class="text-white font-black text-sm text-right">{{ formulario.hora || '-' }}</span>
                        </div>
                    </div>

                    <div class="border-t border-white/10 pt-8 flex flex-col items-center text-center">
                        <span class="text-slate-500 text-[10px] uppercase font-black tracking-[0.2em] mb-2">Total Estimado</span>
                        <h2 class="text-6xl font-black text-[#3b82f6] mb-6 drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]">Bs. {{ precioSeleccionado }}</h2>
                        
                        <div class="bg-[#052e16]/50 border border-[#166534] text-[#4ade80] px-4 py-2 rounded-lg flex items-center gap-2 text-xs font-black uppercase tracking-widest w-full justify-center mb-8">
                            <i class="pi pi-arrow-up"></i> Pago al finalizar
                        </div>

                        <div class="bg-[#0f172a]/50 border border-[#1e293b] p-4 rounded-xl flex items-start gap-3 w-full text-left">
                            <i class="pi pi-shield text-[#3b82f6] text-2xl"></i>
                            <div>
                                <h4 class="text-white text-xs font-black mb-1">Reserva segura</h4>
                                <p class="text-slate-500 text-[10px] leading-tight">Tu reserva estará confirmada al finalizar el proceso.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-white/5 flex flex-wrap justify-between items-center gap-6 relative">
                <div class="flex gap-10">
                    <div class="flex items-center gap-3">
                        <i class="pi pi-calendar-times text-slate-400 text-2xl"></i>
                        <div><h4 class="text-white text-xs font-black">Atención de calidad</h4><p class="text-slate-500 text-[10px]">Los mejores barberos</p></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="pi pi-trophy text-slate-400 text-2xl"></i>
                        <div><h4 class="text-white text-xs font-black">Ambiente de hincha</h4><p class="text-slate-500 text-[10px]">Pasión y estilo en cada corte</p></div>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="pi pi-star text-slate-400 text-2xl"></i>
                        <div><h4 class="text-white text-xs font-black">Tu estilo, tu historia</h4><p class="text-slate-500 text-[10px]">Cortes únicos como vos</p></div>
                    </div>
                </div>
                <div class="d10s-watermark">D10S</div>
            </div>
        </div>

        <!-- ==========================================
             📋 SECCIÓN 2: HISTORIAL (MIS PARTIDOS)
             ========================================== -->
        <div v-if="seccion === 'historial'" class="animate-fadein max-w-6xl mx-auto">
            <div class="mb-10">
                <h1 class="text-4xl font-black text-white mb-2 tracking-tight">Tu <span class="text-[#3b82f6] drop-shadow-[0_0_15px_rgba(59,130,246,0.4)]">Historial</span></h1>
                <p class="text-slate-400 text-sm">El registro oficial de todos tus partidos jugados en la barbería.</p>
            </div>
            
            <div class="premium-card p-8">
                <div class="flex items-center justify-between mb-6 border-b border-white/5 pb-4">
                    <span class="text-slate-300 text-xs font-black uppercase tracking-[0.2em]"><i class="pi pi-list mr-2 text-[#3b82f6]"></i> Visitas y Reservas</span>
                </div>

                <DataTable :value="misReservas" :loading="cargando" class="dark-table custom-glass-table" :paginator="true" :rows="5">
                    <template #empty>
                        <div class="p-10 text-center flex flex-col items-center justify-center">
                            <i class="pi pi-calendar-times text-4xl text-slate-600 mb-3"></i>
                            <span class="text-slate-400 font-bold tracking-widest text-xs uppercase">Aún no tienes partidos programados.</span>
                        </div>
                    </template>
                    
                    <Column field="fecha" header="FECHA">
                        <template #body="slotProps">
                            <span class="font-bold text-white">{{ slotProps.data.fecha }}</span>
                        </template>
                    </Column>
                    <Column field="hora" header="HORA">
                        <template #body="slotProps">
                            <span class="text-[#3b82f6] font-black">{{ slotProps.data.hora?.substring(0,5) }}</span>
                        </template>
                    </Column>
                    <Column field="servicio.nombre" header="CORTES / SERVICIOS">
                        <template #body="slotProps">
                            <span class="text-slate-300">{{ slotProps.data.servicio?.nombre || 'Servicio' }}</span>
                        </template>
                    </Column>
                    <Column field="barbero.name" header="TU 10 (BARBERO)">
                        <template #body="slotProps">
                            <span class="text-slate-300"><i class="pi pi-user text-xs mr-1 text-slate-500"></i> {{ slotProps.data.barbero?.name || 'Barbero' }}</span>
                        </template>
                    </Column>
                    <Column header="ESTADO">
                        <template #body="slotProps">
                            <Tag :value="slotProps.data.estado?.toUpperCase()" :severity="getSeverity(slotProps.data.estado)" class="font-black tracking-widest text-[9px] px-3 py-1 rounded-md" />
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <!-- ==========================================
             🧾 SECCIÓN 3: MIS FACTURAS (REALES)
             ========================================== -->
        <div v-if="seccion === 'facturas'" class="animate-fadein max-w-6xl mx-auto">
            <div class="mb-10">
                <h1 class="text-4xl font-black text-white mb-2 tracking-tight">Mis <span class="text-[#4ade80] drop-shadow-[0_0_15px_rgba(74,222,128,0.4)]">Facturas</span></h1>
                <p class="text-slate-400 text-sm">Descarga tus recibos y facturas de servicios anteriores.</p>
            </div>

            <div class="premium-card p-8 border-t-4 border-[#4ade80]">
                <!-- 💡 AHORA CONECTADA A LOS DATOS REALES DE LA BD -->
                <DataTable :value="misFacturas" :loading="cargandoFacturas" class="dark-table custom-glass-table" :paginator="true" :rows="5">
                    <template #empty>
                        <div class="p-10 text-center flex flex-col items-center justify-center">
                            <i class="pi pi-file text-4xl text-slate-600 mb-3"></i>
                            <span class="text-slate-400 font-bold tracking-widest text-xs uppercase">No tienes facturas emitidas aún.</span>
                        </div>
                    </template>
                    
                    <Column header="NRO. FACTURA">
                        <template #body="slotProps">
                            <span class="font-black text-[#4ade80]"><i class="pi pi-hashtag text-[10px]"></i> {{ slotProps.data.nro_factura }}</span>
                        </template>
                    </Column>
                    <Column header="FECHA EMISIÓN">
                        <template #body="slotProps">
                            <span class="text-white">{{ formatearFecha(slotProps.data.created_at) }}</span>
                        </template>
                    </Column>
                    <Column header="CONCEPTO (SERVICIO)">
                        <template #body="slotProps">
                            <span class="text-slate-300">{{ slotProps.data.reserva?.servicio?.nombre || 'Servicio de Barbería' }}</span>
                        </template>
                    </Column>
                    <Column header="NIT / CI">
                        <template #body="slotProps">
                            <span class="text-slate-400 font-bold">{{ slotProps.data.nit_ci }}</span>
                        </template>
                    </Column>
                    <Column header="TOTAL">
                        <template #body="slotProps">
                            <span class="text-[#F2C94C] font-black tracking-widest">Bs. {{ slotProps.data.total }}</span>
                        </template>
                    </Column>
                    <Column header="DESCARGAR" style="text-align: center;">
                        <template #body="slotProps">
                            <!-- 💡 BOTÓN CONECTADO A LA DESCARGA DE PDF -->
                            <Button icon="pi pi-download" 
                                    @click="descargarFactura(slotProps.data.id, slotProps.data.nro_factura)"
                                    class="p-button-rounded bg-transparent border border-[#4ade80]/50 text-[#4ade80] hover:bg-[#4ade80] hover:text-black transition-all shadow-[0_0_10px_rgba(74,222,128,0.2)]" v-tooltip="'Descargar PDF'" />
                        </template>
                    </Column>
                </DataTable>
            </div>
        </div>

        <!-- ==========================================
             👤 SECCIÓN 4: PERFIL (MI FICHA CON CÁMARA)
             ========================================== -->
        <div v-if="seccion === 'perfil'" class="animate-fadein max-w-4xl mx-auto">
            <div class="mb-10">
                <h1 class="text-4xl font-black text-white mb-2 tracking-tight">Ficha <span class="text-[#3b82f6] drop-shadow-[0_0_15px_rgba(59,130,246,0.4)]">Técnica</span></h1>
                <p class="text-slate-400 text-sm">Mantén tus datos actualizados para el cuerpo técnico.</p>
            </div>
            
            <div class="premium-card p-10 relative overflow-hidden">
                <i class="pi pi-id-card absolute -right-10 -bottom-10 text-[15rem] text-white/[0.02] pointer-events-none"></i>
                
                <div class="flex items-center gap-5 mb-10 border-b border-white/5 pb-6 relative z-10">
                    <div class="relative group cursor-pointer" @click="abrirCamara" v-tooltip="'Cambiar foto de credencial'">
                        <img :src="avatarUsuario" alt="Avatar" class="w-20 h-20 rounded-full border-[3px] border-[#3b82f6] shadow-[0_0_15px_rgba(59,130,246,0.4)] object-cover transition-all group-hover:blur-[2px]">
                        <div class="absolute inset-0 bg-black/50 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="pi pi-camera text-white text-2xl drop-shadow-md"></i>
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-[#3b82f6] w-7 h-7 rounded-full flex items-center justify-center border-2 border-[#02050a] shadow-lg">
                            <i class="pi pi-pencil text-white text-[10px]"></i>
                        </div>
                    </div>

                    <div>
                        <h2 class="text-2xl font-black text-white tracking-widest uppercase">{{ userProfile.name || 'Jugador' }}</h2>
                        <span class="text-[#4ade80] text-[11px] font-bold tracking-widest uppercase"><i class="pi pi-check-circle"></i> Cuenta Activa</span>
                    </div>
                </div>
                
                <div class="flex flex-col gap-6 relative z-10">
                    <div class="flex flex-col">
                        <label class="step-label mb-2">Nombre Completo</label>
                        <InputText v-model="userProfile.name" class="god-input w-full" placeholder="Tu nombre en la cancha" />
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col">
                            <label class="step-label mb-2">Teléfono de Contacto</label>
                            <InputText v-model="userProfile.phone" class="god-input w-full" placeholder="+591..." />
                        </div>
                        <div class="flex flex-col">
                            <label class="step-label mb-2">Correo Electrónico <span class="text-slate-600 lowercase">(No modificable)</span></label>
                            <InputText v-model="userProfile.email" disabled class="god-input w-full opacity-50 cursor-not-allowed" />
                        </div>
                    </div>

                    <div class="flex flex-col mt-4 pt-6 border-t border-white/5">
                        <label class="text-red-400 font-black text-[10px] uppercase tracking-[0.2em] mb-3"><i class="pi pi-lock text-[9px] mr-1"></i> Cambiar Contraseña</label>
                        <Password v-model="userProfile.password" toggleMask :feedback="false" class="w-full" inputClass="god-input w-full" placeholder="Escribe aquí si deseas cambiarla..." />
                    </div>
                    
                    <Button label="ACTUALIZAR FICHA TÉCNICA" icon="pi pi-save" 
                            class="btn-primary-gradient mt-6 w-full md:w-auto self-end" />
                </div>
            </div>
        </div>

      </div>
    </main>

    <!-- 📸 MODAL DE LA CÁMARA WEB -->
    <Dialog v-model:visible="mostrarCamara" modal header="TOMAR FOTO DE CREDENCIAL" :style="{ width: '450px' }" @hide="detenerCamara" class="var-modal">
        <div class="flex flex-col items-center p-2">
            <div v-if="!fotoTomada" class="w-full relative rounded-2xl overflow-hidden border-2 border-[#3b82f6] shadow-[0_0_20px_rgba(59,130,246,0.3)] bg-black mb-6">
                <video ref="videoRef" class="w-full h-auto" autoplay playsinline></video>
                <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                    <div class="w-[200px] h-[200px] rounded-full border-4 border-white/30 border-dashed"></div>
                </div>
            </div>
            <div v-else class="w-full relative rounded-2xl overflow-hidden border-2 border-[#4ade80] shadow-[0_0_20px_rgba(74,222,128,0.3)] bg-black mb-6 flex justify-center">
                <img :src="fotoTomada" class="w-full h-auto object-cover" />
            </div>

            <canvas ref="canvasRef" class="hidden"></canvas>
            <div class="flex gap-4 w-full">
                <Button v-if="!fotoTomada" label="¡CLICK! CAPTURAR" icon="pi pi-camera" 
                        class="btn-primary-gradient w-full text-lg py-4" 
                        @click="capturarFoto" />
                <template v-else>
                    <Button label="REPETIR" icon="pi pi-refresh" class="p-button-outlined border-white/20 text-white w-1/2 hover:bg-white/5 font-bold" @click="abrirCamara" />
                    <Button label="USAR FOTO" icon="pi pi-check" class="bg-[#22c55e] border-none text-white font-black w-1/2 hover:bg-green-600 shadow-lg shadow-green-500/30" @click="guardarFotoPerfil" />
                </template>
            </div>
        </div>
    </Dialog>

  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { useRouter } from 'vue-router';

// IMPORTACIONES DE PRIMEVUE
import Dropdown from 'primevue/dropdown';
import Calendar from 'primevue/calendar';
import Textarea from 'primevue/textarea';
import InputText from 'primevue/inputtext';
import Password from 'primevue/password';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Tag from 'primevue/tag';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog'; 

import { useClientBooking } from '../../composables/useClientBooking';

// IMÁGENES
import logoDiego from '../../assets/logo-diego.png'; 
import fondoDashboard from '../../assets/dasboard-barber.png';
import sidebarEstadio from '../../assets/sidebar-estadio.png'; 

const router = useRouter();
const seccion = ref('reservar');

const { 
    barberos, servicios, misReservas, formulario, userProfile, cargando, 
    horasOcupadas, cargarHorasOcupadas, 
    cargarDatosCliente, agendarCita 
} = useClientBooking();


// ==========================================
// 🧾 LÓGICA DE FACTURACIÓN (REAL)
// ==========================================
const misFacturas = ref([]);
const cargandoFacturas = ref(false);

// Función para obtener las facturas desde Laravel
const cargarMisFacturas = async () => {
    cargandoFacturas.value = true;
    try {
        const token = localStorage.getItem('token');
        const response = await fetch('http://127.0.0.1:8000/api/client/facturas', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });
        if (response.ok) {
            misFacturas.value = await response.json();
        }
    } catch (error) {
        console.error("Error al traer las facturas:", error);
    } finally {
        cargandoFacturas.value = false;
    }
};

// Función para descargar el PDF directo al navegador
const descargarFactura = async (idFactura, numeroFactura) => {
    try {
        const token = localStorage.getItem('token');
        
        // Hacemos el fetch esperando un "blob" (archivo binario)
        const response = await fetch(`http://127.0.0.1:8000/api/facturas/${idFactura}/pdf`, {
            headers: {
                'Authorization': `Bearer ${token}`
            }
        });

        if (!response.ok) throw new Error("No se pudo generar el PDF");

        // Magia para descargar el archivo en el navegador
        const blob = await response.blob();
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `Factura_D10S_${numeroFactura}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);

    } catch (error) {
        console.error("Error al descargar:", error);
        alert("El VAR informa: Hubo un problema al intentar descargar tu factura.");
    }
};

// Pequeña utilidad para la fecha
const formatearFecha = (fechaString) => {
    if (!fechaString) return '-';
    const date = new Date(fechaString);
    return date.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' });
};

// Vigila si el cliente entra a la sección de Facturas para cargar los datos en ese momento
watch(seccion, (nuevaSeccion) => {
    if (nuevaSeccion === 'facturas') {
        cargarMisFacturas();
    }
});
// ==========================================


// ==========================================
// 📸 LÓGICA DE LA CÁMARA
// ==========================================
const mostrarCamara = ref(false);
const videoRef = ref(null);
const canvasRef = ref(null);
const fotoTomada = ref(null);
const streamActual = ref(null);

const avatarUsuario = ref('https://i.pravatar.cc/150?img=33');

const abrirCamara = async () => {
    fotoTomada.value = null; 
    mostrarCamara.value = true;
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
        streamActual.value = stream;
        setTimeout(() => {
            if (videoRef.value) { videoRef.value.srcObject = stream; videoRef.value.play(); }
        }, 100);
    } catch (error) {
        console.error("Error cámara:", error);
        alert("El VAR informa: No se pudo acceder a tu cámara.");
        mostrarCamara.value = false;
    }
};

const capturarFoto = () => {
    if (!videoRef.value || !canvasRef.value) return;
    const video = videoRef.value; const canvas = canvasRef.value;
    canvas.width = video.videoWidth; canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
    fotoTomada.value = canvas.toDataURL('image/jpeg', 0.9);
    detenerCamara();
};

const detenerCamara = () => {
    if (streamActual.value) { streamActual.value.getTracks().forEach(track => track.stop()); streamActual.value = null; }
};

const guardarFotoPerfil = () => {
    avatarUsuario.value = fotoTomada.value;
    userProfile.value.avatar_base64 = fotoTomada.value; 
    mostrarCamara.value = false;
};

// ==========================================
// LÓGICA DEL RESTO DEL SISTEMA
// ==========================================
const servicioSeleccionadoNombre = computed(() => {
    const s = servicios.value.find(x => x.id === formulario.value.servicio_id);
    return s ? s.nombre : null;
});
const barberoSeleccionadoNombre = computed(() => {
    const b = barberos.value.find(x => x.id === formulario.value.barbero_id);
    return b ? b.name : null;
});
const fechaSeleccionadaMostrar = computed(() => {
    if (!formulario.value.fecha) return null;
    return new Date(formulario.value.fecha).toLocaleDateString('es-ES', { day: '2-digit', month: 'short' }).replace('.', '');
});
const precioSeleccionado = computed(() => {
    const s = servicios.value.find(x => x.id === formulario.value.servicio_id);
    return s ? s.precio : 0;
});

const nombreFotoCorte = ref('');
const manejarSubidaFotoCorte = (event) => {
    const file = event.target.files[0];
    if (file) { formulario.value.foto_referencia = file; nombreFotoCorte.value = file.name; }
};

const horasBase = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'];
const horasDisponibles = ref([]);

watch([() => formulario.value.fecha, () => formulario.value.barbero_id], async ([nuevaFecha, nuevoBarbero]) => {
    if (nuevaFecha && nuevoBarbero) {
        const d = new Date(nuevaFecha);
        const fechaF = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
        await cargarHorasOcupadas(nuevoBarbero, fechaF);
        horasDisponibles.value = horasBase.map(h => ({ hora: h, ocupada: horasOcupadas.value.includes(h) }));
        formulario.value.hora = null; 
    } else { horasDisponibles.value = []; }
});

const confirmar = async () => {
    if (formulario.value.fecha instanceof Date) {
        const d = formulario.value.fecha;
        formulario.value.fecha = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    }
    if (formulario.value.hora && formulario.value.hora.length === 5) { formulario.value.hora = `${formulario.value.hora}:00`; }
    const exito = await agendarCita();
    if (exito) { seccion.value = 'historial'; formulario.value.hora = null; nombreFotoCorte.value = ''; }
};

const getSeverity = (estado) => ({'completada':'success','confirmada':'info','cancelada':'danger'}[estado?.toLowerCase()] || 'warning');
const cerrarSesion = () => { localStorage.clear(); router.push('/'); };

onMounted(cargarDatosCliente);
</script>

<style scoped>
/* 💎 PANELES PREMIUM OSCUROS */
.premium-card {
    background: rgba(11, 17, 33, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 1.5rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* 🔘 BOTONES DE MENÚ SIDEBAR */
.menu-btn {
    width: 100%; justify-content: flex-start; padding: 1rem 1.5rem; border-radius: 1rem;
    font-size: 0.9rem; font-weight: 700; transition: all 0.3s ease; letter-spacing: 0.5px;
}
.inactive-link { color: #94a3b8; }
.inactive-link:hover { background: rgba(255,255,255,0.03); color: #fff; }
.active-link { background: transparent; border: 1px solid rgba(59, 130, 246, 0.3); color: #fff; box-shadow: inset 0 0 20px rgba(59, 130, 246, 0.1); }

/* 🔢 ETIQUETAS PASO A PASO */
.step-circle {
    width: 24px; height: 24px; border-radius: 50%; background: #3b82f6; display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 900; color: white; box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
}
.step-label { font-size: 11px; font-weight: 800; color: #cbd5e1; text-transform: uppercase; letter-spacing: 1.5px; }

/* 📝 INPUTS MODERNOS Y PASSWORD */
:deep(.god-input.p-inputtext), :deep(.god-input.p-dropdown), :deep(.god-input.p-calendar), :deep(.god-input.p-textarea), :deep(.god-input.p-password input) {
    background-color: transparent !important; border: 1px solid #1e293b !important; color: #f8fafc !important; 
    border-radius: 0.75rem !important; padding: 1rem 1.2rem !important; font-size: 0.95rem !important; transition: all 0.3s ease !important;
}
:deep(.god-input:hover), :deep(.god-input.p-password input:hover) { border-color: #334155 !important; }
:deep(.god-input.p-focus), :deep(.god-input.p-password input:focus) {
    border-color: #3b82f6 !important; background-color: rgba(59, 130, 246, 0.05) !important;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2) !important; outline: none !important;
}
:deep(.p-dropdown-label.p-placeholder), :deep(.p-inputtext::placeholder) { color: #475569 !important; }

/* 📋 TABLA DARK STYLE */
:deep(.dark-table) { background: transparent !important; }
:deep(.dark-table .p-datatable-header) { background: transparent !important; border: none !important; }
:deep(.dark-table .p-datatable-thead > tr > th) { 
    background: transparent !important; color: #94a3b8 !important; font-size: 0.65rem !important; 
    font-weight: 900 !important; letter-spacing: 0.15em; border-bottom: 1px solid #1e293b !important; padding: 1rem !important;
}
:deep(.dark-table .p-datatable-tbody > tr) { background: transparent !important; transition: background 0.2s ease; border-bottom: 1px solid rgba(255,255,255,0.02) !important;}
:deep(.dark-table .p-datatable-tbody > tr:hover) { background: rgba(255,255,255,0.02) !important; }
:deep(.dark-table .p-datatable-tbody > tr > td) { border-bottom: 1px solid #1e293b !important; padding: 1.2rem 1rem !important; font-size: 0.9rem; }
:deep(.p-paginator) { background: transparent !important; border: none !important; padding: 1rem 0 0 0 !important; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page) { color: #94a3b8; border-radius: 50%; }
:deep(.p-paginator .p-paginator-pages .p-paginator-page.p-highlight) { background: #3b82f6; color: white; }

/* ☁️ ÁREA DE UPLOAD D&D */
.upload-area {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    border: 2px dashed #1e293b; border-radius: 1rem; padding: 2rem; cursor: pointer;
    background: rgba(15, 23, 42, 0.3); transition: all 0.3s ease;
}
.upload-area:hover { border-color: #3b82f6; background: rgba(59, 130, 246, 0.05); }

/* 🚀 BOTÓN PRINCIPAL GRADIENTE */
.btn-primary-gradient {
    border: none; border-radius: 1rem; padding: 1.2rem 2rem;
    background: linear-gradient(90deg, #1e40af, #3b82f6); color: white; font-weight: 900; font-size: 0.9rem; 
    letter-spacing: 2px; text-transform: uppercase; transition: all 0.3s ease; box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.5); cursor: pointer;
}
.btn-primary-gradient:hover { transform: translateY(-2px); box-shadow: 0 15px 30px -5px rgba(59, 130, 246, 0.6); }

/* 📺 MODAL DE CÁMARA */
:deep(.var-modal .p-dialog-content) { background: #040914 !important; color: white !important; }
:deep(.var-modal .p-dialog-header) { background: #040914 !important; border-bottom: 1px solid rgba(255,255,255,0.05) !important; color: #3b82f6 !important; font-weight: 900 !important; letter-spacing: 2px; }

/* 📋 LISTA RESUMEN INVERSIÓN */
.summary-item { display: flex; justify-content: space-between; align-items: center; width: 100%; }

/* 🖋️ MARCA DE AGUA D10S CSS */
.d10s-watermark { position: absolute; right: 0; bottom: -20px; font-family: 'Brush Script MT', cursive, sans-serif; font-size: 6rem; color: rgba(255, 255, 255, 0.03); user-select: none; pointer-events: none; }

/* SCROLLBAR */
.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #3b82f6; }

.animate-fadein { animation: fadeIn 0.5s ease-out forwards; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
</style>