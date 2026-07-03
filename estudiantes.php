<?php $pageTitle = "Estudiantes"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Académico · Estudiantes</title>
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
                    <h2>Lista de Estudiantes</h2>
                    <button class="btn btn-primary" onclick="abrirNuevo()">+ Nuevo estudiante</button>
                </div>
                <div class="panel-rule"></div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>Cédula</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>País</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaEstudiantes">
                            <tr><td colspan="7" class="empty-state">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nuevo / Editar Estudiante -->
<div class="modal-overlay" id="modalEstudiante">
    <div class="modal">
        <h3 id="modalTitulo">Nuevo estudiante</h3>
        <form id="formEstudiante">
            <input type="hidden" id="estId">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nombre completo</label>
                    <input type="text" id="estNombre" required>
                </div>
                <div class="form-group">
                    <label>Cédula</label>
                    <input type="text" id="estCedula" required>
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" id="estTelefono">
                </div>
                <div class="form-group">
                    <label>Correo</label>
                    <input type="email" id="estCorreo">
                </div>
                <div class="form-group">
                    <label>País</label>
                    <input type="text" id="estPais">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline" onclick="closeModal('modalEstudiante')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
const API = 'api/estudiantes.php';

async function cargarEstudiantes() {
    const tbody = document.getElementById('tablaEstudiantes');
    try {
        const data = await apiRequest(API);
        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="empty-state">No hay estudiantes registrados todavía.</td></tr>';
            return;
        }
        tbody.innerHTML = data.map(e => `
            <tr>
                <td>${e.id}</td>
                <td>${escapeHtml(e.nombre)}</td>
                <td>${escapeHtml(e.cedula)}</td>
                <td>${escapeHtml(e.telefono)}</td>
                <td>${escapeHtml(e.correo)}</td>
                <td>${escapeHtml(e.pais)}</td>
                <td class="actions-cell">
                    <button class="btn btn-outline btn-sm" onclick='abrirEditar(${JSON.stringify(e)})'>✏️</button>
                    <button class="btn btn-danger btn-sm" onclick="eliminarEstudiante(${e.id})">🗑️</button>
                </td>
            </tr>
        `).join('');
    } catch (e) {
        tbody.innerHTML = `<tr><td colspan="7" class="empty-state">Error: ${escapeHtml(e.message)}</td></tr>`;
    }
}

function abrirNuevo() {
    document.getElementById('modalTitulo').textContent = 'Nuevo estudiante';
    document.getElementById('formEstudiante').reset();
    document.getElementById('estId').value = '';
    openModal('modalEstudiante');
}

function abrirEditar(e) {
    document.getElementById('modalTitulo').textContent = 'Editar estudiante';
    document.getElementById('estId').value = e.id;
    document.getElementById('estNombre').value = e.nombre;
    document.getElementById('estCedula').value = e.cedula;
    document.getElementById('estTelefono').value = e.telefono || '';
    document.getElementById('estCorreo').value = e.correo || '';
    document.getElementById('estPais').value = e.pais || '';
    openModal('modalEstudiante');
}

async function eliminarEstudiante(id) {
    if (!confirm('¿Seguro que deseas eliminar este estudiante? También se borrarán sus calificaciones.')) return;
    try {
        await apiRequest(API, 'DELETE', { id });
        showToast('Estudiante eliminado', 'success');
        cargarEstudiantes();
    } catch (e) {
        showToast(e.message, 'error');
    }
}

document.getElementById('formEstudiante').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const id = document.getElementById('estId').value;
    const payload = {
        nombre: document.getElementById('estNombre').value,
        cedula: document.getElementById('estCedula').value,
        telefono: document.getElementById('estTelefono').value,
        correo: document.getElementById('estCorreo').value,
        pais: document.getElementById('estPais').value,
    };
    try {
        if (id) {
            payload.id = id;
            await apiRequest(API, 'PUT', payload);
            showToast('Estudiante actualizado', 'success');
        } else {
            await apiRequest(API, 'POST', payload);
            showToast('Estudiante agregado', 'success');
        }
        closeModal('modalEstudiante');
        cargarEstudiantes();
    } catch (e) {
        showToast(e.message, 'error');
    }
});

document.addEventListener('DOMContentLoaded', cargarEstudiantes);
</script>
</body>
</html>
