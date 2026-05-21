<?php
require_once __DIR__.'/config.php';
$method=$_SERVER['REQUEST_METHOD']; $id=$_GET['id']??null;
try{
 if($method==='GET'){ if($id){$st=$pdo->prepare("SELECT * FROM routes WHERE id=?");$st->execute([$id]);json_response(["success"=>true,"data"=>$st->fetch()]);}
   json_response(["success"=>true,"data"=>$pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll()]);
 }
 if($method==='POST'){ $d=input_data(); $st=$pdo->prepare("INSERT INTO routes(origin,destination,fare) VALUES(?,?,?)"); $st->execute([$d['origin']??'', $d['destination']??'', $d['fare']??0]); json_response(["success"=>true,"message"=>"Route saved","id"=>$pdo->lastInsertId()]);}
 if($method==='PUT'){ $d=input_data(); $id=$id?:($d['id']??0); $st=$pdo->prepare("UPDATE routes SET origin=?,destination=?,fare=? WHERE id=?"); $st->execute([$d['origin']??'', $d['destination']??'', $d['fare']??0, $id]); json_response(["success"=>true,"message"=>"Route updated"]);}
 if($method==='DELETE'){ $st=$pdo->prepare("DELETE FROM routes WHERE id=?"); $st->execute([$id]); json_response(["success"=>true,"message"=>"Route deleted"]);}
}catch(Throwable $e){json_response(["success"=>false,"message"=>"Route API error","error"=>$e->getMessage()],500);}
json_response(["success"=>false,"message"=>"Method not allowed"],405);
?>