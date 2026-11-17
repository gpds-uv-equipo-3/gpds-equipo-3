(() => {
  const enlaces = [...document.querySelectorAll('a[href*="correos.php"]')];
  if (!enlaces.length) return;
  enlaces.forEach(a => {
    a.classList.add('ct-notif-link');
    const contador = document.createElement('span');
    contador.className = 'ct-notif-count';
    contador.hidden = true;
    contador.setAttribute('aria-label','Notificaciones sin leer');
    a.appendChild(contador);
  });
  async function actualizar() {
    try {
      const respuesta = await fetch('/cattour2/ModoUsuario/notificaciones_pendientes.php', {credentials:'same-origin',cache:'no-store'});
      if (!respuesta.ok) return;
      const data = await respuesta.json();
      const n = Math.max(0,Number(data.pendientes) || 0);
      enlaces.forEach(a => {
        const c=a.querySelector('.ct-notif-count');
        c.hidden = n===0;
        c.textContent = n>99 ? '99+' : String(n);
        a.setAttribute('aria-label',n ? `Correos: ${n} sin leer` : 'Correos: sin pendientes');
      });
    } catch (_) { /* No bloquear navegación si falla la consulta */ }
  }
  actualizar();
  setInterval(actualizar,15000);
  document.addEventListener('visibilitychange',()=>{if (!document.hidden) actualizar();});
})();
