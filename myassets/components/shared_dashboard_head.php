<!--
  shared_dashboard_head.php — Dashboard CSS/JS includes
  Uses the same design tokens as index.php (main.css)
  Include after <meta> tags, before </head>
-->
<!-- Bootstrap 5 -->
<link rel="stylesheet" href="../myassets/css/bootstrap.min.css">
<!-- Main Design System (index tokens) -->
<link rel="stylesheet" href="../myassets/css/main.css">
<!-- Font Awesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- AOS -->
<link rel="stylesheet" href="../myassets/css/aos.css">

<style>
/* ===== Dashboard Layout Overrides ===== */
:root {
  --sidebar-w: 260px;
  --sidebar-collapsed: 72px;
  --topbar-h: 64px;
  --transition-fast: 0.2s cubic-bezier(0.4,0,0.2,1);
}

.dash-body {
  background: var(--surface-2);
  min-height: 100vh;
}
.dash-body.dark-mode {
  --ink: #f0f4ff;
  --surface: #0a0e1a;
  --surface-2: #0f1420;
  --text-muted: #8b9ab5;
  --border: rgba(255,255,255,0.08);
  --accent-glow: rgba(79,53,243,0.2);
}

/* ===== TOP BAR ===== */
.dash-topbar {
  position: fixed;
  top: 0; left: var(--sidebar-w); right: 0;
  height: var(--topbar-h);
  background: var(--surface);
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 24px;
  z-index: 100;
  transition: left var(--transition-fast);
}
.dash-topbar.sidebar-collapsed {
  left: var(--sidebar-collapsed);
}
.dash-topbar-left {
  display: flex; align-items: center; gap: 16px;
}
.dash-hamburger {
  background: none; border: 1px solid var(--border);
  width: 38px; height: 38px; border-radius: 10px;
  cursor: pointer; display: flex; align-items: center; justify-content: center;
  color: var(--ink); font-size: 1.1rem;
  transition: all var(--transition-fast);
}
.dash-hamburger:hover { background: var(--surface-2); border-color: var(--accent); color: var(--accent); }
.dash-breadcrumb {
  font-size: 0.82rem; color: var(--text-muted);
  display: flex; align-items: center; gap: 6px;
}
.dash-breadcrumb a { color: var(--accent); }
.dash-breadcrumb span { opacity: 0.7; }

.dash-topbar-right {
  display: flex; align-items: center; gap: 12px;
}
.dash-user-btn {
  display: flex; align-items: center; gap: 10px;
  background: var(--surface-2); border: 1px solid var(--border);
  padding: 6px 14px 6px 6px; border-radius: 100px;
  cursor: pointer; transition: all var(--transition-fast);
  position: relative;
}
.dash-user-btn:hover { border-color: var(--accent); }
.dash-user-avatar {
  width: 34px; height: 34px; border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), #3d28d4);
  color: #fff; display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 0.85rem; font-family: var(--font-display);
}
.dash-user-name { font-weight: 600; font-size: 0.85rem; color: var(--ink); }
.dash-user-dropdown {
  position: absolute; top: calc(100% + 8px); right: 0;
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius); min-width: 200px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
  padding: 6px; opacity: 0; visibility: hidden;
  transform: translateY(-6px); transition: all var(--transition-fast);
  list-style: none;
}
.dash-user-btn.active .dash-user-dropdown,
.dash-user-dropdown.show { opacity: 1; visibility: visible; transform: translateY(0); }
.dash-user-dropdown li a {
  display: flex; align-items: center; gap: 10px;
  padding: 10px 14px; border-radius: 10px;
  font-size: 0.85rem; color: var(--ink); font-weight: 500;
  transition: background 0.15s;
}
.dash-user-dropdown li a:hover { background: var(--surface-2); color: var(--accent); }
.dash-user-dropdown li a i { width: 18px; text-align: center; }

/* ===== SIDEBAR ===== */
.dash-sidebar {
  position: fixed;
  top: 0; left: 0; bottom: 0;
  width: var(--sidebar-w);
  background: var(--surface);
  border-right: 1px solid var(--border);
  z-index: 200;
  display: flex; flex-direction: column;
  transition: width var(--transition-fast), transform var(--transition-fast);
  overflow-y: auto; overflow-x: hidden;
}
.dash-sidebar.collapsed {
  width: var(--sidebar-collapsed);
}
.dash-sidebar-brand {
  height: var(--topbar-h);
  display: flex; align-items: center; gap: 10px;
  padding: 0 20px;
  border-bottom: 1px solid var(--border);
  flex-shrink: 0;
}
.dash-sidebar-brand img { width: 32px; height: 32px; border-radius: 8px; }
.dash-sidebar-brand span {
  font-family: var(--font-display); font-weight: 800; font-size: 1.05rem;
  color: var(--ink); white-space: nowrap;
  transition: opacity var(--transition-fast);
}
.dash-sidebar.collapsed .dash-sidebar-brand span { opacity: 0; width: 0; overflow: hidden; }

.dash-nav {
  flex: 1; padding: 16px 12px;
  display: flex; flex-direction: column; gap: 4px;
  list-style: none;
}
.dash-nav-section {
  font-size: 0.68rem; font-weight: 700; text-transform: uppercase;
  letter-spacing: 0.1em; color: var(--text-muted);
  padding: 16px 12px 6px;
  white-space: nowrap;
  transition: opacity var(--transition-fast);
}
.dash-sidebar.collapsed .dash-nav-section { opacity: 0; height: 0; padding: 0; overflow: hidden; }

.dash-nav a {
  display: flex; align-items: center; gap: 12px;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 0.88rem; font-weight: 500;
  color: var(--ink); opacity: 0.7;
  transition: all var(--transition-fast);
  white-space: nowrap;
  text-decoration: none;
}
.dash-nav a:hover { background: var(--surface-2); opacity: 1; color: var(--accent); }
.dash-nav a.active { background: var(--accent-glow); color: var(--accent); opacity: 1; font-weight: 600; }
.dash-nav a i { width: 20px; text-align: center; font-size: 1rem; flex-shrink: 0; }
.dash-nav a .nav-label {
  transition: opacity var(--transition-fast);
}
.dash-sidebar.collapsed .dash-nav a .nav-label { opacity: 0; width: 0; overflow: hidden; }
.dash-sidebar.collapsed .dash-nav a { justify-content: center; padding: 12px; }

/* ===== MAIN CONTENT ===== */
.dash-main {
  margin-left: var(--sidebar-w);
  margin-top: var(--topbar-h);
  padding: 24px;
  min-height: calc(100vh - var(--topbar-h));
  transition: margin-left var(--transition-fast);
}
.dash-main.sidebar-collapsed {
  margin-left: var(--sidebar-collapsed);
}

/* ===== DASHBOARD CARDS ===== */
.dash-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 24px;
  transition: all var(--transition-fast);
  margin-bottom: 16px;
}
.dash-card:hover { box-shadow: 0 4px 24px rgba(0,0,0,0.06); }
.dash-card-header {
  padding: 0 0 16px 0; margin-bottom: 16px;
  border-bottom: 1px solid var(--border);
}
.dash-card-header h3 { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; margin: 0; }
.dash-card-body { padding: 0; }
.dash-card-popular { border: 2px solid var(--accent); position: relative; }
.dash-card-badge {
  position: absolute; top: -12px; left: 50%; transform: translateX(-50%);
  background: var(--accent); color: #fff; padding: 4px 16px;
  border-radius: 100px; font-size: 0.75rem; font-weight: 700;
  white-space: nowrap;
}
.dash-card .dash-card-body:first-child { padding-top: 0; }

/* Stats grid (compact icon-left cards) */
.dash-stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 14px;
  margin-bottom: 8px;
}
.dash-stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-left: 3px solid var(--stat-color, var(--accent));
  border-radius: var(--radius);
  padding: 18px 20px;
  display: flex; align-items: center; gap: 14px;
  transition: all var(--transition-fast);
}
.dash-stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.08); }
.dash-stat-icon {
  width: 44px; height: 44px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; flex-shrink: 0;
  background: color-mix(in srgb, var(--stat-color, var(--accent)) 12%, transparent);
  color: var(--stat-color, var(--accent));
}
.dash-stat-body { flex: 1; }
.dash-stat-value { font-family: var(--font-display); font-size: 1.45rem; font-weight: 800; color: var(--ink); line-height: 1.2; }
.dash-stat-label { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; }

/* Header card (welcome area) */
.dash-page-heading { margin-bottom: 20px; }
.dash-page-heading h1 { font-family: var(--font-display); font-size: 1.5rem; font-weight: 800; margin: 0 0 4px 0; display: flex; align-items: center; gap: 10px; }
.dash-page-heading h1 i { color: var(--accent); font-size: 1.3rem; }
.dash-page-heading .text-muted { color: var(--text-muted); font-size: 0.88rem; margin: 0; }
.dash-header-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius-lg); padding: 24px 28px;
  display: flex; align-items: center; justify-content: space-between;
  flex-wrap: wrap; gap: 16px;
}
.dash-header-left { display: flex; align-items: center; gap: 16px; }
.dash-header-logo { width: 52px; height: 52px; border-radius: 14px; border: 2px solid var(--accent-glow); }
.dash-header-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; font-size: 0.84rem; color: var(--text-muted); margin-top: 4px; }
.dash-header-meta .sep { opacity: 0.4; }
.dash-header-meta strong { color: var(--ink); }

/* Action buttons group */
.dash-actions { display: flex; gap: 6px; align-items: center; }

/* Simple table (compatible with DataTables) */
.dash-table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
.dash-table th {
  background: var(--surface-2); padding: 14px 16px; text-align: left;
  font-weight: 600; font-size: 0.8rem; text-transform: uppercase;
  letter-spacing: 0.05em; color: var(--text-muted); border-bottom: 1px solid var(--border);
}
.dash-table td { padding: 12px 16px; border-bottom: 1px solid var(--border); color: var(--ink); }
.dash-table tr:hover td { background: var(--surface-2); }

/* ===== TABLES (legacy wrap) ===== */
.dash-table-wrap {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  overflow: auto;
}
.dash-table-wrap table {
  width: 100%; border-collapse: collapse;
  font-size: 0.88rem;
}
.dash-table-wrap th {
  background: var(--surface-2);
  padding: 14px 16px; text-align: left;
  font-weight: 600; font-size: 0.8rem;
  text-transform: uppercase; letter-spacing: 0.05em;
  color: var(--text-muted);
  border-bottom: 1px solid var(--border);
}
.dash-table-wrap td {
  padding: 12px 16px;
  border-bottom: 1px solid var(--border);
  color: var(--ink);
}
.dash-table-wrap tr:hover td { background: var(--surface-2); }

/* ===== FORMS ===== */
.dash-form .row { margin-bottom: 0; }
.dash-form-group { margin-bottom: 16px; }
.dash-form-group label {
  display: block; font-weight: 600; font-size: 0.84rem;
  margin-bottom: 6px; color: var(--ink);
}
.dash-form-group small { display: block; color: var(--text-muted); font-size: 0.76rem; margin-top: 4px; }
.dash-form-group input,
.dash-form-group select,
.dash-form-group textarea,
.dash-input {
  width: 100%; padding: 11px 16px;
  border: 1px solid var(--border);
  border-radius: var(--radius-sm);
  background: var(--surface-2);
  font-family: var(--font-body); font-size: 0.92rem;
  color: var(--ink); transition: border-color 0.2s;
  box-sizing: border-box;
}
.dash-form-group input:focus,
.dash-form-group select:focus,
.dash-form-group textarea:focus,
.dash-input:focus {
  outline: none; border-color: var(--accent);
  box-shadow: 0 0 0 3px var(--accent-glow);
}
.dash-input-wrap { position: relative; }
.dash-input-icon {
  position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
  color: var(--text-muted); font-size: 0.95rem; pointer-events: none;
}
.dash-input-wrap .dash-input { padding-left: 42px; }

/* Button variants */
.btn-sm {
  display: inline-flex; align-items: center; gap: 4px;
  padding: 6px 12px; border-radius: 8px; font-size: 0.82rem;
  font-weight: 600; cursor: pointer; transition: all var(--transition-fast);
  background: transparent; border: 1px solid var(--border);
  color: var(--ink); text-decoration: none;
}
.btn-sm:hover { border-color: var(--accent); color: var(--accent); }
.btn-outline-p {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 10px 20px; border-radius: var(--radius-sm);
  font-weight: 600; font-size: 0.9rem; cursor: pointer;
  background: transparent; border: 1.5px solid var(--border);
  color: var(--ink); text-decoration: none;
  transition: all var(--transition-fast);
}
.btn-outline-p:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-glow); }
.btn-primary-p {
  display: inline-flex; align-items: center; justify-content: center; gap: 6px;
  padding: 10px 22px; border-radius: var(--radius-sm);
  font-weight: 700; font-size: 0.9rem; cursor: pointer;
  background: linear-gradient(135deg, var(--accent), #3d28d4);
  color: #fff; border: none; text-decoration: none;
  transition: all var(--transition-fast);
  box-shadow: 0 4px 18px var(--accent-glow);
}
.btn-primary-p:hover { transform: translateY(-1px); box-shadow: 0 6px 24px rgba(79,53,243,0.35); color: #fff; }

/* ===== BADGES ===== */
.dash-badge {
  display: inline-block; padding: 4px 12px;
  border-radius: 100px; font-size: 0.75rem; font-weight: 700;
}
.dash-badge-success { background: rgba(16,185,129,0.12); color: #10b981; }
.dash-badge-danger  { background: rgba(239,68,68,0.12); color: #ef4444; }
.dash-badge-warning { background: rgba(245,158,11,0.12); color: #f59e0b; }
.dash-badge-info    { background: rgba(6,182,212,0.12); color: #06b6d4; }

/* ===== PAGE HEADER (inside dashboard) ===== */
.dash-page-header {
  display: flex; align-items: center; justify-content: space-between;
  margin-bottom: 24px; flex-wrap: wrap; gap: 12px;
}
.dash-page-header h2 {
  font-family: var(--font-display); font-size: 1.5rem; font-weight: 700;
}

/* ============================================================
   RESPONSIVE — Dashboard Mobile Optimizations
   ============================================================ */

/* ----- 1199px: Small Desktop ----- */
@media (max-width: 1199px) {
  .dash-stats-grid { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; }
  .dash-stat-value { font-size: 1.25rem; }
  .dash-stat-icon { width: 38px; height: 38px; font-size: 1rem; }
  .dash-main { padding: 20px 16px; }
}

/* ----- 991px: Tablet / Mobile Sidebar Collapse ----- */
@media (max-width: 991px) {
  /* Sidebar off-canvas */
  .dash-sidebar { transform: translateX(-100%); }
  .dash-sidebar.mobile-open {
    transform: translateX(0);
    box-shadow: 8px 0 40px rgba(0,0,0,0.3);
  }
  .dash-topbar { left: 0; }
  .dash-main { margin-left: 0; }
  .dash-sidebar-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,0.5);
    z-index: 150; display: none;
  }
  .dash-sidebar-overlay.show { display: block; }

  /* Topbar */
  .dash-breadcrumb { display: none; }
  .dash-user-name { display: none; }
  .dash-user-btn { padding: 6px; }
  .dash-topbar { padding: 0 16px; }
  .dash-user-dropdown { right: -8px; min-width: 180px; }

  /* Stats grid */
  .dash-stats-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
  .dash-stat-card { padding: 14px 16px; }
  .dash-stat-value { font-size: 1.2rem; }
  .dash-stat-label { font-size: 0.72rem; }

  /* Header card */
  .dash-header-card { padding: 18px 20px; flex-direction: column; align-items: flex-start; }
  .dash-header-meta { flex-wrap: wrap; }
  .dash-page-heading h1 { font-size: 1.25rem; }
  .dash-header-logo { width: 42px; height: 42px; }

  /* Page header */
  .dash-page-header { flex-direction: column; align-items: flex-start; gap: 8px; }
  .dash-page-header h2 { font-size: 1.25rem; }
  .dash-actions { width: 100%; flex-wrap: wrap; }

  /* Cards */
  .dash-card { padding: 18px; border-radius: var(--radius); }

  /* Forms */
  .dash-form-group input,
  .dash-form-group select,
  .dash-form-group textarea,
  .dash-input { padding: 10px 14px; font-size: 0.85rem; }

  /* Buttons full-width on mobile */
  .dash-page-header .btn-primary-p,
  .dash-page-header .btn-outline-p,
  .dash-actions .btn-primary-p,
  .dash-actions .btn-outline-p { width: 100%; justify-content: center; }

  /* Modal/dialog adjustments */
  .modal-dialog { margin: 12px; max-width: calc(100vw - 24px); }
}

/* ----- 767px: Phone Landscape ----- */
@media (max-width: 767px) {
  .dash-main { padding: 16px 12px; }

  /* Stats → single col */
  .dash-stats-grid { grid-template-columns: 1fr; gap: 8px; }
  .dash-stat-card { padding: 14px; }
  .dash-stat-value { font-size: 1.15rem; }
  .dash-stat-icon { width: 36px; height: 36px; font-size: 0.95rem; border-radius: 10px; }
  .dash-stat-body { gap: 1px; }

  /* Header */
  .dash-header-card { padding: 14px 16px; border-radius: var(--radius); }
  .dash-header-left { gap: 10px; }
  .dash-header-logo { width: 36px; height: 36px; border-radius: 10px; }
  .dash-page-heading h1 { font-size: 1.1rem; }
  .dash-header-meta { font-size: 0.76rem; gap: 4px; }

  /* Tables → horizontal scroll */
  .dash-table-wrap { border-radius: var(--radius); }
  .dash-table-wrap table { font-size: 0.8rem; }
  .dash-table-wrap th,
  .dash-table-wrap td { padding: 10px 12px; white-space: nowrap; }
  .dash-table th,
  .dash-table td { padding: 10px 12px; font-size: 0.8rem; }

  /* Cards */
  .dash-card { padding: 16px; margin-bottom: 12px; }
  .dash-card-header { padding-bottom: 12px; margin-bottom: 12px; }
  .dash-card-header h3 { font-size: 1rem; }

  /* Forms */
  .dash-form-group { margin-bottom: 12px; }
  .dash-form-group label { font-size: 0.8rem; }
  .dash-form-group small { font-size: 0.72rem; }
  .dash-form-group input,
  .dash-form-group select,
  .dash-form-group textarea,
  .dash-input { padding: 9px 12px; font-size: 0.84rem; border-radius: 10px; }

  /* Buttons */
  .btn-primary-p, .btn-outline-p { padding: 9px 16px; font-size: 0.82rem; width: 100%; justify-content: center; }
  .btn-sm { padding: 5px 10px; font-size: 0.76rem; }

  /* Badges */
  .dash-badge { padding: 3px 10px; font-size: 0.7rem; }

  /* Page header */
  .dash-page-header h2 { font-size: 1.15rem; }
  .dash-page-header { margin-bottom: 16px; }

  /* API banner */
  .dash-card .dash-card-body[style*="background:var(--accent)"] {
    flex-direction: column; text-align: center; gap: 8px !important; padding: 16px !important;
  }

  /* Topbar */
  .dash-topbar { height: 56px; }
  :root { --topbar-h: 56px; }
  .dash-user-avatar { width: 30px; height: 30px; font-size: 0.75rem; }

  /* DataTables overrides */
  .dataTables_wrapper .dataTables_length,
  .dataTables_wrapper .dataTables_filter { float: none; text-align: left; margin-bottom: 8px; }
  .dataTables_wrapper .dataTables_filter input { width: 100%; max-width: 200px; }
  .dataTables_wrapper .dataTables_info,
  .dataTables_wrapper .dataTables_paginate { float: none; text-align: center; }
  .dataTables_paginate .paginate_button { padding: 4px 8px; font-size: 0.78rem; }
}

/* ----- 576px: Phone Portrait ----- */
@media (max-width: 576px) {
  .dash-main { padding: 14px 10px; }
  .dash-topbar { padding: 0 12px; }

  .dash-stat-card { padding: 12px; border-left-width: 2px; }
  .dash-stat-value { font-size: 1.05rem; }
  .dash-stat-icon { width: 32px; height: 32px; font-size: 0.85rem; border-radius: 8px; }

  .dash-card { padding: 14px; }
  .dash-page-heading h1 { font-size: 1rem; }
  .dash-header-meta { font-size: 0.72rem; }

  /* Stack form rows */
  .dash-form .row > [class*="col-"] { width: 100%; margin-bottom: 8px; }

  /* Subscription / pricing cards */
  .pricing-card, .plan-card { margin-bottom: 12px; }
}

/* ----- 480px: Small Phones ----- */
@media (max-width: 480px) {
  .dash-main { padding: 12px 8px; }
  .dash-topbar { height: 52px; }
  :root { --topbar-h: 52px; }

  .dash-stat-card { padding: 10px 12px; gap: 10px; }
  .dash-stat-value { font-size: 0.95rem; }
  .dash-stat-label { font-size: 0.68rem; }
  .dash-stat-icon { width: 30px; height: 30px; font-size: 0.8rem; }

  .dash-card { padding: 12px; border-radius: 12px; }
  .dash-header-card { padding: 12px; }
  .dash-page-heading h1 { font-size: 0.95rem; }
  .dash-header-logo { width: 30px; height: 30px; }

  .dash-table-wrap th,
  .dash-table-wrap td { padding: 8px 10px; font-size: 0.75rem; }
  .dash-table th, .dash-table td { padding: 8px 10px; font-size: 0.75rem; }

  .btn-primary-p, .btn-outline-p { padding: 8px 14px; font-size: 0.78rem; border-radius: 8px; }
  .btn-sm { padding: 4px 8px; font-size: 0.72rem; }

  .modal-dialog { margin: 6px; }

  /* Sidebar panel narrower */
  .dash-sidebar { width: min(260px, 85vw); }
}

/* ===== Dark mode for dashboard pages ===== */
.dash-body.dark-mode .dash-topbar,
.dash-body.dark-mode .dash-sidebar,
.dash-body.dark-mode .dash-card,
.dash-body.dark-mode .dash-stat-card,
.dash-body.dark-mode .dash-table-wrap { background: #0f1420; }

.dash-body.dark-mode .dash-table-wrap th { background: #151b2a; }

/* ===== Reduced Motion (Accessibility) ===== */
@media (prefers-reduced-motion: reduce) {
  .dash-stat-card,
  .dash-card,
  .dash-sidebar,
  .dash-topbar,
  .dash-main { transition: none !important; }
}
</style>
