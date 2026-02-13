<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap hdr-estadisticas-wrap">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Estadísticas del hotel</h1>

    <?php
    $mes_actual = $mes;
    $ano_actual = $ano;
    $nombres_meses = array(
        1  => 'Enero',
        2  => 'Febrero',
        3  => 'Marzo',
        4  => 'Abril',
        5  => 'Mayo',
        6  => 'Junio',
        7  => 'Julio',
        8  => 'Agosto',
        9  => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    );
    ?>

    <form method="get" style="margin-bottom:15px;">
        <input type="hidden" name="page" value="hotel-del-rey-estadisticas">
        <label>Mes:
            <select name="mes">
                <?php for ( $m = 1; $m <= 12; $m++ ) : ?>
                    <option value="<?php echo esc_attr( $m ); ?>" <?php selected( $mes_actual, $m ); ?>>
                        <?php echo esc_html( $nombres_meses[ $m ] ); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </label>
        &nbsp;
        <label>Año:
            <input type="number" name="ano" value="<?php echo esc_attr( $ano_actual ); ?>" style="width:80px;">
        </label>
        &nbsp;
        <button class="button">Actualizar</button>
    </form>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">
        <div style="flex:1; min-width:260px;">
            <h2>Ocupación diaria (<?php echo esc_html( $nombres_meses[ $mes_actual ] . ' ' . $ano_actual ); ?>)</h2>
            <?php if ( ! empty( $ocupacion_diaria ) && $total_habitaciones > 0 ) : ?>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th>Día</th>
                            <th>Ocupadas</th>
                            <th>% Ocupación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $suma_porcentajes = 0;
                        $dias_con_info    = 0;
                        foreach ( $ocupacion_diaria as $dia => $ocupadas ) :
                            $porc = $total_habitaciones > 0 ? round( $ocupadas * 100 / $total_habitaciones ) : 0;
                            $suma_porcentajes += $porc;
                            $dias_con_info++;
                        ?>
                            <tr>
                                <td><?php echo esc_html( $dia ); ?></td>
                                <td><?php echo esc_html( $ocupadas ); ?> / <?php echo esc_html( $total_habitaciones ); ?></td>
                                <td><?php echo esc_html( $porc ); ?>%</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Promedio mes</th>
                            <th></th>
                            <th>
                                <?php
                                $prom_ocup = $dias_con_info > 0 ? round( $suma_porcentajes / $dias_con_info ) : 0;
                                echo esc_html( $prom_ocup ) . '%';
                                ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            <?php else : ?>
                <p>No hay reservas en el mes seleccionado.</p>
            <?php endif; ?>

            <h3 style="margin-top:20px;">Promedio de noches por reserva</h3>
            <p style="font-size:24px; font-weight:bold;"><?php echo esc_html( $promedio_noches ); ?> noche(s)</p>
        </div>

        <div style="flex:1; min-width:260px;">
            <h2>Ingresos por mes (reservas + órdenes)</h2>
            <?php if ( ! empty( $ingresos_mensuales ) ) : ?>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th>Mes</th>
                            <th>Reservas</th>
                            <th>Órdenes</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        krsort( $ingresos_mensuales ); // mostrar del más antiguo al más reciente
                        foreach ( $ingresos_mensuales as $ym => $valores ) :
                            $anio_m = substr( $ym, 0, 4 );
                            $mes_m  = intval( substr( $ym, 5, 2 ) );
                            $nombre_mes = isset( $nombres_meses[ $mes_m ] ) ? $nombres_meses[ $mes_m ] : $ym;
                            $res_m = isset( $valores['reservas'] ) ? floatval( $valores['reservas'] ) : 0;
                            $ord_m = isset( $valores['ordenes'] ) ? floatval( $valores['ordenes'] ) : 0;
                            $tot_m = $res_m + $ord_m;
                        ?>
                            <tr>
                                <td><?php echo esc_html( $nombre_mes . ' ' . $anio_m ); ?></td>
                                <td><?php echo esc_html( number_format( $res_m, 0, ',', '.' ) ); ?></td>
                                <td><?php echo esc_html( number_format( $ord_m, 0, ',', '.' ) ); ?></td>
                                <td><strong><?php echo esc_html( number_format( $tot_m, 0, ',', '.' ) ); ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>No hay registros de ingresos aún.</p>
            <?php endif; ?>
        </div>

        <div style="flex:1; min-width:260px;">
            <h2>Habitaciones más demandadas</h2>
            <?php if ( ! empty( $habitaciones_demanda ) ) : ?>
                <table class="widefat striped">
                    <thead>
                        <tr>
                            <th>Habitación</th>
                            <th>Reservas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $habitaciones_demanda as $h ) : ?>
                            <tr>
                                <td><?php echo esc_html( $h->habitacion ); ?></td>
                                <td><?php echo esc_html( $h->cnt ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else : ?>
                <p>Todavía no hay reservas suficientes para calcular la demanda.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
