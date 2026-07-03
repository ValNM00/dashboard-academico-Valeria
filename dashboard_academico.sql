// ============================================================
// Funciones compartidas por todas las páginas del dashboard
// ============================================================

// --- Menú móvil ---
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('menuToggle');
    const sidebar = document.querySelector('.sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }
});

// --- Escape de HTML para evitar inyección al imprimir datos del usuario ---
function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

// --- Formatear fecha ---
function formatFecha(fechaStr) {
    if (!fechaStr) return '';
    const d = new Date(fechaStr.replace(' ', 'T'));
    if (isNaN(d)) return fechaStr;
    return d.toLocaleDateString('es-CR', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

// --- Badge de color según la nota final ---
function badgeNota(nota) {
    nota = parseFloat(nota);
    let clase = 'badge-danger';
    if (nota >= 90) clase = 'badge-success';
    else if (nota >= 70) clase = 'badge-warning';
    return `<span class="badge ${clase}">${nota.toFixed(2)}</span>`;
}

// --- Toast de notificación ---
function showToast(mensaje, tipo = 'success') {
    let toast = document.getElementById('toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'toast';
        document.body.appendChild(toast);
    }
    toast.textContent = mensaje;
    toast.className = `toast show ${tipo}`;
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// --- Helper genérico para llamadas a la API ---
async function apiRequest(url, method = 'GET', body = null) {
    const options = { method, headers: { 'Content-Type': 'application/json' } };
    if (body) options.body = JSON.stringify(body);
    const res = await fetch(url, options);
    const data = await res.json();
    if (!res.ok) throw new Error(data.error || 'Error en la solicitud');
    return data;
}

// --- Abrir / cerrar modales ---
function openModal(id) {
    document.getElementById(id).classList.add('open');
}
function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}
