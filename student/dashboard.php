<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
if(user()['role']!=='Student') redirect('../admin/dashboard.php');
$uid=user()['user_id'];
$q=$pdo->prepare("SELECT COUNT(*) FROM trips WHERE driver_id=? AND status='Open'");$q->execute([$uid]);$myTrips=$q->fetchColumn();
$q=$pdo->prepare("SELECT COUNT(*) FROM join_requests WHERE student_id=? AND status='Pending'");$q->execute([$uid]);$pending=$q->fetchColumn();
$trips=$pdo->query("SELECT t.*,u.full_name FROM trips t JOIN users u ON u.user_id=t.driver_id WHERE t.status='Open' AND TIMESTAMP(t.trip_date,t.departure_time)>=NOW() ORDER BY t.trip_date,t.departure_time LIMIT 4")->fetchAll();
page_header('Student dashboard');
?>
<div class="welcome-row"><div><span class="eyebrow">STUDENT SPACE</span><h1>Hey, <?=e(explode(' ',user()['full_name'])[0])?> <span class="wave">✦</span></h1><p class="muted">Where are you heading next?</p></div><a class="btn primary" href="create_trip.php">＋ Create a trip</a></div>
<div class="stats-grid"><div class="stat-card"><span>My open trips</span><strong><?=$myTrips?></strong><small>Trips you have published</small></div><div class="stat-card"><span>Pending requests</span><strong><?=$pending?></strong><small>Requests waiting for you</small></div><div class="stat-card accent-stat"><span>Ready to go?</span><strong>Find a ride</strong><a href="browse_trips.php">Explore available trips →</a></div></div>
<div class="section-heading"><div><h2>Upcoming rides</h2><p class="muted">Recently published trips by students</p></div><a class="text-link" href="browse_trips.php">View all →</a></div>
<div class="trip-grid"><?php foreach($trips as $t): $left=seats_left($pdo,$t); ?><article class="trip-card"><div class="trip-card-top"><span class="pill"><?=$left?> seats left</span><span class="trip-date"><?=e(date('M d',strtotime($t['trip_date'])))?></span></div><h3><?=e($t['destination'])?></h3><p class="muted">From <?=e($t['start_location'])?></p><div class="trip-meta"><span>◷ <?=e(date('g:i A',strtotime($t['departure_time'])))?></span><span>By <?=e($t['full_name'])?></span></div><a class="btn outline full" href="trip_details.php?id=<?=$t['trip_id']?>">View trip</a></article><?php endforeach; ?><?php if(!$trips): ?><div class="empty-state">No upcoming trips yet. Be the first to <a href="create_trip.php">publish a trip</a>.</div><?php endif; ?></div>
<?php page_footer(); ?>