<?php
require_once __DIR__ . '/api_client.php';
require_login();
api_health_check();

function page_start($title = 'Dashboard', $active = '') {
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($title) ?> | BusReserve</title>

<link rel="stylesheet" href="assets/css/style.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

html,
body {
    min-height: 100%;
    margin: 0;
    font-family: Arial, sans-serif;
}

body {
    background:
        linear-gradient(rgba(5,10,25,0.72), rgba(5,10,25,0.72)),
        url("assets/systembackground.jpeg") no-repeat center center fixed !important;
    background-size: cover !important;
    color: #111827;
}

body.dark-mode {
    background:
        linear-gradient(rgba(0,0,0,0.86), rgba(0,0,0,0.86)),
        url("assets/systembackground.jpeg") no-repeat center center fixed !important;
    background-size: cover !important;
    color: #f9fafb;
}

.app-layout {
    min-height: 100vh;
    background: transparent !important;
}

/* SIDEBAR */
.sidebar {
    width: 275px;
    background: rgba(255,255,255,0.10);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    color: white;
    padding: 22px 16px;
    position: fixed;
    left: 18px;
    top: 18px;
    bottom: 18px;
    z-index: 999;
    border-radius: 28px;
    border: 1px solid rgba(255,255,255,0.18);
    box-shadow: 0 24px 60px rgba(0,0,0,0.32);
    transition: width 0.35s ease, transform 0.35s ease, background 0.3s ease;
    animation: sidebarSlideIn 0.55s ease;
}

@keyframes sidebarSlideIn {
    from {
        opacity: 0;
        transform: translateX(-35px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

body.dark-mode .sidebar {
    background: rgba(0,0,0,0.34);
    border: 1px solid rgba(255,255,255,0.12);
}

.sidebar.collapsed {
    width: 88px;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    margin-bottom: 28px;
    white-space: nowrap;
    overflow: hidden;
}

.logo-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    border-radius: 17px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    box-shadow: 0 12px 30px rgba(0,198,255,0.45);
    font-size: 20px;
    flex-shrink: 0;
}

.logo-text {
    font-size: 22px;
    font-weight: 900;
    letter-spacing: -0.5px;
}

.sidebar.collapsed .logo-text,
.sidebar.collapsed .nav-text,
.sidebar.collapsed .sidebar-settings-title {
    opacity: 0;
    width: 0;
    display: none;
}

/* NAV */
.nav-link,
.sidebar-btn {
    position: relative;
    width: 100%;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 15px;
    margin-bottom: 9px;
    color: rgba(255,255,255,0.78);
    text-decoration: none;
    border-radius: 18px;
    font-weight: 700;
    transition: 0.25s ease;
    white-space: nowrap;
    overflow: visible;
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 15px;
}

.nav-link:hover,
.sidebar-btn:hover {
    background: rgba(255,255,255,0.16);
    color: white;
    transform: translateX(4px);
}

.nav-link.active {
    background: rgba(255,255,255,0.18);
    color: white;
    box-shadow: inset 0 0 0 1px rgba(255,255,255,0.18),
                0 12px 28px rgba(0,0,0,0.22);
}

/* ACTIVE PAGE INDICATOR LINE */
.nav-link.active::before {
    content: "";
    position: absolute;
    left: -8px;
    top: 12px;
    bottom: 12px;
    width: 4px;
    border-radius: 999px;
    background: linear-gradient(180deg, #00c6ff, #0072ff);
    box-shadow: 0 0 15px rgba(0,198,255,0.9);
}

.nav-icon {
    width: 28px;
    min-width: 28px;
    text-align: center;
    font-size: 18px;
}

/* TOOLTIPS WHEN COLLAPSED */
.sidebar.collapsed .nav-link::after,
.sidebar.collapsed .sidebar-btn::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 78px;
    top: 50%;
    transform: translateY(-50%) translateX(-6px);
    background: rgba(15,23,42,0.96);
    color: white;
    padding: 9px 12px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    opacity: 0;
    pointer-events: none;
    transition: 0.2s ease;
    box-shadow: 0 12px 30px rgba(0,0,0,0.28);
    z-index: 2000;
}

.sidebar.collapsed .nav-link:hover::after,
.sidebar.collapsed .sidebar-btn:hover::after {
    opacity: 1;
    transform: translateY(-50%) translateX(0);
}

.sidebar-bottom {
    position: absolute;
    left: 16px;
    right: 16px;
    bottom: 20px;
}

.sidebar-settings-title {
    color: rgba(255,255,255,0.45);
    font-size: 11px;
    margin: 0 0 10px 14px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
}

/* MAIN */
.main-content {
    margin-left: 315px;
    min-height: 100vh;
    padding: 30px;
    background: transparent !important;
    transition: margin-left 0.35s ease;
    animation: pageFade 0.45s ease;
}

.main-content.expanded {
    margin-left: 128px;
}

@keyframes pageFade {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* TOPBAR */
.topbar {
    margin-bottom: 25px;
}

.topbar h1 {
    margin: 0;
    color: white;
    font-size: 32px;
}

.topbar p {
    margin-top: 5px;
    color: rgba(255,255,255,0.78);
}

/* CARDS */
.card,
.content-card,
.dashboard-card,
.recent-card,
.chart-card {
    background: rgba(255,255,255,0.94) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 22px;
    padding: 22px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    border: 1px solid rgba(255,255,255,0.35);
}

body.dark-mode .card,
body.dark-mode .content-card,
body.dark-mode .dashboard-card,
body.dark-mode .recent-card,
body.dark-mode .chart-card {
    background: rgba(15,23,42,0.92) !important;
    color: #f9fafb !important;
    border-color: rgba(255,255,255,0.12);
}

/* DARK MODE TEXT FIX */
body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode h5,
body.dark-mode h6,
body.dark-mode p,
body.dark-mode label,
body.dark-mode .muted,
body.dark-mode .card-title,
body.dark-mode .card-number,
body.dark-mode .stat,
body.dark-mode .bar-label,
body.dark-mode .subtitle,
body.dark-mode .empty-text {
    color: #f9fafb !important;
}

body.dark-mode .card-title,
body.dark-mode .muted,
body.dark-mode .bar-label,
body.dark-mode .empty-text {
    color: #cbd5e1 !important;
}

body.dark-mode table {
    background: transparent !important;
}

body.dark-mode th {
    background: rgba(255,255,255,0.10) !important;
    color: #f8fafc !important;
}

body.dark-mode td {
    color: #e5e7eb !important;
    border-bottom-color: rgba(255,255,255,0.12) !important;
}

body.dark-mode tr:hover {
    background: rgba(255,255,255,0.08) !important;
}

body.dark-mode input,
body.dark-mode select,
body.dark-mode textarea {
    background: rgba(255,255,255,0.10) !important;
    color: #ffffff !important;
    border: 1px solid rgba(255,255,255,0.25) !important;
}

body.dark-mode option {
    background: #0f172a;
    color: white;
}

/* MOBILE */
@media(max-width: 900px) {
    .sidebar {
        left: 10px;
        top: 10px;
        bottom: 10px;
        width: 88px;
    }

    .sidebar .nav-text,
    .sidebar .logo-text,
    .sidebar-settings-title {
        display: none;
    }

    .main-content,
    .main-content.expanded {
        margin-left: 108px;
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="app-layout">

<aside class="sidebar" id="sidebar">
    <div class="logo">
        <div class="logo-icon">
            <i class="fa-solid fa-bus"></i>
        </div>
        <div class="logo-text">BusReserve</div>
    </div>

    <a href="dashboard.php" data-tooltip="Dashboard" class="nav-link <?= $active == 'dashboard' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fa-solid fa-chart-line"></i></span>
        <span class="nav-text">Dashboard</span>
    </a>

    <a href="buses.php" data-tooltip="Buses" class="nav-link <?= $active == 'buses' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fa-solid fa-bus-simple"></i></span>
        <span class="nav-text">Buses</span>
    </a>

    <a href="routes.php" data-tooltip="Routes" class="nav-link <?= $active == 'routes' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fa-solid fa-route"></i></span>
        <span class="nav-text">Routes</span>
    </a>

    <a href="trips.php" data-tooltip="Trips" class="nav-link <?= $active == 'trips' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fa-solid fa-calendar-days"></i></span>
        <span class="nav-text">Trips</span>
    </a>

    <a href="reservations.php" data-tooltip="Reservations" class="nav-link <?= $active == 'reservations' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fa-solid fa-ticket"></i></span>
        <span class="nav-text">Reservations</span>
    </a>

    <a href="logout.php" data-tooltip="Logout" class="nav-link">
        <span class="nav-icon"><i class="fa-solid fa-right-from-bracket"></i></span>
        <span class="nav-text">Logout</span>
    </a>

    <div class="sidebar-bottom">
        <div class="sidebar-settings-title">Settings</div>

        <button type="button" data-tooltip="Collapse" class="sidebar-btn" onclick="toggleSidebar()">
            <span class="nav-icon"><i class="fa-solid fa-bars-staggered"></i></span>
            <span class="nav-text" id="collapseText">Collapse</span>
        </button>

        <button type="button" data-tooltip="Dark Mode" class="sidebar-btn" onclick="toggleDarkMode()" id="darkBtn">
            <span class="nav-icon" id="darkIcon"><i class="fa-solid fa-moon"></i></span>
            <span class="nav-text" id="darkText">Dark Mode</span>
        </button>
    </div>
</aside>

<main class="main-content" id="mainContent">

<div class="topbar">
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Modern bus reservation management system</p>
</div>

<?php
}

function page_end() {
?>

</main>
</div>

<script>
const sidebar = document.getElementById("sidebar");
const mainContent = document.getElementById("mainContent");
const darkIcon = document.getElementById("darkIcon");
const darkText = document.getElementById("darkText");
const collapseText = document.getElementById("collapseText");

if (localStorage.getItem("sidebar") === "collapsed") {
    sidebar.classList.add("collapsed");
    mainContent.classList.add("expanded");
    collapseText.textContent = "Expand";
}

if (localStorage.getItem("theme") === "dark") {
    document.body.classList.add("dark-mode");
    darkIcon.innerHTML = '<i class="fa-solid fa-sun"></i>';
    darkText.textContent = "Light Mode";
}

function toggleSidebar() {
    sidebar.classList.toggle("collapsed");
    mainContent.classList.toggle("expanded");

    const collapsed = sidebar.classList.contains("collapsed");

    localStorage.setItem("sidebar", collapsed ? "collapsed" : "open");
    collapseText.textContent = collapsed ? "Expand" : "Collapse";
}

function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");

    if (document.body.classList.contains("dark-mode")) {
        localStorage.setItem("theme", "dark");
        darkIcon.innerHTML = '<i class="fa-solid fa-sun"></i>';
        darkText.textContent = "Light Mode";
    } else {
        localStorage.setItem("theme", "light");
        darkIcon.innerHTML = '<i class="fa-solid fa-moon"></i>';
        darkText.textContent = "Dark Mode";
    }
}
</script>

</body>
</html>

<?php
}
?>