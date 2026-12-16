// Cierra automáticamente las alertas marcadas con data-auto-cerrar
document.addEventListener('DOMContentLoaded', function () {
    const TIEMPO_MS = 4000;

    document.querySelectorAll('.alert[data-auto-cerrar]').forEach(function (alerta) {
        setTimeout(function () {
            if (window.bootstrap && window.bootstrap.Alert) {
                window.bootstrap.Alert.getOrCreateInstance(alerta).close();
            } else {
                alerta.remove();
            }
        }, TIEMPO_MS);
    });
});
