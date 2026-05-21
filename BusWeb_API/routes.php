<?php
require 'partials.php';
$error=''; $success=''; $editRoute=null;
if(isset($_GET['delete'])){ api_request('routes.php?id='.urlencode($_GET['delete']),'DELETE'); header('Location: routes.php'); exit; }
if(isset($_GET['edit'])) { $editRoute = api_request('routes.php?id='.urlencode($_GET['edit']))['data'] ?? null; }
if($_SERVER['REQUEST_METHOD']==='POST'){
 $data=['origin'=>$_POST['origin']??'','destination'=>$_POST['destination']??'','fare'=>$_POST['fare']??0];
 if(isset($_POST['update_route'])) $res=api_request('routes.php?id='.urlencode($_POST['route_id']),'PUT',$data);
 else $res=api_request('routes.php','POST',$data);
 if($res['success']??false){ header('Location: routes.php'); exit; } else $error=$res['message']??'Could not save route.';
}
page_start('Routes','routes');
$routes=api_request('routes.php')['data'] ?? [];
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
<div class="card"><h2><?= $editRoute?'Edit Route':'Add Route' ?></h2><form method="post"><div class="form-grid">
<?php if($editRoute): ?><input type="hidden" name="route_id" value="<?= h($editRoute['id']) ?>"><?php endif; ?>
<div class="form-group"><label>Origin</label><input name="origin" required value="<?= h($editRoute['origin']??'') ?>"></div>
<div class="form-group"><label>Destination</label><input name="destination" required value="<?= h($editRoute['destination']??'') ?>"></div>
<div class="form-group"><label>Fare</label><input type="number" step="0.01" min="0" name="fare" required value="<?= h($editRoute['fare']??'') ?>"></div>
<div class="form-group"><label>&nbsp;</label><button class="btn <?= $editRoute?'btn-warning':'btn-success' ?>" name="<?= $editRoute?'update_route':'add_route' ?>"><?= $editRoute?'Update Route':'Save Route' ?></button></div></div></form></div><br>
<table class="table"><tr><th>Origin</th><th>Destination</th><th>Fare</th><th>Action</th></tr>
<?php foreach($routes as $r): ?><tr><td><?= h($r['origin']) ?></td><td><?= h($r['destination']) ?></td><td>₱<?= h($r['fare']) ?></td><td><a class="action-btn btn-warning" href="?edit=<?= h($r['id']) ?>">Edit</a><a class="action-btn btn-danger" onclick="return confirm('Delete route?')" href="?delete=<?= h($r['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</table><?php page_end(); ?>