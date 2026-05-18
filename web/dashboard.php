<?php 
require 'partials.php'; 
page_start('Dashboard','dashboard');

$counts = []; 
foreach(['buses','routes','trips','reservations'] as $t){ 
    $counts[$t] = $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn(); 
}

$recent = $pdo->query("
    SELECT r.*, ro.origin, ro.destination 
    FROM reservations r 
    JOIN trips t ON r.trip_id = t.id 
    JOIN routes ro ON t.route_id = ro.id 
    ORDER BY r.id DESC 
    LIMIT 8
")->fetchAll(PDO::FETCH_ASSOC);

$buses = $pdo->query("SELECT * FROM buses ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$routes = $pdo->query("SELECT * FROM routes ORDER BY id DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);

$trips = $pdo->query("
    SELECT t.*, b.bus_name, ro.origin, ro.destination
    FROM trips t
    JOIN buses b ON t.bus_id = b.id
    JOIN routes ro ON t.route_id = ro.id
    ORDER BY t.id DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

$reservations = $pdo->query("
    SELECT r.*, ro.origin, ro.destination
    FROM reservations r
    JOIN trips t ON r.trip_id = t.id
    JOIN routes ro ON t.route_id = ro.id
    ORDER BY r.id DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

$paid = $pdo->query("SELECT COUNT(*) FROM reservations WHERE payment_status='paid'")->fetchColumn();
$unpaid = $pdo->query("SELECT COUNT(*) FROM reservations WHERE payment_status='unpaid'")->fetchColumn();

$max = max($counts['buses'], $counts['routes'], $counts['trips'], $counts['reservations'], 1);
?>

<style>
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 18px;
    margin-bottom: 24px;
}

.dashboard-card {
    cursor: pointer;
    transition: 0.3s;
    position: relative;
    overflow: hidden;
}

.dashboard-card:hover {
    transform: translateY(-7px) scale(1.01);
}

.dashboard-card::after {
    content: "Click to view";
    position: absolute;
    right: 18px;
    bottom: 18px;
    font-size: 12px;
    font-weight: 800;
    color: #2563eb;
    opacity: 0;
    transition: 0.3s;
}

.dashboard-card:hover::after {
    opacity: 1;
}

.card-icon {
    font-size: 36px;
    margin-bottom: 12px;
}

.card-title {
    color: #64748b;
    font-weight: 700;
}

.card-number {
    font-size: 38px;
    font-weight: 900;
    color: #0f172a;
    margin-top: 8px;
}

.content-grid {
    display: grid;
    grid-template-columns: 1.1fr 1.6fr;
    gap: 22px;
}

.chart-card h2,
.recent-card h2 {
    margin-top: 0;
    color: #0f172a;
}

.chart-box {
    display: flex;
    align-items: end;
    gap: 18px;
    height: 230px;
    padding-top: 20px;
}

.bar-item {
    flex: 1;
    text-align: center;
}

.bar {
    width: 100%;
    border-radius: 15px 15px 6px 6px;
    background: linear-gradient(180deg, #00c6ff, #0072ff);
    min-height: 20px;
}

.bar-label {
    margin-top: 10px;
    font-size: 13px;
    color: #475569;
    font-weight: 700;
}

.payment-summary {
    margin-top: 20px;
    display: flex;
    gap: 12px;
}

.payment-pill {
    flex: 1;
    padding: 14px;
    border-radius: 16px;
    font-weight: 800;
    text-align: center;
}

.paid-pill {
    background: #dcfce7;
    color: #166534;
}

.unpaid-pill {
    background: #fee2e2;
    color: #991b1b;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table th {
    text-align: left;
    background: #f1f5f9;
    color: #334155;
    padding: 14px;
}

.modern-table td {
    padding: 14px;
    border-bottom: 1px solid #e5e7eb;
    color: #334155;
}

.badge {
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 800;
    text-transform: capitalize;
}

.badge-paid {
    background: #dcfce7;
    color: #166534;
}

.badge-unpaid {
    background: #fee2e2;
    color: #991b1b;
}

/* FLOATING MODAL */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    backdrop-filter: blur(6px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    padding: 20px;
}

.modal-overlay.show {
    display: flex;
}

.floating-modal {
    width: min(900px, 95vw);
    max-height: 85vh;
    overflow: auto;
    background: rgba(255,255,255,0.96);
    border-radius: 24px;
    padding: 24px;
    box-shadow: 0 25px 80px rgba(0,0,0,0.35);
    animation: modalPop 0.25s ease;
}

@keyframes modalPop {
    from {
        opacity: 0;
        transform: translateY(25px) scale(0.96);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.modal-header h2 {
    margin: 0;
    color: #0f172a;
}

.close-modal {
    border: none;
    background: #ef4444;
    color: white;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
}

.modal-table {
    width: 100%;
    border-collapse: collapse;
}

.modal-table th {
    background: #f1f5f9;
    color: #334155;
    padding: 13px;
    text-align: left;
}

.modal-table td {
    padding: 13px;
    border-bottom: 1px solid #e5e7eb;
    color: #334155;
}

.view-all-link {
    display: inline-block;
    margin-top: 18px;
    padding: 11px 16px;
    background: linear-gradient(135deg, #00c6ff, #0072ff);
    color: white;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 800;
}

/* DARK MODE MODAL FIX */
body.dark-mode .floating-modal {
    background: rgba(15,23,42,0.96);
    color: white;
}

body.dark-mode .modal-header h2,
body.dark-mode .modal-table td,
body.dark-mode .modal-table th {
    color: white !important;
}

body.dark-mode .modal-table th {
    background: rgba(255,255,255,0.10) !important;
}

body.dark-mode .modal-table td {
    border-bottom-color: rgba(255,255,255,0.12);
}

@media(max-width: 900px) {
    .content-grid {
        grid-template-columns: 1fr;
    }

    .modal-table {
        font-size: 13px;
    }
}
</style>

<div class="dashboard-grid">

    <div class="dashboard-card" onclick="openModal('busesModal')">
        <div class="card-icon">🚌</div>
        <div class="card-title">Total Buses</div>
        <div class="card-number"><?= $counts['buses'] ?></div>
    </div>

    <div class="dashboard-card" onclick="openModal('routesModal')">
        <div class="card-icon">🗺️</div>
        <div class="card-title">Total Routes</div>
        <div class="card-number"><?= $counts['routes'] ?></div>
    </div>

    <div class="dashboard-card" onclick="openModal('tripsModal')">
        <div class="card-icon">📅</div>
        <div class="card-title">Scheduled Trips</div>
        <div class="card-number"><?= $counts['trips'] ?></div>
    </div>

    <div class="dashboard-card" onclick="openModal('reservationsModal')">
        <div class="card-icon">🎫</div>
        <div class="card-title">Reservations</div>
        <div class="card-number"><?= $counts['reservations'] ?></div>
    </div>

</div>

<div class="content-grid">

    <div class="chart-card">
        <h2>Analytics Overview</h2>

        <div class="chart-box">
            <div class="bar-item">
                <div class="bar" style="height: <?= ($counts['buses'] / $max) * 180 ?>px;"></div>
                <div class="bar-label">Buses</div>
            </div>

            <div class="bar-item">
                <div class="bar" style="height: <?= ($counts['routes'] / $max) * 180 ?>px;"></div>
                <div class="bar-label">Routes</div>
            </div>

            <div class="bar-item">
                <div class="bar" style="height: <?= ($counts['trips'] / $max) * 180 ?>px;"></div>
                <div class="bar-label">Trips</div>
            </div>

            <div class="bar-item">
                <div class="bar" style="height: <?= ($counts['reservations'] / $max) * 180 ?>px;"></div>
                <div class="bar-label">Bookings</div>
            </div>
        </div>

        <div class="payment-summary">
            <div class="payment-pill paid-pill">Paid: <?= $paid ?></div>
            <div class="payment-pill unpaid-pill">Unpaid: <?= $unpaid ?></div>
        </div>
    </div>

    <div class="recent-card">
        <h2>Recent Reservations</h2>

        <table class="modern-table">
            <tr>
                <th>Passenger</th>
                <th>Route</th>
                <th>Seat</th>
                <th>Payment</th>
            </tr>

            <?php foreach($recent as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['passenger_name']) ?></td>
                    <td><?= htmlspecialchars($r['origin'].' to '.$r['destination']) ?></td>
                    <td><?= htmlspecialchars($r['seat_number']) ?></td>
                    <td>
                        <span class="badge <?= $r['payment_status'] == 'paid' ? 'badge-paid' : 'badge-unpaid' ?>">
                            <?= htmlspecialchars($r['payment_status']) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

</div>

<!-- BUSES MODAL -->
<div class="modal-overlay" id="busesModal">
    <div class="floating-modal">
        <div class="modal-header">
            <h2>🚌 Recent Buses</h2>
            <button class="close-modal" onclick="closeModal('busesModal')">&times;</button>
        </div>

        <table class="modal-table">
            <tr>
                <th>Bus Name</th>
                <th>Bus Number</th>
                <th>Total Seats</th>
                <th>Status</th>
            </tr>

            <?php foreach($buses as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['bus_name']) ?></td>
                    <td><?= htmlspecialchars($b['bus_number']) ?></td>
                    <td><?= htmlspecialchars($b['total_seats']) ?></td>
                    <td><?= htmlspecialchars($b['status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a href="buses.php" class="view-all-link">View All Buses</a>
    </div>
</div>

<!-- ROUTES MODAL -->
<div class="modal-overlay" id="routesModal">
    <div class="floating-modal">
        <div class="modal-header">
            <h2>🗺️ Recent Routes</h2>
            <button class="close-modal" onclick="closeModal('routesModal')">&times;</button>
        </div>

        <table class="modal-table">
            <tr>
                <th>Origin</th>
                <th>Destination</th>
                <th>Fare</th>
            </tr>

            <?php foreach($routes as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['origin']) ?></td>
                    <td><?= htmlspecialchars($r['destination']) ?></td>
                    <td>₱<?= number_format($r['fare'], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a href="routes.php" class="view-all-link">View All Routes</a>
    </div>
</div>

<!-- TRIPS MODAL -->
<div class="modal-overlay" id="tripsModal">
    <div class="floating-modal">
        <div class="modal-header">
            <h2>📅 Recent Trips</h2>
            <button class="close-modal" onclick="closeModal('tripsModal')">&times;</button>
        </div>

        <table class="modal-table">
            <tr>
                <th>Bus</th>
                <th>Route</th>
                <th>Departure</th>
                <th>Arrival</th>
            </tr>

            <?php foreach($trips as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['bus_name']) ?></td>
                    <td><?= htmlspecialchars($t['origin'].' to '.$t['destination']) ?></td>
                    <td><?= htmlspecialchars(date('M d, Y h:i A', strtotime($t['departure_time']))) ?></td>
                    <td><?= htmlspecialchars(date('M d, Y h:i A', strtotime($t['arrival_time']))) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a href="trips.php" class="view-all-link">View All Trips</a>
    </div>
</div>

<!-- RESERVATIONS MODAL -->
<div class="modal-overlay" id="reservationsModal">
    <div class="floating-modal">
        <div class="modal-header">
            <h2>🎫 Recent Reservations</h2>
            <button class="close-modal" onclick="closeModal('reservationsModal')">&times;</button>
        </div>

        <table class="modal-table">
            <tr>
                <th>Passenger</th>
                <th>Route</th>
                <th>Seat</th>
                <th>Payment</th>
            </tr>

            <?php foreach($reservations as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['passenger_name']) ?></td>
                    <td><?= htmlspecialchars($r['origin'].' to '.$r['destination']) ?></td>
                    <td><?= htmlspecialchars($r['seat_number']) ?></td>
                    <td><?= htmlspecialchars($r['payment_status']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <a href="reservations.php" class="view-all-link">View All Reservations</a>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.add("show");
}

function closeModal(id) {
    document.getElementById(id).classList.remove("show");
}

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("modal-overlay")) {
        e.target.classList.remove("show");
    }
});

document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        document.querySelectorAll(".modal-overlay").forEach(modal => {
            modal.classList.remove("show");
        });
    }
});
</script>

<?php page_end(); ?>