<?php
require 'partials.php';
page_start('Dashboard','dashboard');
$dash = api_request('dashboard.php');
$counts = $dash['counts'] ?? ['buses'=>0,'routes'=>0,'trips'=>0,'reservations'=>0];
$recent = $dash['recent'] ?? [];
$paid = $dash['paid'] ?? 0; $unpaid = $dash['unpaid'] ?? 0;
$max = max($counts['buses'], $counts['routes'], $counts['trips'], $counts['reservations'], 1);
?>
<style>
.dashboard-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:24px}.dashboard-card{cursor:pointer;transition:.3s;position:relative;overflow:hidden}.dashboard-card:hover{transform:translateY(-7px) scale(1.01)}.card-icon{font-size:36px;margin-bottom:12px}.card-title{color:#64748b;font-weight:700}.card-number{font-size:38px;font-weight:900;color:#0f172a;margin-top:8px}.content-grid{display:grid;grid-template-columns:1.1fr 1.6fr;gap:22px}.chart-box{display:flex;align-items:end;gap:18px;height:230px;padding-top:20px}.bar-item{flex:1;text-align:center}.bar{width:100%;border-radius:15px 15px 6px 6px;background:linear-gradient(180deg,#00c6ff,#0072ff);min-height:20px}.bar-label{margin-top:10px;font-size:13px;color:#475569;font-weight:700}.payment-summary{margin-top:20px;display:flex;gap:12px}.payment-pill{flex:1;padding:14px;border-radius:14px;background:#f1f5f9;font-weight:800}.table{width:100%;border-collapse:collapse}.table th{text-align:left;background:#f1f5f9;padding:13px}.table td{padding:13px;border-bottom:1px solid #e5e7eb}@media(max-width:900px){.content-grid{grid-template-columns:1fr}}
</style>
<div class="dashboard-grid">
<?php foreach(['buses'=>'🚌','routes'=>'🛣️','trips'=>'📅','reservations'=>'🎫'] as $k=>$icon): ?>
<a href="<?= $k ?>.php" style="text-decoration:none"><div class="card dashboard-card"><div class="card-icon"><?= $icon ?></div><div class="card-title"><?= strtoupper($k) ?></div><div class="card-number"><?= h($counts[$k] ?? 0) ?></div></div></a>
<?php endforeach; ?>
</div>
<div class="content-grid">
<div class="card chart-card"><h2>System Records</h2><div class="chart-box">
<?php foreach($counts as $label=>$val): ?><div class="bar-item"><div class="bar" style="height:<?= max(20,($val/$max)*190) ?>px"></div><div class="bar-label"><?= h($label) ?></div></div><?php endforeach; ?>
</div><div class="payment-summary"><div class="payment-pill">Paid: <?= h($paid) ?></div><div class="payment-pill">Unpaid: <?= h($unpaid) ?></div></div></div>
<div class="card recent-card"><h2>Recent Reservations</h2><table class="table"><tr><th>Passenger</th><th>Route</th><th>Seat</th><th>Payment</th></tr>
<?php foreach($recent as $r): ?><tr><td><?= h($r['passenger_name']) ?></td><td><?= h($r['origin'].' to '.$r['destination']) ?></td><td><?= h($r['seat_number']) ?></td><td><?= h($r['payment_status']) ?></td></tr><?php endforeach; ?>
</table></div></div>
<?php page_end(); ?>