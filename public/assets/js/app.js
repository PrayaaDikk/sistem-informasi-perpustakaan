document.addEventListener('click', function (event) {
  const closeFlash = event.target.closest('[data-flash-close]');
  if (closeFlash) {
    const pesan = closeFlash.closest('.pesan');
    if (pesan) {
      pesan.remove();
    }
  }

  const menu = event.target.closest('[data-menu]');
  if (menu) {
    const target = document.getElementById(menu.getAttribute('data-menu'));
    if (target) {
      target.hidden = !target.hidden;
      menu.setAttribute('aria-expanded', String(!target.hidden));
    }
  }

  const sidebarMenu = event.target.closest('[data-sidebar-menu]');
  if (sidebarMenu) {
    const target = document.getElementById(sidebarMenu.getAttribute('data-sidebar-menu'));
    if (target) {
      target.classList.toggle('sidebar--buka');
      sidebarMenu.setAttribute('aria-expanded', String(target.classList.contains('sidebar--buka')));
    }
  }

  const openDialog = event.target.closest('[data-dialog-open]');
  if (openDialog) {
    const target = document.getElementById(openDialog.getAttribute('data-dialog-open'));
    if (target && typeof target.showModal === 'function') {
      target.showModal();
    }
  }

  const closeDialog = event.target.closest('[data-dialog-close]');
  if (closeDialog) {
    const dialog = closeDialog.closest('dialog');
    if (dialog) {
      dialog.close();
    }
  }
});

document.querySelectorAll('dialog').forEach(function (dialog) {
  dialog.addEventListener('click', function (event) {
    if (event.target === dialog) {
      dialog.close();
    }
  });
});

document.querySelectorAll('form').forEach(function (form) {
  form.addEventListener('submit', function () {
    const button = form.querySelector('[data-submit]');
    if (button) {
      button.textContent = 'Memproses…';
      button.disabled = true;
    }
  });
});
