(function () {
  const searchInput = document.getElementById('search-input');
  const categorySelect = document.getElementById('category-select');
  const clearBtn = document.getElementById('clear-filters-btn');
  const cards = Array.from(document.querySelectorAll('.evento-card'));
  const counterEl = document.getElementById('events-counter');

  function filtrarEventos() {
    const texto = (searchInput ? searchInput.value : '').trim().toLowerCase();
    const categoriaId = categorySelect ? categorySelect.value : '';
    let visibles = 0;

    cards.forEach((card) => {
      const coincideTexto = !texto || (card.dataset.buscar || '').includes(texto);
      const coincideCategoria = !categoriaId || card.dataset.categoria === categoriaId;
      const mostrar = coincideTexto && coincideCategoria;

      card.classList.toggle('hidden', !mostrar);
      if (mostrar) {
        visibles += 1;
      }
    });

    if (counterEl) {
      counterEl.textContent = `Mostrando ${visibles} ${visibles === 1 ? 'evento disponible' : 'eventos disponibles'}`;
    }
  }

  if (searchInput) {
    searchInput.addEventListener('input', filtrarEventos);
  }

  if (categorySelect) {
    categorySelect.addEventListener('change', filtrarEventos);
  }

  if (clearBtn && searchInput && categorySelect) {
    clearBtn.addEventListener('click', function () {
      searchInput.value = '';
      categorySelect.value = '';
      filtrarEventos();
      searchInput.focus();
    });
  }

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