document.addEventListener('DOMContentLoaded', () => {
    const btnSidebar = document.getElementById('btnToggleSidebar');
    const mobileMenu = window.matchMedia('(max-width: 820px)');

    const actualizarMenu = () => {
        btnSidebar?.setAttribute('aria-expanded', mobileMenu.matches
            ? String(document.body.classList.contains('sidebar-open'))
            : String(!document.body.classList.contains('sidebar-collapsed')));
    };

    btnSidebar?.addEventListener('click', () => {
        document.body.classList.toggle(mobileMenu.matches ? 'sidebar-open' : 'sidebar-collapsed');
        actualizarMenu();
    });
    mobileMenu.addEventListener('change', () => {
        document.body.classList.remove('sidebar-open', 'sidebar-collapsed');
        actualizarMenu();
    });
    actualizarMenu();

    const panelCrear = document.getElementById('panelCrearUsuario');
    const panelEditar = document.getElementById('panelEditarUsuario');
    const panelEliminar = document.getElementById('panelConfirmarEliminar');

    const btnToggleCrear = document.getElementById('btnToggleCrear');
    const btnCerrarCrear = document.getElementById('btnCerrarCrear');
    const btnCancelarCrear = document.getElementById('btnCancelarCrear');

    const formEditar = document.getElementById('formEditarUsuario');
    const btnCerrarEditar = document.getElementById('btnCerrarEditar');
    const btnCancelarEditar = document.getElementById('btnCancelarEditar');

    const formEliminar = document.getElementById('formEliminarUsuario');
    const textoEliminar = document.getElementById('textoConfirmacionEliminar');
    const btnCancelarEliminar = document.getElementById('btnCancelarEliminar');

    const ocultarPaneles = (...paneles) => {
        paneles.forEach((panel) => {
            if (panel) {
                panel.classList.add('hidden');
            }
        });
    };

    const toggleCrear = () => {
        if (!panelCrear) return;
        ocultarPaneles(panelEditar, panelEliminar);
        panelCrear.classList.toggle('hidden');
    };

    if (btnToggleCrear) btnToggleCrear.addEventListener('click', toggleCrear);
    if (btnCerrarCrear) btnCerrarCrear.addEventListener('click', () => ocultarPaneles(panelCrear));
    if (btnCancelarCrear) btnCancelarCrear.addEventListener('click', () => ocultarPaneles(panelCrear));

    document.querySelectorAll('.btn-editar-usuario').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!panelEditar || !formEditar) return;
            ocultarPaneles(panelCrear, panelEliminar);

            formEditar.action = btn.dataset.url || '';
            document.getElementById('editar_nombre').value = btn.dataset.nombre || '';
            document.getElementById('editar_correo').value = btn.dataset.correo || '';
            document.getElementById('editar_id_rol').value = btn.dataset.rol || '';
            document.getElementById('editar_estado').value = btn.dataset.estado || '1';
            document.getElementById('editar_contrasena').value = '';

            panelEditar.classList.remove('hidden');
            panelEditar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    if (btnCerrarEditar) btnCerrarEditar.addEventListener('click', () => ocultarPaneles(panelEditar));
    if (btnCancelarEditar) btnCancelarEditar.addEventListener('click', () => ocultarPaneles(panelEditar));

    document.querySelectorAll('.btn-eliminar-usuario').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!panelEliminar || !formEliminar || !textoEliminar) return;
            ocultarPaneles(panelCrear, panelEditar);

            formEliminar.action = btn.dataset.url || '';
            textoEliminar.textContent = '';

            const prefijo = document.createTextNode('Estás a punto de eliminar la cuenta de ');
            const strong = document.createElement('strong');
            strong.textContent = btn.dataset.nombre || '';
            const correo = document.createTextNode(` (${btn.dataset.correo || ''}).`);

            textoEliminar.append(prefijo, strong, correo);

            panelEliminar.classList.remove('hidden');
            panelEliminar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    if (btnCancelarEliminar) {
        btnCancelarEliminar.addEventListener('click', () => ocultarPaneles(panelEliminar));
    }
});
