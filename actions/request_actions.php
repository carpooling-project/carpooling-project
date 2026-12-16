<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$id=(int)($_POST['request_id']??0);$action=$_POST['action']??'';
$q=$pdo->prepare("SELECT r.*,t.driver_id,t.total_seats,t.status AS trip_status FROM join_requests r JOIN trips t ON t.trip_id=r.trip_id WHERE r.request_id=?");$q->execute([$id]);$r=$q->fetch();
if(!$r || (int)$r['driver_id']!==(int)user()['user_id'] || user()['role']!=='Student' || $r['status']!=='Pending'){flash('Request not found or action not allowed.','error');redirect('../student/my_trips.php');}
if($action==='reject'){$q=$pdo->prepare("UPDATE join_requests SET status='Rejected' WHERE request_id=? AND status='Pending'");$q->execute([$id]);flash('Request rejected.');}
elseif($action==='accept'){
    try{$pdo->beginTransaction();$lock=$pdo->prepare("SELECT total_seats,status FROM trips WHERE trip_id=? FOR UPDATE");$lock->execute([$r['trip_id']]);$trip=$lock->fetch();
    $count=$pdo->prepare("SELECT COUNT(*) FROM join_requests WHERE trip_id=? AND status='Accepted'");$count->execute([$r['trip_id']]);$accepted=(int)$count->fetchColumn();
    if($trip['status']!=='Open'||$accepted >= (int)$trip['total_seats']) throw new Exception('No seats are available.');
    $up=$pdo->prepare("UPDATE join_requests SET status='Accepted' WHERE request_id=? AND status='Pending'");$up->execute([$id]);$pdo->commit();flash('Student request accepted.');
    }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash($e->getMessage(),'error');}
}
redirect('../student/trip_details.php?id='.(int)$r['trip_id']);
