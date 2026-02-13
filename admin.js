// assets/js/admin.js
(function($) {
    'use strict';
    
    // Inicialización cuando el DOM está listo
    $(document).ready(function() {
        console.log('HDR Admin JS cargado');
        
        // Validación mejorada de fechas en formularios
        $('input[type="date"]').on('change', function() {
            validateDateRange($(this));
        });
        
        // Confirmación para eliminaciones
        $('a[onclick*="confirm"]').on('click', function(e) {
            var confirmMessage = $(this).attr('onclick').match(/confirm\('([^']+)'\)/);
            if (confirmMessage) {
                if (!confirm(confirmMessage[1])) {
                    e.preventDefault();
                    return false;
                }
            }
        });
    });
    
    // Función CORREGIDA para validar rangos de fechas
    function validateDateRange(dateInput) {
        var $input = $(dateInput);
        var name = $input.attr('name');
        var form = $input.closest('form');
        
        if (name === 'checkin' || name === 'checkout') {
            var $checkin = form.find('input[name="checkin"]');
            var $checkout = form.find('input[name="checkout"]');
            var $noches = form.find('input[name="noches"]');
            var $nochesMensaje = form.find('#noches-mensaje');
            
            if ($checkin.val() && $checkout.val()) {
                var checkinDate = new Date($checkin.val());
                var checkoutDate = new Date($checkout.val());
                
                // Comparar solo fechas (sin horas)
                var checkinDateOnly = new Date(checkinDate.getFullYear(), checkinDate.getMonth(), checkinDate.getDate());
                var checkoutDateOnly = new Date(checkoutDate.getFullYear(), checkoutDate.getMonth(), checkoutDate.getDate());
                
                console.log('Validando fechas:', checkinDateOnly, checkoutDateOnly);
                
                // Validar que checkout sea después de checkin
                if (checkoutDateOnly <= checkinDateOnly) {
                    alert('La fecha de check-out debe ser posterior a la fecha de check-in');
                    
                    // Auto-ajustar checkout a un día después
                    if (name === 'checkin') {
                        var nextDay = new Date(checkinDateOnly);
                        nextDay.setDate(nextDay.getDate() + 1);
                        $checkout.val(nextDay.toISOString().split('T')[0]);
                    } else if (name === 'checkout') {
                        var prevDay = new Date(checkoutDateOnly);
                        prevDay.setDate(prevDay.getDate() - 1);
                        $checkin.val(prevDay.toISOString().split('T')[0]);
                    }
                    
                    // Recalcular noches
                    var diffTime = Math.abs(checkoutDateOnly - checkinDateOnly);
                    var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    
                    if ($noches.length) {
                        $noches.val(diffDays);
                    }
                    
                    if ($nochesMensaje.length) {
                        $nochesMensaje.text(diffDays + ' noche' + (diffDays > 1 ? 's' : ''));
                    }
                    
                    return false;
                }
                
                // Calcular noches
                var diffTime = Math.abs(checkoutDateOnly - checkinDateOnly);
                var diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if ($noches.length) {
                    $noches.val(diffDays);
                }
                
                if ($nochesMensaje.length) {
                    $nochesMensaje.text(diffDays + ' noche' + (diffDays > 1 ? 's' : ''));
                }
                
                // Validar máximo de días
                if (diffDays > 90) {
                    alert('La estadía máxima es de 90 días');
                    $checkout.val('');
                    return false;
                }
            }
        }
        return true;
    }
    
    // Función para formatear números con separadores de miles
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    // Función para parsear números formateados
    function parseNumber(str) {
        return parseFloat(str.replace(/\./g, '').replace(',', '.'));
    }
    
    // Función para validar RUT chileno
    function validateRUT(rut) {
        if (!rut) return true;
        
        rut = rut.replace(/[\.\-]/g, '');
        
        if (rut.length < 2) return false;
        
        var cuerpo = rut.slice(0, -1);
        var dv = rut.slice(-1).toUpperCase();
        
        if (!/^\d+$/.test(cuerpo)) return false;
        
        // Calcular dígito verificador
        var suma = 0;
        var multiplo = 2;
        
        for (var i = cuerpo.length - 1; i >= 0; i--) {
            suma += parseInt(cuerpo.charAt(i)) * multiplo;
            multiplo = multiplo < 7 ? multiplo + 1 : 2;
        }
        
        var dvEsperado = 11 - (suma % 11);
        if (dvEsperado === 11) dvEsperado = '0';
        if (dvEsperado === 10) dvEsperado = 'K';
        
        return dvEsperado.toString() === dv;
    }
    
    // Global functions
    window.hdr_formatNumber = formatNumber;
    window.hdr_parseNumber = parseNumber;
    window.hdr_validateRUT = validateRUT;
    
})(jQuery);