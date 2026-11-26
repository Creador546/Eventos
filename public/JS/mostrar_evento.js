(function () {
  const menuBtn = document.querySelector('button[aria-label="Colapsar menú lateral"]');
  const sidebar = document.querySelector('aside');
  const contentWrapper = document.querySelector('body > div.pl-72');

  if (menuBtn && sidebar && contentWrapper) {
    menuBtn.addEventListener('click', function () {
      sidebar.classList.toggle('hidden');
      contentWrapper.classList.toggle('pl-72');
    });
  }

  document.querySelectorAll('.evento-barra-progreso').forEach((barra) => {
    const pct = barra.dataset.porcentaje;
    if (pct !== undefined) {
      barra.style.width = `${pct}%`;
    }
  });
})();