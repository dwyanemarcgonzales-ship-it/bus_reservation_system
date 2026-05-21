<?php
require_once __DIR__.'/config.php';
try {
 $counts=[]; foreach(['buses','routes','trips','reservations'] as $t) $counts[$t]=(int)$pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn();
 $paid=(int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE payment_status='paid'")->fetchColumn();
 $unpaid=(int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE payment_status='unpaid'")->fetchColumn();
 $recent=$pdo->query("SELECT r.*, ro.origin, ro.destination FROM reservations r JOIN trips t ON r.trip_id=t.id JOIN routes ro ON t.route_id=ro.id ORDER BY r.id DESC LIMIT 8")->fetchAll();
 json_response(["success"=>true,"counts"=>$counts,"paid"=>$paid,"unpaid"=>$unpaid,"recent"=>$recent]);
} catch(Throwable $e) { json_response(["success"=>false,"message"=>"Dashboard API error","error"=>$e->getMessage()],500); }
?>