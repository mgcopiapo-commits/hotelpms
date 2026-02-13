<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Caja</h1>
    <p style="max-width:920px;">En un PMS profesional la <strong>Caja General</strong> registra ingresos/egresos de la operación (ventas/pagos) y la <strong>Caja Chica</strong> se usa para gastos menores y reposiciones. Ambos pueden tener <strong>Ingreso</strong> y <strong>Egreso</strong>, y el ingreso puede ser <strong>Efectivo / Débito / Crédito / Transferencia</strong>.</p>

    <h2>Nuevo movimiento</h2>
    <form method="post" style="margin-bottom:20px;">
        <?php wp_nonce_field( 'guardar_caja', 'hdr_caja_nonce' ); ?>

        <table class="form-table">
            <tr>
                <th><label for="tipo_caja">Tipo de caja</label></th>
                <td>
                    <select name="tipo_caja" id="tipo_caja">
                        <option value="chica">Caja chica</option>
                        <option value="general" selected>Caja general</option>
                    </select>
                </td>
            </tr>
            <tr>
                <th><label for="fecha">Fecha</label></th>
                <td><input type="date" name="fecha" id="fecha" value="<?php echo esc_attr( date( 'Y-m-d', current_time( 'timestamp' ) ) ); ?>"></td>
            </tr>
            <tr>
                <th><label for="tipo_mov">Movimiento</label></th>
                <td>
                    <select name="tipo_mov" id="tipo_mov">
                        <option value="ingreso">Ingreso</option>
                        <option value="egreso">Egreso</option>
                    </select>
                    <p class="description">Ingreso = entra dinero. Egreso = sale dinero (gasto/pago).</p>
                </td>
            </tr>
            <tr>
                <th><label for="monto">Monto</label></th>
                <td><input type="number" name="monto" id="monto" step="100" min="0" required></td>
            </tr>
            <tr>
                <th><label for="detalle">Detalle</label></th>
                <td><input type="text" name="detalle" id="detalle" style="width:260px;" placeholder="Ej: Caja chica, Menú completo, Lavandería, etc."></td>
            </tr>
            <tr>
                <th><label for="medio_pago">Medio de pago</label></th>
                <td>
                    <select name="medio_pago" id="medio_pago">
                        <option value="efectivo">Efectivo</option>
                        <option value="debito">Débito</option>
                        <option value="credito">Crédito</option>
                        <option value="transferencia">Transferencia</option>
                    </select>
                    <p class="description">Para egresos en caja chica normalmente es efectivo, pero puedes registrar otros si corresponde.</p>
                </td>
            </tr>
            <tr>
                <th><label for="comprobante">N° operación / comprobante (opcional)</label></th>
                <td><input type="text" name="comprobante" id="comprobante" style="width:260px;" placeholder="Ej: 1330, 48291, etc."></td>
            </tr>
            <tr>
                <th><label for="observacion">Observación</label></th>
                <td><input type="text" name="observacion" id="observacion" style="width:260px;" placeholder="Comentario adicional"></td>
            </tr>
            <tr>
                <th><label for="responsable">Responsable</label></th>
                <td><input type="text" name="responsable" id="responsable" style="width:260px;" placeholder="Ej: Robinson, Mónica"></td>
            </tr>
        </table>

        <p><button type="submit" class="button button-primary">Guardar movimiento</button></p>
    </form>

    <h2>Filtro por fecha</h2>
    <form method="get" style="margin-bottom:20px;">
        <input type="hidden" name="page" value="hotel-del-rey-caja">
        <label>Desde:
            <input type="date" name="desde" value="<?php echo isset($_GET['desde']) ? esc_attr($_GET['desde']) : ''; ?>">
        </label>
        &nbsp;
        <label>Hasta:
            <input type="date" name="hasta" value="<?php echo isset($_GET['hasta']) ? esc_attr($_GET['hasta']) : ''; ?>">
        </label>
        &nbsp;
        <button class="button">Aplicar filtro</button>
    </form>

    <div style="display:flex; gap:30px; flex-wrap:wrap;">
        <div style="flex:1; min-width:320px;">
            <h2>Caja chica</h2>
            <p style="font-size:12px;color:#555;">Basado en hoja <strong>CONTROL CAJA EFECTIVO</strong>: FECHA, ENTRADA, SALIDA, SALDO, DETALLE, OBSERVACIÓN, RESPONSABLE.</p>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Saldo</th>
                        <th>Detalle</th>
                        <th>Obs.</th>
                        <th>Resp.</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $saldo = 0;
                $total_ent = 0;
                $total_sal = 0;
                if ( ! empty( $mov_efectivo ) ) :
                    foreach ( $mov_efectivo as $m ) :
                        $saldo += floatval( $m->entrada ) - floatval( $m->salida );
                        $total_ent += floatval( $m->entrada );
                        $total_sal += floatval( $m->salida );
                ?>
                    <tr>
                        <td><?php echo esc_html( $m->fecha ); ?></td>
                        <td><?php echo $m->entrada ? esc_html( number_format( $m->entrada, 0, ',', '.' ) ) : ''; ?></td>
                        <td><?php echo $m->salida ? esc_html( number_format( $m->salida, 0, ',', '.' ) ) : ''; ?></td>
                        <td><?php echo esc_html( number_format( $saldo, 0, ',', '.' ) ); ?></td>
                        <td><?php echo esc_html( $m->detalle ); ?></td>
                        <td><?php echo esc_html( $m->observacion ); ?></td>
                        <td><?php echo esc_html( $m->responsable ); ?></td>
                    </tr>
                <?php
                    endforeach;
                else :
                ?>
                    <tr><td colspan="7">Sin movimientos en el rango seleccionado.</td></tr>
                <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th><?php echo esc_html( number_format( $total_ent, 0, ',', '.' ) ); ?></th>
                        <th><?php echo esc_html( number_format( $total_sal, 0, ',', '.' ) ); ?></th>
                        <th><?php echo esc_html( number_format( $saldo, 0, ',', '.' ) ); ?></th>
                        <th colspan="3"></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="flex:1; min-width:320px;">
            <h2>Caja general</h2>
            <p style="font-size:12px;color:#555;">Basado en hoja <strong>CONTROL DEBITO</strong>: FECHA, MONTO, DETALLE, FORMA DE PAGO, OBSERVACIÓN, RESPONSABLE.</p>
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Detalle</th>
                        <th>Medio de pago</th>
                        <th>Obs.</th>
                        <th>Resp.</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $total_debito = 0;
                if ( ! empty( $mov_debito ) ) :
                    foreach ( $mov_debito as $m ) :
                        $total_debito += floatval( $m->entrada );
                ?>
                    <tr>
                        <td><?php echo esc_html( $m->fecha ); ?></td>
                        <td><?php echo esc_html( number_format( $m->entrada, 0, ',', '.' ) ); ?></td>
                        <td><?php echo esc_html( $m->detalle ); ?></td>
                        <td><?php echo esc_html( $m->forma_pago ); ?></td>
                        <td><?php echo esc_html( $m->observacion ); ?></td>
                        <td><?php echo esc_html( $m->responsable ); ?></td>
                    </tr>
                <?php
                    endforeach;
                else :
                ?>
                    <tr><td colspan="6">Sin movimientos en el rango seleccionado.</td></tr>
                <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th><?php echo esc_html( number_format( $total_debito, 0, ',', '.' ) ); ?></th>
                        <th colspan="4"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // No JS obligatorio aquí. Mantener simple y estable.
});
</script>
