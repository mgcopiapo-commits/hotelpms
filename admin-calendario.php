<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
<div class="hdr-admin-wrap hdr-calendar">
    <p class="hdr-back-dashboard-wrap"><a href="<?php echo esc_url( admin_url('admin.php?page=hotel-del-rey-dashboard') ); ?>" class="button button-secondary hdr-back-dashboard">&larr; Volver al Dashboard</a></p>
    <h1>Calendario de Reservas</h1>
    <p>Selecciona (arrastra) un rango de días para crear una reserva nueva.</p>
    <div id="hdr-calendar"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('hdr-calendar');
    if (!calendarEl || typeof FullCalendar === 'undefined') {
        return;
    }
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        selectable: true,
        selectMirror: true,
        select: function(info) {
            var url = '<?php echo admin_url('admin.php?page=hotel-del-rey-reservas&action=add'); ?>'
                + '&checkin=' + info.startStr
                + '&checkout=' + info.endStr;
            window.location.href = url;
        },
        events: <?php echo isset($eventos_json) ? $eventos_json : '[]'; ?>,
        eventClick: function(info) {
            var reservaId = info.event.extendedProps.reserva_id || 
                           (info.event.url ? info.event.url.match(/id=(\d+)/) : null);
            if (reservaId) {
                if (Array.isArray(reservaId)) reservaId = reservaId[1];
                var url = '<?php echo admin_url('admin.php?page=hotel-del-rey-reservas&action=edit&id='); ?>' + reservaId;
                window.location.href = url;
            }
        },
        eventContent: function(arg) {
            // Personalizar contenido del evento
            var title = arg.event.title;
            var estado = arg.event.extendedProps.estado || '';
            var estadoIcon = '';
            
            // Añadir icono según estado
            if (estado === 'checkin') {
                estadoIcon = '✓ ';
            } else if (estado === 'checkout') {
                estadoIcon = '↪ ';
            } else if (estado === 'cancelada') {
                estadoIcon = '✗ ';
            } else if (estado === 'bloqueada') {
                estadoIcon = '🔒 ';
            }
            
            return {
                html: '<div style="padding: 2px; font-size: 11px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">' +
                      '<strong>' + estadoIcon + title + '</strong>' +
                      '</div>'
            };
        }
    });
    calendar.render();
});
</script>