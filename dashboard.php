<?php
require_once 'config/app.php';
require_login();

if (user()['role'] === 'vet') {
    header('Location: vet/index.php');
    exit;
}
if (user()['role'] === 'admin') {
    header('Location: admin/index.php');
    exit;
}

$title = 'Dashboard';
require_once 'partials/header.php';

$uid = user()['id'];
$petsQuery = db()->prepare('SELECT * FROM pets WHERE user_id=? ORDER BY id DESC');
$petsQuery->execute([$uid]);
$pets = $petsQuery->fetchAll();

$appointmentQuery = db()->prepare(
    "SELECT a.*, p.name pet, v.clinic, u.name vet
     FROM appointments a
     JOIN pets p ON p.id=a.pet_id
     JOIN veterinarians v ON v.id=a.vet_id
     LEFT JOIN users u ON u.id=v.user_id
     WHERE a.user_id=? AND a.status IN ('Pending','Confirmed')
     ORDER BY a.date,a.time LIMIT 1"
);
$appointmentQuery->execute([$uid]);
$nextAppointment = $appointmentQuery->fetch();

$appointmentCount = db()->prepare("SELECT COUNT(*) FROM appointments WHERE user_id=? AND status IN ('Pending','Confirmed')");
$appointmentCount->execute([$uid]);
$upcoming = (int)$appointmentCount->fetchColumn();

$reminderQuery = db()->prepare("SELECT * FROM reminders WHERE user_id=? AND status='Pending' ORDER BY due_date LIMIT 3");
$reminderQuery->execute([$uid]);
$reminders = $reminderQuery->fetchAll();

$dueQuery = db()->prepare(
    "SELECT COUNT(*) FROM reminders
     WHERE user_id=? AND status='Pending'
     AND due_date<=DATE_ADD(CURDATE(),INTERVAL 7 DAY)"
);
$dueQuery->execute([$uid]);
$due = (int)$dueQuery->fetchColumn();

$firstPet = $pets[0] ?? null;
$secondPet = $pets[1] ?? null;
?>

<div class="page">
<section class="dashboard-hero-new reveal"><div class="dashboard-hero-photo"></div><div class="dashboard-hero-copy"><small>PETCARE+ / YOUR CARE SPACE</small><h1>Your pet's care,<br><span>beautifully organised.</span></h1><p>Appointments, health records, reminders and everyday care — all connected to your pet profiles.</p><a class="btn" href="my-pets.php">Explore my pets →</a></div></section>
<section class="dashboard-stats-new reveal"><a href="my-pets.php"><strong><?=count($pets)?></strong><span>Pets cared for</span></a><a href="appointments.php"><strong><?=e($upcoming)?></strong><span>Upcoming visits</span></a><a href="reminders.php"><strong><?=e($due)?></strong><span>Reminders due</span></a><a href="medical-records.php"><strong><?=count($pets)?'Ready':'Start'?></strong><span>Health overview</span></a></section>
<section class="dashboard-section-new reveal"><div class="dash-heading"><div><small>PETCARE+ / YOUR PETS</small><h2>Everything important, one tap away.</h2></div><a href="my-pets.php">View all →</a></div><div class="dashboard-action-grid">
<a class="dash-action action-pet" href="my-pets.php"><img src="https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1000&q=92"><div><small>MY PETS</small><h3><?= $firstPet ? e($firstPet['name']) : 'Add your first pet' ?></h3><p><?= $firstPet ? e($firstPet['breed']).' · '.e($firstPet['age']).' years' : 'Create a profile for your companion.' ?></p></div><b>↗</b></a>
<a class="dash-action action-manage" href="my-pets.php"><img src="https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1000&q=92"><div><small>CARE PROFILES</small><h3>Manage my pets</h3><p>Health details, vaccinations and medical records.</p></div><b>↗</b></a>
<a class="dash-action action-vet" href="appointments.php"><img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1000&q=92"><div><small>VETS NEAR YOU</small><h3>Find a veterinarian</h3><p>See nearby doctors, ratings and available slots.</p></div><b>↗</b></a>
</div></section>
<section class="dashboard-section-new reveal"><div class="dashboard-care-grid"><div class="care-feature"><div class="care-image"><img src="https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1000&q=92"></div><div class="care-content"><div class="dash-heading"><div><small>NEXT APPOINTMENT</small><h2>Your upcoming care</h2></div><a href="appointments.php">All visits →</a></div><?php if($nextAppointment): ?><div class="care-detail"><span><?=e(strtoupper(date('D, d M',strtotime($nextAppointment['date']))))?> · <?=e(substr($nextAppointment['time'],0,5))?></span><h3><?=e($nextAppointment['pet'])?> · <?=e($nextAppointment['clinic'])?></h3><p><?=e($nextAppointment['vet']?:'Veterinarian')?> · <?=e($nextAppointment['mode'])?></p><a class="btn" href="appointments.php">View appointment</a></div><?php else: ?><div class="care-detail"><span>PETCARE+ / YOUR NEXT STEP</span><h3>No upcoming visit</h3><p>Choose a nearby veterinarian and book a convenient slot.</p><a class="btn" href="appointments.php">Find a vet →</a></div><?php endif;?></div></div>
<div class="care-feature"><div class="care-image"><img src="https://images.unsplash.com/photo-1519052537078-e6302a4968d4?auto=format&fit=crop&w=1000&q=92"></div><div class="care-content"><div class="dash-heading"><div><small>TODAY'S CARE</small><h2>Reminders</h2></div><a href="reminders.php">Manage →</a></div><?php if($reminders): foreach($reminders as $reminder): ?><a class="reminder-row" href="reminders.php"><span class="reminder-icon">✓</span><span><b><?=e($reminder['title'])?></b><small><?=e(date('d M',strtotime($reminder['due_date'])))?></small></span><b>→</b></a><?php endforeach; else: ?><div class="care-detail"><span>PETCARE+ / ALL CLEAR</span><h3>No active reminders</h3><p>Add vaccines, medicines, grooming or checkups so PetCare can keep them visible.</p><a class="btn" href="reminders.php">Add reminder →</a></div><?php endif;?></div></div></div></section>
<section class="dashboard-emergency-new reveal"><img src="https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=1400&q=92"><div><small>PETCARE+ / WHEN IT MATTERS</small><h2>Need urgent help?</h2><p>Open Emergency Care for quick guidance and important support information.</p><a class="btn" href="emergency.php">Open Emergency Care →</a></div></section>
</div></div>

<?php require 'partials/footer.php'; ?>