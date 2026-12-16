<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }
function user() { return $_SESSION['user'] ?? null; }
function require_login() {
    if (!user()) redirect('/university-carpooling/login.php');
    if (user()['account_status'] !== 'active') {
        session_destroy();
        redirect('/university-carpooling/login.php?disabled=1');
    }
}
function require_admin() {
    require_login();
    if (user()['role'] !== 'Admin') redirect('/university-carpooling/student/dashboard.php');
}
function flash($message, $type='success') {
    $_SESSION['flash'] = ['message'=>$message, 'type'=>$type];
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>';
        unset($_SESSION['flash']);
    }
}
function accepted_count(PDO $pdo, int $tripId): int {
    $q=$pdo->prepare("SELECT COUNT(*) FROM join_requests WHERE trip_id=? AND status='Accepted'");
    $q->execute([$tripId]); return (int)$q->fetchColumn();
}
function seats_left(PDO $pdo, array $trip): int {
    return max(0, (int)$trip['total_seats'] - accepted_count($pdo, (int)$trip['trip_id']));
}
function page_header($title='Carpool') {
    $u=user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>'.e($title).' | UniRide</title><link rel="stylesheet" href="/university-carpooling/assets/css/style.css"></head><body>';
    echo '<header class="topbar"><a class="brand" href="/university-carpooling/index.php"><span class="brand-icon">U</span> UniRide</a><nav>';
    if ($u) {
        if ($u['role']==='Admin') {
            echo '<a href="/university-carpooling/admin/dashboard.php">Dashboard</a><a href="/university-carpooling/admin/users.php">Students</a><a href="/university-carpooling/admin/trips.php">Trips</a><a href="/university-carpooling/admin/requests.php">Requests</a>';
        } else {
            echo '<a href="/university-carpooling/student/dashboard.php">Dashboard</a><a href="/university-carpooling/student/browse_trips.php">Find a ride</a><a href="/university-carpooling/student/create_trip.php">Create trip</a><a href="/university-carpooling/student/my_trips.php">My trips</a><a href="/university-carpooling/student/my_requests.php">My requests</a><a href="/university-carpooling/student/ratings.php">Ratings</a>';
        }
        echo '<a class="nav-user" href="#">'.e($u['full_name']).'</a><a class="nav-logout" href="/university-carpooling/logout.php">Logout</a>';
    } else {
        echo '<a href="/university-carpooling/login.php">Login</a><a class="nav-cta" href="/university-carpooling/register.php">Create account</a>';
    }
    echo '</nav><button class="menu-toggle" aria-label="Toggle menu">☰</button></header><main class="container">';
    show_flash();
}
function page_footer() {
    echo '</main><footer class="footer">UniRide · University Student Carpooling System</footer><script src="/university-carpooling/assets/js/main.js"></script></body></html>';
}
