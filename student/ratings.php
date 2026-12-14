<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_login();
$uid=user()['user_id'];$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $trip=(int)($_POST['trip_id']??0);$rated=(int)($_POST['rated_user']??0);$score=(int)($_POST['score']??0);
    $q=$pdo->prepare("SELECT t.trip_id FROM trips t WHERE t.trip_id=? AND t.status='Completed' AND (t.driver_id=? OR EXISTS(SELECT 1 FROM join_requests r WHERE r.trip_id=t.trip_id AND r.student_id=? AND r.status='Accepted')) AND (t.driver_id=? OR EXISTS(SELECT 1 FROM join_requests r2 WHERE r2.trip_id=t.trip_id AND r2.student_id=? AND r2.status='Accepted')) AND ?<>?");
    $q->execute([$trip,$uid,$uid,$rated,$rated,$uid]);
    if(!$q->fetch()||$score<1||$score>5) $error='You can only rate another participant in a completed trip.';
    else{$q=$pdo->prepare("INSERT IGNORE INTO ratings(trip_id,rated_by,rated_user,score) VALUES(?,?,?,?)");$q->execute([$trip,$uid,$rated,$score]);flash($q->rowCount()?'Rating submitted.':'You have already rated this participant.');redirect('ratings.php');}
}
$sql="SELECT t.trip_id,t.start_location,t.destination,u.user_id AS other_id,u.full_name AS other_name FROM trips t JOIN users u ON u.user_id<>? AND (u.user_id=t.driver_id OR EXISTS(SELECT 1 FROM join_requests r WHERE r.trip_id=t.trip_id AND r.student_id=u.user_id AND r.status='Accepted')) WHERE t.status='Completed' AND (t.driver_id=? OR EXISTS(SELECT 1 FROM join_requests r2 WHERE r2.trip_id=t.trip_id AND r2.student_id=? AND r2.status='Accepted')) AND (t.driver_id=? OR EXISTS(SELECT 1 FROM join_requests r3 WHERE r3.trip_id=t.trip_id AND r3.student_id=? AND r3.status='Accepted')) AND NOT EXISTS(SELECT 1 FROM ratings x WHERE x.trip_id=t.trip_id AND x.rated_by=? AND x.rated_user=u.user_id) ORDER BY t.trip_id DESC";
$q=$pdo->prepare($sql);$q->execute([$uid,$uid,$uid,$uid,$uid,$uid]);$targets=$q->fetchAll();
page_header('Ratings');
?>
<div class="page-heading"><span class="eyebrow">COMMUNITY FEEDBACK</span><h1>Rate your ride</h1><p class="muted">You can rate other participants after a trip is completed.</p></div><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<div class="rating-list"><?php foreach($targets as $t):?><form method="post" class="rating-card"><div><b><?=e($t['other_name'])?></b><p class="muted"><?=e($t['start_location'])?> → <?=e($t['destination'])?></p></div><input type="hidden" name="trip_id" value="<?=$t['trip_id']?>"><input type="hidden" name="rated_user" value="<?=$t['other_id']?>"><label>Score<select name="score"><?php for($i=5;$i>=1;$i--):?><option value="<?=$i?>"><?=$i?> / 5</option><?php endfor;?></select></label><button class="btn primary">Submit rating</button></form><?php endforeach;?><?php if(!$targets):?><div class="empty-state">No participants are waiting for your rating.</div><?php endif;?></div>
<?php page_footer(); ?>