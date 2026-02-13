<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <?php if ( isset($hdr_notice) && is_array($hdr_notice) && ! empty($hdr_notice['msg']) ) : ?>
        <div class="notice notice-<?php echo esc_attr($hdr_notice['type'] === 'success' ? 'success' : 'error'); ?>"><p><?php echo esc_html($hdr_notice['msg']); ?></p></div>
    <?php endif; ?>

    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <?php $editando = ! empty( $habitacion_actual ); ?>
    <h1><?php echo $editando ? 'Editar habitación' : 'Nueva habitación'; ?></h1>

    <form method="post">
        <?php wp_nonce_field( 'guardar_habitacion', 'hdr_habitacion_nonce' ); ?>
        <?php if ( $editando ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr( $habitacion_actual->id ); ?>">
        <?php endif; ?>

        <table class="form-table">
            <tr>
                <th><label for="numero">Número</label></th>
                <td><input type="text" name="numero" id="numero" value="<?php echo $editando ? esc_attr( $habitacion_actual->numero ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th><label for="piso">Piso</label></th>
                <td><input type="text" name="piso" id="piso" value="<?php echo $editando ? esc_attr( $habitacion_actual->piso ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th><label for="tipo">Tipo</label></th>
                <td>
                    <?php
                    $tipos = array( 'Single', 'Single Especial', 'Matrimonial', 'Doble', 'Triple', 'Personalizada' );
                    $tipo_actual = $editando ? $habitacion_actual->tipo : 'Single';
                    ?>
                    <select name="tipo" id="tipo">
                        <?php foreach ( $tipos as $t ) : ?>
                            <option value="<?php echo esc_attr( $t ); ?>" <?php selected( $tipo_actual, $t ); ?>>
                                <?php echo esc_html( $t ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="capacidad">Capacidad</label></th>
                <td><input type="number" name="capacidad" id="capacidad" min="1" value="<?php echo $editando ? esc_attr( $habitacion_actual->capacidad ) : '2'; ?>" required></td>
            </tr>
            <tr>
                <th><label for="precio_base">Precio base</label></th>
                <td><input type="number" name="precio_base" id="precio_base" step="1000" value="<?php echo $editando ? esc_attr( $habitacion_actual->precio_base ) : '0'; ?>"></td>
            </tr>
            <tr>
                <th><label for="personalizada">Personalizada</label></th>
                <td>
                    <label>
                        <input type="checkbox" name="personalizada" id="personalizada" value="1" <?php checked( $editando ? $habitacion_actual->personalizada : 0, 1 ); ?>>
                        Esta habitación es especial / configurable
                    </label>
                </td>
            </tr>
            <tr>
                <th><label for="estado">Estado</label></th>
                <td>
                    <?php
                    $estados = array( 'libre', 'ocupada', 'limpieza', 'mantenimiento' );
                    $estado_actual = $editando ? $habitacion_actual->estado : 'libre';
                    ?>
                    <select name="estado" id="estado">
                        <?php foreach ( $estados as $e ) : ?>
                            <option value="<?php echo esc_attr( $e ); ?>" <?php selected( $estado_actual, $e ); ?>>
                                <?php echo esc_html( ucfirst( $e ) ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="notas">Notas</label></th>
                <td>
                    <textarea name="notas" id="notas"><?php echo $editando ? esc_textarea( $habitacion_actual->notas ) : ''; ?></textarea>
                </td>
            </tr>
        </table>

        <p><button type="submit" class="button button-primary">Guardar</button></p>
    </form>
</div>
