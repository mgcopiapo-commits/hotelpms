<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap">
        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a>
    </p>

    <h1>Vouchers / Reimpresión (Órdenes) – últimos 100</h1>

    <form method="get" style="margin-top:10px;margin-bottom:10px;">
        <input type="hidden" name="page" value="hotel-del-rey-voucher">
        <label>Buscar (habitación o cliente):
            <input type="text" name="s" value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>" placeholder="Ej: 103 o Juan Pérez">
        </label>
        <button class="button">Filtrar</button>
        <a class="button button-secondary" href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher') ); ?>">Limpiar</a>
    </form>

    <?php if ( empty($vouchers) ) : ?>
        <div class="notice notice-info"><p>No hay vouchers disponibles aún. Crea una orden en <strong>Órdenes</strong> y luego podrás reimprimir aquí.</p></div>
    <?php else : ?>
        <table class="widefat striped">
            <thead>
                <tr>
                    <th>ID Orden</th>
                    <th>Fecha</th>
                    <th>Habitación</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ( (array)$vouchers as $v ) :
                $base = admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . intval($v->id));
                $url_con = $base . '&servicio=consolidado';
                $url_h   = $base . '&servicio=hotel';
                $url_r   = $base . '&servicio=restaurante';
                $url_l   = $base . '&servicio=lavanderia';
            ?>
                <tr>
                    <td>#<?php echo esc_html( $v->id ); ?></td>
                    <td><?php echo esc_html( $v->fecha ); ?></td>
                    <td><?php echo esc_html( $v->habitacion ); ?></td>
                    <td><?php echo esc_html( $v->cliente_nombre ); ?></td>
                    <td><?php echo esc_html( number_format( floatval($v->total), 0, ',', '.' ) ); ?></td>
                    <td>
                        <a class="button button-primary" href="<?php echo esc_url($url_con); ?>">Consolidado</a>
                        <a class="button" href="<?php echo esc_url($url_h); ?>">Hotel</a>
                        <a class="button" href="<?php echo esc_url($url_r); ?>">Restaurant</a>
                        <a class="button" href="<?php echo esc_url($url_l); ?>">Lavandería</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p style="margin-top:10px;color:#555;">
            Tip: Abre un voucher y usa <strong>Imprimir → Guardar como PDF</strong> para enviarlo por correo/WhatsApp.
        </p>
    <?php endif; ?>
</div>
