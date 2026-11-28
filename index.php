<?php
declare(strict_types=1);
session_start();

// Primera pantalla de INCIDEX. La autenticación real se conectará
// cuando esté definida la tabla de usuarios y sus cuentas institucionales.
$userName = $_SESSION['user_name'] ?? 'Equipo de Contenidos';
$userRole = $_SESSION['user_role'] ?? 'Vista de demostración';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#101828">
  <meta name="description" content="INCIDEX: seguimiento de incidencias de consultores externos de CERTUS.">
  <title>INCIDEX | Control de incidencias</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
  <script src="assets/js/app.js" defer></script>
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="#dashboard" aria-label="INCIDEX, inicio">
        <span class="brand-mark">i</span>
        <span class="brand-copy"><strong>INCIDEX</strong><small>CONTROL DE INCIDENCIAS</small></span>
      </a>

      <div class="workspace-label">ESPACIO DE TRABAJO</div>
      <nav class="main-nav" aria-label="Navegación principal">
        <a class="nav-link active" href="#dashboard" data-view="dashboard"><span class="nav-icon">▦</span> Tablero</a>
        <a class="nav-link" href="#incidencias" data-view="incidencias"><span class="nav-icon">◎</span> Incidencias <span class="nav-count">08</span></a>
        <a class="nav-link" href="#consultores" data-view="consultores"><span class="nav-icon">♙</span> Consultores</a>
        <a class="nav-link" href="#disenos" data-view="disenos"><span class="nav-icon">▤</span> Diseños</a>
        <div class="nav-divider"></div>
        <div class="workspace-label">ANÁLISIS</div>
        <a class="nav-link" href="#reportes" data-view="reportes"><span class="nav-icon">▥</span> Reportes</a>
      </nav>

      <div class="sidebar-bottom">
        <div class="help-card">
          <span class="help-icon">?</span>
          <strong>¿Necesitas ayuda?</strong>
          <p>Consulta con el equipo administrador de INCIDEX.</p>
        </div>
        <div class="profile">
          <div class="avatar">EC</div>
          <div class="profile-info"><strong><?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?></strong><span><?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8') ?></span></div>
          <span class="profile-menu" aria-hidden="true">•••</span>
        </div>
      </div>
    </aside>

    <main class="main-area">
      <header class="topbar">
        <button class="icon-button mobile-menu" id="menuToggle" aria-label="Abrir menú" aria-expanded="false">☰</button>
        <div class="breadcrumb"><span>INCIDEX</span><b>/</b><strong id="breadcrumbCurrent">Tablero</strong></div>
        <div class="topbar-actions">
          <span class="environment"><i></i> Entorno de trabajo</span>
          <button class="icon-button notification-button" aria-label="Notificaciones" title="Notificaciones">♧</button>
          <div class="top-avatar">EC</div>
        </div>
      </header>

      <div class="content-wrap">
        <section class="view-section active" id="view-dashboard">
          <div class="page-heading">
            <div><div class="eyebrow">RESUMEN GENERAL</div><h1>Tablero de control</h1><p>Monitorea el desempeño y da seguimiento a las incidencias de los consultores.</p></div>
            <div class="heading-actions"><span class="date-chip" id="todayLabel">Resumen actual</span><button class="button button-primary" data-go="incidencias">＋ Nueva incidencia</button></div>
          </div>

          <div class="welcome-strip">
            <div><span class="welcome-kicker">GESTIÓN DE CONTENIDOS · CERTUS</span><h2>Todo bajo control.</h2><p>Centraliza observaciones, identifica patrones y toma decisiones a tiempo.</p></div>
            <div class="welcome-art" aria-hidden="true"><span class="orbit orbit-one"></span><span class="orbit orbit-two"></span><span class="orbit-core">I</span><span class="spark spark-one">✦</span><span class="spark spark-two">✧</span></div>
          </div>

          <div class="section-title-row"><div><h2>Indicadores principales</h2><p>Vista rápida del estado de seguimiento</p></div><span class="demo-label">DATOS DE MUESTRA</span></div>
          <div class="stats-grid">
            <article class="stat-card"><div class="stat-top"><span>Total de incidencias</span><span class="stat-icon purple">◎</span></div><strong class="stat-value">48</strong><span class="stat-foot"><i class="dot purple-dot"></i> Registros del periodo</span></article>
            <article class="stat-card"><div class="stat-top"><span>Abiertas</span><span class="stat-icon orange">◷</span></div><strong class="stat-value">12</strong><span class="stat-foot"><i class="dot orange-dot"></i> Requieren atención</span></article>
            <article class="stat-card"><div class="stat-top"><span>En corrección</span><span class="stat-icon blue">↻</span></div><strong class="stat-value">09</strong><span class="stat-foot"><i class="dot blue-dot"></i> En seguimiento</span></article>
            <article class="stat-card"><div class="stat-top"><span>Cerradas</span><span class="stat-icon green">✓</span></div><strong class="stat-value">27</strong><span class="stat-foot"><i class="dot green-dot"></i> Resueltas</span></article>
          </div>

          <div class="dashboard-grid">
            <section class="panel ranking-panel"><div class="panel-heading"><div><h2>Consultores con más incidencias</h2><p>Ranking referencial por cantidad de registros</p></div><span class="panel-menu">•••</span></div>
              <div class="ranking-list">
                <div class="ranking-row"><span class="rank-number">01</span><div class="consultant-avatar avatar-violet">MR</div><div class="rank-person"><strong>María Ramírez</strong><span>Diseño instruccional</span></div><div class="rank-bar"><i style="width:88%"></i></div><strong class="rank-total">12</strong></div>
                <div class="ranking-row"><span class="rank-number">02</span><div class="consultant-avatar avatar-blue">JC</div><div class="rank-person"><strong>Jorge Castillo</strong><span>Diseño instruccional</span></div><div class="rank-bar"><i style="width:65%"></i></div><strong class="rank-total">9</strong></div>
                <div class="ranking-row"><span class="rank-number">03</span><div class="consultant-avatar avatar-peach">AL</div><div class="rank-person"><strong>Ana López</strong><span>Diseño instruccional</span></div><div class="rank-bar"><i style="width:43%"></i></div><strong class="rank-total">6</strong></div>
                <div class="ranking-row"><span class="rank-number">04</span><div class="consultant-avatar avatar-green">DP</div><div class="rank-person"><strong>Diego Pérez</strong><span>Diseño instruccional</span></div><div class="rank-bar"><i style="width:28%"></i></div><strong class="rank-total">4</strong></div>
              </div>
              <button class="text-button" data-go="consultores">Ver consultores <span>→</span></button>
            </section>

            <section class="panel status-panel"><div class="panel-heading"><div><h2>Estado de incidencias</h2><p>Distribución de los registros</p></div></div>
              <div class="status-chart-wrap"><div class="donut-chart"><div class="donut-center"><strong>48</strong><span>Total</span></div></div><div class="legend-list"><div><i class="legend-dot dot-open"></i><span>Abiertas</span><strong>12</strong></div><div><i class="legend-dot dot-progress"></i><span>En corrección</span><strong>09</strong></div><div><i class="legend-dot dot-closed"></i><span>Cerradas</span><strong>27</strong></div></div></div>
            </section>
          </div>

          <section class="panel recent-panel"><div class="panel-heading"><div><h2>Incidencias recientes</h2><p>Últimos registros del sistema</p></div><button class="text-button" data-go="incidencias">Ver todas <span>→</span></button></div>
            <div class="table-scroll"><table><thead><tr><th>CONSULTOR</th><th>DISEÑO</th><th>TIPO DE INCIDENCIA</th><th>FECHA</th><th>GRAVEDAD</th><th>ESTADO</th></tr></thead><tbody>
              <tr><td><div class="table-person"><span class="mini-avatar avatar-violet">MR</span><strong>María Ramírez</strong></div></td><td>Guía de aprendizaje</td><td>Formato Minedu</td><td>24 nov. 2026</td><td><span class="severity high">Alta</span></td><td><span class="status-pill status-open">Abierta</span></td></tr>
              <tr><td><div class="table-person"><span class="mini-avatar avatar-blue">JC</span><strong>Jorge Castillo</strong></div></td><td>Ficha de sesión</td><td>Contenido incompleto</td><td>23 nov. 2026</td><td><span class="severity medium">Media</span></td><td><span class="status-pill status-progress">En corrección</span></td></tr>
              <tr><td><div class="table-person"><span class="mini-avatar avatar-peach">AL</span><strong>Ana López</strong></div></td><td>Sílabo</td><td>Fuera de plazo</td><td>22 nov. 2026</td><td><span class="severity high">Alta</span></td><td><span class="status-pill status-closed">Cerrada</span></td></tr>
            </tbody></table></div>
          </section>
        </section>

        <section class="view-section" id="view-incidencias">
          <div class="page-heading"><div><div class="eyebrow">SEGUIMIENTO</div><h1>Incidencias</h1><p>Registro y seguimiento de observaciones por consultor y diseño.</p></div><button class="button button-primary" id="newIncidentButton">＋ Nueva incidencia</button></div>
          <div class="panel filter-panel"><div class="filter-heading"><strong>Filtrar registros</strong><span>Busca por fecha, consultor, diseño o estado.</span></div><div class="filters-grid"><label>Consultor<input type="search" placeholder="Nombre del consultor"></label><label>Estado<select><option value="">Todos los estados</option><option>Abierta</option><option>En corrección</option><option>Cerrada</option></select></label><label>Desde<input type="date"></label><label>Hasta<input type="date"></label></div><div class="filter-actions"><button class="button button-light" id="clearFilters">Limpiar filtros</button><button class="button button-primary" id="applyFilters">Aplicar filtros</button></div></div>
          <div class="panel empty-panel"><div class="empty-icon">◎</div><h2>Tu registro central de incidencias</h2><p>En la siguiente etapa conectaremos esta vista con MySQL para guardar, editar y consultar registros reales.</p><button class="button button-primary" id="emptyNewIncident">＋ Registrar incidencia</button></div>
        </section>

        <section class="view-section" id="view-consultores"><div class="page-heading"><div><div class="eyebrow">DIRECTORIO</div><h1>Consultores</h1><p>Administra la información de los consultores externos.</p></div><button class="button button-primary" data-notice="El formulario de consultores se habilitará al conectar la base de datos.">＋ Nuevo consultor</button></div><div class="panel empty-panel"><div class="empty-icon">♙</div><h2>Gestión de consultores</h2><p>Aquí se registrarán y mantendrán los consultores externos, según el requisito RF02.</p></div></section>
        <section class="view-section" id="view-disenos"><div class="page-heading"><div><div class="eyebrow">CATÁLOGO</div><h1>Diseños instruccionales</h1><p>Organiza los diseños asociados a cada consultor.</p></div><button class="button button-primary" data-notice="El formulario de diseños se habilitará al conectar la base de datos.">＋ Nuevo diseño</button></div><div class="panel empty-panel"><div class="empty-icon">▤</div><h2>Gestión de diseños</h2><p>Esta sección permitirá registrar y mantener los diseños instruccionales, según el requisito RF03.</p></div></section>
        <section class="view-section" id="view-reportes"><div class="page-heading"><div><div class="eyebrow">ANÁLISIS</div><h1>Reportes</h1><p>Consulta información por consultor o de manera consolidada.</p></div></div><div class="report-cards"><article class="panel report-card"><span class="report-icon">♙</span><h2>Reporte por consultor</h2><p>Consulta las incidencias asociadas a un consultor externo.</p><button class="button button-light" data-notice="El reporte estará disponible cuando conectemos la base de datos.">Preparar reporte →</button></article><article class="panel report-card"><span class="report-icon">▥</span><h2>Reporte consolidado</h2><p>Filtra incidencias por fecha, consultor, diseño y estado.</p><button class="button button-light" data-notice="El reporte estará disponible cuando conectemos la base de datos.">Preparar reporte →</button></article></div></section>

        <footer class="app-footer"><span>INCIDEX · Gestión de incidencias</span><span>Proyecto académico · CERTUS</span></footer>
      </div>
    </main>
  </div>
  <div class="toast" id="toast" role="status" aria-live="polite"></div>
</body>
</html>
