<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/functions.php';
if (user()) redirect(user()['role']==='Admin' ? 'admin/dashboard.php' : 'student/dashboard.php');
page_header('Share the ride');
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">SMARTER CAMPUS COMMUTES</span>
    <h1>Your campus journey,<br><span>shared.</span></h1>
    <p>Find a ride with fellow students, share empty seats, and make getting to university easier and more affordable.</p>
    <div class="hero-actions"><a class="btn primary" href="register.php">Get started <span>→</span></a><a class="btn light" href="login.php">I already have an account</a></div>
    <div class="hero-note"><span class="dot"></span> Made for university students</div>
  </div>
  <div class="hero-art"><div class="art-circle"></div><div class="ride-card"><div class="ride-top"><span class="pill">CAMPUS RIDE</span><span>✦</span></div><div class="route"><div class="route-line"><i></i><i></i></div><div><b>Al-Zarqa</b><small>Pickup point</small><b>Al-Bayt University</b><small>Destination</small></div></div><div class="ride-bottom"><span>2 seats available</span><strong>Let's go →</strong></div></div><div class="floating f-one">🚗</div><div class="floating f-two">✦</div></div>
</section>
<section class="feature-grid"><article class="feature"><span>01</span><h3>Find your ride</h3><p>Browse trips and find a route that works for you.</p></article><article class="feature"><span>02</span><h3>Share the cost</h3><p>Make use of empty seats and reduce commuting costs.</p></article><article class="feature"><span>03</span><h3>Ride together</h3><p>Connect with fellow students and travel together.</p></article></section>
<?php page_footer(); ?>