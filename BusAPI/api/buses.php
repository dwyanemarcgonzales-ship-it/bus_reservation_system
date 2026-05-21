<?php
require_once __DIR__.'/config.php';
$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;
try {
 if ($method==='GET') {
   if ($id) { $st=$pdo->prepare("SELECT * FROM buses WHERE id=?"); $st->execute([$id]); json_response(["success"=>true,"data"=>$st->fetch()]); }
   $rows=$pdo->query("SELECT * FROM buses ORDER BY id DESC")->fetchAll(); json_response(["success"=>true,"data"=>$rows]);
 }
 if ($method==='POST') {
   $d=input_data(); $st=$pdo->prepare("INSERT INTO buses(bus_number,bus_name,total_seats,status) VALUES(?,?,?,?)");
   $st->execute([trim($d['bus_number']??''), trim($d['bus_name']??''), (int)($d['total_seats']??0), $d['status']??'active']);
   json_response(["success"=>true,"message"=>"Bus saved","id"=>$pdo->lastInsertId()]);
 }
 if ($method==='PUT') {
   $d=input_data(); $id=$id ?: ($d['id']??0); $st=$pdo->prepare("UPDATE buses SET bus_number=?, bus_name=?, total_seats=?, status=? WHERE id=?");
   $st->execute([trim($d['bus_number']??''), trim($d['bus_name']??''), (int)($d['total_seats']??0), $d['status']??'active', $id]);
   json_response(["success"=>true,"message"=>"Bus updated"]);
 }
 if ($method==='DELETE') { $st=$pdo->prepare("DELETE FROM buses WHERE id=?"); $st->execute([$id]); json_response(["success"=>true,"message"=>"Bus deleted"]); }
} catch(Throwable $e) { json_response(["success"=>false,"message"=>"Bus API error","error"=>$e->getMessage()],500); }
json_response(["success"=>false,"message"=>"Method not allowed"],405);
?>