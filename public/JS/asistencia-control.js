(() => {
  document.querySelectorAll('.barra-cupo').forEach((barra) => {
    const pct = Math.max(0, Math.min(100, Number(barra.dataset.porcentaje || 0)));
    barra.style.width = `${pct}%`;
  });

  // Toggle menú lateral
  const btnSidebar = document.getElementById('btnToggleSidebar');
  const sidebar = document.getElementById('sidebarPanel');
  const mainWrapper = document.getElementById('mainWrapper');

  btnSidebar?.addEventListener('click', () => {
    sidebar?.classList.toggle('-translate-x-full');
    mainWrapper?.classList.toggle('pl-64');
  });

  const filas = Array.from(document.querySelectorAll('.fila-participante'));
  const confirmedDisplay = document.getElementById('confirmedCountDisplay');
  const certificatesDisplay = document.getElementById('certificatesCountDisplay');
  const quorumDisplay = document.getElementById('quorumDisplay');
  const optAll = document.getElementById('optAll');
  const optPresent = document.getElementById('optPresent');
  const optAbsent = document.getElementById('optAbsent');

  function actualizarContadores() {
    const total = filas.length;
    const presentes = filas.filter((tr) => tr.dataset.status === 'present').length;
    const pendientes = total - presentes;
    const quorum = total > 0 ? Math.round((presentes / total) * 100) : 0;

    if (confirmedDisplay) confirmedDisplay.textContent = String(presentes);
    if (certificatesDisplay) certificatesDisplay.textContent = String(presentes);
    if (quorumDisplay) quorumDisplay.textContent = `${quorum}% de quorum total`;
    if (optAll) optAll.textContent = `Estado: Todos (${total})`;
    if (optPresent) optPresent.textContent = `Asistieron (${presentes})`;
    if (optAbsent) optAbsent.textContent = `Pendientes (${pendientes})`;
  }

  function aplicarEstadoVisualFila(tr, presente) {
    tr.dataset.status = presente ? 'present' : 'absent';

    const btn = tr.querySelector('.attendance-toggle');
    const pill = tr.querySelector('.toggle-pill');
    const label = tr.querySelector('.toggle-label');
    const certCell = tr.querySelector('.certificate-cell');

    if (btn) {
      btn.setAttribute('aria-checked', presente ? 'true' : 'false');
      btn.className = presente
        ? 'attendance-toggle inline-flex items-center gap-2 px-3 py-1.5 rounded-full transition-all bg-tertiary-container/15 text-tertiary hover:bg-tertiary-container/25 cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-1'
        : 'attendance-toggle inline-flex items-center gap-2 px-3 py-1.5 rounded-full transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-1';
    }

    if (pill) {
      pill.className = presente
        ? 'toggle-pill w-4 h-4 rounded-full bg-tertiary transition-transform'
        : 'toggle-pill w-4 h-4 rounded-full bg-outline transition-transform';
    }

    if (label) {
      label.textContent = presente ? 'Presente' : 'Ausente';
      label.className = presente
        ? 'toggle-label font-label-sm text-label-sm font-semibold'
        : 'toggle-label font-label-sm text-label-sm font-medium';
    }

    if (certCell) {
      certCell.innerHTML = presente
        ? '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-tertiary-container/15 text-tertiary font-label-sm text-label-sm whitespace-nowrap"><span class="material-symbols-outlined text-[16px]">check_circle</span><span>Emitido</span></span>'
        : '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm whitespace-nowrap"><span class="material-symbols-outlined text-[16px] text-outline">schedule</span><span>Pendiente</span></span>';
    }
  }

  document.querySelectorAll('.attendance-toggle').forEach((btn) => {
    btn.addEventListener('click', () => {
      const tr = btn.closest('.fila-participante');
      if (!tr) return;
      const nuevoEstado = tr.dataset.status !== 'present';
      aplicarEstadoVisualFila(tr, nuevoEstado);
      actualizarContadores();
      filtrarFilas();
    });
  });

  document.getElementById('markAllPresentBtn')?.addEventListener('click', () => {
    filas.forEach((tr) => aplicarEstadoVisualFila(tr, true));
    actualizarContadores();
    filtrarFilas();
  });

  // Búsqueda y filtro
  const searchInput = document.getElementById('studentSearchInput');
  const clearSearchBtn = document.getElementById('clearSearchBtn');
  const statusFilter = document.getElementById('statusFilter');

  function filtrarFilas() {
    const query = (searchInput?.value || '').trim().toLowerCase();
    const filtro = statusFilter?.value || 'all';

    if (clearSearchBtn) {
      clearSearchBtn.classList.toggle('hidden', query.length === 0);
    }

    filas.forEach((tr) => {
      const textoFila = (tr.textContent || '').toLowerCase();
      const estadoFila = tr.dataset.status || 'absent';
      const coincideTexto = !query || textoFila.includes(query);
      const coincideEstado = filtro === 'all' || estadoFila === filtro;
      tr.style.display = (coincideTexto && coincideEstado) ? '' : 'none';
    });
  }

  searchInput?.addEventListener('input', filtrarFilas);
  statusFilter?.addEventListener('change', filtrarFilas);
  clearSearchBtn?.addEventListener('click', () => {
    if (searchInput) searchInput.value = '';
    filtrarFilas();
  });

  // Notificación al guardar
  const toast = document.getElementById('saveNotification');
  document.getElementById('saveAttendanceTopBtn')?.addEventListener('click', () => {
    if (!toast) return;
    toast.classList.add('toast-visible');
    setTimeout(() => {
      toast.classList.remove('toast-visible');
    }, 2600);
  });

  actualizarContadores();
})();