(function () {
  let activeInscripcionId = null;
  let activeEventName = '';

  const menuBtn = document.querySelector('button[aria-label="Colapsar menú lateral"]');
  const sidebar = document.querySelector('aside');
  const contentWrapper = document.getElementById('main-content-wrapper');

  if (menuBtn && sidebar && contentWrapper) {
    menuBtn.addEventListener('click', function () {
      sidebar.classList.toggle('hidden');
      contentWrapper.classList.toggle('pl-64');
    });
  }

  const modal = document.getElementById('actionModal');
  const form = document.getElementById('formCancelarInscripcion');
  const desc = document.getElementById('modalDescription');
  const cancelBtn = document.getElementById('btn-cancelar-modal');

  function openCancellationModal(idInscripcion, eventName) {
    activeInscripcionId = idInscripcion;
    activeEventName = eventName;

    if (form && idInscripcion) {
      const baseAction = form.dataset.baseAction || form.action.replace(/\/0$/, '');
      form.action = `${baseAction}/${idInscripcion}`;
    }

    if (desc) {
      desc.textContent = `¿Estás seguro de que deseas cancelar tu registro en "${eventName}"?`;
    }

    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  }

  function closeCancellationModal() {
    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');
    activeInscripcionId = null;
    activeEventName = '';
  }

  function closeCancellationModal() {
    if (!modal || !form) return;

    modal.classList.remove('modal-visible');
    form.classList.remove('modal-card-visible');
    form.classList.add('scale-95');

    setTimeout(() => {
      modal.classList.add('hidden');
      activeInscripcionId = null;
      activeEventName = '';
    }, 200);
  }

  function showToast(message) {
    const toast = document.getElementById('toastNotification');
    const toastMsg = document.getElementById('toastMessage');

    if (!toast) return;

    if (toastMsg && message) {
      toastMsg.textContent = message;
    }

    toast.classList.add('toast-visible');

    setTimeout(() => {
      toast.classList.remove('toast-visible');
    }, 3000);
  }

  document.querySelectorAll('.btn-abrir-cancelacion').forEach((btn) => {
    btn.addEventListener('click', function () {
      const id = this.dataset.inscripcionId;
      const nombre = this.dataset.eventoNombre || 'este evento';
      openCancellationModal(id, nombre);
    });
  });

  if (cancelBtn) {
    cancelBtn.addEventListener('click', closeCancellationModal);
  }

  document.querySelectorAll('.btn-descargar-certificado').forEach((btn) => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const codigo = this.dataset.certificado || 'CERTIFICADO';
      showToast(`Preparando descarga de ${codigo}...`);
    });
  });
})();