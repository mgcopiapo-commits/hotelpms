<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Reservas</h1>

    <p><a href="<?php echo admin_url('admin.php?page=hotel-del-rey-reservas&action=add'); ?>" class="button">➕ Añadir nueva reserva</a></p>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hab.</th>
                <th>Cliente</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Noches</th>
                <th>Personas</th>
                <th>Total</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ( ! empty( $reservas ) ) : ?>
            <?php foreach ( $reservas as $r ) : ?>
                <tr>
                    <td><?php echo esc_html( $r->id ); ?></td>
                    <td>
                        <?php
                        $hab_txt = $r->numero_habitacion ? $r->numero_habitacion : $r->habitacion;
                        echo esc_html( $hab_txt );
                        ?>
                    </td>
                    <td>
                        <?php echo esc_html( $r->cliente_nombre ); ?>
                        <?php if ( isset($r->cantidad_personas) && $r->cantidad_personas > 1 ) : ?>
                            <br><small style="color:#666;">(+<?php echo $r->cantidad_personas - 1; ?> acompañante<?php echo $r->cantidad_personas > 2 ? 's' : ''; ?>)</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo esc_html( $r->checkin ); ?></td>
                    <td><?php echo esc_html( $r->checkout ); ?></td>
                    <td><?php echo esc_html( $r->noches ); ?></td>
                    <td>
                        <?php echo esc_html( $r->cantidad_personas ); ?>
                        <?php if ( isset($r->nombres_acompanantes) && !empty($r->nombres_acompanantes) ) : ?>
                            <span title="<?php echo esc_attr($r->nombres_acompanantes); ?>">📝</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo esc_html( number_format( $r->total, 0, ',', '.' ) ); ?></td>
                    <td>
                        <span class="estado-badge estado-<?php echo esc_attr($r->estado); ?>">
                            <?php echo esc_html( ucfirst($r->estado) ); ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:5px; flex-wrap:wrap;">
                            <a class="button button-small" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-reservas&action=edit&id=' . $r->id ), 'editar_reserva_' . $r->id ); ?>">✏️ Editar</a>
                            <a class="button button-small" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-reservas&action=delete&id=' . $r->id ), 'eliminar_reserva_' . $r->id ); ?>" onclick="return confirm('¿Eliminar esta reserva?');">🗑️ Eliminar</a>
                            <a class="button button-small" target="_blank" href="<?php echo admin_url('admin.php?page=hotel-del-rey-voucher&id=' . $r->id ); ?>">🧾 Voucher</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="10" style="text-align:center; padding:30px;">
                    <p>No hay reservas registradas.</p>
                    <p><a href="<?php echo admin_url('admin.php?page=hotel-del-rey-reservas&action=add'); ?>" class="button">➕ Crear primera reserva</a></p>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<style>
.estado-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    color: white;
    display: inline-block;
}
.estado-pendiente { background-color: #1a5fb4; }
.estado-checkin { background-color: #26a269; }
.estado-checkout { background-color: #ae7b03; }
.estado-cancelada { background-color: #c01c28; }
.estado-bloqueada { background-color: #5e5c64; }
.button-small {
    padding: 3px 8px !important;
    font-size: 12px !important;
}
</style>