<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<?php
// Variables desde HDR_PMS_Admin::render_voucher():
// $tipo, $voucher_data, $cliente_data, $reserva_data, $items_orden

$settings = get_option( 'hdr_pms_settings', array() );
$hotel_nombre    = ! empty( $settings['hotel_nombre'] ) ? $settings['hotel_nombre'] : 'Hotel Del Rey';
$hotel_rut       = ! empty( $settings['hotel_rut'] ) ? $settings['hotel_rut'] : '';
$hotel_direccion = ! empty( $settings['hotel_direccion'] ) ? $settings['hotel_direccion'] : '';
$hotel_telefono  = ! empty( $settings['hotel_telefono'] ) ? $settings['hotel_telefono'] : '';
$hotel_email     = ! empty( $settings['hotel_email'] ) ? $settings['hotel_email'] : '';
$hotel_logo_url  = ! empty( $settings['hotel_logo_url'] ) ? $settings['hotel_logo_url'] : '';
$voucher_footer  = ! empty( $settings['voucher_footer'] ) ? $settings['voucher_footer'] : '';

$numero_voucher  = ( isset($voucher_data->numero_voucher) && $voucher_data->numero_voucher ) ? $voucher_data->numero_voucher : '';
$fecha_emision   = ( isset($voucher_data->fecha_emision) && $voucher_data->fecha_emision ) ? $voucher_data->fecha_emision : current_time( 'mysql' );
$estado_voucher  = ( isset($voucher_data->estado) && $voucher_data->estado ) ? $voucher_data->estado : 'emitido';

$cliente_nombre   = '';
$cliente_rut      = '';
$cliente_email    = '';
$cliente_telefono = '';
$habitacion_txt   = '';
$total_monto      = 0;
$detalle_items    = array();

if ( $tipo === 'reserva' && ! empty( $voucher_data ) ) {
    $cliente_nombre   = $voucher_data->cliente_nombre;
    $cliente_rut      = isset( $voucher_data->cliente_rut ) ? $voucher_data->cliente_rut : '';
    $cliente_email    = isset( $voucher_data->cliente_email ) ? $voucher_data->cliente_email : '';
    $cliente_telefono = isset( $voucher_data->cliente_telefono ) ? $voucher_data->cliente_telefono : '';
    $habitacion_txt   = $voucher_data->numero_habitacion ? $voucher_data->numero_habitacion : $voucher_data->habitacion;
    $total_monto      = $voucher_data->total;
} elseif ( $tipo === 'orden' && ! empty( $voucher_data ) ) {
    $cliente_nombre   = $voucher_data->cliente_nombre;
    $habitacion_txt   = $voucher_data->habitacion;
    $total_monto      = $voucher_data->total;
    $detalle_items    = ! empty( $items_orden ) ? $items_orden : array();
}
?>
<div class="hdr-voucher-wrapper">
    <!-- CAMBIO AQUÍ: Cambiado a Volver al Dashboard -->
    <p><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button">&larr; Volver al Dashboard</a></p>

    <?php if ( isset($tipo) && $tipo === 'orden' && ! empty($_GET['id']) ) : ?>
        <p style="margin:8px 0;">
            <?php $oid = intval($_GET['id']); ?>
            <a class="button" href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . $oid . '&servicio=consolidado') ); ?>">Voucher Consolidado</a>
            <a class="button" href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . $oid . '&servicio=hotel') ); ?>">Solo Hotel</a>
            <a class="button" href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . $oid . '&servicio=restaurante') ); ?>">Solo Restaurant</a>
            <a class="button" href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-voucher&tipo=orden&id=' . $oid . '&servicio=lavanderia') ); ?>">Solo Lavandería</a>
        </p>
    <?php endif; ?>


    <div class="hdr-voucher">
        <div class="hotel-info">
            <?php if ( $hotel_logo_url ) : ?>
                <div style="margin-bottom:4px;">
                    <img src="<?php echo esc_url( $hotel_logo_url ); ?>" style="max-width:60px;height:auto;" alt="Logo">
                </div>
            <?php endif; ?>
            <div><strong><?php echo esc_html( strtoupper( $hotel_nombre ) ); ?></strong></div>
            <?php if ( $hotel_rut ) : ?><div>RUT: <?php echo esc_html( $hotel_rut ); ?></div><?php endif; ?>
            <?php if ( $hotel_direccion ) : ?><div><?php echo esc_html( $hotel_direccion ); ?></div><?php endif; ?>
            <?php if ( $hotel_telefono ) : ?><div>Tel: <?php echo esc_html( $hotel_telefono ); ?></div><?php endif; ?>
            <?php if ( $hotel_email ) : ?><div><?php echo esc_html( $hotel_email ); ?></div><?php endif; ?>
        </div>

        <div class="line"></div>

        <table>
            <tr>
                <td>Voucher N°:</td>
                <td style="text-align:right;"><?php echo esc_html( $numero_voucher ? $numero_voucher : 'S/N' ); ?></td>
            </tr>
            <tr>
                <td>Fecha emisión:</td>
                <td style="text-align:right;"><?php echo esc_html( date_i18n( 'd-m-Y H:i', strtotime( $fecha_emision ) ) ); ?></td>
            </tr>
            <tr>
                <td>Tipo:</td>
                <td style="text-align:right;"><?php echo esc_html( $tipo === 'orden' ? 'Orden / Consumo' : 'Reserva' ); ?></td>
            </tr>
            <tr>
                <td>Estado:</td>
                <td style="text-align:right;"><?php echo esc_html( ucfirst( $estado_voucher ) ); ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <table>
            <tr>
                <td colspan="2"><strong>Datos del huésped</strong></td>
            </tr>
            <tr>
                <td>Nombre:</td>
                <td style="text-align:right;"><?php echo esc_html( $cliente_nombre ); ?></td>
            </tr>
            <?php if ( $cliente_rut ) : ?>
            <tr>
                <td>RUT:</td>
                <td style="text-align:right;"><?php echo esc_html( $cliente_rut ); ?></td>
            </tr>
            <?php endif; ?>
            <?php if ( $cliente_email ) : ?>
            <tr>
                <td>Email:</td>
                <td style="text-align:right;"><?php echo esc_html( $cliente_email ); ?></td>
            </tr>
            <?php endif; ?>
            <?php if ( $cliente_telefono ) : ?>
            <tr>
                <td>Teléfono:</td>
                <td style="text-align:right;"><?php echo esc_html( $cliente_telefono ); ?></td>
            </tr>
            <?php endif; ?>
            <tr>
                <td>Habitación:</td>
                <td style="text-align:right;"><?php echo esc_html( $habitacion_txt ); ?></td>
            </tr>
        </table>

        <?php if ( $tipo === 'orden' ) : ?>
            <div class="line"></div>
            <table>
                <tr>
                    <th style="text-align:left;"><?php echo (isset($is_consolidado) && $is_consolidado) ? 'Servicio' : 'Categoría'; ?></th>
                    <th style="text-align:left;">Producto / Servicio</th>
                    <th style="text-align:right;">Cant.</th>
                    <th style="text-align:right;">P. unitario</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
                <?php if ( ! empty( $detalle_items ) ) : ?>
                    <?php foreach ( $detalle_items as $it ) : ?>
                        <tr>
                            <td><?php echo esc_html( (isset($it->servicio_normalizado) && $it->servicio_normalizado) ? $it->servicio_normalizado : $it->categoria ); ?></td>
                            <td><?php echo esc_html( $it->nombre_producto ); ?></td>
                            <td style="text-align:right;"><?php echo esc_html( $it->cantidad ); ?></td>
                            <td style="text-align:right;">$<?php echo esc_html( number_format( $it->precio_unitario, 0, ',', '.' ) ); ?></td>
                            <td style="text-align:right;">$<?php echo esc_html( number_format( $it->subtotal, 0, ',', '.' ) ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5">Sin ítems asociados.</td></tr>
                <?php endif; ?>
            </table>
        <?php endif; ?>

        <div class="line"></div>

        <div class="totales">
            <table>
<?php if ( isset($is_consolidado) && $is_consolidado && isset($totales_servicio) && is_array($totales_servicio) ) : ?>
                <tr>
                    <td>Subtotal Hotel:</td>
                    <td style="text-align:right;">$<?php echo esc_html( number_format( floatval($totales_servicio['hotel'] ?? 0), 0, ',', '.' ) ); ?></td>
                </tr>
                <tr>
                    <td>Subtotal Restaurant:</td>
                    <td style="text-align:right;">$<?php echo esc_html( number_format( floatval($totales_servicio['restaurante'] ?? 0), 0, ',', '.' ) ); ?></td>
                </tr>
                <tr>
                    <td>Subtotal Lavandería:</td>
                    <td style="text-align:right;">$<?php echo esc_html( number_format( floatval($totales_servicio['lavanderia'] ?? 0), 0, ',', '.' ) ); ?></td>
                </tr>
                <tr><td colspan="2"><div class="line" style="margin:6px 0;"></div></td></tr>
            <?php endif; ?>
                <tr>
                    <td>Total:</td>
                    <td style="text-align:right;">
                        $<?php echo esc_html( number_format( $total_monto, 0, ',', '.' ) ); ?>
                    </td>
                </tr>
            </table>
        </div>

        <div class="line"></div>

        <div class="firmas">
            <div>__________________________<br>Firma huésped</div>
            <div>__________________________<br>Firma recepción</div>
        </div>

        <?php if ( $voucher_footer ) : ?>
            <div class="line"></div>
            <div style="text-align:center;font-size:11px;margin-top:4px;">
                <?php echo nl2br( esc_html( $voucher_footer ) ); ?>
            </div>
        <?php endif; ?>

        <p style="margin-top:15px;text-align:right;">
            <button class="button" onclick="window.print();return false;">Imprimir</button>
        </p>
    </div>
</div>