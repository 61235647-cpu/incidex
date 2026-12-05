<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand-logo">
            <span class="logo-bars">|||</span>
            <div>
                <strong>INCIDEX</strong>
                <small>CERTUS</small>
            </div>
        </div>
        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Cerrar menú">&times;</button>
    </div>

    <nav class="sidebar-nav">
        <a href="index.php?page=dashboard" class="nav-link <?= $paginaActual === 'dashboard' ? 'active' : '' ?>">
            <span>Dashboard</span>
        </a>
        <a href="index.php?page=consultores" class="nav-link <?= $paginaActual === 'consultores' ? 'active' : '' ?>">
            <span>Consultores</span>
        </a>
        <a href="index.php?page=disenos" class="nav-link <?= $paginaActual === 'disenos' ? 'active' : '' ?>">
            <span>Diseños</span>
        </a>
        <a href="index.php?page=incidencias" class="nav-link <?= $paginaActual === 'incidencias' ? 'active' : '' ?>">
            <span>Incidencias</span>
        </a>
        <a href="index.php?page=reportes" class="nav-link <?= $paginaActual === 'reportes' ? 'active' : '' ?>">
            <span>Reportes</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="help-box">
            <strong>¿Necesitas ayuda?</strong>
            <p>Consulta la guía rápida de registro y control de formatos Minedu.</p>
        </div>
        <a href="logout.php" class="logout-link">Cerrar sesión</a>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>