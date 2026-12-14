<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; require_login();
if(user()['role']!=='Student') redirect('../admin/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $from=trim($_POST['start_location']??'');$to=trim($_POST['destination']??'');$date=$_POST['trip_date']??'';$time=$_POST['departure_time']??'';$seats=(int)($_POST['total_seats']??0);
    if(!$from||!$to||!$date||!$time||$seats<1||$seats>7) $error='Please fill in all fields. Passenger seats must be between 1 and 7.';
    elseif(strtotime("$date $time")<=time()) $error='Departure must be in the future.';
    else{$q=$pdo->prepare("INSERT INTO trips(driver_id,start_location,destination,trip_date,departure_time,total_seats,status) VALUES(?,?,?,?,?,?,'Open')");$q->execute([user()['user_id'],$from,$to,$date,$time,$seats]);flash('Your trip has been published.');redirect('my_trips.php');}
}
page_header('Create a trip');
?>
<div class="narrow"><div class="page-heading"><span class="eyebrow">SHARE YOUR SEATS</span><h1>Create a trip</h1><p class="muted">Let other students join your journey.</p></div><div class="form-card wide-card"><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?><form method="post" class="form"><label>Starting location<input name="start_location" required placeholder="e.g. Zarqa"></label><label>Destination<input name="destination" required placeholder="e.g. Al-Bayt University"></label><div class="two-fields"><label>Trip date<input type="date" name="trip_date" min="<?=date('Y-m-d')?>" required></label><label>Departure time<input type="time" name="departure_time" required></label></div><label>Available passenger seats<select name="total_seats" required><?php for($i=1;$i<=7;$i++):?><option value="<?=$i?>"><?=$i?> seat<?=$i>1?'s':''?></option><?php endfor;?></select></label><button class="btn primary full">Publish trip</button></form></div></div>
<?php page_footer(); ?>