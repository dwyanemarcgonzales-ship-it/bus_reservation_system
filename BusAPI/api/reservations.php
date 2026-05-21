<?php
require_once __DIR__.'/config.php';
$method=$_SERVER['REQUEST_METHOD']; $id=$_GET['id']??null;
try{
 if($method==='GET'){
   if(isset($_GET['seat_check'])){ $trip=$_GET['trip_id']??0; $seat=$_GET['seat_number']??0; $exclude=$_GET['exclude_id']??0;
     $st=$pdo->prepare("SELECT COUNT(*) total FROM reservations WHERE trip_id=? AND seat_number=? AND id<>?"); $st->execute([$trip,$seat,$exclude]); json_response(["success"=>true,"reserved"=>((int)$st->fetchColumn()>0)]);
   }
   if($id){$st=$pdo->prepare("SELECT * FROM reservations WHERE id=?");$st->execute([$id]);json_response(["success"=>true,"data"=>$st->fetch()]);}
   $sql="SELECT rs.id, rs.trip_id, rs.passenger_name AS Passenger, rs.passenger_contact AS Contact, b.bus_number AS Bus, CONCAT(r.origin,' to ',r.destination) AS Route, DATE_FORMAT(t.departure_time,'%M %d, %Y %h:%i %p') AS Dates, rs.seat_number AS Seat, r.fare AS Fare_Fee, rs.payment_status AS Payment, rs.booking_date AS Booking_Date FROM reservations rs JOIN trips t ON rs.trip_id=t.id JOIN buses b ON t.bus_id=b.id JOIN routes r ON t.route_id=r.id ORDER BY rs.id DESC";
   json_response(["success"=>true,"data"=>$pdo->query($sql)->fetchAll()]);
 }
 if($method==='POST'){ $d=input_data(); if(!preg_match('/^[0-9]+$/',$d['passenger_contact']??'')) json_response(["success"=>false,"message"=>"Contact number must contain numbers only"],400);
   $st=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE trip_id=? AND seat_number=?"); $st->execute([$d['trip_id']??0,$d['seat_number']??0]); if($st->fetchColumn()>0) json_response(["success"=>false,"message"=>"This seat number is already reserved for this bus trip"],409);
   $st=$pdo->prepare("INSERT INTO reservations(trip_id,passenger_name,passenger_contact,seat_number,payment_status) VALUES(?,?,?,?,?)"); $st->execute([$d['trip_id']??0,$d['passenger_name']??'',$d['passenger_contact']??'', $d['seat_number']??0, $d['payment_status']??'unpaid']); json_response(["success"=>true,"message"=>"Reservation saved","id"=>$pdo->lastInsertId()]);
 }
 if($method==='PUT'){ $d=input_data(); $id=$id?:($d['id']??0); if(!preg_match('/^[0-9]+$/',$d['passenger_contact']??'')) json_response(["success"=>false,"message"=>"Contact number must contain numbers only"],400);
   $st=$pdo->prepare("SELECT COUNT(*) FROM reservations WHERE trip_id=? AND seat_number=? AND id<>?"); $st->execute([$d['trip_id']??0,$d['seat_number']??0,$id]); if($st->fetchColumn()>0) json_response(["success"=>false,"message"=>"This seat number is already reserved for this bus trip"],409);
   $st=$pdo->prepare("UPDATE reservations SET trip_id=?,passenger_name=?,passenger_contact=?,seat_number=?,payment_status=? WHERE id=?"); $st->execute([$d['trip_id']??0,$d['passenger_name']??'',$d['passenger_contact']??'', $d['seat_number']??0, $d['payment_status']??'unpaid', $id]); json_response(["success"=>true,"message"=>"Reservation updated"]);
 }
 if($method==='DELETE'){ $st=$pdo->prepare("DELETE FROM reservations WHERE id=?"); $st->execute([$id]); json_response(["success"=>true,"message"=>"Reservation deleted"]);}
}catch(Throwable $e){json_response(["success"=>false,"message"=>"Reservation API error","error"=>$e->getMessage()],500);}
json_response(["success"=>false,"message"=>"Method not allowed"],405);
?>