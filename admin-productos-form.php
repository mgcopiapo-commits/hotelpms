<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <?php $editando = ! empty( $producto_actual ); ?>
    <h1><?php echo $editando ? 'Editar producto / servicio' : 'Nuevo producto / servicio'; ?></h1>

    <form method="post">
        <?php wp_nonce_field( 'guardar_producto', 'hdr_producto_nonce' ); ?>
        <?php if ( $editando ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr( $producto_actual->id ); ?>">
        <?php endif; ?>

        <?php $categoria_actual = $editando ? $producto_actual->categoria : 'Hotel'; ?>

        <table class="form-table">
            <tr>
                <th><label for="nombre">Nombre</label></th>
                <td><input type="text" name="nombre" id="nombre" value="<?php echo $editando ? esc_attr( $producto_actual->nombre ) : ''; ?>" required></td>
            </tr>
            <tr>
                <th><label for="categoria">Categoría</label></th>
                <td>
                    <select name="categoria" id="categoria">
                        <option value="Hotel" <?php selected( $categoria_actual, 'Hotel' ); ?>>Hotel</option>
                        <option value="Lavanderia" <?php selected( $categoria_actual, 'Lavanderia' ); ?>>Lavandería</option>
                        <option value="Restaurant" <?php selected( $categoria_actual, 'Restaurant' ); ?>>Restaurant</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="precio">Precio (con IVA incluido)</label></th>
                <td><input type="number" name="precio" id="precio" step="100" value="<?php echo $editando ? esc_attr( $producto_actual->precio ) : '0'; ?>" required></td>
            </tr>
            <tr>
                <th><label for="descripcion">Descripción</label></th>
                <td><textarea name="descripcion" id="descripcion"><?php echo $editando ? esc_textarea( $producto_actual->descripcion ) : ''; ?></textarea></td>
            </tr>
            <tr>
                <th><label for="activo">Activo</label></th>
                <td>
                    <label>
                        <input type="checkbox" name="activo" id="activo" value="1" <?php checked( $editando ? $producto_actual->activo : 1, 1 ); ?>>
                        Disponible para órdenes
                    </label>
                </td>
            </tr>
        </table>

        <p><button type="submit" class="button button-primary">Guardar</button></p>
    </form>
</div>
