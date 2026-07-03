<?php $pageTitle = "Inicio"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Académico · Inicio</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main">
        <?php include 'includes/header.php'; ?>

        <div class="content">
            <div class="stats-grid" id="statsGrid">
                <div class="stat-card students">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20c0-3.5 2.9-6 6.5-6s6.5 2.5 6.5 6"/><circle cx="17" cy="8.5" r="2.6"/><path d="M15.5 14.2c2.9.4 5 2.6 5 5.8"/></svg></div>
                    <div>
                        <p class="stat-value" id="statEstudiantes">–</p>
                        <p class="stat-label">Estudiantes</p>
                    </div>
                </div>
                <div class="stat-card subjects">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4.5c2-1 5-1 8 0v15c-3-1-6-1-8 0Z"/><path d="M20 4.5c-2-1-5-1-8 0v15c3-1 6-1 8 0Z"/></svg></div>
                    <div>
                        <p class="stat-value" id="statMaterias">–</p>
                        <p class="stat-label">Materias</p>
                    </div>
                </div>
                <div class="stat-card grades">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4.5" y="3" width="15" height="18" rx="1.5"/><path d="M8.5 8h7M8.5 12h7M8.5 16h4"/></svg></div>
                    <div>
                        <p class="stat-value" id="statNotas">–</p>
                        <p class="stat-label">Calificaciones registradas</p>
                    </div>
                </div>
                <div class="stat-card average">
                    <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19V10M10 19V5M16 19v-7M20 19H4"/></svg></div>
                    <div>
                        <p class="stat-value" id="statPromedio">–</p>
                        <p class="stat-label">Promedio general</p>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2>Historial reciente de notas</h2>
                    <a href="calificaciones.php" class="btn btn-outline btn-sm">Ver todo →</a>
                </div>
                <div class="panel-rule"></div>
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Materia</th>
                                <th>Nota final</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody id="recientesBody">
                            <tr><td colspan="4" class="empty-state">Cargando...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/script.js"></script>
<script>
async function cargarInicio() {
    try {
        const res = await fetch('api/stats.php');
        const data = await res.json();

        document.getElementById('statEstudiantes').textContent = data.total_estudiantes;
        document.getElementById('statMaterias').textContent = data.total_materias;
        document.getElementById('statNotas').textContent = data.total_notas;
        document.getElementById('statPromedio').textContent = data.promedio_general;

        const tbody = document.getElementById('recientesBody');
        if (!data.recientes.length) {
            tbody.innerHTML = '<tr><td colspan="4" class="empty-state">Aún no hay calificaciones registradas.</td></tr>';
            return;
        }
        tbody.innerHTML = data.recientes.map(r => `
            <tr>
                <td>${escapeHtml(r.estudiante)}</td>
                <td>${escapeHtml(r.materia)}</td>
                <td>${badgeNota(r.nota_final)}</td>
                <td>${formatFecha(r.creado_en)}</td>
            </tr>
        `).join('');
    } catch (e) {
        console.error(e);
    }
}
document.addEventListener('DOMContentLoaded', cargarInicio);
</script>
</body>
</html>
