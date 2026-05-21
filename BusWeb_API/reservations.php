<?php
require 'partials.php';
$message=''; $editReservation=null;
if(isset($_GET['delete'])){ api_request('reservations.php?id='.urlencode($_GET['delete']),'DELETE'); header('Location: reservations.php'); exit; }
if(isset($_GET['edit'])) { $editReservation = api_request('reservations.php?id='.urlencode($_GET['edit']))['data'] ?? null; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 $data=['trip_id'=>$_POST['trip_id']??0,'passenger_name'=>$_POST['passenger_name']??'','passenger_contact'=>$_POST['passenger_contact']??'','seat_number'=>$_POST['seat_number']??0,'payment_status'=>$_POST['payment_status']??'unpaid'];
 if(isset($_POST['update_reservation'])) $res=api_request('reservations.php?id='.urlencode($_POST['reservation_id']),'PUT',$data);
 else $res=api_request('reservations.php','POST',$data);
 if($res['success']??false){ $message='<div class="alert success">Reservation saved successfully.</div>'; if(isset($_POST['update_reservation'])){ header('Location: reservations.php'); exit; } }
 else $message='<div class="alert error">'.h($res['message']??'Could not save reservation').'</div>';
}
page_start('Reservations','reservations');
$trips=api_request('trips.php?lookup=reservation')['data'] ?? [];
$reservations=api_request('reservations.php')['data'] ?? [];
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

<?= $message ?>
<div class="card"><h2><?= $editReservation?'Edit Reservation':'Add Reservation' ?></h2><form method="post"><div class="form-grid">
<?php if($editReservation): ?><input type="hidden" name="reservation_id" value="<?= h($editReservation['id']) ?>"><?php endif; ?>
<div class="form-group"><label>Trip</label><select name="trip_id" required><?php foreach($trips as $t): ?><option value="<?= h($t['id']) ?>" <?= (($editReservation['trip_id']??'')==$t['id'])?'selected':'' ?>><?= h($t['label']) ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Passenger Name</label><input name="passenger_name" required value="<?= h($editReservation['passenger_name']??'') ?>"></div>
<div class="form-group"><label>Contact Number</label><input name="passenger_contact" pattern="[0-9]+" required value="<?= h($editReservation['passenger_contact']??'') ?>"></div>
<div class="form-group"><label>Seat Number</label><input type="number" min="1" name="seat_number" required value="<?= h($editReservation['seat_number']??'') ?>"></div>
<div class="form-group"><label>Payment</label><select name="payment_status"><option value="unpaid" <?= (($editReservation['payment_status']??'')==='unpaid')?'selected':'' ?>>unpaid</option><option value="paid" <?= (($editReservation['payment_status']??'')==='paid')?'selected':'' ?>>paid</option></select></div>
<div class="form-group"><label>&nbsp;</label><button class="btn" name="<?= $editReservation?'update_reservation':'add_reservation' ?>"><?= $editReservation?'Update Reservation':'Book' ?></button></div>
</div></form></div><br>
<table class="table"><tr><th>Passenger</th><th>Contact</th><th>Bus</th><th>Route</th><th>Date</th><th>Seat</th><th>Fare</th><th>Payment</th><th>Action</th></tr>
<?php foreach($reservations as $r): ?><tr><td><?= h($r['Passenger']) ?></td><td><?= h($r['Contact']) ?></td><td><?= h($r['Bus']) ?></td><td><?= h($r['Route']) ?></td><td><?= h($r['Dates']) ?></td><td><?= h($r['Seat']) ?></td><td>₱<?= h($r['Fare_Fee']) ?></td><td><?= h($r['Payment']) ?></td><td><a class="action-btn btn-warning" href="?edit=<?= h($r['id']) ?>">Edit</a><a class="action-btn btn-danger" onclick="return confirm('Delete reservation?')" href="?delete=<?= h($r['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table>
<script>
function printTicket(row){ window.print(); }
</script>
<?php page_end(); ?>