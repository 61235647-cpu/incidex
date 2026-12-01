(() => {
  const navLinks = document.querySelectorAll('[data-view]');
  const sections = document.querySelectorAll('.view-section');
  const breadcrumb = document.getElementById('breadcrumbCurrent');
  const sidebar = document.getElementById('sidebar');
  const menuToggle = document.getElementById('menuToggle');
  const toast = document.getElementById('toast');
  let toastTimer;

  const titles = {
    dashboard: 'Tablero',
    incidencias: 'Incidencias',
    consultores: 'Consultores',
    disenos: 'Diseños',
    reportes: 'Reportes'
  };

  let currentRole = null;
  const roleViews = {
    admin: new Set(['dashboard', 'incidencias', 'consultores', 'disenos', 'reportes']),
    supervisor: new Set(['dashboard', 'incidencias', 'consultores', 'disenos', 'reportes']),
    consultor: new Set(['dashboard', 'incidencias'])
  };

  function canOpenView(view) {
    return Boolean(currentRole && roleViews[currentRole]?.has(view));
  }

  function applyRoleNavigation() {
    navLinks.forEach(link => {
      link.hidden = !canOpenView(link.dataset.view);
    });
    document.querySelectorAll('[data-go]').forEach(button => {
      button.hidden = !canOpenView(button.dataset.go);
    });
  }

  function showView(view) {
    if (!titles[view] || (currentRole && !canOpenView(view))) {
      view = 'dashboard';
      if (currentRole) notify('Tu rol no tiene acceso a ese módulo.');
    }
    sections.forEach(section => section.classList.toggle('active', section.id === 'view-' + view));
    navLinks.forEach(link => {
      const selected = link.dataset.view === view;
      link.classList.toggle('active', selected);
      if (selected) link.setAttribute('aria-current', 'page');
      else link.removeAttribute('aria-current');
    });
    breadcrumb.textContent = titles[view];
    history.replaceState(null, '', '#' + view);
    sidebar.classList.remove('open');
    menuToggle?.setAttribute('aria-expanded', 'false');
  }

  function notify(message) {
    toast.textContent = message;
    toast.classList.add('show');
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => toast.classList.remove('show'), 3000);
  }

  navLinks.forEach(link => link.addEventListener('click', event => {
    event.preventDefault();
    showView(link.dataset.view);
  }));

  document.querySelectorAll('[data-go]').forEach(button => {
    button.addEventListener('click', () => showView(button.dataset.go));
  });

  document.querySelectorAll('[data-notice]').forEach(button => {
    button.addEventListener('click', () => notify(button.dataset.notice));
  });

  menuToggle?.addEventListener('click', () => {
    const opened = sidebar.classList.toggle('open');
    menuToggle.setAttribute('aria-expanded', String(opened));
  });

  const todayLabel = document.getElementById('todayLabel');
  if (todayLabel) {
    todayLabel.textContent = new Intl.DateTimeFormat('es-PE', {
      day: '2-digit', month: 'short', year: 'numeric'
    }).format(new Date());
  }


  window.addEventListener('incidex:ready', event => {
    currentRole = event.detail?.profile?.roles?.codigo || null;
    applyRoleNavigation();
    const requestedView = location.hash.replace('#', '');
    showView(canOpenView(requestedView) ? requestedView : 'dashboard');
  });

  window.addEventListener('hashchange', () => {
    const requestedView = location.hash.replace('#', '');
    showView(canOpenView(requestedView) ? requestedView : 'dashboard');
  });

  const initialView = location.hash.replace('#', '');
  showView(titles[initialView] ? initialView : 'dashboard');
})();