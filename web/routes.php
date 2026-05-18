<?php
require 'partials.php';

/* ADD ROUTE */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_route'])) {
    $stmt = $pdo->prepare("
        INSERT INTO routes (origin, destination, fare)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $_POST['origin'],
        $_POST['destination'],
        $_POST['fare']
    ]);

    header("Location: routes.php");
    exit;
}

/* UPDATE ROUTE */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_route'])) {
    $stmt = $pdo->prepare("
        UPDATE routes
        SET origin = ?, destination = ?, fare = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $_POST['origin'],
        $_POST['destination'],
        $_POST['fare'],
        $_POST['route_id']
    ]);

    header("Location: routes.php");
    exit;
}

/* DELETE ROUTE */
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM routes WHERE id = ?");
    $stmt->execute([$_GET['delete']]);

    header("Location: routes.php");
    exit;
}

/* EDIT DATA */
$editRoute = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM routes WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editRoute = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* PAGE START AFTER ALL REDIRECTS */
page_start('Routes', 'routes');

$routes = $pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.route-form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.form-group label {
    display: block;
    font-weight: 700;
    margin-bottom: 6px;
}

.form-group input {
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

body.dark-mode .table th {
    background: rgba(255,255,255,0.08) !important;
}

@media(max-width: 800px) {
    .route-form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="card">
    <h2><?= $editRoute ? 'Edit Route' : 'Add Route' ?></h2>

    <form method="post">
        <?php if($editRoute): ?>
            <input type="hidden" name="route_id" value="<?= $editRoute['id'] ?>">
        <?php endif; ?>

        <div class="route-form-grid">
            <div class="form-group">
                <label>Origin</label>
                <input 
                    type="text" 
                    name="origin" 
                    value="<?= $editRoute ? htmlspecialchars($editRoute['origin']) : '' ?>" 
                    required>
            </div>

            <div class="form-group">
                <label>Destination</label>
                <input 
                    type="text" 
                    name="destination" 
                    value="<?= $editRoute ? htmlspecialchars($editRoute['destination']) : '' ?>" 
                    required>
            </div>

            <div class="form-group">
                <label>Fare</label>
                <input 
                    type="number" 
                    step="0.01" 
                    name="fare" 
                    value="<?= $editRoute ? htmlspecialchars($editRoute['fare']) : '' ?>" 
                    required>
            </div>
        </div>

        <div class="form-actions">
            <?php if($editRoute): ?>
                <button class="btn btn-warning" name="update_route">Update Route</button>
                <a href="routes.php" class="action-btn btn-danger">Cancel</a>
            <?php else: ?>
                <button class="btn btn-success" name="add_route">Add Route</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<br>

<div class="card">
    <h2>Route List</h2>

    <table class="table">
        <tr>
            <th>Origin</th>
            <th>Destination</th>
            <th>Fare</th>
            <th>Action</th>
        </tr>

        <?php if(count($routes) > 0): ?>
            <?php foreach($routes as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['origin']) ?></td>
                    <td><?= htmlspecialchars($r['destination']) ?></td>
                    <td>₱<?= number_format($r['fare'], 2) ?></td>
                    <td>
                        <a href="routes.php?edit=<?= $r['id'] ?>" class="action-btn btn-warning">Edit</a>

                        <a 
                            href="routes.php?delete=<?= $r['id'] ?>" 
                            class="action-btn btn-danger"
                            onclick="return confirm('Delete this route?')">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align:center;">No routes found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

<?php page_end(); ?>