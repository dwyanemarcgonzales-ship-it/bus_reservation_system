<?php
require 'partials.php';

$error = '';

/* ADD TRIP */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_trip'])) {

    // VALIDATE TIME
    if (strtotime($_POST['arrival_time']) <= strtotime($_POST['departure_time'])) {

        $error = 'Arrival time must be after departure time.';
    }
    else {

        $stmt = $pdo->prepare("
            INSERT INTO trips (bus_id, route_id, departure_time, arrival_time)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $_POST['bus_id'],
            $_POST['route_id'],
            $_POST['departure_time'],
            $_POST['arrival_time']
        ]);

        header("Location: trips.php");
        exit;
    }
}

/* UPDATE TRIP */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_trip'])) {

    // VALIDATE TIME
    if (strtotime($_POST['arrival_time']) <= strtotime($_POST['departure_time'])) {

        $error = 'Arrival time must be after departure time.';
    }
    else {

        $stmt = $pdo->prepare("
            UPDATE trips 
            SET bus_id = ?, route_id = ?, departure_time = ?, arrival_time = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $_POST['bus_id'],
            $_POST['route_id'],
            $_POST['departure_time'],
            $_POST['arrival_time'],
            $_POST['trip_id']
        ]);

        header("Location: trips.php");
        exit;
    }
}

/* DELETE TRIP */
if (isset($_GET['delete'])) {

    $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ?");
    $stmt->execute([$_GET['delete']]);

    header("Location: trips.php");
    exit;
}

/* EDIT DATA */
$editTrip = null;

if (isset($_GET['edit'])) {

    $stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ?");
    $stmt->execute([$_GET['edit']]);

    $editTrip = $stmt->fetch(PDO::FETCH_ASSOC);
}

page_start('Trips', 'trips');

$buses = $pdo->query("
    SELECT * FROM buses 
    ORDER BY bus_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

$routes = $pdo->query("
    SELECT * FROM routes 
    ORDER BY origin ASC
")->fetchAll(PDO::FETCH_ASSOC);

$trips = $pdo->query("
    SELECT 
        t.*,
        b.bus_name,
        b.total_seats,
        r.origin,
        r.destination,
        r.fare,
        COUNT(res.id) AS reserved_seats,
        (b.total_seats - COUNT(res.id)) AS available_seats
    FROM trips t
    JOIN buses b ON t.bus_id = b.id
    JOIN routes r ON t.route_id = r.id
    LEFT JOIN reservations res ON res.trip_id = t.id
    GROUP BY t.id
    ORDER BY t.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>

.trip-form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.form-group label {
    display: block;
    font-weight: 700;
    margin-bottom: 6px;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 11px;
    border-radius: 10px;
    border: 1px solid #d1d5db;
}

.form-actions {
    margin-top: 18px;
    display: flex;
    gap: 10px;
}

.btn-success {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
}

.btn-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.btn-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.action-btn {
    padding: 7px 11px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    display: inline-block;
    margin-right: 5px;
}

.seat-badge {
    padding: 6px 11px;
    border-radius: 999px;
    font-weight: 800;
    font-size: 13px;
}

.seat-good {
    background: #dcfce7;
    color: #166534;
}

.seat-low {
    background: #fef3c7;
    color: #92400e;
}

.seat-full {
    background: #fee2e2;
    color: #991b1b;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table th {
    text-align: left;
    background: #f1f5f9;
    padding: 13px;
}

.table td {
    padding: 13px;
    border-bottom: 1px solid #e5e7eb;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
    font-weight: 600;
}

body.dark-mode .table th {
    background: rgba(255,255,255,0.08) !important;
}

@media(max-width: 800px) {

    .trip-form-grid {
        grid-template-columns: 1fr;
    }
}

</style>

<div class="card">

    <h2><?= $editTrip ? 'Edit Trip' : 'Add Trip' ?></h2>

    <!-- ERROR MESSAGE -->
    <?php if($error): ?>
        <div class="alert-error">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <?php if($editTrip): ?>
            <input type="hidden" name="trip_id" value="<?= $editTrip['id'] ?>">
        <?php endif; ?>

        <div class="trip-form-grid">

            <div class="form-group">

                <label>Bus</label>

                <select name="bus_id" required>

                    <option value="">Select Bus</option>

                    <?php foreach($buses as $b): ?>

                        <option value="<?= $b['id'] ?>"
                            <?= $editTrip && $editTrip['bus_id'] == $b['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($b['bus_name']) ?>
                            (<?= htmlspecialchars($b['total_seats']) ?> seats)

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Route</label>

                <select name="route_id" required>

                    <option value="">Select Route</option>

                    <?php foreach($routes as $r): ?>

                        <option value="<?= $r['id'] ?>"
                            <?= $editTrip && $editTrip['route_id'] == $r['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($r['origin'] . " → " . $r['destination']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <label>Departure Time</label>

                <input 
                    type="datetime-local"
                    name="departure_time"
                    value="<?= $editTrip ? date('Y-m-d\TH:i', strtotime($editTrip['departure_time'])) : '' ?>"
                    required>

            </div>

            <div class="form-group">

                <label>Arrival Time</label>

                <input 
                    type="datetime-local"
                    name="arrival_time"
                    value="<?= $editTrip ? date('Y-m-d\TH:i', strtotime($editTrip['arrival_time'])) : '' ?>"
                    required>

            </div>

        </div>

        <div class="form-actions">

            <?php if($editTrip): ?>

                <button class="btn btn-warning" name="update_trip">
                    Update Trip
                </button>

                <a href="trips.php" class="action-btn btn-danger">
                    Cancel
                </a>

            <?php else: ?>

                <button class="btn btn-success" name="add_trip">
                    Add Trip
                </button>

            <?php endif; ?>

        </div>

    </form>

</div>

<br>

<div class="card">

    <h2>Trip List & Seat Availability</h2>

    <table class="table">

        <tr>
            <th>Bus</th>
            <th>Route</th>
            <th>Departure</th>
            <th>Arrival</th>
            <th>Total Seats</th>
            <th>Available</th>
            <th>Action</th>
        </tr>

        <?php if(count($trips) > 0): ?>

            <?php foreach($trips as $t): ?>

                <?php

                    $available = (int)$t['available_seats'];
                    $total = (int)$t['total_seats'];

                    if ($available <= 0) {

                        $seatClass = 'seat-full';
                        $seatText = 'Full';

                    } elseif ($available <= 5) {

                        $seatClass = 'seat-low';
                        $seatText = $available . ' left';

                    } else {

                        $seatClass = 'seat-good';
                        $seatText = $available . ' available';
                    }

                ?>

                <tr>

                    <td><?= htmlspecialchars($t['bus_name']) ?></td>

                    <td>
                        <?= htmlspecialchars($t['origin'] . " → " . $t['destination']) ?><br>

                        <small>
                            ₱<?= number_format($t['fare'], 2) ?>
                        </small>
                    </td>

                    <td>
                        <?= htmlspecialchars(date('M d, Y h:i A', strtotime($t['departure_time']))) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(date('M d, Y h:i A', strtotime($t['arrival_time']))) ?>
                    </td>

                    <td><?= $total ?></td>

                    <td>
                        <span class="seat-badge <?= $seatClass ?>">
                            <?= $seatText ?>
                        </span>
                    </td>

                    <td>

                        <a href="trips.php?edit=<?= $t['id'] ?>"
                           class="action-btn btn-warning">
                           Edit
                        </a>

                        <a href="trips.php?delete=<?= $t['id'] ?>"
                           class="action-btn btn-danger"
                           onclick="return confirm('Delete this trip?')">

                           Delete

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="7" style="text-align:center;">
                    No trips found.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

<?php page_end(); ?>