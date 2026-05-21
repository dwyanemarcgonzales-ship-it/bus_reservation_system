<?php
require 'partials.php';
$error=''; $editTrip=null;
if(isset($_GET['delete'])){ api_request('trips.php?id='.urlencode($_GET['delete']),'DELETE'); header('Location: trips.php'); exit; }
if(isset($_GET['edit'])) { $editTrip = api_request('trips.php?id='.urlencode($_GET['edit']))['data'] ?? null; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 $data=['bus_id'=>$_POST['bus_id']??0,'route_id'=>$_POST['route_id']??0,'departure_time'=>$_POST['departure_time']??'','arrival_time'=>$_POST['arrival_time']??''];
 if(strtotime($data['arrival_time']) <= strtotime($data['departure_time'])) $error='Arrival time must be after departure time.';
 else {
   if(isset($_POST['update_trip'])) $res=api_request('trips.php?id='.urlencode($_POST['trip_id']),'PUT',$data);
   else $res=api_request('trips.php','POST',$data);
   if($res['success']??false){ header('Location: trips.php'); exit; } else $error=$res['message']??'Could not save trip.';
 }
}
page_start('Trips','trips');
$buses=api_request('trips.php?lookup=buses')['data'] ?? [];
$routes=api_request('trips.php?lookup=routes')['data'] ?? [];
$trips=api_request('trips.php')['data'] ?? [];
function dtlocal($v){ return $v ? date('Y-m-d\TH:i', strtotime($v)) : ''; }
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
<div class="card"><h2><?= $editTrip?'Edit Trip':'Add Trip' ?></h2><form method="post"><div class="form-grid">
<?php if($editTrip): ?><input type="hidden" name="trip_id" value="<?= h($editTrip['id']) ?>"><?php endif; ?>
<div class="form-group"><label>Bus</label><select name="bus_id" required><?php foreach($buses as $b): ?><option value="<?= h($b['id']) ?>" <?= (($editTrip['bus_id']??'')==$b['id'])?'selected':'' ?>><?= h($b['label']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Route</label><select name="route_id" required><?php foreach($routes as $r): ?><option value="<?= h($r['id']) ?>" <?= (($editTrip['route_id']??'')==$r['id'])?'selected':'' ?>><?= h($r['label']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Departure</label><input type="datetime-local" name="departure_time" value="<?= h(dtlocal($editTrip['departure_time']??'')) ?>" required></div>
<div class="form-group"><label>Arrival</label><input type="datetime-local" name="arrival_time" value="<?= h(dtlocal($editTrip['arrival_time']??'')) ?>" required></div>
<div class="form-group"><label>&nbsp;</label><button class="btn" name="<?= $editTrip?'update_trip':'add_trip' ?>"><?= $editTrip?'Update Trip':'Save Trip' ?></button></div></div></form></div><br>
<table class="table"><tr><th>Bus</th><th>Route</th><th>Departure</th><th>Arrival</th><th>Total Seats</th><th>Available</th><th>Action</th></tr>
<?php foreach($trips as $t): ?><tr><td><?= h($t['Bus']) ?></td><td><?= h($t['Route']) ?></td><td><?= h($t['Departure']) ?></td><td><?= h($t['Arrival']) ?></td><td><?= h($t['Total Seats']) ?></td><td><?= h($t['Available']) ?></td><td><a class="action-btn btn-warning" href="?edit=<?= h($t['id']) ?>">Edit</a><a class="action-btn btn-danger" onclick="return confirm('Delete trip?')" href="?delete=<?= h($t['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php page_end(); ?>