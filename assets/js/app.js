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

  function showView(view) {
    if (!titles[view]) view = 'dashboard';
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

  const openIncidentNotice = () => notify('El formulario de registro se implementará junto con la conexión a MySQL.');
  ['newIncidentButton', 'emptyNewIncident'].forEach(id => {
    document.getElementById(id)?.addEventListener('click', openIncidentNotice);
  });

  document.getElementById('clearFilters')?.addEventListener('click', () => {
    document.querySelectorAll('#view-incidencias input, #view-incidencias select')
      .forEach(field => { field.value = ''; });
    notify('Filtros limpiados.');
  });
  document.getElementById('applyFilters')?.addEventListener('click', () => {
    notify('Los filtros se activarán al conectar los registros de MySQL.');
  });

  const initialView = location.hash.replace('#', '');
  showView(titles[initialView] ? initialView : 'dashboard');
})();