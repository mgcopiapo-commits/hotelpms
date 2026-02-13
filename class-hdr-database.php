<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HDR_PMS_Database {

    public static function activate() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Tabla de reservas (ACTUALIZADA con nuevos campos)
        $table_reservas = $wpdb->prefix . 'hdr_reservas';

        $sql_reservas = "CREATE TABLE $table_reservas (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            habitacion_id mediumint(9) NOT NULL DEFAULT 0,
            habitacion varchar(50) NOT NULL,
            cliente_id mediumint(9) NOT NULL DEFAULT 0,
            cliente_nombre varchar(100) NOT NULL,
            cliente_email varchar(100) NOT NULL DEFAULT '',
            cliente_telefono varchar(50) NOT NULL DEFAULT '',
            checkin date NOT NULL,
            checkout date NOT NULL,
            noches int(11) NOT NULL,
            total decimal(10,2) NOT NULL DEFAULT 0,
            estado varchar(20) NOT NULL DEFAULT 'pendiente',
            cantidad_personas int(11) NOT NULL DEFAULT 1,
            nombres_acompanantes text NULL,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX idx_habitacion_id (habitacion_id),
            INDEX idx_checkin (checkin),
            INDEX idx_checkout (checkout),
            INDEX idx_estado (estado),
            INDEX idx_habitacion_checkin_checkout (habitacion_id, checkin, checkout)
        ) $charset_collate;";

        // Tabla de habitaciones
        $table_habitaciones = $wpdb->prefix . 'hdr_habitaciones';

        $sql_habitaciones = "CREATE TABLE $table_habitaciones (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            numero varchar(20) NOT NULL,
            piso varchar(20) NOT NULL,
            tipo varchar(50) NOT NULL,
            capacidad int(11) NOT NULL DEFAULT 2,
            precio_base decimal(10,2) NOT NULL DEFAULT 0,
            personalizada tinyint(1) NOT NULL DEFAULT 0,
            estado varchar(20) NOT NULL DEFAULT 'libre',
            notas text NULL,
            PRIMARY KEY  (id),
            INDEX idx_numero (numero),
            INDEX idx_piso (piso),
            INDEX idx_tipo (tipo),
            INDEX idx_estado_hab (estado)
        ) $charset_collate;";

        // Tabla de clientes
        $table_clientes = $wpdb->prefix . 'hdr_clientes';

        $sql_clientes = "CREATE TABLE $table_clientes (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            tipo varchar(20) NOT NULL DEFAULT 'persona',
            nombre varchar(100) NOT NULL,
            apellido varchar(100) NOT NULL DEFAULT '',
            razon_social varchar(150) NOT NULL DEFAULT '',
            rut varchar(30) NOT NULL DEFAULT '',
            giro varchar(150) NOT NULL DEFAULT '',
            email varchar(100) NOT NULL DEFAULT '',
            telefono varchar(50) NOT NULL DEFAULT '',
            direccion varchar(150) NOT NULL DEFAULT '',
            ciudad varchar(100) NOT NULL DEFAULT '',
            notas text NULL,
            PRIMARY KEY  (id),
            INDEX idx_tipo_cliente (tipo),
            INDEX idx_nombre (nombre),
            INDEX idx_rut (rut),
            INDEX idx_email (email)
        ) $charset_collate;";

        // Tabla de productos (con IVA incluido en el precio final)
        $table_productos = $wpdb->prefix . 'hdr_productos';

        $sql_productos = "CREATE TABLE $table_productos (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            nombre varchar(150) NOT NULL,
            categoria varchar(30) NOT NULL,
            precio decimal(10,2) NOT NULL DEFAULT 0,
            descripcion text NULL,
            activo tinyint(1) NOT NULL DEFAULT 1,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX idx_categoria (categoria),
            INDEX idx_activo (activo),
            INDEX idx_nombre_producto (nombre)
        ) $charset_collate;";

        // Tabla de órdenes (cargos a la habitación)
        $table_ordenes = $wpdb->prefix . 'hdr_ordenes';

        $sql_ordenes = "CREATE TABLE $table_ordenes (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            reserva_id mediumint(9) NOT NULL DEFAULT 0,
            habitacion varchar(50) NOT NULL,
            cliente_nombre varchar(100) NOT NULL,
            fecha datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            estado varchar(20) NOT NULL DEFAULT 'abierta',
            total decimal(10,2) NOT NULL DEFAULT 0,
            notas text NULL,
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX idx_reserva_id_orden (reserva_id),
            INDEX idx_habitacion_orden (habitacion),
            INDEX idx_fecha_orden (fecha),
            INDEX idx_estado_orden (estado)
        ) $charset_collate;";

        // Ítems de cada orden
        $table_orden_items = $wpdb->prefix . 'hdr_orden_items';

        $sql_orden_items = "CREATE TABLE $table_orden_items (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            orden_id mediumint(9) NOT NULL,
            producto_id mediumint(9) NOT NULL DEFAULT 0,
            nombre_producto varchar(150) NOT NULL,
            categoria varchar(30) NOT NULL,
            cantidad int(11) NOT NULL DEFAULT 1,
            precio_unitario decimal(10,2) NOT NULL DEFAULT 0,
            subtotal decimal(10,2) NOT NULL DEFAULT 0,
            PRIMARY KEY  (id),
            INDEX idx_orden_id (orden_id),
            INDEX idx_producto_id (producto_id),
            INDEX idx_categoria_item (categoria)
        ) $charset_collate;";

        // Historial de vouchers emitidos
        $table_vouchers = $wpdb->prefix . 'hdr_vouchers';

        $sql_vouchers = "CREATE TABLE $table_vouchers (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            tipo varchar(20) NOT NULL,
            reserva_id mediumint(9) NOT NULL DEFAULT 0,
            orden_id mediumint(9) NOT NULL DEFAULT 0,
            fecha_emision datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            cliente_nombre varchar(100) NOT NULL,
            habitacion varchar(50) NOT NULL,
            total decimal(10,2) NOT NULL DEFAULT 0,
            usuario varchar(60) NOT NULL DEFAULT '',
            data longtext NULL,
            numero_voucher varchar(50) NOT NULL DEFAULT '',
            estado varchar(20) NOT NULL DEFAULT 'emitido',
            PRIMARY KEY  (id),
            INDEX idx_tipo_voucher (tipo),
            INDEX idx_reserva_id_voucher (reserva_id),
            INDEX idx_orden_id_voucher (orden_id),
            INDEX idx_fecha_emision (fecha_emision),
            INDEX idx_numero_voucher (numero_voucher)
        ) $charset_collate;";

        // Tabla de movimientos de caja (caja chica efectivo y caja general)
        $table_caja = $wpdb->prefix . 'hdr_caja_movimientos';

        $sql_caja = "CREATE TABLE $table_caja (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            tipo_caja varchar(20) NOT NULL DEFAULT 'efectivo',
            fecha date NOT NULL,
            entrada decimal(10,2) NOT NULL DEFAULT 0,
            salida decimal(10,2) NOT NULL DEFAULT 0,
            detalle varchar(200) NOT NULL DEFAULT '',
            observacion text NULL,
            responsable varchar(100) NOT NULL DEFAULT '',
            forma_pago varchar(50) NOT NULL DEFAULT '',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            INDEX idx_tipo_caja (tipo_caja),
            INDEX idx_fecha_caja (fecha),
            INDEX idx_responsable (responsable)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql_reservas );
        dbDelta( $sql_habitaciones );
        dbDelta( $sql_clientes );
        dbDelta( $sql_productos );
        dbDelta( $sql_ordenes );
        dbDelta( $sql_orden_items );
        dbDelta( $sql_vouchers );
        dbDelta( $sql_caja );

        // Tabla housekeeping por habitación (estado operativo independiente de reservas)
        $table_housekeeping = $wpdb->prefix . 'hdr_housekeeping';
        $sql_housekeeping = "CREATE TABLE $table_housekeeping (
            room_id mediumint(9) NOT NULL,
            status varchar(20) NOT NULL DEFAULT 'ready',
            assigned_to varchar(100) NOT NULL DEFAULT '',
            notes text NULL,
            updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_by varchar(60) NOT NULL DEFAULT '',
            PRIMARY KEY  (room_id),
            INDEX idx_status (status)
        ) $charset_collate;";
        dbDelta( $sql_housekeeping );

        // Verificar si necesitamos actualizar la tabla de reservas
        $column_check = $wpdb->get_results("SHOW COLUMNS FROM $table_reservas LIKE 'cantidad_personas'");
        if (empty($column_check)) {
            // Añadir la nueva columna si no existe
            $wpdb->query("ALTER TABLE $table_reservas ADD COLUMN cantidad_personas INT(11) NOT NULL DEFAULT 1 AFTER estado");
            $wpdb->query("ALTER TABLE $table_reservas ADD COLUMN nombres_acompanantes TEXT NULL AFTER cantidad_personas");
        }

        // Semilla de habitaciones solo si la tabla está vacía
        $count = $wpdb->get_var( "SELECT COUNT(*) FROM $table_habitaciones" );
        if ( intval( $count ) === 0 ) {
            $habitaciones = self::seed_rooms();
            foreach ( $habitaciones as $h ) {
                $wpdb->insert(
                    $table_habitaciones,
                    $h,
                    array( '%s', '%s', '%s', '%d', '%f', '%d', '%s', '%s' )
                );
            }
        }
    }

    private static function seed_rooms() {
        $defs = array(
            array('101', 'Single',            '1', 1, 0),
            array('102', 'Single',            '1', 1, 0),
            array('103', 'Single Especial',   '1', 1, 0),
            array('104', 'Single Especial',   '1', 1, 0),
            array('105', 'Matrimonial',       '1', 2, 0),
            array('106', 'Matrimonial',       '1', 2, 0),
            array('107', 'Doble',             '1', 2, 0),
            array('108', 'Doble',             '1', 2, 0),
            array('109', 'Triple',            '1', 3, 0),
            array('110', 'Triple',            '1', 3, 0),
            array('111', 'Personalizada',     '1', 2, 1),
            array('112', 'Personalizada',     '1', 2, 1),
            array('113', 'Single',            '2', 1, 0),
            array('114', 'Single',            '2', 1, 0),
            array('115', 'Single Especial',   '2', 1, 0),
            array('116', 'Matrimonial',       '2', 2, 0),
            array('117', 'Matrimonial',       '2', 2, 0),
            array('118', 'Matrimonial',       '2', 2, 0),
            array('119', 'Doble',             '2', 2, 0),
            array('120', 'Doble',             '2', 2, 0),
            array('121', 'Triple',            '2', 3, 0),
            array('122', 'Triple',            '2', 3, 0),
            array('123', 'Single Especial',   '2', 1, 0),
            array('124', 'Single Especial',   '2', 1, 0),
            array('125', 'Matrimonial',       '3', 2, 0),
            array('126', 'Matrimonial',       '3', 2, 0),
            array('127', 'Matrimonial',       '3', 2, 0),
            array('128', 'Doble',             '3', 2, 0),
            array('129', 'Doble',             '3', 2, 0),
            array('130', 'Single',            '3', 1, 0),
            array('131', 'Single',            '3', 1, 0),
            array('132', 'Single',            '3', 1, 0),
            array('133', 'Single Especial',   '3', 1, 0),
            array('134', 'Single Especial',   '3', 1, 0),
            array('135', 'Matrimonial',       '3', 2, 0),
            array('136', 'Matrimonial',       '3', 2, 0)
        );

        $rooms = array();
        foreach ( $defs as $d ) {
            $rooms[] = array(
                'numero'        => $d[0],
                'piso'          => $d[2],
                'tipo'          => $d[1],
                'capacidad'     => $d[3],
                'precio_base'   => 0,
                'personalizada' => $d[4],
                'estado'        => 'libre',
                'notas'         => ''
            );
        }

        return $rooms;
    }

}