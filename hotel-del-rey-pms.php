<?php
/*
Plugin Name: Hotel Del Rey PMS
Description: PMS para Hotel del Rey con calendario, reservas, habitaciones, clientes, productos, órdenes y vouchers.
Author: MG Informática
Version: 6.0.0
Text Domain: hotel-del-rey-pms
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Guardar constantes para evitar colisiones si por error queda otra copia del plugin.
if ( ! defined( 'HDR_PMS_PATH' ) ) {
    define( 'HDR_PMS_PATH', plugin_dir_path( __FILE__ ) );
}
if ( ! defined( 'HDR_PMS_URL' ) ) {
    define( 'HDR_PMS_URL', plugin_dir_url( __FILE__ ) );
}

require_once HDR_PMS_PATH . 'includes/class-hdr-database.php';
require_once HDR_PMS_PATH . 'includes/class-hdr-admin.php';

register_activation_hook( __FILE__, array( 'HDR_PMS_Database', 'activate' ) );

if ( ! function_exists( 'hdr_pms_init' ) ) {
    function hdr_pms_init() {
        new HDR_PMS_Admin();
    }
    add_action( 'plugins_loaded', 'hdr_pms_init' );
}
