<?php
require 'partials.php';
$error=''; $success='';
if(isset($_GET['delete'])) { api_request('buses.php?id='.urlencode($_GET['delete']),'DELETE'); header('Location: buses.php'); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 $busNumber=trim($_POST['bus_number']??''); $busName=trim($_POST['bus_name']??''); $totalSeats=trim($_POST['total_seats']??'');
 if($busNumber==='') $error='Bus Number is required.';
 elseif(!preg_match('/[A-Za-z]/',$busNumber)||!preg_match('/[0-9]/',$busNumber)) $error='Bus Number must contain both letters and numbers. Example: BUS101';
 elseif($busName==='') $error='Bus Name is required.';
 elseif($totalSeats==='' || !ctype_digit($totalSeats) || (int)$totalSeats<=0) $error='Total Seats must be a valid number greater than 0.';
 else { $res=api_request('buses.php','POST',$_POST); if($res['success']??false)$success='Bus added successfully.'; else $error=$res['message']??'Could not save bus.'; }
}
page_start('Buses','buses');
$buses = api_request('buses.php')['data'] ?? [];
?>
<style>
.action-btn{padding:7px 11px;border-radius:8px;color:white;text-decoration:none;font-size:13px;font-weight:700;display:inline-block;margin-right:5px;border:0;cursor:pointer}
.btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:white}
.btn-warning{background:linear-gradient(135deg,#f59e0b,#d97706);color:white}
.btn-success{background:linear-gradient(135deg,#22c55e,#16a34a);color:white}
.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:15px}
.form-group label{display:block;font-weight:700;margin-bottom:6px}.form-group input,.form-group select{width:100%;padding:11px;border-radius:10px;border:1px solid #d1d5db}
.table{width:100%;border-collapse:collapse}.table th{text-align:left;background:#f1f5f9;padding:13px}.table td{padding:13px;border-bottom:1px solid #e5e7eb}
</style>

<?php if($error): ?><div class="alert error"><?= h($error) ?></div><?php endif; ?>
<?php if($success): ?><div class="alert success"><?= h($success) ?></div><?php endif; ?>
<div class="card form-card"><h2>Add Bus</h2><form method="post" class="form-grid">
<div class="form-group"><label>Bus Number</label><input class="input" name="bus_number" required></div>
<div class="form-group"><label>Bus Name</label><input class="input" name="bus_name" required></div>
<div class="form-group"><label>Total Seats</label><input class="input" type="number" name="total_seats" min="1" required></div>
<div class="form-group"><label>Status</label><select name="status"><option value="active">active</option><option value="maintenance">maintenance</option></select></div>
<div class="form-group"><label>&nbsp;</label><button class="btn">Save Bus</button></div></form></div><br>
<table class="table"><tr><th>Number</th><th>Name</th><th>Seats</th><th>Status</th><th>Action</th></tr>
<?php foreach($buses as $b): ?><tr><td><?= h($b['bus_number']) ?></td><td><?= h($b['bus_name']) ?></td><td><?= h($b['total_seats']) ?></td><td><?= h($b['status']) ?></td><td><a class="action-btn btn-danger" onclick="return confirm('Delete this bus?')" href="?delete=<?= h($b['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php page_end(); ?>