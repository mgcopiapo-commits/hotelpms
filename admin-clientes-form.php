<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <?php if ( isset($hdr_notice) && is_array($hdr_notice) && ! empty($hdr_notice['msg']) ) : ?>
        <div class="notice notice-<?php echo esc_attr($hdr_notice['type'] === 'success' ? 'success' : 'error'); ?>"><p><?php echo esc_html($hdr_notice['msg']); ?></p></div>
    <?php endif; ?>

    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <?php $editando = ! empty( $cliente_actual ); ?>
    <h1><?php echo $editando ? 'Editar cliente' : 'Nuevo cliente'; ?></h1>

    <form method="post">
        <?php wp_nonce_field( 'guardar_cliente', 'hdr_cliente_nonce' ); ?>
        <?php if ( $editando ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr( $cliente_actual->id ); ?>">
        <?php endif; ?>

        <?php
        $tipo_actual = $editando ? $cliente_actual->tipo : 'persona';
        ?>

        <table class="form-table">
            <tr>
                <th><label for="tipo">Tipo</label></th>
                <td>
                    <select name="tipo" id="tipo">
                        <option value="persona" <?php selected( $tipo_actual, 'persona' ); ?>>Persona</option>
                        <option value="empresa" <?php selected( $tipo_actual, 'empresa' ); ?>>Empresa</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="nombre">Nombre</label></th>
                <td>
                    <input type="text" name="nombre" id="nombre" value="<?php echo $editando ? esc_attr( $cliente_actual->nombre ) : ''; ?>">
                    <p class="description" style="margin:6px 0 0;">Obligatorio solo si el cliente es <strong>Persona</strong>.</p>
                </td>
            </tr>
            <tr>
                <th><label for="apellido">Apellido</label></th>
                <td><input type="text" name="apellido" id="apellido" value="<?php echo $editando ? esc_attr( $cliente_actual->apellido ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="razon_social">Razón social</label></th>
                <td>
                    <input type="text" name="razon_social" id="razon_social" value="<?php echo $editando ? esc_attr( $cliente_actual->razon_social ) : ''; ?>">
                    <p class="description" style="margin:6px 0 0;">Obligatorio solo si el cliente es <strong>Empresa</strong>.</p>
                </td>
            </tr>
            <tr>
                <th><label for="rut">RUT</label></th>
                <td><input type="text" name="rut" id="rut" value="<?php echo $editando ? esc_attr( $cliente_actual->rut ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="giro">Giro</label></th>
                <td><input type="text" name="giro" id="giro" value="<?php echo $editando ? esc_attr( $cliente_actual->giro ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="email">Email</label></th>
                <td><input type="email" name="email" id="email" value="<?php echo $editando ? esc_attr( $cliente_actual->email ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="telefono">Teléfono</label></th>
                <td><input type="text" name="telefono" id="telefono" value="<?php echo $editando ? esc_attr( $cliente_actual->telefono ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="direccion">Dirección</label></th>
                <td><input type="text" name="direccion" id="direccion" value="<?php echo $editando ? esc_attr( $cliente_actual->direccion ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="ciudad">Ciudad</label></th>
                <td><input type="text" name="ciudad" id="ciudad" value="<?php echo $editando ? esc_attr( $cliente_actual->ciudad ) : ''; ?>"></td>
            </tr>
            <tr>
                <th><label for="notas">Notas</label></th>
                <td><textarea name="notas" id="notas"><?php echo $editando ? esc_textarea( $cliente_actual->notas ) : ''; ?></textarea></td>
            </tr>
        </table>

        <p><button type="submit" class="button button-primary">Guardar</button></p>
    </form>

    <script>
    (function(){
        var tipo = document.getElementById('tipo');
        var nombre = document.getElementById('nombre');
        var apellido = document.getElementById('apellido');
        var razon = document.getElementById('razon_social');

        function applyRules(){
            var t = tipo ? tipo.value : 'persona';
            if (!nombre || !razon) return;

            if (t === 'empresa') {
                // Empresa: razón social obligatoria, nombre/apellido opcionales
                razon.setAttribute('required','required');
                nombre.removeAttribute('required');
                if (apellido) apellido.removeAttribute('required');
            } else {
                // Persona: nombre obligatorio, razón social opcional
                nombre.setAttribute('required','required');
                razon.removeAttribute('required');
            }
        }

        if (tipo) tipo.addEventListener('change', applyRules);
        applyRules();
    })();
    </script>
</div>
