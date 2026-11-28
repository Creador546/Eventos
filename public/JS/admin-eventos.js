(() => {
  // Ancho de barras de aforo según data-porcentaje
  document.querySelectorAll('.barra-aforo').forEach((barra) => {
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

  // Filtros por texto, categoría y estado
  const inputBuscar = document.getElementById('inputBuscarEvento');
  const selectCat = document.getElementById('filtroCategoria');
  const selectEstado = document.getElementById('filtroEstado');
  const tarjetas = document.querySelectorAll('.tarjeta-evento');

  function aplicarFiltros() {
    const texto = (inputBuscar?.value || '').trim().toLowerCase();
    const cat = (selectCat?.value || '').trim().toLowerCase();
    const est = (selectEstado?.value || '').trim().toLowerCase();

    tarjetas.forEach((card) => {
      const coincideTexto = !texto || (card.dataset.titulo || '').includes(texto);
      const coincideCat = !cat || (card.dataset.categoria || '').includes(cat);
      const coincideEst = !est || (card.dataset.estado || '') === est;
      card.style.display = (coincideTexto && coincideCat && coincideEst) ? '' : 'none';
    });
  }

  inputBuscar?.addEventListener('input', aplicarFiltros);
  selectCat?.addEventListener('change', aplicarFiltros);
  selectEstado?.addEventListener('change', aplicarFiltros);

  // Cambio de vista cuadrícula / lista
  const contenedor = document.getElementById('contenedorEventos');
  const btnGrid = document.getElementById('btnVistaGrid');
  const btnLista = document.getElementById('btnVistaLista');

  btnGrid?.addEventListener('click', () => {
    contenedor?.classList.remove('grid-cols-1');
    contenedor?.classList.add('grid-cols-1', 'xl:grid-cols-2');
    btnGrid.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
    btnGrid.classList.remove('text-on-surface-variant');
    btnLista?.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
    btnLista?.classList.add('text-on-surface-variant');
  });

  btnLista?.addEventListener('click', () => {
    contenedor?.classList.remove('xl:grid-cols-2');
    contenedor?.classList.add('grid-cols-1');
    btnLista.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
    btnLista.classList.remove('text-on-surface-variant');
    btnGrid?.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-sm');
    btnGrid?.classList.add('text-on-surface-variant');
  });

  // Modal Crear / Editar evento
  const modal = document.getElementById('modalEventoAdmin');
  const form = document.getElementById('formEventoAdmin');
  const tituloModal = document.getElementById('modalEventoTitulo');
  const putSlot = document.getElementById('putMethodSlot');
  const estadoContainer = document.getElementById('estadoEventoContainer');
  const estadoInicial = document.getElementById('estadoInicialEvento');
  const campoEstado = document.getElementById('evEstado');
  const urlStore = form?.dataset.urlStore || '#';
  const plantillaUpdate = form?.dataset.urlUpdate || '#';

  function abrirModal() {
    modal?.classList.remove('hidden');
    modal?.classList.add('flex');
  }

  function cerrarModal() {
    modal?.classList.add('hidden');
    modal?.classList.remove('flex');
  }

  function configurarCreacion() {
    estadoContainer?.classList.add('hidden');
    estadoInicial?.classList.remove('hidden');
    if (campoEstado) {
      campoEstado.value = 'Activo';
      campoEstado.disabled = true;
    }
  }

  function configurarEdicion() {
    estadoContainer?.classList.remove('hidden');
    estadoInicial?.classList.add('hidden');
    if (campoEstado) campoEstado.disabled = false;
  }

  document.getElementById('btnNuevoEvento')?.addEventListener('click', () => {
    if (tituloModal) tituloModal.textContent = 'Nuevo evento';
    if (form) {
      form.action = urlStore;
      form.reset();
    }
    if (putSlot) putSlot.innerHTML = '';
    const campoCupo = document.getElementById('evCupo');
    if (campoCupo) campoCupo.value = 50;
    configurarCreacion();
    abrirModal();
  });

  document.querySelectorAll('.btn-editar-card').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      if (tituloModal) tituloModal.textContent = 'Editar evento';
      configurarEdicion();
      if (form) form.action = plantillaUpdate.replace('__ID__', id);
      if (putSlot) putSlot.innerHTML = '<input type="hidden" name="_method" value="PUT">';

      document.getElementById('evNombre').value = btn.dataset.titulo || '';
      document.getElementById('evDescripcion').value = btn.dataset.descripcion || '';
      document.getElementById('evFecha').value = btn.dataset.fecha || '';
      document.getElementById('evHora').value = btn.dataset.hora || '';
      document.getElementById('evUbicacion').value = btn.dataset.ubicacion || '';
      document.getElementById('evCupo').value = btn.dataset.cupo || 50;
      document.getElementById('evCategoria').value = btn.dataset.categoria || '';

      if (campoEstado) {
        const valorEstado = (btn.dataset.estado || 'Activo').trim();
        const opcionCoincidente = Array.from(campoEstado.options).find(
          (opt) => opt.value.toLowerCase() === valorEstado.toLowerCase()
        );
        campoEstado.value = opcionCoincidente ? opcionCoincidente.value : 'Activo';
      }

      abrirModal();
    });
  });

  document.getElementById('btnCerrarModalEvento')?.addEventListener('click', cerrarModal);
  document.getElementById('btnCancelarModalEvento')?.addEventListener('click', cerrarModal);
  modal?.addEventListener('click', (e) => {
    if (e.target === modal) cerrarModal();
  });

  if (!putSlot?.querySelector('input[name="_method"]')) {
    configurarCreacion();
  }
})();
