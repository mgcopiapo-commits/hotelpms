<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Órdenes / Consumos (lista compacta)</h1>

    <p>
        <a href="<?php echo admin_url('admin.php?page=hotel-del-rey-ordenes&action=add'); ?>" class="button">Crear nueva orden</a>
    </p>

    <form method="get" style="margin-top:10px;margin-bottom:10px;">
        <input type="hidden" name="page" value="hotel-del-rey-ordenes">
        <label>Buscar:
            <input type="text" name="s" value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>" placeholder="Nombre huésped / Habitación">
        </label>
        &nbsp;
        <label>Estado:
            <select name="estado">
                <option value="">Todos</option>
                <option value="abierta" <?php selected( isset($_GET['estado']) ? $_GET['estado'] : '', 'abierta' ); ?>>Abierta</option>
                <option value="cerrada" <?php selected( isset($_GET['estado']) ? $_GET['estado'] : '', 'cerrada' ); ?>>Cerrada</option>
                <option value="anulada" <?php selected( isset($_GET['estado']) ? $_GET['estado'] : '', 'anulada' ); ?>>Anulada</option>
            </select>
        </label>
        &nbsp;
        <label>Desde:
            <input type="date" name="desde" value="<?php echo isset($_GET['desde']) ? esc_attr($_GET['desde']) : ''; ?>">
        </label>
        &nbsp;
        <label>Hasta:
            <input type="date" name="hasta" value="<?php echo isset($_GET['hasta']) ? esc_attr($_GET['hasta']) : ''; ?>">
        </label>
        &nbsp;
        <button class="button">Filtrar</button>
    </form>

    <p style="font-size:12px;color:#555;">Por defecto se muestran solo las últimas 60 órdenes de los últimos 30 días.</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Hab.</th>
                <th>Cliente</th>
                <th>Estado</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ( ! empty( $ordenes ) ) : ?>
            <?php foreach ( $ordenes as $o ) : ?>
                <tr>
                    <td><?php echo esc_html( $o->id ); ?></td>
                    <td><?php echo esc_html( $o->fecha ); ?></td>
                    <td><?php echo esc_html( $o->habitacion ); ?></td>
                    <td><?php echo esc_html( $o->cliente_nombre ); ?></td>
                    <td><?php echo esc_html( ucfirst( $o->estado ) ); ?></td>
                    <td><?php echo esc_html( number_format( $o->total, 0, ',', '.' ) ); ?></td>
                    <td>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-ordenes&action=edit&id=' . $o->id ), 'editar_orden_' . $o->id ); ?>">Editar</a>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-ordenes&action=delete&id=' . $o->id ), 'eliminar_orden_' . $o->id ); ?>" onclick="return confirm('¿Eliminar esta orden y sus ítems?');">Eliminar</a>
                        <a class="button" target="_blank" href="<?php echo admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . $o->id . '&emitir=1'); ?>">Voucher</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr><td colspan="7">No hay órdenes registradas con los filtros actuales.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
