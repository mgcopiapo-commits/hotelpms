<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <?php if ( isset($hdr_notice) && is_array($hdr_notice) && ! empty($hdr_notice['msg']) ) : ?>
        <div class="notice notice-<?php echo esc_attr($hdr_notice['type'] === 'success' ? 'success' : 'error'); ?>"><p><?php echo esc_html($hdr_notice['msg']); ?></p></div>
    <?php endif; ?>

    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Clientes</h1>

    <div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="<?php echo admin_url('admin.php?page=hotel-del-rey-clientes&action=add'); ?>" class="button button-primary">➕ Añadir cliente</a>
        
        <button type="button" class="button" onclick="document.getElementById('importar-clientes-modal').style.display='block'">📥 Importar desde Excel/CSV</button>
        
        <a href="<?php echo admin_url('admin-ajax.php?action=hdr_export_clientes_excel&nonce=' . wp_create_nonce('hdr_import_export_nonce')); ?>" class="button">📤 Exportar a Excel</a>
        
        <button type="button" class="button" onclick="document.getElementById('importar-manual-modal').style.display='block'">📝 Importar manualmente</button>
    </div>

    <!-- Filtros de búsqueda -->
    <form method="get" style="margin-top:10px;margin-bottom:20px; background:#f5f5f5; padding:15px; border-radius:5px;">
        <input type="hidden" name="page" value="hotel-del-rey-clientes">
        <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
            <div>
                <label><strong>Tipo:</strong>
                    <select name="tipo_filtro" style="margin-left:5px;">
                        <option value="">Todos</option>
                        <option value="persona" <?php selected( isset($_GET['tipo_filtro']) ? $_GET['tipo_filtro'] : '', 'persona' ); ?>>Personas</option>
                        <option value="empresa" <?php selected( isset($_GET['tipo_filtro']) ? $_GET['tipo_filtro'] : '', 'empresa' ); ?>>Empresas</option>
                    </select>
                </label>
            </div>
            
            <div style="flex-grow:1;">
                <label><strong>Buscar:</strong>
                    <input type="text" name="s" value="<?php echo isset($_GET['s']) ? esc_attr($_GET['s']) : ''; ?>" 
                           placeholder="Nombre, RUT, Email, Teléfono..." 
                           style="width:300px; max-width:100%; margin-left:5px;">
                </label>
            </div>
            
            <div>
                <button type="submit" class="button button-primary">🔍 Filtrar</button>
                <a href="<?php echo admin_url('admin.php?page=hotel-del-rey-clientes'); ?>" class="button">🔄 Limpiar</a>
            </div>
        </div>
    </form>

    <!-- Modal para importar desde Excel -->
    <div id="importar-clientes-modal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fff; margin:5% auto; padding:20px; border-radius:8px; width:80%; max-width:600px;">
            <h2>📥 Importar clientes desde Excel/CSV</h2>
            <p>Selecciona un archivo Excel o CSV con los siguientes campos (en orden):</p>
            <ul style="list-style-type: disc; margin-left:20px;">
                <li><strong>Tipo</strong> (persona/empresa)</li>
                <li><strong>Nombre</strong></li>
                <li><strong>Apellido</strong> (solo para personas)</li>
                <li><strong>Razón Social</strong> (solo para empresas)</li>
                <li><strong>RUT</strong></li>
                <li><strong>Email</strong></li>
                <li><strong>Teléfono</strong></li>
                <li><strong>Dirección</strong> (opcional)</li>
                <li><strong>Ciudad</strong> (opcional)</li>
            </ul>
            
            <form id="importar-excel-form" method="post" enctype="multipart/form-data" style="margin-top:20px;">
                <?php wp_nonce_field('hdr_import_excel', 'hdr_import_excel_nonce'); ?>
                <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" required>
                
                <div style="margin-top:20px; display:flex; gap:10px;">
                    <button type="submit" class="button button-primary">Importar</button>
                    <button type="button" class="button" onclick="document.getElementById('importar-clientes-modal').style.display='none'">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal para importar manualmente -->
    <div id="importar-manual-modal" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5);">
        <div style="background-color:#fff; margin:5% auto; padding:20px; border-radius:8px; width:80%; max-width:800px;">
            <h2>📝 Importar clientes manualmente</h2>
            <p>Pega los datos de tus clientes (uno por línea) en el siguiente formato:</p>
            <pre style="background:#f5f5f5; padding:10px; border-radius:5px; margin:10px 0;">
Tipo,Nombre,Apellido/RazónSocial,RUT,Email,Teléfono
persona,Juan,Pérez,12.345.678-9,juan@email.com,+56912345678
empresa,Empresa SA,Razón Social SA,76.543.210-1,empresa@email.com,+56987654321
persona,María,González,23.456.789-0,maria@email.com,+56923456789
            </pre>
            
            <form method="post">
                <?php wp_nonce_field('importar_clientes', 'hdr_import_clientes_nonce'); ?>
                <textarea name="clientes_import" rows="10" style="width:100%; margin:10px 0;" 
                          placeholder="Pega aquí tus datos..."></textarea>
                
                <div style="margin-top:20px; display:flex; gap:10px;">
                    <button type="submit" name="hdr_import_clientes" class="button button-primary">Importar</button>
                    <button type="button" class="button" onclick="document.getElementById('importar-manual-modal').style.display='none'">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <table class="widefat striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Nombre / Razón social</th>
                <th>RUT</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if ( ! empty( $clientes ) ) : ?>
            <?php foreach ( $clientes as $c ) : ?>
                <tr>
                    <td><?php echo esc_html( $c->id ); ?></td>
                    <td>
                        <span class="estado-badge <?php echo $c->tipo === 'empresa' ? 'estado-checkin' : 'estado-pendiente'; ?>">
                            <?php echo esc_html( ucfirst( $c->tipo ) ); ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $label = $c->tipo === 'empresa'
                            ? ( $c->razon_social !== '' ? $c->razon_social : $c->nombre )
                            : trim( $c->nombre . ' ' . $c->apellido );
                        echo esc_html( $label );
                        ?>
                        <?php if ( ! empty( $c->notas ) ) : ?>
                            <br><small style="color:#666;"><?php echo esc_html( substr( $c->notas, 0, 50 ) ); ?>...</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo esc_html( $c->rut ); ?></td>
                    <td><?php echo esc_html( $c->email ); ?></td>
                    <td><?php echo esc_html( $c->telefono ); ?></td>
                    <td><?php echo esc_html( $c->ciudad ); ?></td>
                    <td>
                        <div style="display:flex; gap:5px; flex-wrap:wrap;">
                            <a class="button button-small" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-clientes&action=edit&id=' . $c->id ), 'editar_cliente_' . $c->id ); ?>">✏️ Editar</a>
                            <a class="button button-small" href="<?php echo wp_nonce_url( admin_url('admin.php?page=hotel-del-rey-clientes&action=delete&id=' . $c->id ), 'eliminar_cliente_' . $c->id ); ?>" onclick="return confirm('¿Eliminar este cliente?');">🗑️ Eliminar</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="8" style="text-align:center; padding:30px;">
                    <p>No hay clientes registrados.</p>
                    <p><a href="<?php echo admin_url('admin.php?page=hotel-del-rey-clientes&action=add'); ?>" class="button">➕ Añadir tu primer cliente</a></p>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <strong>Total: <?php echo count($clientes); ?> cliente(s)</strong>
                        </div>
                        <div>
                            <?php 
                            $personas = array_filter($clientes, function($c) { return $c->tipo === 'persona'; });
                            $empresas = array_filter($clientes, function($c) { return $c->tipo === 'empresa'; });
                            ?>
                            <small>Personas: <?php echo count($personas); ?> | Empresas: <?php echo count($empresas); ?></small>
                        </div>
                    </div>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

<style>
.estado-badge {
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: bold;
    display: inline-block;
}
.button-small {
    padding: 3px 8px !important;
    font-size: 12px !important;
}
</style>

<script>
// Cerrar modales al hacer clic fuera
window.onclick = function(event) {
    if (event.target.id === 'importar-clientes-modal' || event.target.id === 'importar-manual-modal') {
        event.target.style.display = 'none';
    }
}

// Formulario de importación Excel
document.getElementById('importar-excel-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(hdr_ajax.ajax_url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('✅ ' + data.data.message);
            document.getElementById('importar-clientes-modal').style.display = 'none';
            location.reload();
        } else {
            alert('❌ Error: ' + data.data);
        }
    })
    .catch(error => {
        alert('❌ Error en la importación: ' + error.message);
    });
});
</script>