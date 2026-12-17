// Efecto de nieve
const nieve = document.getElementById('nieve');
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    for (let i = 0; i < 40; i++) {
        const copo = document.createElement('span');
        copo.className = 'copo';
        copo.textContent = '❄';
        copo.style.left = Math.random() * 100 + 'vw';
        copo.style.fontSize = (0.8 + Math.random() * 1.2) + 'rem';
        copo.style.animationDuration = (6 + Math.random() * 8) + 's';
        copo.style.animationDelay = (-Math.random() * 10) + 's';
        copo.style.opacity = 0.4 + Math.random() * 0.6;
        nieve.appendChild(copo);
    }
}

// Cuenta atrás hasta Navidad
function actualizarCuenta() {
    const ahora = new Date();
    let navidad = new Date(ahora.getFullYear(), 11, 25);
    if (ahora > navidad) navidad = new Date(ahora.getFullYear() + 1, 11, 25);
    const m = Math.floor((navidad - ahora) / 60000);
    const d = Math.floor(m / 1440), h = Math.floor((m % 1440) / 60), min = m % 60;
    document.getElementById('cuenta').textContent =
        `⏳ Faltan ${d} días, ${h} h y ${min} min para Navidad`;
}
actualizarCuenta();
setInterval(actualizarCuenta, 60000);
