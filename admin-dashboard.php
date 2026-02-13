<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<?php
$settings = get_option( 'hdr_pms_settings', array() );
$hotel_nombre   = ! empty( $settings['hotel_nombre'] ) ? $settings['hotel_nombre'] : 'Hotel Del Rey';
$hotel_logo_url = ! empty( $settings['hotel_logo_url'] ) ? $settings['hotel_logo_url'] : '';
?>
<div class="hdr-admin-wrap hdr-dashboard">
    <div class="hdr-dashboard-header">
        <div class="hdr-dashboard-left">
            <?php if ( $hotel_logo_url ) : ?>
                <img src="<?php echo esc_url( $hotel_logo_url ); ?>" class="hdr-dashboard-logo" alt="Logo">
            <?php endif; ?>
            <div>
                <h1><?php echo esc_html( $hotel_nombre ); ?> &ndash; PMS</h1>
                <p>Panel principal del sistema: acceso rápido a calendario, mapa mensual, reservas, caja, estadísticas y vouchers.</p>
            </div>
        </div>
    </div>

    <div class="hdr-dashboard-grid">
        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-calendario') ); ?>" class="hdr-card">
            <h2>Calendario</h2>
            <p>Vista mensual rápida para crear y revisar reservas.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-mapa') ); ?>" class="hdr-card">
            <h2>Mapa mensual</h2>
            <p>Las 36 habitaciones estilo MiniPMS: colores, drag &amp; drop, bloqueos.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-reservas') ); ?>" class="hdr-card">
            <h2>Reservas</h2>
            <p>Listado y edición de reservas, check-in y check-out.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-clientes') ); ?>" class="hdr-card">
            <h2>Clientes</h2>
            <p>Crear/importar clientes y empresas (hotel, restaurante o lavandería), aunque no alojen.</p>
        </a>


        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-habitaciones') ); ?>" class="hdr-card">
            <h2>Habitaciones</h2>
            <p>Gestión de tipos, pisos y habitaciones personalizadas.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-ordenes') ); ?>" class="hdr-card">
            <h2>Órdenes / consumos</h2>
            <p>Cargos de restaurant, lavandería y otros servicios.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-caja') ); ?>" class="hdr-card">
            <h2>Caja</h2>
            <p>Caja chica en efectivo y caja general (débito / otros pagos).</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-estadisticas') ); ?>" class="hdr-card">
            <h2>Estadísticas</h2>
            <p>Ocupación diaria, ingresos por mes y promedio de noches.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher') ); ?>" class="hdr-card">
            <h2>Vouchers</h2>
            <p>Historial de vouchers emitidos, filtrables y reimprimibles.</p>
        </a>

        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-ajustes') ); ?>" class="hdr-card hdr-card-secondary">
            <h2>Ajustes</h2>
            <p>Datos del hotel, logo y textos del voucher.</p>
        </a>
    </div>
</div>
