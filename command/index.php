
<?php
// IoT Sensor Dashboard - Frontend Only
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>IoT Sensor Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
:root {
    --bg: #0b1120;
    --sidebar: #101a2d;
    --card: #151f32;
    --border: #26344b;
    --text: #e5edf8;
    --muted: #8796ad;
    --blue: #3b82f6;
    --green: #22c55e;
    --red: #ef4444;
    --yellow: #f59e0b;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
}

.layout {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */

.sidebar {
    width: 250px;
    background: var(--sidebar);
    border-right: 1px solid var(--border);
    padding: 28px 18px;
    position: fixed;
    height: 100vh;
}

.logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 21px;
    font-weight: 800;
    margin-bottom: 45px;
    padding-left: 10px;
}

.logo-icon {
    width: 40px;
    height: 40px;
    background: #2563eb;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: white;
}

.nav-title {
    color: var(--muted);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.3px;
    margin: 25px 10px 12px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 13px 14px;
    color: var(--muted);
    text-decoration: none;
    border-radius: 9px;
    margin-bottom: 5px;
    font-size: 14px;
    transition: .2s;
}

.nav-item:hover,
.nav-item.active {
    background: #1e3a65;
    color: #60a5fa;
}

.nav-item i {
    width: 18px;
}

.sidebar-bottom {
    position: absolute;
    bottom: 25px;
    left: 18px;
    right: 18px;
    padding: 15px;
    background: #17243a;
    border-radius: 12px;
    font-size: 12px;
    color: var(--muted);
}

/* Main */

.main {
    margin-left: 250px;
    width: calc(100% - 250px);
    padding: 30px 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
    gap: 15px;
}

.topbar h1 {
    font-size: 25px;
    font-weight: 700;
}

.subtitle {
    color: var(--muted);
    font-size: 13px;
    margin-top: 7px;
}

.top-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.icon-btn {
    width: 42px;
    height: 42px;
    border: 1px solid var(--border);
    background: var(--card);
    color: var(--text);
    border-radius: 10px;
    cursor: pointer;
}

.profile {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
}

.avatar {
    width: 38px;
    height: 38px;
    background: #2563eb;
    border-radius: 50%;
    display: grid;
    place-items: center;
}

/* System status */

.system-status {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #102a25;
    color: #4ade80;
    border: 1px solid #1c4938;
    padding: 10px 15px;
    border-radius: 10px;
    font-size: 12px;
    margin-bottom: 25px;
    width: fit-content;
}

.dot {
    width: 8px;
    height: 8px;
    background: currentColor;
    border-radius: 50%;
    display: inline-block;
}

/* Stats */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px;
    transition: .2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    border-color: #45638e;
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 18px;
}

.blue { background: #172f54; color: #60a5fa; }
.green { background: #123b30; color: #4ade80; }
.red { background: #401e2a; color: #f87171; }
.yellow { background: #41331b; color: #fbbf24; }

.stat-value {
    font-size: 29px;
    font-weight: 700;
}

.stat-label {
    color: var(--muted);
    font-size: 13px;
    margin-top: 6px;
}

/* Content cards */

.content-grid {
    display: grid;
    grid-template-columns: 1fr 330px;
    gap: 20px;
    margin-bottom: 25px;
}

.panel {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 23px;
}

.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.panel-header h2 {
    font-size: 16px;
}

.panel-header span {
    color: var(--muted);
    font-size: 12px;
}

/* Device list */

.device-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.device {
    display: flex;
    align-items: center;
    gap: 13px;
}

.device-icon {
    width: 43px;
    height: 43px;
    background: #1c2c45;
    color: #60a5fa;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 17px;
}

.device-info {
    flex: 1;
}

.device-info h4 {
    font-size: 13px;
    margin-bottom: 5px;
}

.device-info p {
    color: var(--muted);
    font-size: 11px;
}

.status {
    font-size: 11px;
    font-weight: 600;
    padding: 6px 10px;
    border-radius: 20px;
}

.online { color: #4ade80; background: #123b30; }
.offline { color: #f87171; background: #401e2a; }
.warning { color: #fbbf24; background: #41331b; }

/* Activity */

.activity {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
}

.activity-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 12px;
}

.activity-info h4 {
    font-size: 12px;
    margin-bottom: 5px;
}

.activity-info p {
    color: var(--muted);
    font-size: 11px;
}

/* Table */

.table-panel {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 23px;
}

.table-controls {
    display: flex;
    gap: 10px;
    align-items: center;
}

.search {
    background: #0e1829;
    border: 1px solid var(--border);
    color: white;
    padding: 10px 13px;
    border-radius: 8px;
    outline: none;
    font-size: 12px;
    width: 190px;
}

.search:focus {
    border-color: var(--blue);
}

.filter {
    background: #0e1829;
    border: 1px solid var(--border);
    color: var(--text);
    padding: 10px;
    border-radius: 8px;
    outline: none;
    font-size: 12px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    color: var(--muted);
    font-size: 11px;
    font-weight: 600;
    text-align: left;
    padding: 15px 12px;
    border-bottom: 1px solid var(--border);
}

td {
    padding: 17px 12px;
    font-size: 12px;
    border-bottom: 1px solid #243149;
}

tr:last-child td {
    border-bottom: none;
}

.device-name {
    font-weight: 600;
}

.device-id {
    color: var(--muted);
    font-size: 10px;
    margin-top: 5px;
}

.action-btn {
    background: transparent;
    border: 1px solid var(--border);
    color: #60a5fa;
    border-radius: 7px;
    padding: 7px 11px;
    cursor: pointer;
    font-size: 11px;
}

.action-btn:hover {
    background: #1e3a65;
}

.no-results {
    text-align: center;
    color: var(--muted);
    padding: 30px;
    display: none;
}

.footer {
    text-align: center;
    color: var(--muted);
    font-size: 11px;
    margin-top: 30px;
}

/* Responsive */

@media(max-width:1100px) {
    .stats { grid-template-columns: repeat(2, 1fr); }
    .content-grid { grid-template-columns: 1fr; }
}

@media(max-width:700px) {
    .sidebar {
        width: 65px;
        padding: 20px 8px;
    }

    .logo {
        padding: 0;
        justify-content: center;
    }

    .logo span,
    .nav-title,
    .nav-item span,
    .sidebar-bottom {
        display: none;
    }

    .nav-item {
        justify-content: center;
        padding: 14px 0;
    }

    .main {
        margin-left: 65px;
        width: calc(100% - 65px);
        padding: 22px 14px;
    }

    .topbar h1 { font-size: 19px; }
    .profile span { display: none; }
    .stats { gap: 10px; }
    .stat-card { padding: 14px; }
    .stat-value { font-size: 23px; }
    .stat-label { font-size: 11px; }
    .table-panel { padding: 15px; }
    .panel { padding: 17px; }
    .table-controls { flex-wrap: wrap; }
    .search { width: 100%; }
}
</style>
</head>

<body>

<div class="layout">

<!-- Sidebar -->
<aside class="sidebar">

    <div class="logo">
        <div class="logo-icon">
            <i class="fa-solid fa-microchip"></i>
        </div>
        <span>IoT Monitor</span>
    </div>

    <div class="nav-title">MENU</div>

    <a href="#" class="nav-item active">
        <i class="fa-solid fa-gauge-high"></i>
        <span>Dashboard</span>
    </a>

    <a href="#devices" class="nav-item">
        <i class="fa-solid fa-microchip"></i>
        <span>Devices</span>
    </a>

    <a href="#activity" class="nav-item">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Activity Logs</span>
    </a>

    <div class="nav-title">SYSTEM</div>

    <a href="#" class="nav-item">
        <i class="fa-solid fa-chart-line"></i>
        <span>Analytics</span>
    </a>

    <a href="#" class="nav-item">
        <i class="fa-solid fa-gear"></i>
        <span>Settings</span>
    </a>

    <div class="sidebar-bottom">
        <i class="fa-solid fa-circle-check" style="color:#4ade80"></i>
        All systems operational
    </div>

</aside>

<!-- Main Content -->
<main class="main">

    <header class="topbar">

        <div>
            <h1>Dashboard Overview</h1>
            <p class="subtitle">Monitor and manage your IoT devices</p>
        </div>

        <div class="top-actions">

            <button class="icon-btn" title="Notifications">
                <i class="fa-regular fa-bell"></i>
            </button>

            <div class="profile">
                <div class="avatar">
                    <i class="fa-solid fa-user"></i>
                </div>
                <span>Administrator</span>
            </div>

        </div>

    </header>

    <div class="system-status">
        <span class="dot"></span>
        System is running normally
    </div>

    <!-- Statistics -->
    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <i class="fa-solid fa-ellipsis" style="color:#8796ad"></i>
            </div>
            <div class="stat-value">12</div>
            <div class="stat-label">Total Devices</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon green">
                    <i class="fa-solid fa-wifi"></i>
                </div>
                <i class="fa-solid fa-arrow-trend-up" style="color:#4ade80"></i>
            </div>
            <div class="stat-value">09</div>
            <div class="stat-label">Online Devices</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon red">
                    <i class="fa-solid fa-wifi-slash"></i>
                </div>
                <i class="fa-solid fa-arrow-trend-down" style="color:#f87171"></i>
            </div>
            <div class="stat-value">01</div>
            <div class="stat-label">Offline Devices</div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon yellow">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <i class="fa-solid fa-ellipsis" style="color:#8796ad"></i>
            </div>
            <div class="stat-value">02</div>
            <div class="stat-label">Warning Devices</div>
        </div>

    </section>

    <!-- Devices and Activity -->
    <section class="content-grid">

        <div class="panel">

            <div class="panel-header">
                <h2>Device Status</h2>
                <span>Latest status</span>
            </div>

            <div class="device-list">

                <div class="device">
                    <div class="device-icon">
                        <i class="fa-solid fa-temperature-half"></i>
                    </div>
                    <div class="device-info">
                        <h4>Temperature Sensor</h4>
                        <p>ESP32-001</p>
                    </div>
                    <span class="status online">Online</span>
                </div>

                <div class="device">
                    <div class="device-icon">
                        <i class="fa-solid fa-droplet"></i>
                    </div>
                    <div class="device-info">
                        <h4>Humidity Sensor</h4>
                        <p>DHT22-002</p>
                    </div>
                    <span class="status online">Online</span>
                </div>

                <div class="device">
                    <div class="device-icon">
                        <i class="fa-solid fa-wind"></i>
                    </div>
                    <div class="device-info">
                        <h4>Gas Sensor</h4>
                        <p>MQ135-003</p>
                    </div>
                    <span class="status warning">Warning</span>
                </div>

                <div class="device">
                    <div class="device-icon">
                        <i class="fa-solid fa-person-walking"></i>
                    </div>
                    <div class="device-info">
                        <h4>Motion Sensor</h4>
                        <p>PIR-004</p>
                    </div>
                    <span class="status offline">Offline</span>
                </div>

            </div>

        </div>

        <div class="panel" id="activity">

            <div class="panel-header">
                <h2>Recent Activity</h2>
                <span>Latest events</span>
            </div>

            <div class="activity">
                <div class="activity-icon green">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="activity-info">
                    <h4>Device Connected</h4>
                    <p>ESP32-001 connected</p>
                    <p>Just now</p>
                </div>
            </div>

            <div class="activity">
                <div class="activity-icon yellow">
                    <i class="fa-solid fa-exclamation"></i>
                </div>
                <div class="activity-info">
                    <h4>Warning Detected</h4>
                    <p>Gas level exceeded limit</p>
                    <p>2 minutes ago</p>
                </div>
            </div>

            <div class="activity">
                <div class="activity-icon red">
                    <i class="fa-solid fa-xmark"></i>
                </div>
                <div class="activity-info">
                    <h4>Device Disconnected</h4>
                    <p>PIR-004 lost connection</p>
                    <p>5 minutes ago</p>
                </div>
            </div>

        </div>

    </section>

    <!-- Devices Table -->
    <section class="table-panel" id="devices">

        <div class="panel-header">

            <div>
                <h2>All Devices</h2>
                <p class="subtitle">Manage and monitor connected sensors</p>
            </div>

            <div class="table-controls">
                <input type="text" class="search"
                    id="searchInput"
                    placeholder="Search devices...">

                <select class="filter" id="statusFilter">
                    <option value="all">All Status</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline</option>
                    <option value="warning">Warning</option>
                </select>
            </div>

        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>DEVICE</th>
                        <th>TYPE</th>
                        <th>READING</th>
                        <th>STATUS</th>
                        <th>LAST SEEN</th>
                        <th>ACTION</th>
                    </tr>
                </thead>

                <tbody id="deviceTable">

                    <tr data-status="online">
                        <td>
                            <div class="device-name">ESP32-001</div>
                            <div class="device-id">ID: 1001</div>
                        </td>
                        <td>Temperature</td>
                        <td>26.5 °C</td>
                        <td><span class="status online">Online</span></td>
                        <td>Just now</td>
                        <td><button class="action-btn" onclick="viewDevice('ESP32-001')">View Details</button></td>
                    </tr>

                    <tr data-status="online">
                        <td>
                            <div class="device-name">DHT22-002</div>
                            <div class="device-id">ID: 1002</div>
                        </td>
                        <td>Humidity</td>
                        <td>62 %</td>
                        <td><span class="status online">Online</span></td>
                        <td>1 min ago</td>
                        <td><button class="action-btn" onclick="viewDevice('DHT22-002')">View Details</button></td>
                    </tr>

                    <tr data-status="warning">
                        <td>
                            <div class="device-name">MQ135-003</div>
                            <div class="device-id">ID: 1003</div>
                        </td>
                        <td>Gas Sensor</td>
                        <td>450 PPM</td>
                        <td><span class="status warning">Warning</span></td>
                        <td>2 min ago</td>
                        <td><button class="action-btn" onclick="viewDevice('MQ135-003')">View Details</button></td>
                    </tr>

                    <tr data-status="offline">
                        <td>
                            <div class="device-name">PIR-004</div>
                            <div class="device-id">ID: 1004</div>
                        </td>
                        <td>Motion</td>
                        <td>--</td>
                        <td><span class="status offline">Offline</span></td>
                        <td>5 min ago</td>
                        <td><button class="action-btn" onclick="viewDevice('PIR-004')">View Details</button></td>
                    </tr>

                    <tr data-status="online">
                        <td>
                            <div class="device-name">ESP8266-005</div>
                            <div class="device-id">ID: 1005</div>
                        </td>
                        <td>Light Sensor</td>
                        <td>720 Lux</td>
                        <td><span class="status online">Online</span></td>
                        <td>Just now</td>
                        <td><button class="action-btn" onclick="viewDevice('ESP8266-005')">View Details</button></td>
                    </tr>

                </tbody>
            </table>

            <div class="no-results" id="noResults">
                <i class="fa-solid fa-magnifying-glass"></i>
                <p>No devices found.</p>
            </div>

        </div>

    </section>

    <footer class="footer">
        IoT Sensor Monitoring System © 2026
    </footer>

</main>
</div>

<script>

// Search and Filter
const searchInput = document.getElementById('searchInput');
const statusFilter = document.getElementById('statusFilter');
const rows = document.querySelectorAll('#deviceTable tr');
const noResults = document.getElementById('noResults');

function filterDevices() {

    const search = searchInput.value.toLowerCase();
    const status = statusFilter.value;

    let visibleCount = 0;

    rows.forEach(row => {

        const text = row.innerText.toLowerCase();
        const rowStatus = row.dataset.status;

        const matchesSearch = text.includes(search);
        const matchesStatus = status === 'all' || status === rowStatus;

        if (matchesSearch && matchesStatus) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }

    });

    noResults.style.display = visibleCount === 0 ? 'block' : 'none';
}

searchInput.addEventListener('input', filterDevices);
statusFilter.addEventListener('change', filterDevices);

// Device Details
function viewDevice(deviceId) {
    alert('Device: ' + deviceId + '\n\nThis is a frontend demo.');
}

</script>

</body>
</html>
