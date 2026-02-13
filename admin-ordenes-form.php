<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <?php $editando = ! empty( $orden_actual ); ?>
    <h1><?php echo $editando ? 'Editar orden / consumo' : 'Nueva orden / consumo'; ?></h1>

    <form method="post">
        <?php wp_nonce_field( 'guardar_orden', 'hdr_orden_nonce' ); ?>
        <?php if ( $editando ) : ?>
            <input type="hidden" name="id" value="<?php echo esc_attr( $orden_actual->id ); ?>">
        <?php endif; ?>

        <?php
        $reserva_id_actual = $editando ? intval( $orden_actual->reserva_id ) : 0;
        ?>

        <table class="form-table">
            <tr>
                <th><label for="reserva_id">Reserva activa</label></th>
                <td>
                    <select name="reserva_id" id="reserva_id">
                        <option value="0">-- Sin vincular a reserva --</option>
                        <?php if ( ! empty( $reservas ) ) : ?>
                            <?php foreach ( $reservas as $r ) : ?>
                                <?php 
                                $hab_numero = !empty($r->numero_habitacion) ? $r->numero_habitacion : $r->habitacion;
                                ?>
                                <option value="<?php echo esc_attr( $r->id ); ?>" <?php selected( $reserva_id_actual, $r->id ); ?>
                                        data-habitacion="<?php echo esc_attr( $hab_numero ); ?>"
                                        data-cliente="<?php echo esc_attr( $r->cliente_nombre ); ?>">
                                    <?php echo esc_html( '#' . $r->id . ' - Hab. ' . $hab_numero . ' - ' . $r->cliente_nombre . ' (' . $r->checkin . ' / ' . $r->checkout . ')' ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <p style="margin-top:4px;">Vincula la orden a una reserva para sumarla al voucher final.</p>
                </td>
            </tr>
            <tr>
                <th>Tipo de orden</th>
                <td>
                    <label style="display:inline-flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="orden_externa" id="orden_externa" value="1" <?php checked( $editando && strtoupper($orden_actual->habitacion) === 'EXTERNO' ); ?>>
                        Orden externa (sin habitación / sin alojamiento)
                    </label>
                    <p class="description">Útil para empresas que solo usan <strong>Lavandería</strong> o <strong>Restaurant</strong> (ej: 10 colaciones / lavado de ropa) sin reserva.</p>
                </td>
            </tr>
            <tr>
                <th><label for="habitacion">Habitación</label></th>
                <td>
                    <select name="habitacion" id="habitacion" required>
                        <option value="">-- Seleccionar habitación --</option>
                        <?php if ( ! empty( $habitaciones ) ) : ?>
                            <?php foreach ( $habitaciones as $hab ) : ?>
                                <option value="<?php echo esc_attr( $hab->numero ); ?>" <?php selected( $editando ? $orden_actual->habitacion : '', $hab->numero ); ?>>
                                    <?php echo esc_html( 'Hab. ' . $hab->numero ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <option value="otra">Otra habitación...</option>
                    </select>
                    <input type="text" name="habitacion_manual" id="habitacion_manual" 
                           style="margin-top:5px; display:none;" 
                           placeholder="Escribe el número de habitación" 
                           value="<?php echo $editando ? esc_attr( $orden_actual->habitacion ) : ''; ?>">
                    <p class="description" id="hdr-habitacion-help" style="display:none;">Orden externa: la habitación se marcará como <strong>EXTERNO</strong>.</p>
                </td>
            </tr>
            <tr>
                <th><label for="cliente_nombre">Nombre / Razón social</label></th>
                <td>
                    <select name="cliente_id" id="cliente_id">
                        <option value="0">-- Seleccionar cliente registrado --</option>
                        <?php if ( ! empty( $clientes ) ) : ?>
                            <?php foreach ( $clientes as $c ) : ?>
                                <option value="<?php echo esc_attr( $c->id ); ?>" 
                                        data-nombre="<?php echo esc_attr( $c->nombre_completo ); ?>">
                                    <?php echo esc_html( $c->nombre_completo ); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <input type="text" name="cliente_nombre" id="cliente_nombre" 
                           style="margin-top:5px; width:100%;" 
                           value="<?php echo $editando ? esc_attr( $orden_actual->cliente_nombre ) : ''; ?>" 
                           placeholder="O escribe el nombre manualmente" required>
                </td>
            </tr>
            <tr>
                <th><label for="estado">Estado</label></th>
                <td>
                    <?php
                    $estado_actual = $editando ? $orden_actual->estado : 'abierta';
                    ?>
                    <select name="estado" id="estado">
                        <option value="abierta" <?php selected( $estado_actual, 'abierta' ); ?>>Abierta</option>
                        <option value="cerrada" <?php selected( $estado_actual, 'cerrada' ); ?>>Cerrada</option>
                        <option value="anulada" <?php selected( $estado_actual, 'anulada' ); ?>>Anulada</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="notas">Notas</label></th>
                <td><textarea name="notas" id="notas"><?php echo $editando ? esc_textarea( $orden_actual->notas ) : ''; ?></textarea></td>
            </tr>
        </table>

        <h2>Ítems de la orden</h2>
        <p>Los precios son con IVA incluido.</p>

        <table id="hdr-orden-items" class="widefat">
            <thead>
                <tr>
                    <th>Producto rápido</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php
            if ( ! empty( $items_actuales ) ) :
                foreach ( $items_actuales as $it ) :
            ?>
                <tr>
                    <td>
                        <select class="hdr-prod-select">
                            <option value="">-- Seleccionar --</option>
                            <?php if ( ! empty( $productos ) ) : ?>
                                <?php foreach ( $productos as $p ) : ?>
                                    <option value="<?php echo esc_attr( $p->id ); ?>" data-nombre="<?php echo esc_attr( $p->nombre ); ?>" data-categoria="<?php echo esc_attr( $p->categoria ); ?>" data-precio="<?php echo esc_attr( $p->precio ); ?>" <?php selected( $it->producto_id, $p->id ); ?>>
                                        <?php echo esc_html( $p->categoria . ' - ' . $p->nombre ); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <input type="hidden" name="item_producto_id[]" value="<?php echo esc_attr( $it->producto_id ); ?>" class="hdr-item-producto-id">
                    </td>
                    <td><input type="text" name="item_nombre[]" value="<?php echo esc_attr( $it->nombre_producto ); ?>" class="hdr-item-nombre"></td>
                    <td><input type="text" name="item_categoria[]" value="<?php echo esc_attr( $it->categoria ); ?>" class="hdr-item-categoria"></td>
                    <td><input type="number" name="item_cantidad[]" value="<?php echo esc_attr( $it->cantidad ); ?>" min="1" class="hdr-item-cantidad"></td>
                    <td><input type="number" name="item_precio[]" value="<?php echo esc_attr( $it->precio_unitario ); ?>" step="100" class="hdr-item-precio"></td>
                    <td class="hdr-item-subtotal"><?php echo esc_html( number_format( $it->subtotal, 0, ',', '.' ) ); ?></td>
                    <td><button type="button" class="button hdr-remove-row">&times;</button></td>
                </tr>
            <?php
                endforeach;
            else :
            ?>
                <tr>
                    <td>
                        <select class="hdr-prod-select">
                            <option value="">-- Seleccionar --</option>
                            <?php if ( ! empty( $productos ) ) : ?>
                                <?php foreach ( $productos as $p ) : ?>
                                    <option value="<?php echo esc_attr( $p->id ); ?>" data-nombre="<?php echo esc_attr( $p->nombre ); ?>" data-categoria="<?php echo esc_attr( $p->categoria ); ?>" data-precio="<?php echo esc_attr( $p->precio ); ?>">
                                        <?php echo esc_html( $p->categoria . ' - ' . $p->nombre ); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <input type="hidden" name="item_producto_id[]" value="" class="hdr-item-producto-id">
                    </td>
                    <td><input type="text" name="item_nombre[]" value="" class="hdr-item-nombre"></td>
                    <td><input type="text" name="item_categoria[]" value="" class="hdr-item-categoria"></td>
                    <td><input type="number" name="item_cantidad[]" value="1" min="1" class="hdr-item-cantidad"></td>
                    <td><input type="number" name="item_precio[]" value="0" step="100" class="hdr-item-precio"></td>
                    <td class="hdr-item-subtotal">0</td>
                    <td><button type="button" class="button hdr-remove-row">&times;</button></td>
                </tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7">
                        <button type="button" class="button" id="hdr-add-item">+ Agregar ítem</button>
                    </td>
                </tr>
            </tfoot>
        </table>

        <p style="margin-top:10px;font-weight:bold;">Total orden: $<span id="hdr-orden-total">
            <?php echo $editando ? esc_html( number_format( $orden_actual->total, 0, ',', '.' ) ) : '0'; ?>
        </span></p>

        <p>
            <button type="submit" class="button button-primary">Guardar orden</button>
            <a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-ordenes') ); ?>" class="button button-secondary">Cancelar</a>
        </p>
    </form>
</div>

<script>
(function(){
    // Orden externa: permitir órdenes para empresa sin alojamiento
    const externaChk = document.getElementById('orden_externa');
    const helpHab = document.getElementById('hdr-habitacion-help');

    // Funcionalidad para auto-completar habitación y cliente desde reserva
    const reservaSelect = document.getElementById('reserva_id');
    const habitacionSelect = document.getElementById('habitacion');
    const habitacionManual = document.getElementById('habitacion_manual');
    const clienteSelect = document.getElementById('cliente_id');
    const clienteNombre = document.getElementById('cliente_nombre');

    function aplicarExterna() {
        if (!externaChk || !habitacionSelect || !helpHab) return;
        const externa = externaChk.checked;
        habitacionSelect.required = !externa;
        habitacionSelect.disabled = externa;
        helpHab.style.display = externa ? '' : 'none';
        if (externa) {
            // reset y ocultar manual
            habitacionSelect.value = '';
            habitacionManual.style.display = 'none';
            habitacionManual.value = '';
        }
    }

    if (externaChk) {
        externaChk.addEventListener('change', aplicarExterna);
    }
    
    if (reservaSelect) {
        reservaSelect.addEventListener('change', function() {
            // Si el usuario elige una reserva, desmarcamos externa
            if (externaChk && externaChk.checked && this.value !== '0') {
                externaChk.checked = false;
                aplicarExterna();
            }
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value != '0') {
                // Auto-completar habitación
                const habitacion = selectedOption.getAttribute('data-habitacion');
                if (habitacion) {
                    // Buscar si la habitación existe en el dropdown
                    let encontrada = false;
                    for (let i = 0; i < habitacionSelect.options.length; i++) {
                        if (habitacionSelect.options[i].value === habitacion) {
                            habitacionSelect.value = habitacion;
                            encontrada = true;
                            break;
                        }
                    }
                    
                    if (!encontrada) {
                        habitacionSelect.value = 'otra';
                        habitacionManual.value = habitacion;
                        habitacionManual.style.display = 'block';
                    }
                }
                
                // Auto-completar cliente
                const cliente = selectedOption.getAttribute('data-cliente');
                if (cliente) {
                    clienteNombre.value = cliente;
                }
            }
        });
    }
    
    // Mostrar campo manual para "otra habitación"
    if (habitacionSelect) {
        habitacionSelect.addEventListener('change', function() {
            if (this.value === 'otra') {
                habitacionManual.style.display = 'block';
                habitacionManual.focus();
            } else {
                habitacionManual.style.display = 'none';
                habitacionManual.value = '';
            }
        });
    }

    // Estado inicial
    aplicarExterna();
    
    // Auto-completar nombre desde clientes registrados
    if (clienteSelect && clienteNombre) {
        clienteSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value != '0') {
                const nombre = selectedOption.getAttribute('data-nombre');
                if (nombre) {
                    clienteNombre.value = nombre;
                }
            }
        });
    }
    
    // Calcular total
    function recalcTotal() {
        var total = 0;
        document.querySelectorAll('#hdr-orden-items tbody tr').forEach(function(tr){
            var qtyEl = tr.querySelector('.hdr-item-cantidad');
            var priceEl = tr.querySelector('.hdr-item-precio');
            var subEl = tr.querySelector('.hdr-item-subtotal');
            if (!qtyEl || !priceEl || !subEl) return;
            var qty = parseFloat(qtyEl.value || '0');
            var price = parseFloat(priceEl.value || '0');
            var sub = qty * price;
            if (!isNaN(sub)) {
                total += sub;
                subEl.textContent = sub.toLocaleString('es-CL');
            }
        });
        var totalEl = document.getElementById('hdr-orden-total');
        if (totalEl) {
            totalEl.textContent = total.toLocaleString('es-CL');
        }
    }

    document.addEventListener('change', function(e){
        if (e.target.classList.contains('hdr-item-cantidad') || e.target.classList.contains('hdr-item-precio')) {
            recalcTotal();
        }
        if (e.target.classList.contains('hdr-prod-select')) {
            var select = e.target;
            var tr = select.closest('tr');
            if (!tr) return;
            var opt = select.options[select.selectedIndex];
            if (!opt) return;
            var id = opt.value;
            var nombre = opt.getAttribute('data-nombre') || '';
            var cat = opt.getAttribute('data-categoria') || '';
            var precio = opt.getAttribute('data-precio') || '0';

            tr.querySelector('.hdr-item-producto-id').value = id;
            tr.querySelector('.hdr-item-nombre').value = nombre;
            tr.querySelector('.hdr-item-categoria').value = cat;
            tr.querySelector('.hdr-item-precio').value = precio;

            recalcTotal();
        }
    });

    document.addEventListener('click', function(e){
        if (e.target.id === 'hdr-add-item') {
            var tbody = document.querySelector('#hdr-orden-items tbody');
            if (!tbody) return;
            var firstRow = tbody.querySelector('tr');
            var newRow = firstRow.cloneNode(true);
            newRow.querySelectorAll('input').forEach(function(inp){
                if (inp.classList.contains('hdr-item-cantidad')) {
                    inp.value = '1';
                } else if (inp.classList.contains('hdr-item-precio')) {
                    inp.value = '0';
                } else if (inp.classList.contains('hdr-item-producto-id')) {
                    inp.value = '';
                } else {
                    inp.value = '';
                }
            });
            newRow.querySelectorAll('select').forEach(function(sel){
                sel.selectedIndex = 0;
            });
            var subEl = newRow.querySelector('.hdr-item-subtotal');
            if (subEl) subEl.textContent = '0';
            tbody.appendChild(newRow);
        }
        if (e.target.classList.contains('hdr-remove-row')) {
            var tbody = document.querySelector('#hdr-orden-items tbody');
            var rows = tbody ? tbody.querySelectorAll('tr') : [];
            if (rows.length > 1) {
                var tr = e.target.closest('tr');
                tr.parentNode.removeChild(tr);
                recalcTotal();
            }
        }
    });

    document.addEventListener('DOMContentLoaded', recalcTotal);
    
    // Inicializar: mostrar campo manual si es "otra habitación"
    if (habitacionSelect && habitacionSelect.value === 'otra') {
        habitacionManual.style.display = 'block';
    }
})();
</script>