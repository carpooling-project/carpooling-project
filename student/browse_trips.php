<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
$from=trim($_GET['from']??'');$to=trim($_GET['to']??'');$date=trim($_GET['date']??'');
$sql="SELECT t.*,u.full_name FROM trips t JOIN users u ON u.user_id=t.driver_id WHERE t.status='Open' AND TIMESTAMP(t.trip_date,t.departure_time)>=NOW()";
$args=[];
if($from!==''){$sql.=" AND t.start_location LIKE ?";$args[]="%$from%";}
if($to!==''){$sql.=" AND t.destination LIKE ?";$args[]="%$to%";}
if($date!==''){$sql.=" AND t.trip_date=?";$args[]=$date;}
$sql.=" ORDER BY t.trip_date,t.departure_time";
$q=$pdo->prepare($sql);$q->execute($args);$trips=$q->fetchAll();
page_header('Find a ride');
?>
<div class="page-heading"><span class="eyebrow">FIND YOUR RIDE</span><h1>Where to next?</h1><p class="muted">Search trips shared by other students.</p></div>
<form class="search-panel" method="get"><label>From<input name="from" placeholder="Starting location" value="<?=e($from)?>"></label><label>To<input name="to" placeholder="Destination" value="<?=e($to)?>"></label><label>Date<input type="date" name="date" value="<?=e($date)?>"></label><button class="btn primary">Search rides</button></form>
<div class="section-heading"><div><h2>Available trips</h2><p class="muted"><?=count($trips)?> trip(s) found</p></div></div>
<div class="trip-grid"><?php foreach($trips as $t):$left=seats_left($pdo,$t);if($left<1)continue;?><article class="trip-card"><div class="trip-card-top"><span class="pill"><?=$left===1?'Only 1 seat left':$left.' seats left'?></span><span class="trip-date"><?=e(date('M d, Y',strtotime($t['trip_date'])))?></span></div><h3><?=e($t['destination'])?></h3><p class="muted">From <?=e($t['start_location'])?></p><div class="trip-meta"><span>◷ <?=e(date('g:i A',strtotime($t['departure_time'])))?></span><span>Driver: <?=e($t['full_name'])?></span></div><a class="btn outline full" href="trip_details.php?id=<?=$t['trip_id']?>">View details</a></article><?php endforeach; ?></div>
<?php if(!$trips): ?><div class="empty-state">No matching trips found. Try changing your search.</div><?php endif; ?>
<?php page_footer(); ?>