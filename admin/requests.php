<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_admin();
$rows=$pdo->query("SELECT r.*,u.full_name AS student,t.start_location,t.destination,d.full_name AS driver FROM join_requests r JOIN users u ON u.user_id=r.student_id JOIN trips t ON t.trip_id=r.trip_id JOIN users d ON d.user_id=t.driver_id ORDER BY r.request_id DESC")->fetchAll();
page_header('Manage requests');
?>
<div class="page-heading"><span class="eyebrow">ADMIN / REQUESTS</span><h1>Join requests</h1><p class="muted">Monitor requests submitted by students.</p></div><div class="table-wrap"><table><thead><tr><th>Student</th><th>Driver</th><th>Trip</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=e($r['student'])?></td><td><?=e($r['driver'])?></td><td><?=e($r['start_location'])?> → <?=e($r['destination'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach;?></tbody></table><?php if(!$rows):?><div class="empty-state">No join requests have been submitted.</div><?php endif;?></div>
<?php page_footer(); ?>