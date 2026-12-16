<?php
require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../includes/functions.php';require_admin();
$users=$pdo->query("SELECT COUNT(*) FROM users WHERE role='Student'")->fetchColumn();$trips=$pdo->query("SELECT COUNT(*) FROM trips")->fetchColumn();$requests=$pdo->query("SELECT COUNT(*) FROM join_requests WHERE status='Pending'")->fetchColumn();
page_header('Admin dashboard');
?>
<div class="page-heading"><span class="eyebrow">ADMINISTRATION</span><h1>Admin dashboard</h1><p class="muted">Overview of the UniRide platform.</p></div><div class="stats-grid"><div class="stat-card"><span>Students</span><strong><?=$users?></strong></div><div class="stat-card"><span>Total trips</span><strong><?=$trips?></strong></div><div class="stat-card"><span>Pending requests</span><strong><?=$requests?></strong></div></div><div class="admin-links"><a href="users.php">Manage students →</a><a href="trips.php">Review trips →</a><a href="requests.php">Review requests →</a></div>
<?php page_footer(); ?>