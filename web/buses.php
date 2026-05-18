<?php 
require 'partials.php';

// DELETE
if (isset($_GET['delete'])) {
    $pdo->prepare('DELETE FROM buses WHERE id=?')
        ->execute([$_GET['delete']]);

    header('Location: buses.php');
    exit;
}

page_start('Buses', 'buses');

$error = '';
$success = '';

// ADD BUS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $busNumber = trim($_POST['bus_number']);
    $busName = trim($_POST['bus_name']);
    $totalSeats = trim($_POST['total_seats']);
    $status = trim($_POST['status']);

    // Bus Number required
    if (empty($busNumber)) {

        $error = 'Bus Number is required.';
    }

    // Bus Number must contain BOTH letters and numbers
    elseif (
        !preg_match('/[A-Za-z]/', $busNumber) ||
        !preg_match('/[0-9]/', $busNumber)
    ) {

        $error = 'Bus Number must contain both letters and numbers. Example: BUS101';
    }

    // Bus Name required
    elseif (empty($busName)) {

        $error = 'Bus Name is required.';
    }

    // Seats required
    elseif (empty($totalSeats)) {

        $error = 'Total Seats is required.';
    }

    // Seats must be numbers only
    elseif (!ctype_digit($totalSeats)) {

        $error = 'Total Seats must contain numbers only.';
    }

    // Seats must be greater than 0
    elseif ((int)$totalSeats <= 0) {

        $error = 'Total Seats must be greater than 0.';
    }

    else {

        $stmt = $pdo->prepare("
            INSERT INTO buses
            (bus_number, bus_name, total_seats, status)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $busNumber,
            $busName,
            $totalSeats,
            $status
        ]);

        $success = 'Bus added successfully.';
    }
}

$buses = $pdo->query('
    SELECT *
    FROM buses
    ORDER BY id DESC
')->fetchAll(PDO::FETCH_ASSOC);
?>

<?php if ($error): ?>
    <div class="alert error">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert success">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<div class="card form-card">

    <h2>Add Bus</h2>

    <form method="post" class="row">

        <input 
            class="input"
            name="bus_number"
            placeholder="Bus Number"
            required
        >

        <input 
            class="input"
            name="bus_name"
            placeholder="Bus Name"
            required
        >

        <input 
            class="input"
            type="number"
            name="total_seats"
            placeholder="Total Seats"
            min="1"
            required
        >

        <select name="status">
            <option value="active">active</option>
            <option value="maintenance">maintenance</option>
        </select>

        <button class="btn">
            Save Bus
        </button>

    </form>

</div>

<br>

<table class="table">

    <tr>
        <th>Number</th>
        <th>Name</th>
        <th>Seats</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($buses as $b): ?>

        <tr>

            <td><?= htmlspecialchars($b['bus_number']) ?></td>

            <td><?= htmlspecialchars($b['bus_name']) ?></td>

            <td><?= $b['total_seats'] ?></td>

            <td><?= $b['status'] ?></td>

            <td>
                <a 
                    class="btn btn-danger"
                    href="?delete=<?= $b['id'] ?>"
                    onclick="return confirm('Delete this bus?')"
                >
                    Delete
                </a>
            </td>

        </tr>

    <?php endforeach; ?>

</table>

<?php page_end(); ?>