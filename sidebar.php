/* ============================================================
   Dashboard Académico — Tema "Registro" (azul marino + beige)
   Tipografía: Playfair Display (display) + Inter (texto)
   ============================================================ */

@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap');

:root {
    /* Paleta */
    --navy-deep:   #1B2740;
    --navy:        #26375A;
    --navy-light:  #38507D;
    --gold:        #A9843F;
    --gold-soft:   #C7A45C;
    --beige-bg:    #F1ECE0;
    --cream:       #FBF8F1;
    --card-bg:     #FFFEFB;
    --border:      #E3DAC4;
    --text-dark:   #22293B;
    --text-muted:  #7A7461;

    --success:     #55806A;
    --success-bg:  #E7EFE6;
    --warning:     #A9793B;
    --warning-bg:  #F5EBD9;
    --danger:      #9C4B44;
    --danger-bg:   #F4E4E1;

    --sidebar-width: 264px;
    --radius: 10px;
    --shadow: 0 4px 18px rgba(27, 39, 64, 0.07);
}

* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Inter', -apple-system, sans-serif;
    background: var(--beige-bg);
    color: var(--text-dark);
    -webkit-font-smoothing: antialiased;
}

h1, h2, h3, .brand-text, .stat-value {
    font-family: 'Playfair Display', Georgia, serif;
}

.layout { display: flex; min-height: 100vh; }

/* ---------- SIDEBAR ---------- */
.sidebar {
    width: var(--sidebar-width);
    background: var(--navy-deep);
    color: #EFE9DA;
    position: fixed;
    top: 0; left: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease;
    z-index: 100;
    border-right: 1px solid rgba(201, 168, 92, 0.25);
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 30px 26px 24px;
}

.brand-mark {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1.5px solid var(--gold-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Playfair Display', serif;
    font-weight: 600;
    font-size: 1.05rem;
    color: var(--gold-soft);
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.brand-text {
    font-size: 1.12rem;
    font-weight: 600;
    line-height: 1.25;
    color: #F4EFE3;
}

.brand-rule {
    margin: 0 26px 18px;
    border: none;
    border-top: 1px solid rgba(201, 168, 92, 0.25);
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    padding: 6px 16px;
    gap: 2px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    color: rgba(239, 233, 218, 0.72);
    text-decoration: none;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 0.86rem;
    font-weight: 500;
    letter-spacing: 0.4px;
    border-left: 2px solid transparent;
    transition: background 0.2s ease, color 0.2s ease;
}

.nav-link svg { width: 17px; height: 17px; flex-shrink: 0; opacity: 0.85; }

.nav-link:hover { background: rgba(255,255,255,0.05); color: #F4EFE3; }

.nav-link.active {
    background: rgba(201, 168, 92, 0.14);
    color: #F4EFE3;
    border-left-color: var(--gold-soft);
    font-weight: 600;
}

.sidebar-foot {
    margin-top: auto;
    padding: 20px 26px 26px;
    font-size: 0.72rem;
    color: rgba(239, 233, 218, 0.4);
    letter-spacing: 0.5px;
    border-top: 1px solid rgba(201, 168, 92, 0.18);
}

/* ---------- MAIN ---------- */
.main {
    margin-left: var(--sidebar-width);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

.topbar {
    background: var(--cream);
    border-bottom: 1px solid var(--border);
    padding: 24px 36px;
    display: flex;
    align-items: center;
    gap: 16px;
}

.topbar-title {
    margin: 0;
    font-size: 1.7rem;
    font-weight: 600;
    letter-spacing: 0.2px;
    flex: 1;
    color: var(--navy-deep);
}

.menu-toggle {
    display: none;
    background: none;
    border: none;
    font-size: 1.4rem;
    cursor: pointer;
    color: var(--navy-deep);
}

.topbar-user {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-muted);
    font-size: 0.85rem;
    font-weight: 500;
}

.user-avatar {
    width: 34px; height: 34px;
    border-radius: 50%;
    background: var(--navy-deep);
    color: var(--gold-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
}

.content { padding: 36px; max-width: 1280px; }

/* ---------- STAT CARDS ---------- */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 22px;
    margin-bottom: 32px;
}

.stat-card {
    background: var(--card-bg);
    border-radius: var(--radius);
    padding: 24px 24px;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    position: relative;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 20px; bottom: 20px; left: 0;
    width: 3px;
    background: var(--gold-soft);
    border-radius: 0 3px 3px 0;
}

.stat-icon {
    width: 38px; height: 38px;
    color: var(--navy);
    margin-bottom: 14px;
}
.stat-icon svg { width: 100%; height: 100%; }

.stat-value {
    font-size: 2rem;
    font-weight: 600;
    margin: 0 0 2px;
    color: var(--navy-deep);
    line-height: 1;
}
.stat-label {
    color: var(--text-muted);
    font-size: 0.78rem;
    margin: 0;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

/* ---------- PANEL ---------- */
.panel {
    background: var(--card-bg);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    padding: 28px 30px;
    margin-bottom: 26px;
}

.panel-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 12px;
}

.panel-header h2 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    color: var(--navy-deep);
}

.panel-rule {
    height: 2px;
    background: linear-gradient(to right, var(--gold-soft) 46px, var(--border) 46px);
    margin-bottom: 22px;
}

/* ---------- BUTTONS ---------- */
.btn {
    border: none;
    border-radius: 7px;
    padding: 11px 20px;
    font-family: 'Inter', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
    letter-spacing: 0.2px;
    cursor: pointer;
    transition: opacity 0.2s ease, transform 0.1s ease, background 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 7px;
}
.btn:hover { opacity: 0.92; }
.btn:active { transform: scale(0.97); }
.btn-primary { background: var(--navy-deep); color: #F4EFE3; }
.btn-primary:hover { background: var(--navy); }
.btn-success { background: var(--success); color: #fff; }
.btn-danger  { background: transparent; color: var(--danger); border: 1px solid rgba(156, 75, 68, 0.35); }
.btn-danger:hover { background: var(--danger-bg); opacity: 1; }
.btn-outline { background: transparent; border: 1px solid var(--border); color: var(--navy-deep); }
.btn-outline:hover { background: var(--beige-bg); }
.btn-sm { padding: 7px 12px; font-size: 0.78rem; }

/* ---------- FORMS ---------- */
.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 18px;
}

.form-group { display: flex; flex-direction: column; gap: 7px; }
.form-group label {
    font-size: 0.76rem;
    color: var(--text-muted);
    font-weight: 600;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}
.form-group input,
.form-group select {
    padding: 11px 13px;
    border: 1px solid var(--border);
    border-radius: 7px;
    font-size: 0.9rem;
    font-family: 'Inter', sans-serif;
    background: var(--beige-bg);
    color: var(--text-dark);
}
.form-group input:focus, .form-group select:focus {
    outline: none;
    border-color: var(--gold);
    background: var(--cream);
}

/* ---------- TABLE ---------- */
.table-wrapper { overflow-x: auto; }

table.data-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 0.88rem;
}

table.data-table th {
    text-align: left;
    color: var(--text-muted);
    font-weight: 600;
    font-size: 0.74rem;
    letter-spacing: 0.4px;
    text-transform: uppercase;
    padding: 12px 14px;
    border-bottom: 1.5px solid var(--navy-deep);
    white-space: nowrap;
}

table.data-table td {
    padding: 14px 14px;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
    color: var(--text-dark);
}

table.data-table tbody tr:hover { background: var(--beige-bg); }

.badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.2px;
}
.badge-success { background: var(--success-bg); color: var(--success); }
.badge-warning { background: var(--warning-bg); color: var(--warning); }
.badge-danger  { background: var(--danger-bg);  color: var(--danger); }

.actions-cell { display: flex; gap: 6px; }

.empty-state {
    text-align: center;
    padding: 46px 20px;
    color: var(--text-muted);
    font-style: italic;
}

/* ---------- MODAL ---------- */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(27, 39, 64, 0.55);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 200;
}
.modal-overlay.open { display: flex; }

.modal {
    background: var(--cream);
    border-radius: 12px;
    padding: 30px 32px;
    width: 100%;
    max-width: 500px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 16px 50px rgba(27, 39, 64, 0.3);
    border: 1px solid var(--border);
}

.modal h3 {
    margin: 0 0 20px;
    font-size: 1.25rem;
    color: var(--navy-deep);
    font-weight: 600;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

/* ---------- TOAST ---------- */
.toast {
    position: fixed;
    bottom: 26px;
    right: 26px;
    background: var(--navy-deep);
    color: #F4EFE3;
    padding: 14px 22px;
    border-radius: 8px;
    font-size: 0.88rem;
    font-weight: 500;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
    z-index: 300;
    box-shadow: 0 8px 24px rgba(27,39,64,0.25);
}
.toast.show { opacity: 1; transform: translateY(0); }
.toast.error { background: var(--danger); }
.toast.success { background: var(--success); }

/* ---------- RESPONSIVE ---------- */
@media (max-width: 900px) {
    .sidebar { transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); }
    .main { margin-left: 0; }
    .menu-toggle { display: inline-block; }
    .content { padding: 22px; }
}
