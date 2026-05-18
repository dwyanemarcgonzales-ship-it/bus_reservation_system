<?php 
require 'partials.php';

$message = '';
$editReservation = null;

/* EDIT DATA */
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editReservation = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ADD RESERVATION */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_reservation'])) {

    $passengerContact = $_POST['passenger_contact'];

    if (!preg_match('/^[0-9]+$/', $passengerContact)) {
        $message = '<div class="alert error">Contact number must contain numbers only.</div>';
    } else {

        $checkSeat = $pdo->prepare("
            SELECT COUNT(*) 
            FROM reservations 
            WHERE trip_id = ? AND seat_number = ?
        ");
        $checkSeat->execute([
            $_POST['trip_id'],
            $_POST['seat_number']
        ]);

        if ($checkSeat->fetchColumn() > 0) {
            $message = '<div class="alert error">This seat number is already reserved for this bus trip.</div>';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO reservations
                    (trip_id, passenger_name, passenger_contact, seat_number, payment_status)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $_POST['trip_id'],
                    $_POST['passenger_name'],
                    $_POST['passenger_contact'],
                    $_POST['seat_number'],
                    $_POST['payment_status']
                ]);

                $message = '<div class="alert success">Reservation saved successfully.</div>';

            } catch(PDOException $e) {
                $message = '<div class="alert error">Error saving reservation.</div>';
            }
        }
    }
}

/* UPDATE RESERVATION */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_reservation'])) {

    $passengerContact = $_POST['passenger_contact'];

    if (!preg_match('/^[0-9]+$/', $passengerContact)) {
        $message = '<div class="alert error">Contact number must contain numbers only.</div>';
    } else {

        $checkSeat = $pdo->prepare("
            SELECT COUNT(*) 
            FROM reservations 
            WHERE trip_id = ?
            AND seat_number = ?
            AND id != ?
        ");
        $checkSeat->execute([
            $_POST['trip_id'],
            $_POST['seat_number'],
            $_POST['reservation_id']
        ]);

        if ($checkSeat->fetchColumn() > 0) {
            $message = '<div class="alert error">This seat number is already reserved for this bus trip.</div>';
        } else {
            $stmt = $pdo->prepare("
                UPDATE reservations
                SET trip_id = ?,
                    passenger_name = ?,
                    passenger_contact = ?,
                    seat_number = ?,
                    payment_status = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $_POST['trip_id'],
                $_POST['passenger_name'],
                $_POST['passenger_contact'],
                $_POST['seat_number'],
                $_POST['payment_status'],
                $_POST['reservation_id']
            ]);

            header("Location: reservations.php");
            exit;
        }
    }
}

/* TRIPS */
$trips = $pdo->query("
    SELECT 
        t.id,
        b.bus_number,
        r.origin,
        r.destination,
        r.fare,
        t.departure_time
    FROM trips t
    JOIN buses b ON t.bus_id = b.id
    JOIN routes r ON t.route_id = r.id
    ORDER BY t.departure_time DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* RESERVATIONS */
$res = $pdo->query("
    SELECT 
        rs.*,
        b.bus_number,
        r.origin,
        r.destination,
        r.fare,
        t.departure_time
    FROM reservations rs
    JOIN trips t ON rs.trip_id = t.id
    JOIN buses b ON t.bus_id = b.id
    JOIN routes r ON t.route_id = r.id
    ORDER BY rs.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

page_start('Reservations','reservations');
?>

<style>
.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-weight: 600;
}

.alert.success {
    background: #dcfce7;
    color: #166534;
}

.alert.error {
    background: #fee2e2;
    color: #991b1b;
}

.print-ticket {
    display: none;
}

@media print {
    body * {
        visibility: hidden;
    }

    .print-ticket,
    .print-ticket * {
        visibility: visible;
    }

    .print-ticket {
        display: block;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        padding: 30px;
        background: white;
    }

    .no-print {
        display: none;
    }
}
</style>

<?= $message ?>

<div class="card form-card no-print">
    <h2><?= $editReservation ? 'Edit Reservation' : 'Book Reservation' ?></h2>

    <form method="post" class="row">

        <?php if($editReservation): ?>
            <input type="hidden" name="reservation_id" value="<?= $editReservation['id'] ?>">
        <?php endif; ?>

        <select name="trip_id" required>
            <?php foreach($trips as $t): ?>
                <option value="<?= $t['id'] ?>"
                    <?= $editReservation && $editReservation['trip_id'] == $t['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars(
                        $t['bus_number'] . ' | ' .
                        $t['origin'] . ' to ' .
                        $t['destination'] . ' | Fare: ₱' .
                        number_format($t['fare'], 2) . ' | ' .
                        $t['departure_time']
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input 
            class="input"
            name="passenger_name"
            placeholder="Passenger Name"
            value="<?= $editReservation ? htmlspecialchars($editReservation['passenger_name']) : '' ?>"
            required>

        <input 
            class="input"
            type="text"
            name="passenger_contact"
            placeholder="Contact Number"
            pattern="[0-9]+"
            title="Contact number must contain numbers only"
            value="<?= $editReservation ? htmlspecialchars($editReservation['passenger_contact']) : '' ?>"
            required>

        <input 
            class="input"
            type="number"
            name="seat_number"
            placeholder="Seat Number"
            value="<?= $editReservation ? htmlspecialchars($editReservation['seat_number']) : '' ?>"
            required>

        <select name="payment_status" required>
            <option value="unpaid" <?= $editReservation && $editReservation['payment_status'] == 'unpaid' ? 'selected' : '' ?>>
                unpaid
            </option>

            <option value="paid" <?= $editReservation && $editReservation['payment_status'] == 'paid' ? 'selected' : '' ?>>
                paid
            </option>
        </select>

        <?php if($editReservation): ?>
            <button class="btn" name="update_reservation">Update Reservation</button>
            <a class="btn btn-danger" href="reservations.php">Cancel</a>
        <?php else: ?>
            <button class="btn" name="add_reservation">Save Reservation</button>
        <?php endif; ?>

    </form>
</div>

<br>

<table class="table no-print">
    <tr>
        <th>Passenger</th>
        <th>Contact</th>
        <th>Bus</th>
        <th>Route</th>
        <th>Dates</th>
        <th>Seat</th>
        <th>Fare Fee</th>
        <th>Payment</th>
        <th>Action</th>
    </tr>

    <?php foreach($res as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['passenger_name']) ?></td>
            <td><?= htmlspecialchars($r['passenger_contact']) ?></td>
            <td><?= htmlspecialchars($r['bus_number']) ?></td>
            <td><?= htmlspecialchars($r['origin'] . ' to ' . $r['destination']) ?></td>

            <td>
                <?= date('F d, Y', strtotime($r['departure_time'])) ?><br>
                <small><?= date('h:i A', strtotime($r['departure_time'])) ?></small>
            </td>

            <td><?= htmlspecialchars($r['seat_number']) ?></td>
            <td>₱<?= number_format($r['fare'], 2) ?></td>

            <td>
                <?php if($r['payment_status'] == 'paid'): ?>
                    <span style="color:green; font-weight:bold;">Paid</span>
                <?php else: ?>
                    <span style="color:red; font-weight:bold;">Unpaid</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if($r['payment_status'] == 'paid'): ?>
                    <button class="btn" onclick="printTicket('ticket<?= $r['id'] ?>')">
                        Print
                    </button>
                <?php else: ?>
                    <span style="color:red; font-size:13px;">Pay first</span>
                <?php endif; ?>

                <a class="btn" href="?edit=<?= $r['id'] ?>">Edit</a>
            </td>
        </tr>

        <div class="print-ticket" id="ticket<?= $r['id'] ?>">
            <h2>Bus Ticket Reservation</h2>
            <hr>

            <p><strong>Passenger Name:</strong> <?= htmlspecialchars($r['passenger_name']) ?></p>
            <p><strong>Contact Number:</strong> <?= htmlspecialchars($r['passenger_contact']) ?></p>
            <p><strong>Bus Number:</strong> <?= htmlspecialchars($r['bus_number']) ?></p>
            <p><strong>Route:</strong> <?= htmlspecialchars($r['origin'] . ' to ' . $r['destination']) ?></p>
            <p><strong>Date:</strong> <?= date('F d, Y', strtotime($r['departure_time'])) ?></p>
            <p><strong>Time:</strong> <?= date('h:i A', strtotime($r['departure_time'])) ?></p>
            <p><strong>Seat Number:</strong> <?= htmlspecialchars($r['seat_number']) ?></p>
            <p><strong>Fare Fee:</strong> ₱<?= number_format($r['fare'], 2) ?></p>
            <p><strong>Payment Status:</strong> <?= htmlspecialchars($r['payment_status']) ?></p>

            <hr>
            <p><strong>Status:</strong> Reserved and Paid</p>
        </div>
    <?php endforeach; ?>
</table>

<script>
function printTicket(ticketId) {
    let tickets = document.querySelectorAll('.print-ticket');

    tickets.forEach(function(ticket) {
        ticket.style.display = 'none';
    });

    document.getElementById(ticketId).style.display = 'block';
    window.print();
    document.getElementById(ticketId).style.display = 'none';
}
</script>

<?php page_end(); ?>