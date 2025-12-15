document.addEventListener('DOMContentLoaded', function () {
    const contadorArticulos = localStorage.getItem('contador_articulos') || 0;
    const maxArticulos = 3; // Max artículos gratuitos

    if (contadorArticulos >= maxArticulos) {
        document.getElementById('paywall').style.display = 'block';
    } else {
        document.getElementById('paywall').style.display = 'none';
        localStorage.setItem('contador_articulos', parseInt(contadorArticulos) + 1);
    }
});
