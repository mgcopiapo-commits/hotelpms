<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Productos y servicios (máx. 200)</h1>

    <p>
        <a href="<?php echo admin_url('admin.php?page=hotel-del-rey-productos&action=add'); ?>" class="button">Añadir producto</a>
    </p>

    <form method="get" style="margin-top:10px;margin-bottom:10px;">
        <input type="hidden" name="page" value="hotel-del-rey-productos">
        <label>Categoría:
            <select name="categoria">
                <option value="">Todas</option>
                <option value="Hotel" <?php selected( isset($_GET['categoria']) ? $_GET['categoria'] : '', 'Hotel' ); ?>>Hotel</option>
                <option value="Lavanderia" <?php selected( isset($_GET['categoria']) ? $_GET['categoria'] : '', 'Lavanderia' ); ?>>Lavandería</option>
                <option value="Restaurant" <?php selected( isset($_GET['categoria']) ? $_GET['categoria'] : '', 'Restaurant' ); ?>>Restaurant</option>
            </select>
        </label>
        &nbsp;
        <label>Buscar:
            <input type="text" name="s" value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>" placeholder="Nombre">
        </label>
        &nbsp;
        <button class="button">Filtrar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Nombre</th>
                <th>Precio (IVA incl.)</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ( ! empty( $productos ) ) : ?>
            <?php foreach ( $productos as $p ) : ?>
                <tr>
                    <td><?php echo esc_html( $p->id ); ?></td>
                    <td><?php echo esc_html( $p->categoria ); ?></td>
                    <td><?php echo esc_html( $p->nombre ); ?></td>
                    <td><?php echo esc_html( number_format( $p->precio, 0, ',', '.' ) ); ?></td>
                    <td><?php echo $p->activo ? 'Sí' : 'No'; ?></td>
                    <td>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-productos&action=edit&id=' . $p->id ), 'editar_producto_' . $p->id ); ?>">Editar</a>
                        <a class="button" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-productos&action=delete&id=' . $p->id ), 'eliminar_producto_' . $p->id ); ?>" onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr><td colspan="6">No hay productos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
