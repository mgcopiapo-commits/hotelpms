<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap hdr-mapa-mensual-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Mapa mensual de ocupación</h1>

    <?php
    $mes_actual = $mes;
    $ano_actual = $ano;
    $nombres_meses = array(
        1  => 'Enero',
        2  => 'Febrero',
        3  => 'Marzo',
        4  => 'Abril',
        5  => 'Mayo',
        6  => 'Junio',
        7  => 'Julio',
        8  => 'Agosto',
        9  => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    );
    ?>

    <form method="get" style="margin-bottom:15px;">
        <input type="hidden" name="page" value="hotel-del-rey-mapa">
        <label>Mes:
            <select name="mes">
                <?php for ( $m = 1; $m <= 12; $m++ ) : ?>
                    <option value="<?php echo esc_attr( $m ); ?>" <?php selected( $mes_actual, $m ); ?>>
                        <?php echo esc_html( $nombres_meses[ $m ] ); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </label>
        &nbsp;
        <label>Año:
            <input type="number" name="ano" value="<?php echo esc_attr( $ano_actual ); ?>" style="width:80px;">
        </label>
        &nbsp;
        <button class="button">Actualizar</button>
    </form>

    <p>Vista tipo <strong>mapa mensual</strong> con las 36 habitaciones en filas y los días del mes en columnas. Colores según estado de la reserva y acceso rápido a edición o creación.</p>

    <style>
        .hdr-mapa-mensual-wrap table.hdr-mapa-mensual {
            border-collapse: collapse;
            width: 100%;
            font-size: 11px;
            table-layout: fixed;
        }
        .hdr-mapa-mensual th,
        .hdr-mapa-mensual td {
            border: 1px solid #ddd;
            padding: 2px;
            text-align: center;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
        }
        .hdr-mapa-mensual thead th {
            position: sticky;
            top: 0;
            background: #f1f1f1;
            z-index: 2;
            font-weight: bold;
        }
        .hdr-mapa-hab {
            position: sticky;
            left: 0;
            background: #f9f9f9;
            z-index: 1;
            min-width: 110px;
            text-align: left;
            font-weight: bold;
        }
        .hdr-hk-icon {
            display:inline-flex;
            align-items:center;
            gap:4px;
            font-size: 12px;
            margin-left:6px;
            cursor:pointer;
            padding:2px 4px;
            border-radius:4px;
            background:#f3f4f6;
        }
        .hdr-hk-icon[data-status="dirty"]{ background:#ffecec; }
        .hdr-hk-icon[data-status="cleaning"]{ background:#fff7e6; }
        .hdr-hk-icon[data-status="out_of_order"]{ background:#f1f1f1; }
        .hdr-hk-icon[data-status="ready"], .hdr-hk-icon[data-status="inspected"]{ background:#e8fff1; }
        .hdr-mapa-celda {
            cursor: pointer;
            height: 40px;
            position: relative;
            min-width: 30px;
        }
        .hdr-mapa-celda-libre {
            background: #fff;
        }
        .hdr-mapa-estado-pendiente { 
            background: #1a5fb4 !important;
            color: white !important;
            font-weight: 500;
        }
        .hdr-mapa-estado-checkin   { 
            background: #26a269 !important;
            color: white !important;
            font-weight: 500;
        }
        .hdr-mapa-estado-checkout  { 
            background: #ae7b03 !important;
            color: white !important;
            font-weight: 500;
        }
        .hdr-mapa-estado-cancelada { 
            background: #c01c28 !important;
            color: white !important;
            font-weight: 500;
        }
        .hdr-mapa-estado-bloqueada { 
            background: #5e5c64 !important;
            color: white !important;
            font-weight: 500;
        }
        .hdr-mapa-resumen {
            margin-top: 10px;
            font-size: 11px;
            background: #f8f9fa;
            padding: 8px;
            border-radius: 4px;
        }
        .hdr-mapa-mensual-wrap {
            overflow: auto;
            background: white;
            border-radius: 8px;
            padding: 15px;
        }
        /* Nuevo: Indicador visual para celda seleccionada */
        .hdr-mapa-celda.selected {
            box-shadow: inset 0 0 0 2px #1a5fb4;
        }
        /* Mejora para enlaces en celdas */
        .hdr-mapa-celda a {
            display: block;
            width: 100%;
            height: 100%;
            text-decoration: none;
            font-size: 10px;
            color: inherit;
            padding: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .hdr-mapa-celda-libre a {
            color: #666;
        }
        /* Resaltar hoy */
        .hdr-mapa-hoy {
            background-color: #e8f4ff !important;
            border: 2px solid #1a5fb4 !important;
        }
    </style>

    <?php
    $dias_en_mes_local = isset( $dias_mes ) ? intval( $dias_mes ) : 31;
    $base_add_url      = esc_js( admin_url( 'admin.php?page=hotel-del-rey-reservas&action=add' ) );
    $hoy_dia = date('j');
    $hoy_mes = date('n');
    $hoy_ano = date('Y');
    ?>

    <div style="overflow:auto; max-height:600px;">
        <table class="hdr-mapa-mensual">
            <thead>
                <tr>
                    <th class="hdr-mapa-hab">Hab.</th>
                    <?php for ( $d = 1; $d <= $dias_en_mes_local; $d++ ) : 
                        $fecha_dia = sprintf( '%04d-%02d-%02d', $ano_actual, $mes_actual, $d );
                        $dia_sem   = date_i18n( 'D', strtotime( $fecha_dia ) );
                        $es_hoy = ($d == $hoy_dia && $mes_actual == $hoy_mes && $ano_actual == $hoy_ano);
                    ?>
                        <th class="<?php echo $es_hoy ? 'hdr-mapa-hoy' : ''; ?>">
                            <?php echo esc_html( $d . ' ' . $dia_sem ); ?>
                            <?php if ($es_hoy) echo ' ⭐'; ?>
                        </th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $habitaciones ) ) : ?>
                    <?php foreach ( $habitaciones as $h ) : ?>
                        <tr>
                            <th class="hdr-mapa-hab">
                                <?php echo esc_html( $h->numero ); ?>
                                <?php
                                    $hk = isset($hk_map[$h->id]) ? $hk_map[$h->id] : null;
                                    $hk_status = $hk ? $hk->status : 'ready';
                                    $hk_assigned = $hk ? $hk->assigned_to : '';
                                    $hk_icon = '✅';
                                    if ($hk_status === 'dirty') $hk_icon = '🟥';
                                    elseif ($hk_status === 'cleaning') $hk_icon = '🧹';
                                    elseif ($hk_status === 'inspected') $hk_icon = '🔍';
                                    elseif ($hk_status === 'out_of_order') $hk_icon = '⚠️';
                                    $hk_title = 'Housekeeping: ' . $hk_status . ($hk_assigned ? ' | ' . $hk_assigned : '');
                                ?>
                                <span class="hdr-hk-icon" data-room-id="<?php echo esc_attr($h->id); ?>" data-status="<?php echo esc_attr($hk_status); ?>" title="<?php echo esc_attr($hk_title); ?>">
                                    <span class="hdr-hk-emoji"><?php echo esc_html($hk_icon); ?></span>
                                </span>
                                <?php if ( ! empty( $h->tipo ) ) : ?>
                                    <span style="display:block;font-size:10px;color:#666;"><?php echo esc_html( $h->tipo ); ?></span>
                                <?php endif; ?>
                            </th>
                            <?php for ( $d = 1; $d <= $dias_en_mes_local; $d++ ) :
                                $reserva = isset( $grid[ $h->id ][ $d ] ) ? $grid[ $h->id ][ $d ] : null;
                                $fecha_dia = sprintf( '%04d-%02d-%02d', $ano_actual, $mes_actual, $d );
                                $clase_celda = 'hdr-mapa-celda hdr-mapa-celda-libre';
                                $title = '';
                                $data_reserva_id = '';
                                $nombre_corto = '';
                                
                                if ( $reserva ) {
                                    $estado = isset( $reserva->estado ) ? $reserva->estado : '';
                                    // Clases CSS actualizadas para coincidir con el calendario
                                    if ( $estado === 'checkin' ) {
                                        $clase_celda = 'hdr-mapa-celda hdr-mapa-estado-checkin';
                                    } elseif ( $estado === 'checkout' ) {
                                        $clase_celda = 'hdr-mapa-celda hdr-mapa-estado-checkout';
                                    } elseif ( $estado === 'cancelada' ) {
                                        $clase_celda = 'hdr-mapa-celda hdr-mapa-estado-cancelada';
                                    } elseif ( $estado === 'bloqueada' ) {
                                        $clase_celda = 'hdr-mapa-celda hdr-mapa-estado-bloqueada';
                                    } else {
                                        // Estado pendiente por defecto
                                        $clase_celda = 'hdr-mapa-celda hdr-mapa-estado-pendiente';
                                    }

                                    $title = trim( $reserva->cliente_nombre . ' [' . $estado . '] - ' . $reserva->checkin . ' a ' . $reserva->checkout );
                                    $data_reserva_id = intval( $reserva->id );
                                    $nombre_corto = $reserva->cliente_nombre ? substr( $reserva->cliente_nombre, 0, 8 ) : 'Res.' . $data_reserva_id;
                                }
                                
                                // Marcar hoy
                                $es_hoy = ($d == $hoy_dia && $mes_actual == $hoy_mes && $ano_actual == $hoy_ano);
                                if ($es_hoy && !$reserva) {
                                    $clase_celda .= ' hdr-mapa-hoy';
                                }
                            ?>
                                <td
                                    class="<?php echo esc_attr( $clase_celda ); ?>"
                                    data-hab-id="<?php echo esc_attr( $h->id ); ?>"
                                    data-dia="<?php echo esc_attr( $d ); ?>"
                                    data-fecha="<?php echo esc_attr( $fecha_dia ); ?>"
                                    <?php if ( $data_reserva_id ) : ?>
                                        data-reserva-id="<?php echo esc_attr( $data_reserva_id ); ?>"
                                    <?php endif; ?>
                                    title="<?php echo esc_attr( $title ); ?>"
                                >
                                    <?php if ( $data_reserva_id ) : ?>
                                        <a class="hdr-open-reserva" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-del-rey-reservas&action=edit&id=' . $data_reserva_id ) ); ?>" data-reserva-id="<?php echo esc_attr($data_reserva_id); ?>" style="display:block;width:100%;height:100%;">
                                            <?php echo esc_html( $nombre_corto ); ?>
                                        </a>
                                    <?php else : ?>
                                        <a class="hdr-open-nueva" href="#" data-hab-id="<?php echo esc_attr($h->id); ?>" data-checkin="<?php echo esc_attr($fecha_dia); ?>" data-checkout="<?php echo esc_attr($fecha_dia); ?>" style="display:block;width:100%;height:100%;color:#666;text-decoration:none;">
                                            &nbsp;
                                        </a>
                                    <?php endif; ?>
                                </td>
                            <?php endfor; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="<?php echo esc_attr( $dias_en_mes_local + 1 ); ?>">No hay habitaciones configuradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="hdr-mapa-resumen">
        <strong>Leyenda:</strong>
        <span style="padding:2px 6px;margin-right:4px;background:#1a5fb4;color:white;border:1px solid #ccc;">Pendiente</span>
        <span style="padding:2px 6px;margin-right:4px;background:#26a269;color:white;border:1px solid #ccc;">Check-in</span>
        <span style="padding:2px 6px;margin-right:4px;background:#ae7b03;color:white;border:1px solid #ccc;">Check-out</span>
        <span style="padding:2px 6px;margin-right:4px;background:#c01c28;color:white;border:1px solid #ccc;">Cancelada</span>
        <span style="padding:2px 6px;margin-right:4px;background:#5e5c64;color:white;border:1px solid #ccc;">Bloqueada</span>
        <span style="padding:2px 6px;margin-right:4px;background:#e8f4ff;color:#1a5fb4;border:2px solid #1a5fb4;">Hoy</span>
    </div>

    <!-- Modales (CAL-1): Reserva + Housekeeping -->
    <div id="hdrCalBackdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.35);z-index:9998;"></div>

    <div id="hdrCalReservaModal" style="display:none;position:fixed;top:0;right:0;left:auto;transform:none;width:min(560px,100vw);height:100vh;max-height:100vh;overflow:auto;background:#fff;border-radius:0;box-shadow:-8px 0 30px rgba(0,0,0,0.25);z-index:9999;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #eee;">
            <strong id="hdrCalReservaTitle">Reserva</strong>
            <a href="#" id="hdrCalClose" class="button button-secondary">Cerrar</a>
        </div>
        <div style="padding:16px;">
            <div id="hdrCalReservaMsg" style="margin-bottom:10px;"></div>
            <form id="hdrCalReservaForm">
                <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce('hdr_calendar_nonce') ); ?>">
                <input type="hidden" name="action" value="hdr_calendar_save_reserva">
                <input type="hidden" name="id" value="">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div>
                        <label><strong>Habitación</strong></label>
            <input type="hidden" name="habitacion_id" id="hdr_habitacion_id" value="">
            <input type="text" id="hdr_habitacion_display" class="regular-text" value="" readonly style="max-width:220px;">
                        <small style="color:#666;">Se selecciona desde el calendario.</small>
                    </div>
                    <div>
                        <label><strong>Estado</strong></label>
                        <select name="estado" style="width:100%;">
                            <option value="pendiente">Pendiente</option>
                            <option value="checkin">Check-in</option>
                            <option value="checkout">Check-out</option>
                            <option value="bloqueada">Bloqueada</option>
                            <option value="cancelada">Cancelada</option>
                        </select>
                    </div>
                    <div>
                        <label><strong>Check-in</strong></label>
                        <input type="date" name="checkin" style="width:100%;" required>
                    </div>
                    <div>
                        <label><strong>Check-out</strong></label>
                        <input type="date" name="checkout" style="width:100%;" required>
                        <small style="color:#666;">Check-out es la fecha de salida (no se cobra esa noche).</small>
                    </div>
                </div>

                <div id="hdrCalAvailMsg" style="margin-top:10px;font-weight:600;display:none;"></div>

                <hr style="margin:16px 0;">

                <details open>
                    <summary style="cursor:pointer;"><strong>Cliente (detalle)</strong></summary>
                    <div style="margin-top:10px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label>Nombre / Razón social</label>
                            <input type="text" name="cliente_nombre" style="width:100%;" required>
                        </div>
                        <div>
                            <label>Teléfono</label>
                            <input type="text" name="cliente_telefono" style="width:100%;">
                        </div>
                        <div>
                            <label>Email</label>
                            <input type="email" name="cliente_email" style="width:100%;">
                        </div>
                        <div>
                            <label>Total (opcional)</label>
                            <input type="number" step="0.01" name="total" style="width:100%;" value="0">
                        </div>
                    </div>
                </details>

                <div style="margin-top:16px;display:flex;gap:10px;justify-content:flex-end;">
                    <button type="submit" class="button button-primary" id="hdrCalReservaSubmit">Guardar</button>
                    <a href="#" id="hdrCalOpenFull" class="button">Abrir ficha completa</a>
                </div>
            </form>
        </div>
    </div>

    <div id="hdrCalHKModal" style="display:none;position:fixed;top:0;right:0;left:auto;transform:none;width:min(460px,100vw);height:100vh;max-height:100vh;overflow:auto;background:#fff;border-radius:0;box-shadow:-8px 0 30px rgba(0,0,0,0.25);z-index:9999;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 16px;border-bottom:1px solid #eee;">
            <strong>Housekeeping</strong>
            <a href="#" id="hdrHKClose" class="button button-secondary">Cerrar</a>
        </div>
        <div style="padding:16px;">
            <div id="hdrHKMsg" style="margin-bottom:10px;"></div>
            <form id="hdrHKForm">
                <input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce('hdr_housekeeping_nonce') ); ?>">
                <input type="hidden" name="action" value="hdr_housekeeping_update">
                <input type="hidden" name="room_id" value="">

                <label><strong>Estado</strong></label>
                <select name="status" style="width:100%;margin:6px 0 12px;">
                    <option value="ready">Lista (Ready)</option>
                    <option value="dirty">Sucia (Dirty)</option>
                    <option value="cleaning">En limpieza</option>
                    <option value="inspected">Revisada</option>
                    <option value="out_of_order">Fuera de servicio</option>
                </select>

                <label><strong>Responsable</strong> (opcional)</label>
                <input type="text" name="assigned_to" style="width:100%;margin:6px 0 12px;" placeholder="Ej: María">

                <label><strong>Nota</strong> (opcional)</label>
                <textarea name="notes" style="width:100%;min-height:80px;margin-top:6px;"></textarea>

                <div style="margin-top:12px;display:flex;gap:10px;justify-content:flex-end;">
                    <button type="submit" class="button button-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    (function(){
        // Helpers
        function ymdPlusDays(ymd, days){
            var parts = ymd.split('-');
            var d = new Date(parseInt(parts[0],10), parseInt(parts[1],10)-1, parseInt(parts[2],10));
            d.setDate(d.getDate()+days);
            var mm = String(d.getMonth()+1).padStart(2,'0');
            var dd = String(d.getDate()).padStart(2,'0');
            return d.getFullYear()+'-'+mm+'-'+dd;
        }

        // Modal Reserva
        var modal = document.getElementById('hdrCalReservaModal');
        var modalBackdrop = document.getElementById('hdrCalBackdrop');
        var form = document.getElementById('hdrCalReservaForm');
        var msg = document.getElementById('hdrCalReservaMsg');
        var availMsg = document.getElementById('hdrCalAvailMsg');
        var submitBtn = document.getElementById('hdrCalReservaSubmit');

        function openModal(){
            modal.style.display = 'block';
            modalBackdrop.style.display = 'block';
        }
        function closeModal(){
            modal.style.display = 'none';
            modalBackdrop.style.display = 'none';
            msg.textContent = '';
            msg.className = '';
            if (availMsg) {
                availMsg.textContent = '';
                availMsg.style.display = 'none';
            }
            if (submitBtn) submitBtn.disabled = false;
        }
        document.getElementById('hdrCalClose').addEventListener('click', function(e){ e.preventDefault(); closeModal(); });
        modalBackdrop.addEventListener('click', function(){ closeModal(); });

        function setMsg(text, ok){
            msg.textContent = text;
            msg.className = ok ? 'notice notice-success' : 'notice notice-error';
        }

        function setAvail(text, type){
            if (!availMsg) return;
            if (!text) {
                availMsg.textContent = '';
                availMsg.style.display = 'none';
                return;
            }
            availMsg.style.display = 'block';
            availMsg.textContent = text;
            // type: ok | error | info | warn
            var color = '#666';
            if (type === 'ok') color = '#26a269';
            if (type === 'error') color = '#c01c28';
            if (type === 'warn') color = '#ae7b03';
            availMsg.style.color = color;
        }

        function checkAvailabilityCal(){
            if (!form) return;
            var habId = (form.elements['habitacion_id'] && form.elements['habitacion_id'].value) ? form.elements['habitacion_id'].value : '0';
            var checkin = (form.elements['checkin'] && form.elements['checkin'].value) ? form.elements['checkin'].value : '';
            var checkout = (form.elements['checkout'] && form.elements['checkout'].value) ? form.elements['checkout'].value : '';
            var reservaId = (form.elements['id'] && form.elements['id'].value) ? form.elements['id'].value : '0';

            if (!habId || habId === '0' || !checkin || !checkout) {
                setAvail('', 'info');
                if (submitBtn) submitBtn.disabled = false;
                return;
            }

            setAvail('Verificando disponibilidad...', 'info');
            if (submitBtn) submitBtn.disabled = true;

            var fd = new FormData();
            fd.append('action', 'hdr_check_availability');
            fd.append('nonce', (window.hdr_ajax && hdr_ajax.nonce) ? hdr_ajax.nonce : '');
            fd.append('habitacion_id', habId);
            fd.append('checkin', checkin);
            fd.append('checkout', checkout);
            fd.append('reserva_id', reservaId);

            fetch((window.hdr_ajax?hdr_ajax.ajax_url:'<?php echo esc_js(admin_url('admin-ajax.php')); ?>'), {method:'POST', body:fd, credentials:'same-origin'})
                .then(r=>r.json())
                .then(function(resp){
                    if (resp && resp.success) {
                        setAvail('✓ Habitación disponible', 'ok');
                        if (submitBtn) submitBtn.disabled = false;
                    } else {
                        var m = (resp && resp.data && resp.data.message) ? resp.data.message : 'Habitación no disponible';
                        if (resp && resp.data && resp.data.reservas_existentes) {
                            m += ' (' + resp.data.reservas_existentes + ')';
                        }
                        setAvail('✗ ' + m, 'error');
                        if (submitBtn) submitBtn.disabled = true;
                    }
                })
                .catch(function(){
                    setAvail('Error al verificar disponibilidad', 'warn');
                    if (submitBtn) submitBtn.disabled = false;
                });
        }

        function openNueva(habId, checkin, checkoutInclusive){
            form.reset();
            form.elements['id'].value = '';
            form.elements['habitacion_id'].value = habId;
            form.elements['checkin'].value = checkin;
            // checkout en el PMS es exclusivo: sumamos 1 día al final seleccionado
            form.elements['checkout'].value = ymdPlusDays(checkoutInclusive, 1);
            form.elements['estado'].value = 'pendiente';
            document.getElementById('hdrCalTitle').textContent = 'Nueva reserva';
            openModal();
            checkAvailabilityCal();
        }

        function fetchReserva(id){
            setMsg('Cargando...', true);
            openModal();
            var fd = new FormData();
            fd.append('action','hdr_calendar_get_reserva');
            fd.append('nonce', (window.hdr_ajax && hdr_ajax.calendar_nonce) ? hdr_ajax.calendar_nonce : '');
            fd.append('id', id);
            fetch((window.hdr_ajax?hdr_ajax.ajax_url:'<?php echo esc_js(admin_url('admin-ajax.php')); ?>'), {method:'POST', body:fd, credentials:'same-origin'})
                .then(r=>r.json())
                .then(function(resp){
                    if(!resp || !resp.success){
                        setMsg(resp && resp.data && resp.data.message ? resp.data.message : 'No se pudo cargar la reserva', false);
                        return;
                    }
                    var d = resp.data;
                    form.reset();
                    form.elements['id'].value = d.id;
                    form.elements['habitacion_id'].value = d.habitacion_id;
                    form.elements['checkin'].value = d.checkin;
                    form.elements['checkout'].value = d.checkout;
                    form.elements['estado'].value = d.estado;
                    form.elements['cliente_nombre'].value = d.cliente_nombre || '';
                    form.elements['cliente_telefono'].value = d.cliente_telefono || '';
                    form.elements['cliente_email'].value = d.cliente_email || '';
                    setMsg('', true);
                    document.getElementById('hdrCalTitle').textContent = 'Editar reserva #' + d.id;
                    checkAvailabilityCal();
                });
        }

        // Disparar precheck al cambiar fechas en el modal
        if (form && form.elements['checkin']) {
            form.elements['checkin'].addEventListener('change', function(){ checkAvailabilityCal(); });
        }
        if (form && form.elements['checkout']) {
            form.elements['checkout'].addEventListener('change', function(){ checkAvailabilityCal(); });
        }

        // Submit modal
        form.addEventListener('submit', function(e){
            e.preventDefault();
            if (submitBtn && submitBtn.disabled) {
                setMsg('No se puede guardar: habitación no disponible en esas fechas.', false);
                return;
            }
            setMsg('Guardando...', true);
            var fd = new FormData(form);
            fd.append('action','hdr_calendar_save_reserva');
            fd.append('nonce', (window.hdr_ajax && hdr_ajax.calendar_nonce) ? hdr_ajax.calendar_nonce : '');
            fetch((window.hdr_ajax?hdr_ajax.ajax_url:'<?php echo esc_js(admin_url('admin-ajax.php')); ?>'), {method:'POST', body:fd, credentials:'same-origin'})
                .then(r=>r.json())
                .then(function(resp){
                    if(!resp || !resp.success){
                        setMsg(resp && resp.data && resp.data.message ? resp.data.message : 'No se pudo guardar', false);
                        return;
                    }
                    setMsg('Guardado OK. Actualizando...', true);
                    window.location.reload();
                })
                .catch(function(){ setMsg('Error de red al guardar.', false); });
        });

        // Click en reserva existente → modal editar
        document.addEventListener('click', function(e){
            var a = e.target.closest('a.hdr-open-reserva');
            if(!a) return;
            e.preventDefault();
            fetchReserva(a.getAttribute('data-reserva-id'));
        });
        // Click en celda libre → modal nueva
        document.addEventListener('click', function(e){
            var a = e.target.closest('a.hdr-open-nueva');
            if(!a) return;
            e.preventDefault();
            openNueva(a.getAttribute('data-hab-id'), a.getAttribute('data-checkin'), a.getAttribute('data-checkout'));
        });

        // Drag para seleccionar rango
        var isDown = false;
        var startCell = null;

        document.addEventListener('mousedown', function(e){
            var cell = e.target.closest('td.hdr-mapa-celda-libre');
            if (!cell) return;
            isDown = true;
            startCell = cell;
            startCell.classList.add('selected');
            e.preventDefault();
        });

        document.addEventListener('mouseup', function(e){
            if (!isDown || !startCell) {
                isDown = false;
                if (startCell) startCell.classList.remove('selected');
                startCell = null;
                return;
            }
            
            var cell = e.target.closest('td.hdr-mapa-celda-libre');
            var habId = startCell.getAttribute('data-hab-id');
            var fechaInicio = startCell.getAttribute('data-fecha');
            var fechaFin = fechaInicio;

            if (cell && cell.getAttribute('data-hab-id') === habId) {
                var f1 = startCell.getAttribute('data-fecha');
                var f2 = cell.getAttribute('data-fecha');
                if (f1 <= f2) {
                    fechaInicio = f1;
                    fechaFin = f2;
                } else {
                    fechaInicio = f2;
                    fechaFin = f1;
                }
            }

            openNueva(habId, fechaInicio, fechaFin);

            isDown = false;
            startCell.classList.remove('selected');
            startCell = null;
        });
        
        // Limpiar selección si se hace clic fuera
        document.addEventListener('click', function(e) {
            if (!e.target.closest('td.hdr-mapa-celda-libre') && startCell) {
                startCell.classList.remove('selected');
                startCell = null;
                isDown = false;
            }
        });
    })();
    </script>

</div>