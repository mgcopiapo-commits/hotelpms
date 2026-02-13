<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HDR_PMS_Admin {

    private $table_reservas;
    private $table_habitaciones;
    private $table_clientes;
    private $table_productos;
    private $table_ordenes;
    private $table_orden_items;
    private $table_vouchers;
    private $table_caja;
    private $table_housekeeping;

    public function __construct() {
        global $wpdb;
        $this->table_reservas      = $wpdb->prefix . 'hdr_reservas';
        $this->table_habitaciones  = $wpdb->prefix . 'hdr_habitaciones';
        $this->table_clientes      = $wpdb->prefix . 'hdr_clientes';
        $this->table_productos     = $wpdb->prefix . 'hdr_productos';
        $this->table_ordenes       = $wpdb->prefix . 'hdr_ordenes';
        $this->table_orden_items   = $wpdb->prefix . 'hdr_orden_items';
        $this->table_vouchers      = $wpdb->prefix . 'hdr_vouchers';
        $this->table_caja          = $wpdb->prefix . 'hdr_caja_movimientos';
        $this->table_housekeeping  = $wpdb->prefix . 'hdr_housekeeping';

        add_action( 'admin_menu', array( $this, 'register_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'admin_head', array( $this, 'full_screen_css' ) );
        
        // Añadir acciones AJAX
        add_action( 'wp_ajax_hdr_check_availability', array( $this, 'ajax_check_availability' ) );
        add_action( 'wp_ajax_nopriv_hdr_check_availability', array( $this, 'ajax_check_availability' ) );
        add_action( 'wp_ajax_hdr_import_clientes_excel', array( $this, 'ajax_import_clientes_excel' ) );
        add_action( 'wp_ajax_hdr_export_clientes_excel', array( $this, 'ajax_export_clientes_excel' ) );

        // Calendar-first (Mapa Mensual) - AJAX
        add_action( 'wp_ajax_hdr_calendar_get_reserva', array( $this, 'ajax_calendar_get_reserva' ) );
        add_action( 'wp_ajax_hdr_calendar_save_reserva', array( $this, 'ajax_calendar_save_reserva' ) );
        add_action( 'wp_ajax_hdr_housekeeping_update', array( $this, 'ajax_housekeeping_update' ) );
    }

    public function enqueue_assets( $hook ) {
        if ( strpos( $hook, 'hotel-del-rey' ) === false ) {
            return;
        }

        wp_enqueue_style(
            'hdr-admin-css',
            HDR_PMS_URL . 'assets/css/admin.css',
            array(),
            '5.6.4'
        );

        if ( isset( $_GET['page'] ) && $_GET['page'] === 'hotel-del-rey-calendario' ) {
            wp_enqueue_style(
                'fullcalendar-css',
                'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.css',
                array(),
                '5.11.5'
            );

            wp_enqueue_script(
                'fullcalendar-js',
                'https://cdn.jsdelivr.net/npm/fullcalendar@5.11.5/main.min.js',
                array(),
                '5.11.5',
                true
            );
        }
        
        // Enqueue JavaScript para validaciones
        wp_enqueue_script(
            'hdr-admin-js',
            HDR_PMS_URL . 'assets/js/admin.js',
            array('jquery'),
            '5.6.4',
            true
        );
        
        // Localizar script para AJAX
        wp_localize_script('hdr-admin-js', 'hdr_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('hdr_availability_nonce'),
            'calendar_nonce' => wp_create_nonce('hdr_calendar_nonce'),
            'housekeeping_nonce' => wp_create_nonce('hdr_housekeeping_nonce')
        ));
        
        // Para importación/exportación
        if ( isset($_GET['page']) && $_GET['page'] === 'hotel-del-rey-clientes' ) {
            wp_enqueue_script(
                'hdr-excel-js',
                HDR_PMS_URL . 'assets/js/xlsx.full.min.js',
                array(),
                '0.18.5',
                true
            );
        }
    }

    public function register_menu() {
        add_menu_page(
            __( 'HDR Hotel', 'hotel-del-rey-pms' ),
            __( 'HDR Hotel', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-dashboard',
            array( $this, 'render_dashboard' ),
            'dashicons-building',
            26
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Calendario', 'hotel-del-rey-pms' ),
            __( 'Calendario', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-calendario',
            array( $this, 'render_calendario' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Mapa mensual', 'hotel-del-rey-pms' ),
            __( 'Mapa mensual', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-mapa',
            array( $this, 'render_mapa_mensual' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Reservas', 'hotel-del-rey-pms' ),
            __( 'Reservas', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-reservas',
            array( $this, 'render_reservas' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Habitaciones', 'hotel-del-rey-pms' ),
            __( 'Habitaciones', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-habitaciones',
            array( $this, 'render_habitaciones' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Clientes', 'hotel-del-rey-pms' ),
            __( 'Clientes', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-clientes',
            array( $this, 'render_clientes' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Productos y Servicios', 'hotel-del-rey-pms' ),
            __( 'Productos y Servicios', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-productos',
            array( $this, 'render_productos' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Ajustes HDR', 'hotel-del-rey-pms' ),
            __( 'Ajustes', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-ajustes',
            array( $this, 'render_ajustes' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Órdenes', 'hotel-del-rey-pms' ),
            __( 'Órdenes', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-ordenes',
            array( $this, 'render_ordenes' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Caja', 'hotel-del-rey-pms' ),
            __( 'Caja', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-caja',
            array( $this, 'render_caja' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Estadísticas', 'hotel-del-rey-pms' ),
            __( 'Estadísticas', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-estadisticas',
            array( $this, 'render_estadisticas' )
        );

        add_submenu_page(
            'hotel-del-rey-dashboard',
            __( 'Vouchers', 'hotel-del-rey-pms' ),
            __( 'Vouchers', 'hotel-del-rey-pms' ),
            'manage_options',
            'hotel-del-rey-voucher',
            array( $this, 'render_voucher' )
        );
    }

    public function render_ajustes() {
        if ( isset( $_POST['hdr_pms_settings_nonce'] ) && wp_verify_nonce( $_POST['hdr_pms_settings_nonce'], 'guardar_hdr_pms_settings' ) ) {
            $settings = array(
                'hotel_nombre'    => isset( $_POST['hotel_nombre'] ) ? sanitize_text_field( $_POST['hotel_nombre'] ) : '',
                'hotel_rut'       => isset( $_POST['hotel_rut'] ) ? sanitize_text_field( $_POST['hotel_rut'] ) : '',
                'hotel_direccion' => isset( $_POST['hotel_direccion'] ) ? sanitize_text_field( $_POST['hotel_direccion'] ) : '',
                'hotel_telefono'  => isset( $_POST['hotel_telefono'] ) ? sanitize_text_field( $_POST['hotel_telefono'] ) : '',
                'hotel_email'     => isset( $_POST['hotel_email'] ) ? sanitize_email( $_POST['hotel_email'] ) : '',
                'hotel_logo_url'  => isset( $_POST['hotel_logo_url'] ) ? esc_url_raw( $_POST['hotel_logo_url'] ) : '',
                'voucher_footer'  => isset( $_POST['voucher_footer'] ) ? sanitize_textarea_field( $_POST['voucher_footer'] ) : '',
            );

            update_option( 'hdr_pms_settings', $settings );
            echo '<div class="notice notice-success"><p>Ajustes guardados correctamente.</p></div>';
        }

        $settings = get_option( 'hdr_pms_settings', array() );
        include HDR_PMS_PATH . 'templates/admin-ajustes.php';
    }

    public function full_screen_css() {
        if ( ! isset( $_GET['page'] ) ) {
            return;
        }
        $page = sanitize_text_field( $_GET['page'] );
        if ( strpos( $page, 'hotel-del-rey' ) !== 0 ) {
            return;
        }

        echo '<style>
        #adminmenumain,
        #wpadminbar,
        #screen-meta-links,
        #wpfooter {
            display:none !important;
        }
        html.wp-toolbar {
            padding-top:0 !important;
        }
        #wpcontent {
            margin-left:0 !important;
            padding-left:0 !important;
        }
        #wpbody-content > .notice,
        #wpbody-content > .update-nag {
            display:none !important;
        }
        body {
            background:#f3f4f6;
        }
        </style>';
    }

    public function render_dashboard() {
        global $wpdb;
        
        // Obtener estadísticas rápidas para el dashboard
        $total_reservas_hoy = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$this->table_reservas} WHERE DATE(checkin) = CURDATE()"
        );
        
        $total_checkins_hoy = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$this->table_reservas} WHERE DATE(checkin) = CURDATE() AND estado = 'checkin'"
        );
        
        $total_checkouts_hoy = $wpdb->get_var(
            "SELECT COUNT(*) FROM {$this->table_reservas} WHERE DATE(checkout) = CURDATE() AND estado = 'checkout'"
        );
        
        $ingresos_mes = $wpdb->get_var(
            "SELECT SUM(total) FROM {$this->table_reservas} 
             WHERE MONTH(checkin) = MONTH(CURDATE()) 
             AND YEAR(checkin) = YEAR(CURDATE())
             AND estado != 'cancelada'"
        );
        
        // Próximas reservas
        $proximas_reservas = $wpdb->get_results(
            "SELECT r.*, h.numero as habitacion_numero 
             FROM {$this->table_reservas} r
             LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
             WHERE r.checkin >= CURDATE() 
             AND r.estado = 'pendiente'
             ORDER BY r.checkin ASC
             LIMIT 10"
        );
        
        // Habitaciones ocupadas hoy
        $habitaciones_ocupadas = $wpdb->get_results(
            "SELECT h.numero, r.cliente_nombre, r.checkout
             FROM {$this->table_reservas} r
             LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
             WHERE CURDATE() BETWEEN r.checkin AND r.checkout
             AND r.estado IN ('checkin', 'pendiente')
             ORDER BY h.numero ASC"
        );
        
        // Pasar variables al template
        include HDR_PMS_PATH . 'templates/admin-dashboard.php';
    }

    public function render_calendario() {
        global $wpdb;

        $reservas = $wpdb->get_results(
            "SELECT r.*, h.numero AS numero_habitacion
             FROM {$this->table_reservas} r
             LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
             ORDER BY r.checkin ASC"
        );

        $eventos = array();

        foreach ( $reservas as $r ) {
            // Colores actualizados para consistencia con el mapa mensual
            $color = '#1a5fb4'; // pendiente - AZUL
            if ( $r->estado === 'checkin' ) {
                $color = '#26a269'; // checkin - VERDE
            } elseif ( $r->estado === 'checkout' ) {
                $color = '#ae7b03'; // checkout - AMARILLO/NARANJA
            } elseif ( $r->estado === 'cancelada' ) {
                $color = '#c01c28'; // cancelada - ROJO
            } elseif ( $r->estado === 'bloqueada' ) {
                $color = '#5e5c64'; // bloqueada - GRIS
            }

            $titulo_hab = $r->numero_habitacion ? $r->numero_habitacion : $r->habitacion;

            $eventos[] = array(
                'title' => 'Hab. ' . $titulo_hab . ' - ' . $r->cliente_nombre,
                'start' => $r->checkin,
                'end'   => date( 'Y-m-d', strtotime( $r->checkout . ' +1 day' ) ),
                'color' => $color,
                'extendedProps' => array(
                    'estado' => $r->estado,
                    'habitacion' => $titulo_hab,
                    'reserva_id' => $r->id
                ),
                'url' => admin_url('admin.php?page=hotel-del-rey-reservas&action=edit&id=' . $r->id)
            );
        }

        $eventos_json = wp_json_encode( $eventos );

        include HDR_PMS_PATH . 'templates/admin-calendario.php';
    }

    public function render_mapa_mensual() {
        global $wpdb;
        
        // Obtener mes y año actuales o de la URL
        $mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('n');
        $ano = isset($_GET['ano']) ? intval($_GET['ano']) : date('Y');
        
        // Validar valores
        if ($mes < 1 || $mes > 12) {
            $mes = date('n');
        }
        if ($ano < 2020 || $ano > 2100) {
            $ano = date('Y');
        }
        
        // Obtener número de días en el mes
        $dias_mes = date('t', strtotime("$ano-$mes-01"));
        
        // Obtener todas las habitaciones activas
        $habitaciones = $wpdb->get_results(
            "SELECT * FROM {$this->table_habitaciones} 
             WHERE estado != 'inactiva'
             ORDER BY piso ASC, CAST(numero AS UNSIGNED), numero ASC"
        );

        // Housekeeping por habitación (CAL-1)
        $hk_map = array();
        if ( ! empty( $habitaciones ) ) {
            $ids = array_map( fn($h) => intval($h->id), $habitaciones );
            $ids = array_filter( $ids );
            if ( ! empty( $ids ) ) {
                $in = implode(',', array_fill(0, count($ids), '%d'));
                $rows = $wpdb->get_results( $wpdb->prepare(
                    "SELECT room_id, status, assigned_to, updated_at FROM {$this->table_housekeeping} WHERE room_id IN ($in)",
                    $ids
                ) );
                foreach ( $rows as $r ) {
                    $hk_map[ intval($r->room_id) ] = $r;
                }
            }
        }
        
        // Obtener reservas para este mes
        $fecha_inicio = date('Y-m-01', strtotime("$ano-$mes-01"));
        $fecha_fin = date('Y-m-t', strtotime("$ano-$mes-01"));
        
        $reservas = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT r.*, h.numero AS numero_habitacion
                 FROM {$this->table_reservas} r
                 LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
                 WHERE (
                    (r.checkin <= %s AND r.checkout >= %s) OR
                    (r.checkin BETWEEN %s AND %s) OR
                    (r.checkout BETWEEN %s AND %s)
                 )
                 ORDER BY h.piso ASC, h.numero ASC, r.checkin ASC",
                $fecha_fin, $fecha_inicio, $fecha_inicio, $fecha_fin, $fecha_inicio, $fecha_fin
            )
        );
        
        // Construir grid para el mapa
        $grid = array();
        
        // Inicializar grid vacío
        foreach ($habitaciones as $habitacion) {
            $grid[$habitacion->id] = array();
            for ($dia = 1; $dia <= $dias_mes; $dia++) {
                $grid[$habitacion->id][$dia] = null;
            }
        }
        
        // Llenar grid con reservas
        foreach ($reservas as $reserva) {
            $habitacion_id = $reserva->habitacion_id ?: 0;
            
            // Si la habitación no está en el grid (puede ser manual), saltar
            if (!isset($grid[$habitacion_id])) {
                continue;
            }
            
            $checkin = new DateTime($reserva->checkin);
            $checkout = new DateTime($reserva->checkout);
            
            // Para cada día entre checkin y checkout (exclusivo del checkout)
            $intervalo = new DateInterval('P1D');
            $periodo = new DatePeriod($checkin, $intervalo, $checkout);
            
            foreach ($periodo as $fecha) {
                $dia_mes = (int) $fecha->format('j');
                $mes_reserva = (int) $fecha->format('n');
                $ano_reserva = (int) $fecha->format('Y');
                
                // Solo incluir días del mes actual
                if ($mes_reserva == $mes && $ano_reserva == $ano) {
                    $grid[$habitacion_id][$dia_mes] = $reserva;
                }
            }
        }
        
        // Preparar datos para el template
        $mes_nombre = date('F', strtotime("$ano-$mes-01"));
        $mes_anterior = $mes - 1;
        $ano_anterior = $ano;
        if ($mes_anterior < 1) {
            $mes_anterior = 12;
            $ano_anterior = $ano - 1;
        }
        
        $mes_siguiente = $mes + 1;
        $ano_siguiente = $ano;
        if ($mes_siguiente > 12) {
            $mes_siguiente = 1;
            $ano_siguiente = $ano + 1;
        }
        
        // Pasar variables al template
        include HDR_PMS_PATH . 'templates/admin-mapa-mensual.php';
    }

    public function render_reservas() {
        global $wpdb;

        // Guardar / actualizar
        if ( isset( $_POST['hdr_reserva_nonce'] ) && wp_verify_nonce( $_POST['hdr_reserva_nonce'], 'guardar_reserva' ) ) {
            $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

            // Habitacion
            $habitacion_id = isset( $_POST['habitacion_id'] ) ? intval( $_POST['habitacion_id'] ) : 0;
            $habitacion_txt = '';

            if ( $habitacion_id > 0 ) {
                $hab = $wpdb->get_row(
                    $wpdb->prepare( "SELECT * FROM {$this->table_habitaciones} WHERE id = %d", $habitacion_id )
                );
                if ( $hab ) {
                    $habitacion_txt = $hab->numero;
                }
            }

            if ( $habitacion_txt === '' && ! empty( $_POST['habitacion_manual'] ) ) {
                $habitacion_txt = sanitize_text_field( $_POST['habitacion_manual'] );
            }

            // Cliente
            $cliente_id = isset( $_POST['cliente_id'] ) ? intval( $_POST['cliente_id'] ) : 0;
            $cliente_nombre   = '';
            $cliente_email    = '';
            $cliente_telefono = '';

            if ( $cliente_id > 0 ) {
                $cli = $wpdb->get_row(
                    $wpdb->prepare( "SELECT * FROM {$this->table_clientes} WHERE id = %d", $cliente_id )
                );
                if ( $cli ) {
                    if ( $cli->tipo === 'persona' ) {
                        $cliente_nombre = trim( $cli->nombre . ' ' . $cli->apellido );
                    } else {
                        $cliente_nombre = $cli->razon_social !== '' ? $cli->razon_social : $cli->nombre;
                    }
                    $cliente_email    = $cli->email;
                    $cliente_telefono = $cli->telefono;
                }
            }

            // Si no viene de clientes o se quiere sobreescribir manualmente
            if ( $cliente_nombre === '' && ! empty( $_POST['cliente_nombre'] ) ) {
                $cliente_nombre = sanitize_text_field( $_POST['cliente_nombre'] );
            }
            if ( $cliente_email === '' && ! empty( $_POST['cliente_email'] ) ) {
                $cliente_email = sanitize_text_field( $_POST['cliente_email'] );
            }
            if ( $cliente_telefono === '' && ! empty( $_POST['cliente_telefono'] ) ) {
                $cliente_telefono = sanitize_text_field( $_POST['cliente_telefono'] );
            }

            // Obtener cantidad de personas y nombres de acompañantes
            $cantidad_personas = isset( $_POST['cantidad_personas'] ) ? intval( $_POST['cantidad_personas'] ) : 1;
            $nombres_acompanantes = isset( $_POST['nombres_acompanantes'] ) ? sanitize_textarea_field( $_POST['nombres_acompanantes'] ) : '';

            // Validación de fechas
            $permitir_guardar = true;
            $bloqueo_msg = '';

            $checkin_b  = ! empty( $_POST['checkin'] )  ? sanitize_text_field( $_POST['checkin'] )  : '';
            $checkout_b = ! empty( $_POST['checkout'] ) ? sanitize_text_field( $_POST['checkout'] ) : '';

            // CORRECCIÓN: Validar que checkout sea después de checkin
            if ($checkin_b && $checkout_b) {
                $checkin_date = DateTime::createFromFormat('Y-m-d', $checkin_b);
                $checkout_date = DateTime::createFromFormat('Y-m-d', $checkout_b);
                
                if ($checkout_date <= $checkin_date) {
                    $permitir_guardar = false;
                    $bloqueo_msg = 'ERROR: La fecha de check-out debe ser posterior a la fecha de check-in.';
                }
            }

            // Validar que el checkin no sea en el pasado (solo para nuevas reservas)
            if ($id == 0 && $checkin_b) {
                $hoy = new DateTime();
                $hoy->setTime(0, 0, 0);
                $checkin_date = DateTime::createFromFormat('Y-m-d', $checkin_b);
                
                if ($checkin_date < $hoy) {
                    $permitir_guardar = false;
                    $bloqueo_msg = 'ERROR: La fecha de check-in no puede ser en el pasado.';
                }
            }

            if ( $checkin_b !== '' && $checkout_b !== '' && $permitir_guardar ) {
                // Bloqueo por solapamiento (regla estándar)
                $conflictos = 0;
                if ( $habitacion_id > 0 ) {
                    $conf = $this->get_reserva_conflicts( $habitacion_id, $checkin_b, $checkout_b, $id );
                    $conflictos = (int) $conf['count'];
                }

                if ( $conflictos > 0 ) {
                    $permitir_guardar = false;
                    $bloqueo_msg = 'ERROR: La habitación ya está ocupada o bloqueada en ese rango de fechas.';
                }
            }

            if ( $permitir_guardar ) {
                // Detectar cambio de estado para housekeeping (CAL-1)
                $prev_estado = '';
                if ( $id > 0 ) {
                    $prev_estado = (string) $wpdb->get_var( $wpdb->prepare(
                        "SELECT estado FROM {$this->table_reservas} WHERE id = %d",
                        $id
                    ) );
                }

                $data = array(
                    'habitacion_id'    => $habitacion_id,
                    'habitacion'       => $habitacion_txt,
                    'cliente_id'       => $cliente_id,
                    'cliente_nombre'   => $cliente_nombre,
                    'cliente_email'    => $cliente_email,
                    'cliente_telefono' => $cliente_telefono,
                    'checkin'          => sanitize_text_field( $_POST['checkin'] ),
                    'checkout'         => sanitize_text_field( $_POST['checkout'] ),
                    'noches'           => intval( $_POST['noches'] ),
                    'total'            => floatval( $_POST['total'] ),
                    'estado'           => sanitize_text_field( $_POST['estado'] ),
                    'cantidad_personas'=> $cantidad_personas,
                    'nombres_acompanantes' => $nombres_acompanantes,
                );

                if ( $id > 0 ) {
                    $wpdb->update(
                        $this->table_reservas,
                        $data,
                        array( 'id' => $id ),
                        array( '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%f', '%s', '%d', '%s' ),
                        array( '%d' )
                    );
                    $message = 'Reserva actualizada correctamente.';
                    // Evento: al pasar a checkout → habitación queda SUCIA
                    if ( $prev_estado !== 'checkout' && $data['estado'] === 'checkout' && $habitacion_id > 0 ) {
                        $this->set_room_housekeeping_status( $habitacion_id, 'dirty', '', 'Checkout automático' );
                    }
                } else {
                    $wpdb->insert(
                        $this->table_reservas,
                        $data,
                        array( '%d', '%s', '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%f', '%s', '%d', '%s' )
                    );
                    $message = 'Reserva creada correctamente.';
                }
                
                echo '<div class="notice notice-success"><p>' . esc_html( $message ) . '</p></div>';
            } else {
                echo '<div class="notice notice-error"><p><strong>' . esc_html( $bloqueo_msg ) . '</strong></p></div>';
            }
        }

        // Eliminar
        if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'eliminar_reserva_' . $id ) ) {
                $wpdb->delete(
                    $this->table_reservas,
                    array( 'id' => $id ),
                    array( '%d' )
                );
                echo '<div class="notice notice-success"><p>Reserva eliminada.</p></div>';
            }
        }

        $accion = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';
        $reserva_actual = null;

        if ( $accion === 'edit' && isset( $_GET['id'] ) ) {
            $id = intval( $_GET['id'] );
            $reserva_actual = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$this->table_reservas} WHERE id = %d", $id )
            );
        }

        // Cargar habitaciones y clientes para el selector
        $habitaciones = $wpdb->get_results(
            "SELECT * FROM {$this->table_habitaciones} ORDER BY piso ASC, numero ASC"
        );

        $clientes = $wpdb->get_results(
            "SELECT * FROM {$this->table_clientes} ORDER BY tipo ASC, nombre ASC"
        );

        if ( $accion === 'add' || ( $accion === 'edit' && $reserva_actual ) ) {
            include HDR_PMS_PATH . 'templates/admin-reservas-form.php';
            return;
        }

        // Listar reservas
        $reservas = $wpdb->get_results(
            "SELECT r.*, h.numero AS numero_habitacion
             FROM {$this->table_reservas} r
             LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
             ORDER BY r.checkin DESC
             LIMIT 200"
        );

        include HDR_PMS_PATH . 'templates/admin-reservas-list.php';
    }

    public function render_ordenes() {
        global $wpdb;

        // Guardar / actualizar orden + items
        if ( isset( $_POST['hdr_orden_nonce'] ) && wp_verify_nonce( $_POST['hdr_orden_nonce'], 'guardar_orden' ) ) {
            $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

            $reserva_id     = isset( $_POST['reserva_id'] ) ? intval( $_POST['reserva_id'] ) : 0;
            $orden_externa  = ! empty( $_POST['orden_externa'] ) ? 1 : 0;

            $habitacion_sel = isset( $_POST['habitacion'] ) ? sanitize_text_field( $_POST['habitacion'] ) : '';
            $habitacion_man = isset( $_POST['habitacion_manual'] ) ? sanitize_text_field( $_POST['habitacion_manual'] ) : '';
            $habitacion     = $habitacion_sel;
            if ( $habitacion_sel === 'otra' && ! empty( $habitacion_man ) ) {
                $habitacion = $habitacion_man;
            }
            if ( $orden_externa ) {
                // Orden sin alojamiento: no requiere habitación ni reserva.
                $reserva_id = 0;
                $habitacion = 'EXTERNO';
            }

            $cliente_nombre = isset( $_POST['cliente_nombre'] ) ? sanitize_text_field( $_POST['cliente_nombre'] ) : '';
            $estado        = sanitize_text_field( $_POST['estado'] );
            $notas         = sanitize_textarea_field( $_POST['notas'] );

            if ( empty( $cliente_nombre ) ) {
                echo '<div class="notice notice-error"><p>Debes indicar el cliente / empresa para la orden.</p></div>';
                return;
            }

            if ( ! $orden_externa && empty( $habitacion ) ) {
                echo '<div class="notice notice-error"><p>Debes seleccionar una habitación o marcar la orden como externa.</p></div>';
                return;
            }

            // Items
            $productos_ids   = isset( $_POST['item_producto_id'] ) ? (array) $_POST['item_producto_id'] : array();
            $productos_nombres = isset( $_POST['item_nombre'] ) ? (array) $_POST['item_nombre'] : array();
            $productos_cat   = isset( $_POST['item_categoria'] ) ? (array) $_POST['item_categoria'] : array();
            $cantidades      = isset( $_POST['item_cantidad'] ) ? (array) $_POST['item_cantidad'] : array();
            $precios         = isset( $_POST['item_precio'] ) ? (array) $_POST['item_precio'] : array();

            $total = 0;
            $items_limpios = array();

            $count_items = count( $productos_nombres );
            for ( $i = 0; $i < $count_items; $i++ ) {
                $nombre   = isset( $productos_nombres[$i] ) ? sanitize_text_field( $productos_nombres[$i] ) : '';
                $cat      = isset( $productos_cat[$i] ) ? sanitize_text_field( $productos_cat[$i] ) : '';
                $cant     = isset( $cantidades[$i] ) ? intval( $cantidades[$i] ) : 0;
                $precio   = isset( $precios[$i] ) ? floatval( $precios[$i] ) : 0;
                $prod_id  = isset( $productos_ids[$i] ) ? intval( $productos_ids[$i] ) : 0;

                if ( $nombre === '' || $cant <= 0 ) {
                    continue;
                }

                $subtotal = $cant * $precio;
                $total   += $subtotal;

                $items_limpios[] = array(
                    'producto_id'    => $prod_id,
                    'nombre_producto'=> $nombre,
                    'categoria'      => $cat,
                    'cantidad'       => $cant,
                    'precio_unitario'=> $precio,
                    'subtotal'       => $subtotal,
                );
            }

            $data_orden = array(
                'reserva_id'    => $reserva_id,
                'habitacion'    => $habitacion,
                'cliente_nombre'=> $cliente_nombre,
                'estado'        => $estado,
                'total'         => $total,
                'notas'         => $notas,
            );

            if ( $id > 0 ) {
                $ok = $wpdb->update(
                    $this->table_ordenes,
                    $data_orden,
                    array( 'id' => $id ),
                    array( '%d','%s','%s','%s','%f','%s' ),
                    array( '%d' )
                );

                if ( $ok === false ) {
                    echo '<div class="notice notice-error"><p>Error al actualizar la orden. Detalle: ' . esc_html( $wpdb->last_error ) . '</p></div>';
                    return;
                }
            } else {
                $ok = $wpdb->insert(
                    $this->table_ordenes,
                    $data_orden,
                    array( '%d','%s','%s','%s','%f','%s' )
                );

                if ( $ok === false ) {
                    echo '<div class="notice notice-error"><p>Error al crear la orden. Revisa la estructura de la tabla de órdenes. Detalle: ' . esc_html( $wpdb->last_error ) . '</p></div>';
                    return;
                }

                $id = $wpdb->insert_id;
            }

            // Borrar items previos y volver a insertar
            $wpdb->delete(
                $this->table_orden_items,
                array( 'orden_id' => $id ),
                array( '%d' )
            );

            foreach ( $items_limpios as $it ) {
                $wpdb->insert(
                    $this->table_orden_items,
                    array(
                        'orden_id'       => $id,
                        'producto_id'    => $it['producto_id'],
                        'nombre_producto'=> $it['nombre_producto'],
                        'categoria'      => $it['categoria'],
                        'cantidad'       => $it['cantidad'],
                        'precio_unitario'=> $it['precio_unitario'],
                        'subtotal'       => $it['subtotal'],
                    ),
                    array( '%d','%d','%s','%s','%d','%f','%f' )
                );
            }

            echo '<div class="notice notice-success"><p>Orden guardada correctamente.</p></div>';
        }

        // Eliminar orden
        if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'eliminar_orden_' . $id ) ) {
                $wpdb->delete(
                    $this->table_ordenes,
                    array( 'id' => $id ),
                    array( '%d' )
                );
                $wpdb->delete(
                    $this->table_orden_items,
                    array( 'orden_id' => $id ),
                    array( '%d' )
                );
                echo '<div class="notice notice-success"><p>Orden eliminada.</p></div>';
            }
        }

        $accion = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';

        // Formulario de edición / creación
        if ( $accion === 'add' || $accion === 'edit' ) {
            $orden_actual = null;
            $items_actuales = array();

            if ( $accion === 'edit' && isset( $_GET['id'] ) ) {
                $id = intval( $_GET['id'] );
                $orden_actual = $wpdb->get_row(
                    $wpdb->prepare( "SELECT * FROM {$this->table_ordenes} WHERE id = %d", $id )
                );
                if ( $orden_actual ) {
                    $items_actuales = $wpdb->get_results(
                        $wpdb->prepare( "SELECT * FROM {$this->table_orden_items} WHERE orden_id = %d", $id )
                    );
                }
            }

            // Reservas para vincular (con habitaciones)
            $reservas = $wpdb->get_results(
                "SELECT r.id, r.habitacion, r.cliente_nombre, r.checkin, r.checkout, 
                        h.numero as numero_habitacion
                 FROM {$this->table_reservas} r
                 LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
                 WHERE r.estado IN ('pendiente', 'checkin')
                 ORDER BY r.checkin DESC
                 LIMIT 200"
            );

            // Habitaciones disponibles
            $habitaciones = $wpdb->get_results(
                "SELECT numero FROM {$this->table_habitaciones} 
                 ORDER BY CAST(numero AS UNSIGNED), numero ASC"
            );

            // Clientes para selección
            $clientes = $wpdb->get_results(
                "SELECT id, 
                        CASE 
                            WHEN tipo = 'empresa' AND razon_social != '' THEN razon_social
                            WHEN tipo = 'empresa' THEN nombre
                            ELSE CONCAT(nombre, ' ', apellido)
                        END as nombre_completo
                 FROM {$this->table_clientes}
                 ORDER BY tipo, nombre ASC
                 LIMIT 300"
            );

            // Productos para selección rápida
            $productos = $wpdb->get_results(
                "SELECT * FROM {$this->table_productos}
                 WHERE activo = 1
                 ORDER BY categoria ASC, nombre ASC
                 LIMIT 300"
            );

            include HDR_PMS_PATH . 'templates/admin-ordenes-form.php';
            return;
        }

        // Listado compacto con filtros
        $search  = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
        $estado  = isset( $_GET['estado'] ) ? sanitize_text_field( $_GET['estado'] ) : '';
        $fecha_desde = isset( $_GET['desde'] ) ? sanitize_text_field( $_GET['desde'] ) : '';
        $fecha_hasta = isset( $_GET['hasta'] ) ? sanitize_text_field( $_GET['hasta'] ) : '';

        $where = "WHERE 1=1";

        if ( $search !== '' ) {
            $like = '%' . $wpdb->esc_like( $search ) . '%';
            $where .= $wpdb->prepare(
                " AND (cliente_nombre LIKE %s OR habitacion LIKE %s)",
                $like,
                $like
            );
        }

        if ( $estado !== '' && in_array( $estado, array( 'abierta','cerrada','anulada' ), true ) ) {
            $where .= $wpdb->prepare( " AND estado = %s", $estado );
        }

        if ( $fecha_desde !== '' ) {
            $where .= $wpdb->prepare( " AND fecha >= %s", $fecha_desde . ' 00:00:00' );
        }

        if ( $fecha_hasta !== '' ) {
            $where .= $wpdb->prepare( " AND fecha <= %s", $fecha_hasta . ' 23:59:59' );
        }

        // Por defecto, sólo últimas 60 órdenes
        if ( $fecha_desde === '' && $fecha_hasta === '' && $search === '' && $estado === '' ) {
            $where .= " AND fecha >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        }

        $ordenes = $wpdb->get_results(
            "SELECT * FROM {$this->table_ordenes}
             {$where}
             ORDER BY fecha DESC
             LIMIT 60"
        );

        include HDR_PMS_PATH . 'templates/admin-ordenes-list.php';
    }

    public function ajax_check_availability() {
        global $wpdb;
        
        check_ajax_referer('hdr_availability_nonce', 'nonce');
        
        $habitacion_id = isset($_POST['habitacion_id']) ? intval($_POST['habitacion_id']) : 0;
        $checkin = isset($_POST['checkin']) ? sanitize_text_field($_POST['checkin']) : '';
        $checkout = isset($_POST['checkout']) ? sanitize_text_field($_POST['checkout']) : '';
        $reserva_id = isset($_POST['reserva_id']) ? intval($_POST['reserva_id']) : 0;
        
        if (!$habitacion_id || !$checkin || !$checkout) {
            wp_send_json_error(array('message' => 'Datos incompletos'));
        }
        
        // Validar que las fechas sean válidas
        $checkin_date = DateTime::createFromFormat('Y-m-d', $checkin);
        $checkout_date = DateTime::createFromFormat('Y-m-d', $checkout);
        
        if (!$checkin_date || !$checkout_date) {
            wp_send_json_error(array('message' => 'Fechas inválidas'));
        }
        
        // Validación de fechas
        if ($checkout_date <= $checkin_date) {
            wp_send_json_error(array('message' => 'La fecha de checkout debe ser posterior al checkin'));
        }
        
        // Validar que el checkin no sea en el pasado (solo para nuevas reservas)
        if ($reserva_id == 0) {
            $hoy = new DateTime();
            $hoy->setTime(0, 0, 0);
            if ($checkin_date < $hoy) {
                wp_send_json_error(array('message' => 'La fecha de check-in no puede ser en el pasado'));
            }
        }
        
        $conf = $this->get_reserva_conflicts( $habitacion_id, $checkin, $checkout, $reserva_id );
        if ( $conf['count'] > 0 ) {
            wp_send_json_error(array(
                'message' => 'Habitación no disponible en las fechas seleccionadas',
                'reservas_existentes' => $conf['detail']
            ));
        } else {
            wp_send_json_success(array(
                'message' => 'Habitación disponible'
            ));
        }
    }
    
    public function ajax_import_clientes_excel() {
        check_ajax_referer('hdr_import_export_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_send_json_error('No tienes permisos para realizar esta acción');
        }
        
        if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['excel_file']['tmp_name'];
            
            wp_send_json_success(array(
                'message' => 'Archivo recibido correctamente. Procesando...',
                'filename' => $_FILES['excel_file']['name']
            ));
        } else {
            wp_send_json_error('No se recibió ningún archivo o hubo un error en la carga');
        }
    }
    
    public function ajax_export_clientes_excel() {
        check_ajax_referer('hdr_import_export_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('No tienes permisos para realizar esta acción');
        }
        
        global $wpdb;
        
        $clientes = $wpdb->get_results(
            "SELECT * FROM {$this->table_clientes} ORDER BY tipo, nombre ASC"
        );
        
        // Generar CSV simple
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=clientes_hdr_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        
        // Encabezados
        fputcsv($output, array(
            'ID', 'Tipo', 'Nombre', 'Apellido', 'Razón Social', 
            'RUT', 'Giro', 'Email', 'Teléfono', 'Dirección', 
            'Ciudad', 'Notas'
        ));
        
        // Datos
        foreach ($clientes as $cliente) {
            fputcsv($output, array(
                $cliente->id,
                $cliente->tipo,
                $cliente->nombre,
                $cliente->apellido,
                $cliente->razon_social,
                $cliente->rut,
                $cliente->giro,
                $cliente->email,
                $cliente->telefono,
                $cliente->direccion,
                $cliente->ciudad,
                $cliente->notas
            ));
        }
        
        fclose($output);
        exit;
    }

    public function render_clientes() {
        global $wpdb;

        if ( isset( $_POST['hdr_cliente_nonce'] ) && wp_verify_nonce( $_POST['hdr_cliente_nonce'], 'guardar_cliente' ) ) {
            $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

            // Normalizar RUT (sin puntos/espacios, guión opcional). No forzamos formato, pero evitamos duplicados por escritura.
            $rut_raw = isset($_POST['rut']) ? sanitize_text_field($_POST['rut']) : '';
            $rut_norm = strtoupper( preg_replace('/[^0-9Kk]/', '', $rut_raw) );

            $tipo = isset($_POST['tipo']) ? sanitize_text_field($_POST['tipo']) : 'persona';

            // Validaciones obligatorias según tipo
            $nombre = isset($_POST['nombre']) ? sanitize_text_field($_POST['nombre']) : '';
            $apellido = isset($_POST['apellido']) ? sanitize_text_field($_POST['apellido']) : '';
            $razon_social = isset($_POST['razon_social']) ? sanitize_text_field($_POST['razon_social']) : '';

            $errors = array();

            if ( $tipo === 'persona' ) {
                if ( empty($nombre) ) {
                    $errors[] = 'Para clientes tipo Persona, el campo Nombre es obligatorio.';
                }
            } else { // empresa
                if ( empty($razon_social) ) {
                    $errors[] = 'Para clientes tipo Empresa, la Razón social es obligatoria.';
                }
                // En empresa no obligamos nombre/apellido
            }

            // Duplicidad de RUT (si viene informado)
            if ( ! empty($rut_norm) ) {
                $dup = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT id FROM {$this->table_clientes} WHERE REPLACE(REPLACE(REPLACE(UPPER(rut),'.',''),'-',''),' ','') = %s AND id <> %d LIMIT 1",
                        $rut_norm,
                        $id
                    )
                );
                if ( $dup ) {
                    $errors[] = 'Ya existe un cliente con ese RUT.';
                }
            }

            // Duplicidad de razón social (solo empresas)
            if ( $tipo === 'empresa' && ! empty($razon_social) ) {
                $rs_norm = mb_strtolower(trim($razon_social));
                $dup_rs = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT id FROM {$this->table_clientes} WHERE tipo='empresa' AND LOWER(TRIM(razon_social)) = %s AND id <> %d LIMIT 1",
                        $rs_norm,
                        $id
                    )
                );
                if ( $dup_rs ) {
                    $errors[] = 'Ya existe una empresa con esa Razón social.';
                }
            }

            if ( ! empty($errors) ) {
                $hdr_notice = array('type'=>'error','msg'=>implode(' ', $errors));
            } else {

            $data = array(
                'tipo'         => $tipo,
                'nombre'       => $nombre,
                'apellido'     => $apellido,
                'razon_social' => $razon_social,
                'rut'          => $rut_raw,
                'giro'         => sanitize_text_field( $_POST['giro'] ),
                'email'        => sanitize_email( $_POST['email'] ),
                'telefono'     => sanitize_text_field( $_POST['telefono'] ),
                'direccion'    => sanitize_text_field( $_POST['direccion'] ),
                'ciudad'       => sanitize_text_field( $_POST['ciudad'] ),
                'notas'        => sanitize_textarea_field( $_POST['notas'] ),
            );

            if ( $id > 0 ) {
                $wpdb->update(
                    $this->table_clientes,
                    $data,
                    array( 'id' => $id ),
                    array( '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s' ),
                    array( '%d' )
                );
            } else {
                $wpdb->insert(
                    $this->table_clientes,
                    $data,
                    array( '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s' )
                );
            }

            $hdr_notice = array('type'=>'success','msg'=>'Cliente guardado correctamente.');
            }
        }

        // Importación manual desde formulario
        if ( isset( $_POST['hdr_import_clientes'] ) && wp_verify_nonce( $_POST['hdr_import_clientes_nonce'], 'importar_clientes' ) ) {
            $clientes_data = isset( $_POST['clientes_import'] ) ? stripslashes( $_POST['clientes_import'] ) : '';
            
            if ( $clientes_data ) {
                $lines = explode( "\n", $clientes_data );
                $importados = 0;
                $errores = 0;
                
                foreach ( $lines as $line ) {
                    $line = trim( $line );
                    if ( empty( $line ) ) continue;
                    
                    $parts = explode( ',', $line );
                    if ( count( $parts ) >= 4 ) {
                        $tipo = ( strpos( strtolower( $parts[0] ), 'empresa' ) !== false ) ? 'empresa' : 'persona';
                        $nombre = sanitize_text_field( $parts[1] );
                        $apellido = ( $tipo === 'persona' && isset($parts[2]) ) ? sanitize_text_field( $parts[2] ) : '';
                        $razon_social = ( $tipo === 'empresa' && isset($parts[2]) ) ? sanitize_text_field( $parts[2] ) : '';
                        $rut = isset($parts[3]) ? sanitize_text_field( $parts[3] ) : '';
                        $rut_norm = strtoupper( preg_replace('/[^0-9Kk]/', '', $rut) );
                        $email = isset($parts[4]) ? sanitize_email( $parts[4] ) : '';
                        $telefono = isset($parts[5]) ? sanitize_text_field( $parts[5] ) : '';
                        
                        // Reglas mínimas por tipo
                        $ok = true;
                        if ( $tipo === 'persona' && empty($nombre) ) $ok = false;
                        if ( $tipo === 'empresa' && empty($razon_social) ) $ok = false;

                        // Evitar duplicados por RUT
                        if ( $ok && !empty($rut_norm) ) {
                            $dup = $wpdb->get_var(
                                $wpdb->prepare(
                                    "SELECT id FROM {$this->table_clientes} WHERE REPLACE(REPLACE(REPLACE(UPPER(rut),'.',''),'-',''),' ','') = %s LIMIT 1",
                                    $rut_norm
                                )
                            );
                            if ( $dup ) $ok = false;
                        }

                        // Evitar duplicados por razón social (empresas)
                        if ( $ok && $tipo === 'empresa' && !empty($razon_social) ) {
                            $rs_norm = mb_strtolower(trim($razon_social));
                            $dup_rs = $wpdb->get_var(
                                $wpdb->prepare(
                                    "SELECT id FROM {$this->table_clientes} WHERE tipo='empresa' AND LOWER(TRIM(razon_social)) = %s LIMIT 1",
                                    $rs_norm
                                )
                            );
                            if ( $dup_rs ) $ok = false;
                        }

                        if ( $ok ) {
                            $data = array(
                                'tipo'         => $tipo,
                                'nombre'       => $nombre,
                                'apellido'     => $apellido,
                                'razon_social' => $razon_social,
                                'rut'          => $rut,
                                'giro'         => '',
                                'email'        => $email,
                                'telefono'     => $telefono,
                                'direccion'    => '',
                                'ciudad'       => '',
                                'notas'        => 'Importado el ' . date('Y-m-d'),
                            );
                            
                            $wpdb->insert(
                                $this->table_clientes,
                                $data,
                                array( '%s','%s','%s','%s','%s','%s','%s','%s','%s','%s','%s' )
                            );
                            $importados++;
                        } else {
                            $errores++;
                        }
                    }
                }
                
                echo '<div class="notice notice-success"><p>Importación completada: ' . $importados . ' clientes importados, ' . $errores . ' errores.</p></div>';
            }
        }

        // Eliminar
        if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'eliminar_cliente_' . $id ) ) {
                $wpdb->delete(
                    $this->table_clientes,
                    array( 'id' => $id ),
                    array( '%d' )
                );
                echo '<div class="notice notice-success"><p>Cliente eliminado.</p></div>';
            }
        }

        $accion = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';
        $cliente_actual = null;

        if ( $accion === 'edit' && isset( $_GET['id'] ) ) {
            $id = intval( $_GET['id'] );
            $cliente_actual = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$this->table_clientes} WHERE id = %d", $id )
            );
        }

        if ( $accion === 'add' || ( $accion === 'edit' && $cliente_actual ) ) {
            include HDR_PMS_PATH . 'templates/admin-clientes-form.php';
            return;
        }

        // Buscar / filtrar clientes
        $search = isset( $_GET['s'] ) ? sanitize_text_field( $_GET['s'] ) : '';
        $tipo_filtro = isset( $_GET['tipo_filtro'] ) ? sanitize_text_field( $_GET['tipo_filtro'] ) : '';
        
        $where = "WHERE 1=1";
        
        if ( $search !== '' ) {
            $like = '%' . $wpdb->esc_like( $search ) . '%';
            $where .= $wpdb->prepare(
                " AND (nombre LIKE %s OR apellido LIKE %s OR razon_social LIKE %s OR rut LIKE %s OR email LIKE %s)",
                $like, $like, $like, $like, $like
            );
        }
        
        if ( $tipo_filtro !== '' && in_array( $tipo_filtro, array( 'persona', 'empresa' ), true ) ) {
            $where .= $wpdb->prepare( " AND tipo = %s", $tipo_filtro );
        }

        $clientes = $wpdb->get_results(
            "SELECT * FROM {$this->table_clientes} {$where} ORDER BY tipo ASC, nombre ASC LIMIT 500"
        );

        include HDR_PMS_PATH . 'templates/admin-clientes-list.php';
    }

    public function render_habitaciones() {
        global $wpdb;

        if ( isset( $_POST['hdr_habitacion_nonce'] ) && wp_verify_nonce( $_POST['hdr_habitacion_nonce'], 'guardar_habitacion' ) ) {
            $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

            $numero = isset($_POST['numero']) ? sanitize_text_field($_POST['numero']) : '';
            if ( $numero !== '' ) {
                $dup_hab = $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT id FROM {$this->table_habitaciones} WHERE numero = %s AND id <> %d LIMIT 1",
                        $numero,
                        $id
                    )
                );
                if ( $dup_hab ) {
                    $hdr_notice = array('type'=>'error','msg'=>'Ya existe una habitación con ese número. Por favor usa otro número.');
                    // No guardamos para evitar errores y bloqueos.
                    $accion = 'add';
                    $habitacion_actual = null;
                    include HDR_PMS_PATH . 'templates/admin-habitaciones-form.php';
                    return;
                }
            }

            $data = array(
                'numero'        => $numero,
                'piso'          => sanitize_text_field( $_POST['piso'] ),
                'tipo'          => sanitize_text_field( $_POST['tipo'] ),
                'capacidad'     => intval( $_POST['capacidad'] ),
                'precio_base'   => floatval( $_POST['precio_base'] ),
                'personalizada' => isset( $_POST['personalizada'] ) ? 1 : 0,
                'estado'        => sanitize_text_field( $_POST['estado'] ),
                'notas'         => sanitize_textarea_field( $_POST['notas'] ),
            );

            if ( $id > 0 ) {
                $wpdb->update(
                    $this->table_habitaciones,
                    $data,
                    array( 'id' => $id ),
                    array( '%s', '%s', '%s', '%d', '%f', '%d', '%s', '%s' ),
                    array( '%d' )
                );
            } else {
                $wpdb->insert(
                    $this->table_habitaciones,
                    $data,
                    array( '%s', '%s', '%s', '%d', '%f', '%d', '%s', '%s' )
                );
            }

            $hdr_notice = array('type'=>'success','msg'=>'Habitación guardada correctamente.');
        }

        if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'eliminar_habitacion_' . $id ) ) {
                $wpdb->delete(
                    $this->table_habitaciones,
                    array( 'id' => $id ),
                    array( '%d' )
                );
                echo '<div class="notice notice-success"><p>Habitación eliminada.</p></div>';
            }
        }

        $accion = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';
        $habitacion_actual = null;

        if ( $accion === 'edit' && isset( $_GET['id'] ) ) {
            $id = intval( $_GET['id'] );
            $habitacion_actual = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$this->table_habitaciones} WHERE id = %d", $id )
            );
        }

        if ( $accion === 'add' || ( $accion === 'edit' && $habitacion_actual ) ) {
            include HDR_PMS_PATH . 'templates/admin-habitaciones-form.php';
            return;
        }

        $habitaciones = $wpdb->get_results(
            "SELECT * FROM {$this->table_habitaciones} ORDER BY piso ASC, numero ASC"
        );

        include HDR_PMS_PATH . 'templates/admin-habitaciones-list.php';
    }

    public function render_productos() {
        global $wpdb;

        // Guardar / actualizar
        if ( isset( $_POST['hdr_producto_nonce'] ) && wp_verify_nonce( $_POST['hdr_producto_nonce'], 'guardar_producto' ) ) {
            $id = isset( $_POST['id'] ) ? intval( $_POST['id'] ) : 0;

            $data = array(
                'nombre'      => sanitize_text_field( $_POST['nombre'] ),
                'categoria'   => sanitize_text_field( $_POST['categoria'] ),
                'precio'      => floatval( $_POST['precio'] ),
                'descripcion' => sanitize_textarea_field( $_POST['descripcion'] ),
                'activo'      => isset( $_POST['activo'] ) ? 1 : 0,
            );

            if ( $id > 0 ) {
                $wpdb->update(
                    $this->table_productos,
                    $data,
                    array( 'id' => $id ),
                    array( '%s', '%s', '%f', '%s', '%d' ),
                    array( '%d' )
                );
            } else {
                $wpdb->insert(
                    $this->table_productos,
                    $data,
                    array( '%s', '%s', '%f', '%s', '%d' )
                );
            }

            echo '<div class="notice notice-success"><p>Producto guardado correctamente.</p></div>';
        }

        // Eliminar producto
        if ( isset( $_GET['action'], $_GET['id'], $_GET['_wpnonce'] ) && $_GET['action'] === 'delete' ) {
            $id = intval( $_GET['id'] );
            if ( wp_verify_nonce( $_GET['_wpnonce'], 'eliminar_producto_' . $id ) ) {
                $wpdb->delete(
                    $this->table_productos,
                    array( 'id' => $id ),
                    array( '%d' )
                );
                echo '<div class="notice notice-success"><p>Producto eliminado.</p></div>';
            }
        }

        $accion = isset( $_GET['action'] ) ? sanitize_text_field( $_GET['action'] ) : '';
        $producto_actual = null;

        if ( $accion === 'edit' && isset( $_GET['id'] ) ) {
            $id = intval( $_GET['id'] );
            $producto_actual = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$this->table_productos} WHERE id = %d", $id )
            );
        }

        if ( $accion === 'add' || ( $accion === 'edit' && $producto_actual ) ) {
            include HDR_PMS_PATH . 'templates/admin-productos-form.php';
            return;
        }

        // Listar productos
        $productos = $wpdb->get_results(
            "SELECT * FROM {$this->table_productos} ORDER BY categoria ASC, nombre ASC"
        );

        include HDR_PMS_PATH . 'templates/admin-productos-list.php';
    }

    public function render_caja() {
        global $wpdb;
        // Guardar nuevo movimiento (caja chica / caja general)
        if ( isset( $_POST['hdr_caja_nonce'] ) && wp_verify_nonce( $_POST['hdr_caja_nonce'], 'guardar_caja' ) ) {
            $tipo_caja = isset($_POST['tipo_caja']) ? sanitize_text_field($_POST['tipo_caja']) : 'general';
            $fecha     = isset($_POST['fecha']) ? sanitize_text_field($_POST['fecha']) : date('Y-m-d');
            $mov       = isset($_POST['tipo_mov']) ? sanitize_text_field($_POST['tipo_mov']) : 'ingreso';
            $monto     = floatval( $_POST['monto'] ?? 0 );
            $detalle   = sanitize_text_field( $_POST['detalle'] ?? '' );
            $obs       = sanitize_text_field( $_POST['observacion'] ?? '' );
            $resp      = sanitize_text_field( $_POST['responsable'] ?? '' );

            $medio_pago = isset($_POST['medio_pago']) ? sanitize_text_field($_POST['medio_pago']) : 'efectivo';
            $comprobante = sanitize_text_field( $_POST['comprobante'] ?? '' );

            if ( empty($fecha) || $monto <= 0 ) {
                echo '<div class="notice notice-error"><p>Debes indicar fecha y un monto mayor a 0.</p></div>';
            } else {
                $entrada = 0;
                $salida  = 0;
                if ( $mov === 'egreso' ) {
                    $salida = $monto;
                } else {
                    $entrada = $monto;
                }

                // Guardamos el medio de pago en forma_pago (y opcionalmente el comprobante)
                $forma_pago = $medio_pago;
                if ( ! empty( $comprobante ) ) {
                    $forma_pago .= ' #' . $comprobante;
                }

                $ok = $wpdb->insert(
                    $this->table_caja,
                    array(
                        'tipo_caja'    => $tipo_caja,
                        'fecha'        => $fecha,
                        'entrada'      => $entrada,
                        'salida'       => $salida,
                        'detalle'      => $detalle,
                        'observacion'  => $obs,
                        'responsable'  => $resp,
                        'forma_pago'   => $forma_pago,
                    ),
                    array('%s','%s','%f','%f','%s','%s','%s','%s')
                );

                if ( $ok ) {
                    echo '<div class="notice notice-success"><p>Movimiento guardado correctamente.</p></div>';
                } else {
                    echo '<div class="notice notice-error"><p>No se pudo guardar el movimiento. Revisa los campos e inténtalo nuevamente.</p></div>';
                }
            }
        }

        // Filtro de fechas
        $desde = isset($_GET['desde']) ? sanitize_text_field($_GET['desde']) : '';
        $hasta = isset($_GET['hasta']) ? sanitize_text_field($_GET['hasta']) : '';

        $where = 'WHERE 1=1';
        $params = array();
        if ( $desde ) { $where .= ' AND fecha >= %s'; $params[] = $desde; }
        if ( $hasta ) { $where .= ' AND fecha <= %s'; $params[] = $hasta; }

        $sql_ef = "SELECT * FROM {$this->table_caja} {$where} AND tipo_caja='chica' ORDER BY fecha DESC, id DESC";
        $sql_ge = "SELECT * FROM {$this->table_caja} {$where} AND tipo_caja='general' ORDER BY fecha DESC, id DESC";

        $mov_efectivo = !empty($params) ? $wpdb->get_results( $wpdb->prepare($sql_ef, $params) ) : $wpdb->get_results($sql_ef);
        $mov_debito   = !empty($params) ? $wpdb->get_results( $wpdb->prepare($sql_ge, $params) ) : $wpdb->get_results($sql_ge);

        include HDR_PMS_PATH . 'templates/admin-caja.php';
    }

    public function render_estadisticas() {
        global $wpdb;
        
        // Obtener mes y año actuales o de la URL
        $mes = isset($_GET['mes']) ? intval($_GET['mes']) : date('n');
        $ano = isset($_GET['ano']) ? intval($_GET['ano']) : date('Y');
        
        // Validar valores
        $mes = max(1, min(12, $mes));
        $ano = max(2020, min(2100, $ano));
        
        // Obtener estadísticas básicas
        $fecha_inicio = date('Y-m-01', strtotime("$ano-$mes-01"));
        $fecha_fin = date('Y-m-t', strtotime("$ano-$mes-01"));
        
        // Estadísticas de reservas
        $estadisticas_reservas = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT 
                    COUNT(*) as total_reservas,
                    SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
                    SUM(CASE WHEN estado = 'checkin' THEN 1 ELSE 0 END) as checkins,
                    SUM(CASE WHEN estado = 'checkout' THEN 1 ELSE 0 END) as checkouts,
                    SUM(CASE WHEN estado = 'cancelada' THEN 1 ELSE 0 END) as canceladas,
                    SUM(total) as ingresos_totales,
                    AVG(total) as promedio_reserva
                 FROM {$this->table_reservas}
                 WHERE checkin BETWEEN %s AND %s",
                $fecha_inicio, $fecha_fin
            )
        );
        
        // Estadísticas de ocupación
        $total_habitaciones = $wpdb->get_var("SELECT COUNT(*) FROM {$this->table_habitaciones} WHERE estado != 'inactiva'");
        
        if ($total_habitaciones > 0) {
            $dias_mes = date('t', strtotime("$ano-$mes-01"));
            $dias_totales = $total_habitaciones * $dias_mes;
            
            $ocupacion = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT 
                        COUNT(DISTINCT CONCAT(DATE(fecha_ocupacion), habitacion_id)) as dias_ocupados
                     FROM (
                         SELECT 
                             DATE(r.checkin) + INTERVAL t.n DAY as fecha_ocupacion,
                             r.habitacion_id
                         FROM {$this->table_reservas} r
                         CROSS JOIN (
                             SELECT a.n FROM (
                                 SELECT 0 as n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6
                                 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11 UNION SELECT 12 UNION SELECT 13
                                 UNION SELECT 14 UNION SELECT 15 UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19 UNION SELECT 20
                                 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23 UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27
                                 UNION SELECT 28 UNION SELECT 29 UNION SELECT 30
                             ) a
                         ) t
                         WHERE r.checkin <= %s 
                           AND r.checkout > %s
                           AND r.estado IN ('pendiente', 'checkin', 'checkout')
                           AND t.n <= DATEDIFF(r.checkout, r.checkin)
                     ) as ocupaciones
                     WHERE fecha_ocupacion BETWEEN %s AND %s",
                    $fecha_fin, $fecha_inicio, $fecha_inicio, $fecha_fin
                )
            );
            
            $tasa_ocupacion = ($dias_totales > 0) ? round(($ocupacion / $dias_totales) * 100, 2) : 0;
        } else {
            $tasa_ocupacion = 0;
        }
        
        // Top habitaciones
        $top_habitaciones = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT 
                    h.numero,
                    COUNT(r.id) as total_reservas,
                    SUM(r.total) as ingresos
                 FROM {$this->table_reservas} r
                 LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
                 WHERE r.checkin BETWEEN %s AND %s
                   AND r.estado != 'cancelada'
                 GROUP BY h.numero
                 ORDER BY ingresos DESC
                 LIMIT 10",
                $fecha_inicio, $fecha_fin
            )
        );
        
        // Datos para gráficos
        $datos_mensuales = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT 
                    DATE_FORMAT(checkin, '%%Y-%%m') as mes,
                    COUNT(*) as total_reservas,
                    SUM(total) as ingresos
                 FROM {$this->table_reservas}
                 WHERE checkin >= DATE_SUB(%s, INTERVAL 12 MONTH)
                   AND estado != 'cancelada'
                 GROUP BY DATE_FORMAT(checkin, '%%Y-%%m')
                 ORDER BY mes DESC
                 LIMIT 12",
                "$ano-$mes-01"
            )
        );
        
        // Calcular meses anterior y siguiente para navegación
        $mes_anterior = $mes - 1;
        $ano_anterior = $ano;
        if ($mes_anterior < 1) {
            $mes_anterior = 12;
            $ano_anterior = $ano - 1;
        }
        
        $mes_siguiente = $mes + 1;
        $ano_siguiente = $ano;
        if ($mes_siguiente > 12) {
            $mes_siguiente = 1;
            $ano_siguiente = $ano + 1;
        }
        
        // Pasar todas las variables al template
        include HDR_PMS_PATH . 'templates/admin-estadisticas.php';
    }

    public function render_voucher() {
        global $wpdb;

        $id_param = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $tipo = isset($_GET['tipo']) ? sanitize_text_field($_GET['tipo']) : 'reserva';
        $servicio = isset($_GET['servicio']) ? sanitize_text_field($_GET['servicio']) : 'consolidado'; // hotel|restaurante|lavanderia|consolidado

        $voucher_data = null;
        $cliente_data = null;
        $reserva_data = null;
        $items_orden = array();
        $totales_servicio = array(
            'hotel' => 0,
            'restaurante' => 0,
            'lavanderia' => 0,
        );
        $total_consolidado = 0;

        // Si se entra a "Vouchers" sin parámetros, mostramos el listado/historial (reimpresión)
        if ( $id_param <= 0 && ! isset($_GET['voucher_id']) ) {
            $s = isset($_GET['s']) ? sanitize_text_field( wp_unslash($_GET['s']) ) : '';
            $limit = 100;

            $where = "WHERE 1=1";
            $params = array();

            if ( $s !== '' ) {
                $like = '%' . $wpdb->esc_like( $s ) . '%';
                $where .= " AND (habitacion LIKE %s OR cliente_nombre LIKE %s)";
                $params[] = $like;
                $params[] = $like;
            }

            $sql = "SELECT id, fecha, habitacion, cliente_nombre, total, estado
                    FROM {$this->table_ordenes}
                    $where
                    ORDER BY fecha DESC, id DESC
                    LIMIT $limit";

            if ( ! empty($params) ) {
                $sql = $wpdb->prepare( $sql, $params );
            }

            $vouchers = $wpdb->get_results( $sql );

            include HDR_PMS_PATH . 'templates/admin-vouchers-list.php';
            return;
        }


        // helper: normaliza categoría -> servicio
        $map_service = function($cat) {
            $c = strtolower(trim((string)$cat));
            if ($c === '') return 'hotel';
            if (strpos($c, 'rest') !== false) return 'restaurante';
            if (strpos($c, 'lav') !== false) return 'lavanderia';
            if (strpos($c, 'hotel') !== false) return 'hotel';
            // algunos plugins usan "restaurant" / "laundry"
            if (strpos($c, 'restaurant') !== false) return 'restaurante';
            if (strpos($c, 'laundry') !== false) return 'lavanderia';
            return 'hotel';
        };

        if ($tipo === 'reserva') {
            // id_param es reserva_id
            if ($id_param > 0) {
                $voucher_data = $wpdb->get_row(
                    $wpdb->prepare(
                        "SELECT r.*, h.numero AS numero_habitacion,
                                c.nombre AS cliente_nombre_completo,
                                c.apellido AS cliente_apellido,
                                c.rut AS cliente_rut,
                                c.direccion AS cliente_direccion,
                                c.telefono AS cliente_telefono,
                                c.email AS cliente_email
                         FROM {$this->table_reservas} r
                         LEFT JOIN {$this->table_habitaciones} h ON r.habitacion_id = h.id
                         LEFT JOIN {$this->table_clientes} c ON r.cliente_id = c.id
                         WHERE r.id = %d",
                        $id_param
                    )
                );
            }
        } else {
            // tipo = orden => id_param es orden_id (NO voucher_id)
            $orden_id = $id_param;

            if ($orden_id > 0) {
                $orden = $wpdb->get_row(
                    $wpdb->prepare(
                        "SELECT * FROM {$this->table_ordenes} WHERE id = %d",
                        $orden_id
                    )
                );

                if ($orden) {
                    $voucher_data = $orden; // reutilizamos campos: cliente_nombre, habitacion, total, etc.
                    $items_raw = $wpdb->get_results(
                        $wpdb->prepare(
                            "SELECT * FROM {$this->table_orden_items} WHERE orden_id = %d",
                            $orden_id
                        )
                    );

                    // filtrar / consolidar
                    $items_filtrados = array();
                    foreach ( (array)$items_raw as $it ) {
                        $svc = $map_service(isset($it->categoria) ? $it->categoria : '');
                        $sub = isset($it->subtotal) ? floatval($it->subtotal) : 0;
                        $totales_servicio[$svc] += $sub;
                        $total_consolidado += $sub;

                        // agregar etiqueta de servicio para el template
                        $it->servicio_normalizado = $svc;

                        if ($servicio === 'consolidado' || $servicio === $svc) {
                            $items_filtrados[] = $it;
                        }
                    }

                    $items_orden = $items_filtrados;

                    // total mostrado según servicio
                    if ($servicio !== 'consolidado' && isset($totales_servicio[$servicio])) {
                        $voucher_data->total = $totales_servicio[$servicio];
                    } else {
                        $voucher_data->total = $total_consolidado;
                    }
                } else {
                    // Si no existe el header, evitamos pantalla blanca y mostramos error claro
                    echo '<div class="notice notice-error"><p>No se encontró la orden #' . esc_html($orden_id) . '. Es posible que existan ítems sin encabezado (estructura antigua). Ejecuta la actualización de tablas o vuelve a guardar la orden.</p></div>';
                }
            }
        }

        // Variables adicionales para el template
        $is_consolidado = ($tipo === 'orden' && $servicio === 'consolidado');

        include HDR_PMS_PATH . 'templates/admin-voucher.php';
    }

    /* =========================================================
     * CAL-1: Calendar-first + Housekeeping básico
     * =======================================================*/

    private function set_room_housekeeping_status( $room_id, $status, $assigned_to = '', $notes = '' ) {
        global $wpdb;
        $room_id = intval( $room_id );
        if ( $room_id <= 0 ) {
            return false;
        }
        $allowed = array( 'ready', 'dirty', 'cleaning', 'inspected', 'out_of_order' );
        if ( ! in_array( $status, $allowed, true ) ) {
            $status = 'ready';
        }
        $user = wp_get_current_user();
        $updated_by = $user && $user->exists() ? $user->user_login : '';

        $existing = $wpdb->get_var( $wpdb->prepare( "SELECT room_id FROM {$this->table_housekeeping} WHERE room_id = %d", $room_id ) );
        $data = array(
            'room_id' => $room_id,
            'status' => $status,
            'assigned_to' => sanitize_text_field( $assigned_to ),
            'notes' => sanitize_textarea_field( $notes ),
            'updated_at' => current_time( 'mysql' ),
            'updated_by' => sanitize_text_field( $updated_by ),
        );
        if ( $existing ) {
            $wpdb->update(
                $this->table_housekeeping,
                $data,
                array( 'room_id' => $room_id ),
                array( '%d', '%s', '%s', '%s', '%s', '%s' ),
                array( '%d' )
            );
        } else {
            $wpdb->insert(
                $this->table_housekeeping,
                $data,
                array( '%d', '%s', '%s', '%s', '%s', '%s' )
            );
        }
        return true;
    }

    private function get_room_housekeeping_status( $room_id ) {
        global $wpdb;
        $room_id = intval( $room_id );
        if ( $room_id <= 0 ) return 'ready';
        $status = $wpdb->get_var( $wpdb->prepare( "SELECT status FROM {$this->table_housekeeping} WHERE room_id = %d", $room_id ) );
        return $status ? (string) $status : 'ready';
    }

    private function get_reserva_conflicts( $habitacion_id, $checkin, $checkout, $exclude_id = 0 ) {
        global $wpdb;
        $habitacion_id = intval( $habitacion_id );
        $exclude_id = intval( $exclude_id );
        $estados_conflicto = array( 'pendiente', 'checkin', 'checkout', 'bloqueada' );
        $placeholders = implode(',', array_fill(0, count($estados_conflicto), '%s'));
        // Regla estándar: hay solapamiento si (existing.checkin < new.checkout) AND (existing.checkout > new.checkin)
        $sql = "SELECT COUNT(*) as n,
                       GROUP_CONCAT(CONCAT('#', id, ' ', cliente_nombre, ' (', checkin, ' a ', checkout, ')') SEPARATOR ', ') as detalle
                FROM {$this->table_reservas}
                WHERE habitacion_id = %d
                  AND id != %d
                  AND estado IN ($placeholders)
                  AND checkin < %s
                  AND checkout > %s";

        $params = array_merge( array( $habitacion_id, $exclude_id ), $estados_conflicto, array( $checkout, $checkin ) );
        $row = $wpdb->get_row( $wpdb->prepare( $sql, $params ) );
        return array(
            'count' => $row ? intval( $row->n ) : 0,
            'detail' => $row && $row->detalle ? (string) $row->detalle : ''
        );
    }

    public function ajax_calendar_get_reserva() {
        global $wpdb;
        check_ajax_referer( 'hdr_calendar_nonce', 'nonce' );
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ( $id <= 0 ) {
            wp_send_json_error( array( 'message' => 'ID inválido' ) );
        }
        $r = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$this->table_reservas} WHERE id = %d", $id ) );
        if ( ! $r ) {
            wp_send_json_error( array( 'message' => 'Reserva no encontrada' ) );
        }
        wp_send_json_success( array(
            'id' => intval($r->id),
            'habitacion_id' => intval($r->habitacion_id),
            'checkin' => $r->checkin,
            'checkout' => $r->checkout,
            'estado' => $r->estado,
            'cliente_nombre' => $r->cliente_nombre,
            'cliente_email' => $r->cliente_email,
            'cliente_telefono' => $r->cliente_telefono,
            'total' => floatval($r->total),
            'edit_url' => admin_url( 'admin.php?page=hotel-del-rey-reservas&action=edit&id=' . intval($r->id) )
        ) );
    }

    public function ajax_calendar_save_reserva() {
        global $wpdb;
        check_ajax_referer( 'hdr_calendar_nonce', 'nonce' );

        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $habitacion_id = isset($_POST['habitacion_id']) ? intval($_POST['habitacion_id']) : 0;
        $checkin = isset($_POST['checkin']) ? sanitize_text_field($_POST['checkin']) : '';
        $checkout = isset($_POST['checkout']) ? sanitize_text_field($_POST['checkout']) : '';
        $estado = isset($_POST['estado']) ? sanitize_text_field($_POST['estado']) : 'pendiente';
        $cliente_nombre = isset($_POST['cliente_nombre']) ? sanitize_text_field($_POST['cliente_nombre']) : '';
        $cliente_email = isset($_POST['cliente_email']) ? sanitize_email($_POST['cliente_email']) : '';
        $cliente_telefono = isset($_POST['cliente_telefono']) ? sanitize_text_field($_POST['cliente_telefono']) : '';
        $total = isset($_POST['total']) ? floatval($_POST['total']) : 0;

        if ( $habitacion_id <= 0 || ! $checkin || ! $checkout || ! $cliente_nombre ) {
            wp_send_json_error( array( 'message' => 'Faltan datos obligatorios' ) );
        }

        $cin = DateTime::createFromFormat('Y-m-d', $checkin);
        $cout = DateTime::createFromFormat('Y-m-d', $checkout);
        if ( ! $cin || ! $cout ) {
            wp_send_json_error( array( 'message' => 'Fechas inválidas' ) );
        }
        if ( $cout <= $cin ) {
            wp_send_json_error( array( 'message' => 'La fecha de check-out debe ser posterior al check-in' ) );
        }

        // Bloqueo por housekeeping: Fuera de servicio no se reserva
        $hk_status = $this->get_room_housekeeping_status( $habitacion_id );
        if ( $hk_status === 'out_of_order' ) {
            wp_send_json_error( array( 'message' => 'Habitación fuera de servicio (Housekeeping)' ) );
        }

        // Conflicto por solapamiento
        $conf = $this->get_reserva_conflicts( $habitacion_id, $checkin, $checkout, $id );
        if ( $conf['count'] > 0 ) {
            wp_send_json_error( array( 'message' => 'Habitación no disponible en las fechas seleccionadas', 'reservas_existentes' => $conf['detail'] ) );
        }

        // Obtener número de habitación
        $hab_num = (string) $wpdb->get_var( $wpdb->prepare( "SELECT numero FROM {$this->table_habitaciones} WHERE id = %d", $habitacion_id ) );
        $noches = (int) $cin->diff($cout)->days;

        $data = array(
            'habitacion_id' => $habitacion_id,
            'habitacion' => $hab_num,
            'cliente_id' => 0,
            'cliente_nombre' => $cliente_nombre,
            'cliente_email' => $cliente_email,
            'cliente_telefono' => $cliente_telefono,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'noches' => $noches,
            'total' => $total,
            'estado' => $estado,
            'cantidad_personas' => 1,
            'nombres_acompanantes' => '',
        );

        $prev_estado = '';
        if ( $id > 0 ) {
            $prev_estado = (string) $wpdb->get_var( $wpdb->prepare( "SELECT estado FROM {$this->table_reservas} WHERE id = %d", $id ) );
            $wpdb->update( $this->table_reservas, $data, array( 'id' => $id ) );
        } else {
            $wpdb->insert( $this->table_reservas, $data );
            $id = intval( $wpdb->insert_id );
        }

        // Evento: Checkout -> habitación sucia
        if ( $prev_estado !== 'checkout' && $estado === 'checkout' ) {
            $this->set_room_housekeeping_status( $habitacion_id, 'dirty', '', 'Checkout automático' );
        }

        wp_send_json_success( array(
            'message' => 'Reserva guardada correctamente',
            'id' => $id,
            'edit_url' => admin_url( 'admin.php?page=hotel-del-rey-reservas&action=edit&id=' . $id )
        ) );
    }

    public function ajax_housekeeping_update() {
        check_ajax_referer( 'hdr_housekeeping_nonce', 'nonce' );
        $room_id = isset($_POST['room_id']) ? intval($_POST['room_id']) : 0;
        $status = isset($_POST['status']) ? sanitize_text_field($_POST['status']) : 'ready';
        $assigned_to = isset($_POST['assigned_to']) ? sanitize_text_field($_POST['assigned_to']) : '';
        $notes = isset($_POST['notes']) ? sanitize_textarea_field($_POST['notes']) : '';
        if ( $room_id <= 0 ) {
            wp_send_json_error( array( 'message' => 'Habitación inválida' ) );
        }
        $this->set_room_housekeeping_status( $room_id, $status, $assigned_to, $notes );
        wp_send_json_success( array( 'message' => 'Housekeeping actualizado', 'status' => $status ) );
    }
}