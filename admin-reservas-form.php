<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <?php $editando = ! empty( $reserva_actual ); ?>

    <?php
    $checkin_default  = $editando ? $reserva_actual->checkin  : ( isset($_GET['checkin'])  ? sanitize_text_field($_GET['checkin'])  : date('Y-m-d') );
    $checkout_default = $editando ? $reserva_actual->checkout : ( isset($_GET['checkout']) ? sanitize_text_field($_GET['checkout']) : date('Y-m-d', strtotime('+1 day')) );

    $noches_default = '1';
    if ( ! $editando && $checkin_default && $checkout_default ) {
        $d1 = strtotime( $checkin_default );
        $d2 = strtotime( $checkout_default );
        if ( $d1 && $d2 && $d2 > $d1 ) {
            $noches_default = (string) ( ( $d2 - $d1 ) / DAY_IN_SECONDS );
        }
    } elseif ( $editando ) {
        $noches_default = (string) $reserva_actual->noches;
    }

    $habitacion_id_actual = $editando ? intval( $reserva_actual->habitacion_id ) : ( isset($_GET['habitacion_id']) ? intval($_GET['habitacion_id']) : 0 );
    $cliente_id_actual    = $editando ? intval( $reserva_actual->cliente_id )    : 0;
    $cantidad_personas_actual = $editando ? intval( $reserva_actual->cantidad_personas ) : 1;
    $nombres_acompanantes_actual = $editando ? $reserva_actual->nombres_acompanantes : '';
    ?>

    <h1><?php echo $editando ? 'Editar reserva' : 'Nueva reserva'; ?></h1>

    <form method="post" id="hdr-reserva-form">
        <?php wp_nonce_field( 'guardar_reserva', 'hdr_reserva_nonce' ); ?>
        <?php if ( $editando ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr( $reserva_actual->id ); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th><label for="habitacion_id">Habitación</label></th>
                <td>
                    <select name="habitacion_id" id="habitacion_id" required>
                        <option value="0">-- Seleccionar habitación --</option>
                        <?php if ( ! empty( $habitaciones ) ) : ?>
                            <?php foreach ( $habitaciones as $h ) : ?>
                                <option value="<?php echo esc_attr( $h->id ); ?>" data-numero="<?php echo esc_attr( $h->numero ); ?>" data-capacidad="<?php echo esc_attr( $h->capacidad ); ?>" <?php selected( $habitacion_id_actual, $h->id ); ?>>
                                    <?php echo esc_html( $h->numero . ' - Piso ' . $h->piso . ' - ' . $h->tipo . ' (Cap: ' . $h->capacidad . ')' ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p style="margin-top:4px;">Si no existe, puedes escribir una habitación manual:</p>
                    <input type="text" name="habitacion_manual" id="habitacion_manual" placeholder="Ej: 999 o Hab. especial" value="<?php echo $editando ? esc_attr( $reserva_actual->habitacion ) : ''; ?>">
                    <div id="disponibilidad-mensaje" style="margin-top: 5px; font-weight: bold; display: none;"></div>
                </td>
            </tr>

            <tr>
                <th><label for="cliente_id">Cliente (desde fichas)</label></th>
                <td>
                    <select name="cliente_id" id="cliente_id">
                        <option value="0">-- Seleccionar cliente --</option>
                        <?php if ( ! empty( $clientes ) ) : ?>
                            <?php foreach ( $clientes as $c ) : ?>
                                <?php
                                $label = $c->tipo === 'empresa'
                                    ? ( $c->razon_social !== '' ? $c->razon_social : $c->nombre )
                                    : trim( $c->nombre . ' ' . $c->apellido );
                                ?>
                                <option value="<?php echo esc_attr( $c->id ); ?>" data-nombre="<?php echo esc_attr( $label ); ?>" data-email="<?php echo esc_attr( $c->email ); ?>" data-telefono="<?php echo esc_attr( $c->telefono ); ?>" <?php selected( $cliente_id_actual, $c->id ); ?>>
                                    <?php echo esc_html( ucfirst($c->tipo) . ' - ' . $label . ' (' . $c->rut . ')' ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p style="margin-top:4px;">O puedes escribir los datos manualmente abajo:</p>
                </td>
            </tr>

            <tr>
                <th><label for="cliente_nombre">Nombre / Razón social *</label></th>
                <td><input type="text" name="cliente_nombre" id="cliente_nombre" value="<?php echo $editando ? esc_attr( $reserva_actual->cliente_nombre ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th><label for="cliente_email">Email</label></th>
                <td><input type="email" name="cliente_email" id="cliente_email" value="<?php echo $editando ? esc_attr( $reserva_actual->cliente_email ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="cliente_telefono">Teléfono</label></th>
                <td><input type="text" name="cliente_telefono" id="cliente_telefono" value="<?php echo $editando ? esc_attr( $reserva_actual->cliente_telefono ) : ''; ?>"></td>
            </tr>

            <!-- Campo para cantidad de personas -->
            <tr>
                <th><label for="cantidad_personas">Cantidad de personas *</label></th>
                <td>
                    <select name="cantidad_personas" id="cantidad_personas" required>
                        <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php selected($cantidad_personas_actual, $i); ?>>
                                <?php echo $i; ?> persona<?php echo $i > 1 ? 's' : ''; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    <p class="description" id="capacidad-mensaje"></p>
                </td>
            </tr>

            <!-- Campo para nombres de acompañantes -->
            <tr id="acompanantes-row" style="<?php echo ($cantidad_personas_actual > 1) ? '' : 'display: none;'; ?>">
        <th><label for="nombres_acompanantes"><span id="hdr_label_pasajeros">Nombres de acompañantes</span></label></th>
                <td>
                    <textarea name="nombres_acompanantes" id="nombres_acompanantes" rows="3" cols="50" placeholder="Escribe los nombres (uno por línea)"><?php echo esc_textarea($nombres_acompanantes_actual); ?></textarea>
                    <p class="description">Ingresa los nombres de las demás personas que se alojarán (opcional).</p>
                </td>
            </tr>

            <tr>
                <th><label for="checkin">Check-in *</label></th>
                <td>
                    <input type="date" name="checkin" id="checkin" value="<?php echo esc_attr( $checkin_default ); ?>" required>
                    <p class="description">Fecha de entrada</p>
                </td>
            </tr>
            <tr>
                <th><label for="checkout">Check-out *</label></th>
                <td>
                    <input type="date" name="checkout" id="checkout" value="<?php echo esc_attr( $checkout_default ); ?>" required>
                    <p class="description">Fecha de salida (debe ser posterior al check-in)</p>
                </td>
            </tr>
            <tr>
                <th><label for="noches">Noches *</label></th>
                <td>
                    <input type="number" name="noches" id="noches" min="1" value="<?php echo esc_attr( $noches_default ); ?>" required>
                    <p class="description" id="noches-mensaje"></p>
                </td>
            </tr>
            <tr>
                <th><label for="total">Total</label></th>
                <td><input type="number" name="total" id="total" step="1000" value="<?php echo $editando ? esc_attr( $reserva_actual->total ) : '0'; ?>"></td>
            </tr>
            <tr>
                <th><label for="estado">Estado</label></th>
                <td>
                    <select name="estado" id="estado">
                        <?php
                        $estados = array( 'pendiente', 'checkin', 'checkout', 'cancelada', 'bloqueada' );
                        $estado_actual = $editando ? $reserva_actual->estado : 'pendiente';
                        foreach ( $estados as $e ) {
                            echo '<option value="' . esc_attr( $e ) . '" ' . selected( $estado_actual, $e, false ) . '>' . esc_html( ucfirst( $e ) ) . '</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
        </table>

        <p>
            <button type="submit" class="button button-primary" id="submit-reserva">Guardar</button>
            <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-reservas') ); ?>" class="button button-secondary">Cancelar</a>
        </p>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const habitacionSelect = document.getElementById('habitacion_id');
    const habitacionManual = document.getElementById('habitacion_manual');
    const clienteSelect = document.getElementById('cliente_id');
    // Compat: el script usa `clienteId` en algunos bloques.
    // Si no existe, se rompe el JS y no se auto-rellenan los campos.
    const clienteId = clienteSelect;
    const clienteNombre = document.getElementById('cliente_nombre');
    const clienteEmail = document.getElementById('cliente_email');
    const clienteTelefono = document.getElementById('cliente_telefono');
    const cantidadPersonas = document.getElementById('cantidad_personas');
    const acompanantesRow = document.getElementById('acompanantes-row');
    const nombresAcompanantes = document.getElementById('nombres_acompanantes');
    const capacidadMensaje = document.getElementById('capacidad-mensaje');
    const checkinInput = document.getElementById('checkin');
    const checkoutInput = document.getElementById('checkout');
    const nochesInput = document.getElementById('noches');
    const nochesMensaje = document.getElementById('noches-mensaje');
    const totalInput = document.getElementById('total');
    const estadoSelect = document.getElementById('estado');
    const form = document.getElementById('hdr-reserva-form');
    const disponibilidadMensaje = document.getElementById('disponibilidad-mensaje');
    const submitBtn = document.getElementById('submit-reserva');
    
    // Establecer fecha mínima como hoy para nuevas reservas
    const today = new Date();
    const todayStr = today.toISOString().split('T')[0];
    
    // Solo establecer mínima para checkin si es nueva reserva
    if (checkinInput && <?php echo $editando ? 'false' : 'true'; ?>) {
        checkinInput.min = todayStr;
    }
    
    if (checkoutInput) {
        checkoutInput.min = todayStr;
    }
    
    // Función para mostrar/ocultar campo de acompañantes
    function updateNombresPasajerosUI() {
        const personas = parseInt(cantidadPersonas.value || '1', 10);
        const tipoSel = (clienteSelect.getAttribute('data-tipo-seleccionado') || 'persona').toLowerCase();
        const lbl = document.getElementById('hdr_label_pasajeros');

        // Empresa: siempre mostrar campo para nombre(s) de pasajero(s), incluso si es 1 persona
        if (tipoSel === 'empresa') {
            acompanantesRow.style.display = '';
            if (lbl) lbl.textContent = (personas > 1) ? 'Nombres pasajeros' : 'Nombre pasajero';
        } else {
            // Persona natural: solo mostrar si hay acompañantes
            if (personas > 1) {
                acompanantesRow.style.display = '';
            } else {
                acompanantesRow.style.display = 'none';
            }
            if (lbl) lbl.textContent = 'Nombres de acompañantes';
        }
    }

    
    // Función para verificar capacidad de la habitación
    function verificarCapacidad() {
        if (habitacionSelect && habitacionSelect.value !== '0') {
            const selectedOption = habitacionSelect.options[habitacionSelect.selectedIndex];
            const capacidad = parseInt(selectedOption.getAttribute('data-capacidad')) || 2;
            const personas = parseInt(cantidadPersonas.value) || 1;
            
            if (personas > capacidad) {
                capacidadMensaje.style.color = '#c01c28';
                capacidadMensaje.textContent = `⚠ Esta habitación tiene capacidad máxima de ${capacidad} personas. Considera cambiar de habitación o reducir el número de personas.`;
                if (submitBtn) submitBtn.disabled = true;
            } else if (personas === capacidad) {
                capacidadMensaje.style.color = '#ae7b03';
                capacidadMensaje.textContent = `✓ Capacidad máxima alcanzada (${capacidad} personas).`;
                if (submitBtn) submitBtn.disabled = false;
            } else {
                capacidadMensaje.style.color = '#26a269';
                capacidadMensaje.textContent = `✓ Capacidad: ${personas} de ${capacidad} personas.`;
                if (submitBtn) submitBtn.disabled = false;
            }
        } else {
            capacidadMensaje.textContent = '';
            if (submitBtn) submitBtn.disabled = false;
        }
    }
    
    // Auto-completar datos del cliente
    if (clienteSelect && clienteNombre) {
        clienteSelect.addEventListener('change', function() {
            const opt = this.options[this.selectedIndex];
            const isValid = opt && opt.value != '0';
            // Siempre sobreescribe con el cliente seleccionado (evita que queden datos "pegados")
            if (isValid) {
                clienteNombre.value   = opt.getAttribute('data-nombre')   || '';
                clienteEmail.value    = opt.getAttribute('data-email')    || '';
                clienteTelefono.value = opt.getAttribute('data-telefono') || '';
                clienteId.value       = opt.value || '0';
                // Guardamos tipo para lógica de UI
                clienteSelect.setAttribute('data-tipo-seleccionado', opt.getAttribute('data-tipo') || 'persona');
            } else {
                clienteId.value = '0';
                clienteSelect.setAttribute('data-tipo-seleccionado', 'persona');
                // Si eliges "— Selecciona —" no borramos para no perder trabajo manual.
            }
            updateNombresPasajerosUI();
        });
    }
    
    // Validación de fechas
    function validateDates() {
        if (!checkinInput.value || !checkoutInput.value) {
            return false;
        }
        
        const checkin = new Date(checkinInput.value);
        const checkout = new Date(checkoutInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        // Solo fecha, sin hora
        const checkinDateOnly = new Date(checkin.getFullYear(), checkin.getMonth(), checkin.getDate());
        const checkoutDateOnly = new Date(checkout.getFullYear(), checkout.getMonth(), checkout.getDate());
        const todayDateOnly = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        
        // Validar que checkin no sea en el pasado (solo para nuevas reservas)
        if (<?php echo $editando ? 'false' : 'true'; ?> && checkinDateOnly < todayDateOnly) {
            alert('La fecha de check-in no puede ser en el pasado');
            checkinInput.value = todayStr;
            return false;
        }
        
        // Validar que checkout sea después de checkin
        if (checkoutDateOnly <= checkinDateOnly) {
            alert('ERROR: La fecha de check-out debe ser posterior a la fecha de check-in');
            // Auto-ajustar checkout a un día después del checkin
            const nextDay = new Date(checkinDateOnly);
            nextDay.setDate(nextDay.getDate() + 1);
            checkoutInput.value = nextDay.toISOString().split('T')[0];
            calcularNoches();
            return false;
        }
        
        // Validar que no sea más de 90 días
        const diffTime = Math.abs(checkoutDateOnly - checkinDateOnly);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if (diffDays > 90) {
            alert('La estadía máxima es de 90 días');
            return false;
        }
        
        // Actualizar noches automáticamente
        if (nochesInput) {
            nochesInput.value = diffDays;
            if (nochesMensaje) {
                nochesMensaje.textContent = `${diffDays} noche${diffDays > 1 ? 's' : ''}`;
            }
        }
        
        return true;
    }
    
    // Función para calcular noches
    function calcularNoches() {
        if (checkinInput.value && checkoutInput.value) {
            const checkin = new Date(checkinInput.value);
            const checkout = new Date(checkoutInput.value);
            
            const checkinDate = new Date(checkin.getFullYear(), checkin.getMonth(), checkin.getDate());
            const checkoutDate = new Date(checkout.getFullYear(), checkout.getMonth(), checkout.getDate());
            
            if (checkoutDate > checkinDate) {
                const diffTime = Math.abs(checkoutDate - checkinDate);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (nochesInput) {
                    nochesInput.value = diffDays;
                    if (nochesMensaje) {
                        nochesMensaje.textContent = `${diffDays} noche${diffDays > 1 ? 's' : ''}`;
                    }
                }
                
                return diffDays;
            }
        }
        return 0;
    }
    
    // Verificar disponibilidad
    function checkAvailability() {
        const habitacionId = habitacionSelect ? habitacionSelect.value : 0;
        const checkin = checkinInput ? checkinInput.value : '';
        const checkout = checkoutInput ? checkoutInput.value : '';
        const reservaId = <?php echo $editando ? $reserva_actual->id : '0'; ?>;
        
        if (!habitacionId || habitacionId == '0' || !checkin || !checkout) {
            if (disponibilidadMensaje) {
                disponibilidadMensaje.style.display = 'none';
            }
            return;
        }
        
        // Validar fechas primero
        if (!validateDates()) {
            if (disponibilidadMensaje) {
                disponibilidadMensaje.style.display = 'none';
            }
            return;
        }
        
        // Mostrar mensaje de "verificando..."
        if (disponibilidadMensaje) {
            disponibilidadMensaje.style.display = 'block';
            disponibilidadMensaje.style.color = '#666';
            disponibilidadMensaje.textContent = 'Verificando disponibilidad...';
        }
        
        // Llamada AJAX
        jQuery.ajax({
            url: hdr_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'hdr_check_availability',
                nonce: hdr_ajax.nonce,
                habitacion_id: habitacionId,
                checkin: checkin,
                checkout: checkout,
                reserva_id: reservaId
            },
            success: function(response) {
                if (response.success) {
                    disponibilidadMensaje.style.color = '#26a269';
                    disponibilidadMensaje.textContent = '✓ ' + response.data.message;
                    if (submitBtn) submitBtn.disabled = false;
                } else {
                    disponibilidadMensaje.style.color = '#c01c28';
                    disponibilidadMensaje.textContent = '✗ ' + response.data.message;
                    if (response.data.reservas_existentes) {
                        disponibilidadMensaje.textContent += ' (' + response.data.reservas_existentes + ')';
                    }
                    if (submitBtn) submitBtn.disabled = true;
                }
            },
            error: function() {
                disponibilidadMensaje.style.color = '#ae7b03';
                disponibilidadMensaje.textContent = 'Error al verificar disponibilidad';
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }
    
    // Event listeners
    if (cantidadPersonas) {
        cantidadPersonas.addEventListener('change', function() {
            updateNombresPasajerosUI();
            verificarCapacidad();
        });
    }
    
    if (habitacionSelect) {
        habitacionSelect.addEventListener('change', function() {
            if (this.value != '0' && habitacionManual) {
                habitacionManual.value = '';
            }
            verificarCapacidad();
            checkAvailability();
        });
    }
    
    if (checkinInput) {
        checkinInput.addEventListener('change', function() {
            if (checkoutInput && checkoutInput.value) {
                const checkinDate = new Date(this.value);
                const checkoutDate = new Date(checkoutInput.value);
                
                if (checkoutDate <= checkinDate) {
                    const nextDay = new Date(checkinDate);
                    nextDay.setDate(nextDay.getDate() + 1);
                    checkoutInput.value = nextDay.toISOString().split('T')[0];
                }
            }
            calcularNoches();
            checkAvailability();
        });
    }
    
    if (checkoutInput) {
        checkoutInput.addEventListener('change', function() {
            calcularNoches();
            checkAvailability();
        });
    }
    
    if (habitacionManual) {
        habitacionManual.addEventListener('input', function() {
            if (this.value && habitacionSelect) {
                habitacionSelect.value = '0';
            }
            if (capacidadMensaje) {
                capacidadMensaje.textContent = '';
            }
            if (disponibilidadMensaje) {
                disponibilidadMensaje.style.display = 'none';
            }
            if (submitBtn) {
                submitBtn.disabled = false;
            }
        });
    }
    
    // Validación del formulario antes de enviar
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validar fechas
            if (!validateDates()) {
                e.preventDefault();
                alert('Por favor, corrige las fechas antes de continuar.');
                return false;
            }
            
            const habitacionId = habitacionSelect ? habitacionSelect.value : 0;
            const habitacionManualVal = habitacionManual ? habitacionManual.value : '';
            
            if (habitacionId == '0' && !habitacionManualVal) {
                alert('Por favor, selecciona o escribe una habitación');
                e.preventDefault();
                return false;
            }
            
            if (!clienteNombre.value) {
                alert('Por favor, escribe el nombre del cliente');
                e.preventDefault();
                return false;
            }
            
            // Verificar capacidad
            verificarCapacidad();
            if (submitBtn && submitBtn.disabled) {
                alert('No se puede guardar la reserva porque excede la capacidad de la habitación');
                e.preventDefault();
                return false;
            }
            
            return true;
        });
    }

    // --- PRECHECK al cargar ---
    // Si la pantalla se abre con habitación/fechas precargadas (por ejemplo, desde el calendario),
    // validamos disponibilidad de inmediato para evitar perder tiempo llenando datos.
    try {
        updateNombresPasajerosUI();
        verificarCapacidad();
        calcularNoches();
        // Dispara verificación si corresponde
        checkAvailability();
    } catch(e) {}
    
    // (La inicialización queda cubierta por el precheck de arriba)
});
</script>