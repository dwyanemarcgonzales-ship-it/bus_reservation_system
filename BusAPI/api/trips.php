<?php
require_once __DIR__.'/config.php';
$method=$_SERVER['REQUEST_METHOD']; $id=$_GET['id']??null; $lookup=$_GET['lookup']??'';
try{
 if($method==='GET'){
   if($lookup==='buses') json_response(["success"=>true,"data"=>$pdo->query("SELECT id, CONCAT(bus_number,' - ',bus_name) label, bus_number,bus_name,total_seats,status FROM buses WHERE status='active' ORDER BY bus_name")->fetchAll()]);
   if($lookup==='routes') json_response(["success"=>true,"data"=>$pdo->query("SELECT id, CONCAT(origin,' to ',destination) label, origin,destination,fare FROM routes ORDER BY origin")->fetchAll()]);
   if($lookup==='reservation') json_response(["success"=>true,"data"=>$pdo->query("SELECT t.id, CONCAT(b.bus_number,' | ',r.origin,' to ',r.destination,' | Fare: ',r.fare,' | ',DATE_FORMAT(t.departure_time,'%M %d, %Y %h:%i %p')) label FROM trips t JOIN buses b ON t.bus_id=b.id JOIN routes r ON t.route_id=r.id ORDER BY t.departure_time DESC")->fetchAll()]);
   if($id){$st=$pdo->prepare("SELECT * FROM trips WHERE id=?");$st->execute([$id]);json_response(["success"=>true,"data"=>$st->fetch()]);}
   $sql="SELECT t.id, t.bus_id, t.route_id, b.bus_number AS Bus, b.bus_name, CONCAT(r.origin,' to ',r.destination) AS Route, r.origin, r.destination, r.fare, t.departure_time AS Departure, t.arrival_time AS Arrival, b.total_seats AS `Total Seats`, (b.total_seats-COUNT(rs.id)) AS Available FROM trips t JOIN buses b ON t.bus_id=b.id JOIN routes r ON t.route_id=r.id LEFT JOIN reservations rs ON rs.trip_id=t.id GROUP BY t.id,b.bus_number,b.bus_name,r.origin,r.destination,r.fare,t.departure_time,t.arrival_time,b.total_seats ORDER BY t.id DESC";
   json_response(["success"=>true,"data"=>$pdo->query($sql)->fetchAll()]);
 }
 if($method==='POST'){ $d=input_data(); if(strtotime($d['arrival_time']??'')<=strtotime($d['departure_time']??'')) json_response(["success"=>false,"message"=>"Arrival time must be after departure time"],400);
   $st=$pdo->prepare("INSERT INTO trips(bus_id,route_id,departure_time,arrival_time) VALUES(?,?,?,?)"); $st->execute([$d['bus_id']??0,$d['route_id']??0,$d['departure_time']??'',$d['arrival_time']??'']); json_response(["success"=>true,"message"=>"Trip saved","id"=>$pdo->lastInsertId()]);
 }
 if($method==='PUT'){ $d=input_data(); $id=$id?:($d['id']??0); if(strtotime($d['arrival_time']??'')<=strtotime($d['departure_time']??'')) json_response(["success"=>false,"message"=>"Arrival time must be after departure time"],400);
   $st=$pdo->prepare("UPDATE trips SET bus_id=?,route_id=?,departure_time=?,arrival_time=? WHERE id=?"); $st->execute([$d['bus_id']??0,$d['route_id']??0,$d['departure_time']??'',$d['arrival_time']??'', $id]); json_response(["success"=>true,"message"=>"Trip updated"]);
 }
 if($method==='DELETE'){ $st=$pdo->prepare("DELETE FROM trips WHERE id=?"); $st->execute([$id]); json_response(["success"=>true,"message"=>"Trip deleted"]);}
}catch(Throwable $e){json_response(["success"=>false,"message"=>"Trip API error","error"=>$e->getMessage()],500);}
json_response(["success"=>false,"message"=>"Method not allowed"],405);
?>