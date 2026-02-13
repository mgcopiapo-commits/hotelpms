<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <?php if ( isset($hdr_notice) && is_array($hdr_notice) && ! empty($hdr_notice['msg']) ) : ?>
        <div class="notice notice-<?php echo esc_attr($hdr_notice['type'] === 'success' ? 'success' : 'error'); ?>"><p><?php echo esc_html($hdr_notice['msg']); ?></p></div>
    <?php endif; ?>

    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Habitaciones</h1>

    <p><a href="<?php echo admin_url('admin.php?page=hotel-del-rey-habitaciones&action=add'); ?>" class="button">Añadir habitación</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Número</th>
                <th>Piso</th>
                <th>Tipo</th>
                <th>Capacidad</th>
                <th>Personalizada</th>
                <th>Estado</th>
                <th>Precio base</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ( ! empty( $habitaciones ) ) : ?>
            <?php foreach ( $habitaciones as $h ) : ?>
                <tr>
                    <td><?php echo esc_html( $h->id ); ?></td>
                    <td><?php echo esc_html( $h->numero ); ?></td>
                    <td><?php echo esc_html( $h->piso ); ?></td>
                    <td><?php echo esc_html( $h->tipo ); ?></td>
                    <td><?php echo esc_html( $h->capacidad ); ?></td>
                    <td><?php echo $h->personalizada ? 'Sí' : 'No'; ?></td>
                    <td><?php echo esc_html( $h->estado ); ?></td>
                    <td><?php echo esc_html( number_format( $h->precio_base, 0, ',', '.' ) ); ?></td>
                    <td>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-habitaciones&action=edit&id=' . $h->id ), 'editar_habitacion_' . $h->id ); ?>">Editar</a>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-habitaciones&action=delete&id=' . $h->id ), 'eliminar_habitacion_' . $h->id ); ?>" onclick="return confirm('¿Eliminar esta habitación?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr><td colspan="9">No hay habitaciones definidas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
