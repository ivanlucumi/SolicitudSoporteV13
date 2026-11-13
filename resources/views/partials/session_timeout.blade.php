@auth
{{-- Control Automático de Inactividad de Sesión (60 Minutos) - Estándar Enterprise / OWASP --}}
<script>
(function() {
    'use strict';

    var maxIdleMinutes = {{ (int) config('session.lifetime', 60) }};
    var maxIdleMs = maxIdleMinutes * 60 * 1000;
    var warningMs = Math.max(1, maxIdleMinutes - 2) * 60 * 1000;
    var logoutUrl = "{{ route('logout.redirect', [], false) }}";

    var idleTimer = null;
    var warningTimer = null;
    var warningShown = false;
    var storageKey = 'siris_last_user_activity';

    function getNow() {
        return Date.now();
    }

    function recordActivity() {
        var now = getNow();
        try {
            localStorage.setItem(storageKey, now.toString());
        } catch (e) {}

        if (warningShown) {
            warningShown = false;
            if (typeof Swal !== 'undefined' && Swal.isVisible()) {
                Swal.close();
            }
        }

        scheduleTimers();
    }

    function scheduleTimers() {
        if (idleTimer) clearTimeout(idleTimer);
        if (warningTimer) clearTimeout(warningTimer);

        var lastActivity = parseInt(localStorage.getItem(storageKey) || getNow(), 10);
        var elapsed = getNow() - lastActivity;

        if (elapsed >= maxIdleMs) {
            triggerLogout();
            return;
        }

        var remainingWarning = warningMs - elapsed;
        var remainingLogout = maxIdleMs - elapsed;

        if (remainingWarning > 0) {
            warningTimer = setTimeout(showWarning, remainingWarning);
        } else if (!warningShown) {
            showWarning();
        }

        idleTimer = setTimeout(triggerLogout, Math.max(0, remainingLogout));
    }

    function showWarning() {
        if (warningShown) return;
        warningShown = true;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Aviso de Inactividad',
                text: 'Su sesión expirará en 2 minutos por inactividad. Mueva el cursor o presione cualquier tecla para continuar conectado.',
                timer: 120000,
                timerProgressBar: true,
                confirmButtonText: '<i class="fa fa-refresh"></i> Continuar Conectado',
                confirmButtonColor: '#004182',
                showCancelButton: true,
                cancelButtonText: '<i class="fa fa-sign-out"></i> Salir Ahora',
                cancelButtonColor: '#64748b'
            }).then(function(result) {
                if (result.isConfirmed) {
                    recordActivity();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    triggerLogout();
                }
            });
        }
    }

    function triggerLogout() {
        try {
            localStorage.removeItem(storageKey);
        } catch (e) {}
        window.location.href = logoutUrl;
    }

    var lastRecorded = 0;
    function onUserInteraction() {
        var now = getNow();
        if (now - lastRecorded > 3000) {
            lastRecorded = now;
            recordActivity();
        }
    }

    var events = ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'click'];
    events.forEach(function(evt) {
        window.addEventListener(evt, onUserInteraction, { passive: true });
    });

    window.addEventListener('storage', function(e) {
        if (e.key === storageKey) {
            scheduleTimers();
        }
    });

    recordActivity();
})();
</script>
@endauth

