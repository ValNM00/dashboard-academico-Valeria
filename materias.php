<?php $pageTitle = "Materias"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Académico · Materias</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>

        <div class="content">
            <div class="panel">
                <div class="panel-header">
                    <h2>Lista de Materias</h2>
                    <button class="btn btn-primary" onclick="abrirNuevo()">+ Nueva materia</button>
                </div>
                <div class="panel-rule"></div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Curso</th>
                                <th>Cuatrimestre</th>
                                <th>Año</th>
                                <th>Docente</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaMaterias">
                            <tr><td colspan="6" class="empty-state">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nueva / Editar Materia -->
<div class="modal-overlay" id="modalMateria">
    <div class="modal">
        <h3 id="modalTitulo">Nueva materia</h3>
        <form id="formMateria">
            <input type="hidden" id="matId">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre del curso</label>
                    <input type="text" id="matNcurso" required>
                </div>
                <div class="form-group">
                    <label>Cuatrimestre</label>
                    <select id="matCuatrimestre" required>
                        <option value="I">I</option>
                        <option value="II">II</option>
                        <option value="III">III</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Año</label>
                    <input type="number" id="matAnio" min="2000" max="2100" required>
                </div>
                <div class="form-group">
                    <label>Docente</label>
                    <input type="text" id="matDocente" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalMateria')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
const API = 'api/materias.php';

async function cargarMaterias() {
    const tbody = document.getElementById('tablaMaterias');
    try {
        const data = await apiRequest(API);
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="empty-state">No hay materias registradas todavía.</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(m => `
            <tr>
                <td>${m.id}</td>
                <td>${escapeHtml(m.ncurso)}</td>
                <td>${escapeHtml(m.cuatrimestre)}</td>
                <td>${escapeHtml(m.anio)}</td>
                <td>${escapeHtml(m.docente)}</td>
                <td class="actions-cell">
                    <button class="btn btn-outline btn-sm" onclick='abrirEditar(${JSON.stringify(m)})'>✏️</button>
                    <button class="btn btn-danger btn-sm" onclick="eliminarMateria(${m.id})">🗑️</button>
                </td>
            </tr>
        `).join('');
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="6" class="empty-state">Error: ${escapeHtml(e.message)}</td></tr>`;
    }
}

function abrirNuevo() {
    document.getElementById('modalTitulo').textContent = 'Nueva materia';
    document.getElementById('formMateria').reset();
    document.getElementById('matId').value = '';
    document.getElementById('matAnio').value = new Date().getFullYear();
    openModal('modalMateria');
}

function abrirEditar(m) {
    document.getElementById('modalTitulo').textContent = 'Editar materia';
    document.getElementById('matId').value = m.id;
    document.getElementById('matNcurso').value = m.ncurso;
    document.getElementById('matCuatrimestre').value = m.cuatrimestre;
    document.getElementById('matAnio').value = m.anio;
    document.getElementById('matDocente').value = m.docente;
    openModal('modalMateria');
}

async function eliminarMateria(id) {
    if (!confirm('¿Seguro que deseas eliminar esta materia? También se borrarán sus calificaciones asociadas.')) return;
    try {
        await apiRequest(API, 'DELETE', { id });
        showToast('Materia eliminada', 'success');
        cargarMaterias();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

document.getElementById('formMateria').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const id = document.getElementById('matId').value;
    const payload = {
        ncurso: document.getElementById('matNcurso').value,
        cuatrimestre: document.getElementById('matCuatrimestre').value,
        anio: document.getElementById('matAnio').value,
        docente: document.getElementById('matDocente').value,
    };
    try {
        if (id) {
            payload.id = id;
            await apiRequest(API, 'PUT', payload);
            showToast('Materia actualizada', 'success');
        } else {
            await apiRequest(API, 'POST', payload);
            showToast('Materia agregada', 'success');
        }
        closeModal('modalMateria');
        cargarMaterias();
    } catch (e) {
        showToast(e.message, 'error');
    }
});

document.addEventListener('DOMContentLoaded', cargarMaterias);
</script>
</body>
</html>
