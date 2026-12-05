document.addEventListener('DOMContentLoaded', () => {
    // Menú lateral responsive (móvil/tablet)
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarClose = document.getElementById('sidebarClose');

    if (menuToggle && sidebar) {
        menuToggle.addEventListener('click', () => sidebar.classList.add('open'));
    }
    if (sidebarClose && sidebar) {
        sidebarClose.addEventListener('click', () => sidebar.classList.remove('open'));
    }

    // Apertura y cierre genérico de modales
    document.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.modalOpen);
            if (modal) modal.classList.add('open');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.modal');
            if (modal) modal.classList.remove('open');
        });
    });

    document.querySelectorAll('.modal').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.remove('open');
        });
    });

    // Rellenar modal Editar Consultor
    document.querySelectorAll('.btn-edit-consultor').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('editConsultorId').value = btn.dataset.id;
            document.getElementById('editConsultorNombre').value = btn.dataset.nombre;
            document.getElementById('editConsultorCorreo').value = btn.dataset.correo;
            document.getElementById('editConsultorEspecialidad').value = btn.dataset.especialidad;
            document.getElementById('editConsultorEstado').value = btn.dataset.estado;
            document.getElementById('modalConsultorEditar').classList.add('open');
        });
    });

    // Rellenar modal Editar Diseño
    document.querySelectorAll('.btn-edit-diseno').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('editDisenoId').value = btn.dataset.id;
            document.getElementById('editDisenoConsultor').value = btn.dataset.consultor;
            document.getElementById('editDisenoCodigo').value = btn.dataset.codigo;
            document.getElementById('editDisenoNombre').value = btn.dataset.nombre;
            document.getElementById('editDisenoPrograma').value = btn.dataset.programa;
            document.getElementById('editDisenoFecha').value = btn.dataset.fecha;
            document.getElementById('editDisenoEstado').value = btn.dataset.estado;
            document.getElementById('modalDisenoEditar').classList.add('open');
        });
    });

    // Rellenar modal Editar Incidencia
    document.querySelectorAll('.btn-edit-incidencia').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('editIncId').value = btn.dataset.id;
            document.getElementById('editIncConsultor').value = btn.dataset.consultor;
            document.getElementById('editIncDiseno').value = btn.dataset.diseno;
            document.getElementById('editIncFecha').value = btn.dataset.fecha;
            document.getElementById('editIncTipo').value = btn.dataset.tipo;
            document.getElementById('editIncGravedad').value = btn.dataset.gravedad;
            document.getElementById('editIncEstado').value = btn.dataset.estado;
            document.getElementById('editIncRetraso').value = btn.dataset.retraso;
            document.getElementById('editIncDescripcion').value = btn.dataset.descripcion;
            document.getElementById('modalIncidenciaEditar').classList.add('open');
        });
    });
});