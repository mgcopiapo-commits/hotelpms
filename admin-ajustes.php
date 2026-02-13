<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<?php
$hotel_nombre    = isset($settings['hotel_nombre']) ? $settings['hotel_nombre'] : 'Hotel Del Rey';
$hotel_rut       = isset($settings['hotel_rut']) ? $settings['hotel_rut'] : '';
$hotel_direccion = isset($settings['hotel_direccion']) ? $settings['hotel_direccion'] : '';
$hotel_telefono  = isset($settings['hotel_telefono']) ? $settings['hotel_telefono'] : '';
$hotel_email     = isset($settings['hotel_email']) ? $settings['hotel_email'] : '';
$hotel_logo_url  = isset($settings['hotel_logo_url']) ? $settings['hotel_logo_url'] : '';
$voucher_footer  = isset($settings['voucher_footer']) ? $settings['voucher_footer'] : '';
?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap">
        <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a>
    </p>
    
    <h1>Ajustes Hotel Del Rey PMS</h1>
    <p>Configura los datos del hotel que se usan en el encabezado y pie de los vouchers y en el dashboard.</p>

    <form method="post">
        <?php wp_nonce_field( 'guardar_hdr_pms_settings', 'hdr_pms_settings_nonce' ); ?>

        <table class="form-table">
            <tr>
                <th><label for="hotel_nombre">Nombre del hotel</label></th>
                <td><input type="text" name="hotel_nombre" id="hotel_nombre" value="<?php echo esc_attr($hotel_nombre); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="hotel_rut">RUT</label></th>
                <td><input type="text" name="hotel_rut" id="hotel_rut" value="<?php echo esc_attr($hotel_rut); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="hotel_direccion">Dirección</label></th>
                <td><input type="text" name="hotel_direccion" id="hotel_direccion" value="<?php echo esc_attr($hotel_direccion); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="hotel_telefono">Teléfono</label></th>
                <td><input type="text" name="hotel_telefono" id="hotel_telefono" value="<?php echo esc_attr($hotel_telefono); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="hotel_email">Email</label></th>
                <td><input type="email" name="hotel_email" id="hotel_email" value="<?php echo esc_attr($hotel_email); ?>" class="regular-text"></td>
            </tr>
            <tr>
                <th><label for="hotel_logo_url">Logo (URL)</label></th>
                <td>
                    <input type="text" name="hotel_logo_url" id="hotel_logo_url" value="<?php echo esc_attr($hotel_logo_url); ?>" class="regular-text">
                    <p class="description">Sube el logo a la Mediateca y pega aquí la URL de la imagen.</p>
                </td>
            </tr>
            <tr>
                <th><label for="voucher_footer">Pie del voucher</label></th>
                <td>
                    <textarea name="voucher_footer" id="voucher_footer" rows="4" cols="50"><?php echo esc_textarea($voucher_footer); ?></textarea>
                    <p class="description">Ej: &quot;Gracias por su preferencia. Atención 24/7. www.hoteldelrey.cl&quot;</p>
                </td>
            </tr>
        </table>

        <p>
            <button type="submit" class="button button-primary">Guardar ajustes</button>
            <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary">Cancelar y volver</a>
        </p>
    </form>
</div>