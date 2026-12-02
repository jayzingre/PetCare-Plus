<?php
$services=[
 'routine-care'=>[
  'number'=>'01','category'=>'Veterinary care','title'=>'Routine & preventive care',
  'summary'=>'Small, regular check-ins help your pet stay well and make changes easier to spot early.',
  'image'=>'https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'From a first wellness visit to ongoing senior care, our veterinary flow keeps the important details together so every appointment starts with context.',
  'features'=>[
   ['title'=>'Wellness consultations','text'=>'Discuss appetite, behaviour, weight, activity and any changes you have noticed at home.'],
   ['title'=>'Preventive plans','text'=>'Build a practical care rhythm around your pet’s age, lifestyle, breed and existing history.'],
   ['title'=>'Follow-up made simple','text'=>'Book a veterinarian, keep notes in one place and return to the same information when care continues.']
  ],
  'steps'=>['Choose a veterinarian and consultation type.','Select a convenient available slot.','Bring your pet profile and questions to the visit.'],
  'action'=>'appointments.php','action_label'=>'Find a veterinarian'
 ],
 'health-diagnostics'=>[
  'number'=>'02','category'=>'Diagnostics','title'=>'Health & diagnostics',
  'summary'=>'Turn symptoms and test results into a clearer next step for your pet’s care.',
  'image'=>'https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'When something feels different, a calm record of symptoms, appointments and medical history helps your veterinarian make better decisions faster.',
  'features'=>[
   ['title'=>'Symptom conversations','text'=>'Prepare the details that matter: when it started, what changed and what makes it better or worse.'],
   ['title'=>'Medical records','text'=>'Keep consultation notes, prescriptions and important health information together in your account.'],
   ['title'=>'Clear next steps','text'=>'Use follow-up care and your saved records to stay organised after a test or appointment.']
  ],
  'steps'=>['Write down what you have noticed and when.','Book a consultation with a veterinarian.','Save the advice, reports and follow-up plan.'],
  'action'=>'appointments.php','action_label'=>'Book a consultation'
 ],
 'grooming-hygiene'=>[
  'number'=>'03','category'=>'Grooming','title'=>'Grooming & hygiene',
  'summary'=>'Comfortable grooming is part of everyday health, not just a special occasion.',
  'image'=>'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'Regular grooming can support coat, skin, nails, ears and overall comfort. Keep the care your pet needs easy to plan and easier to remember.',
  'features'=>[
   ['title'=>'Coat and skin care','text'=>'Choose a grooming rhythm that fits your pet’s coat, activity and sensitivity.'],
   ['title'=>'Nails, ears and hygiene','text'=>'Stay on top of the small details that can become uncomfortable when they are overlooked.'],
   ['title'=>'A calmer routine','text'=>'Record what works for your pet so future grooming visits feel familiar and manageable.']
  ],
  'steps'=>['Open the grooming service and review what your pet needs.','Book or plan the next care session.','Add a reminder so the routine stays consistent.'],
  'action'=>'grooming.php','action_label'=>'Open grooming care'
 ],
 'vaccination-reminders'=>[
  'number'=>'04','category'=>'Protection','title'=>'Vaccination & reminders',
  'summary'=>'Keep protection on schedule without relying on memory alone.',
  'image'=>'https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'Store vaccination dates and upcoming due dates for each pet, then use reminders to keep routine preventive care moving.',
  'features'=>[
   ['title'=>'One timeline per pet','text'=>'Keep records separate for every companion, including the vaccine name, dates and notes.'],
   ['title'=>'Upcoming due dates','text'=>'See what is due next so you can plan ahead instead of reacting at the last minute.'],
   ['title'=>'Better appointment prep','text'=>'Bring an accurate history to your veterinarian when a booster or check-up is due.']
  ],
  'steps'=>['Open your pet’s vaccination tracker.','Save the vaccine and next due date.','Return to reminders before the due date arrives.'],
  'action'=>'vaccinations.php','action_label'=>'Track vaccinations'
 ],
 'medicine-tracking'=>[
  'number'=>'05','category'=>'Medicines','title'=>'Medicine tracking',
  'summary'=>'Make treatment instructions easier to follow, especially when routines get busy.',
  'image'=>'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'A clear medicine record helps you remember what your pet takes, how often it is given and when a treatment should finish.',
  'features'=>[
   ['title'=>'Dosage at a glance','text'=>'Save the medicine name, dosage, frequency and notes where you can find them quickly.'],
   ['title'=>'Treatment dates','text'=>'Record start and end dates so short-term courses do not accidentally continue or stop early.'],
   ['title'=>'Useful history','text'=>'Keep past treatment information ready for your veterinarian when a new symptom appears.']
  ],
  'steps'=>['Add the medicine exactly as prescribed.','Set a reminder for each important dose or date.','Update the record when the treatment changes.'],
  'action'=>'medicines.php','action_label'=>'Open medicine tracker'
 ],
 'emergency-help'=>[
  'number'=>'06','category'=>'Urgent care','title'=>'Emergency help',
  'summary'=>'Know what to do next when your pet needs immediate veterinary attention.',
  'image'=>'https://images.unsplash.com/photo-1559757175-0eb30cd8c063?auto=format&fit=crop&w=1600&q=92',
  'intro'=>'If your pet is struggling to breathe, unconscious, bleeding heavily, seriously injured or has swallowed something dangerous, contact a veterinarian immediately.',
  'features'=>[
   ['title'=>'Act first','text'=>'Do not wait for an online answer when there may be a serious or rapidly worsening problem.'],
   ['title'=>'Find nearby care','text'=>'Use the emergency page to open nearby veterinary clinics and get directions.'],
   ['title'=>'Bring the essentials','text'=>'Have your pet’s name, age, medicines, allergies and vaccination history ready for the clinic.']
  ],
  'steps'=>['Call or travel to an emergency veterinary clinic.','Keep your pet as calm and safe as possible.','Share medicines, allergies and relevant history with the veterinarian.'],
  'action'=>'emergency.php','action_label'=>'Open emergency support'
 ]
];

$key=strtolower(trim((string)($_GET['service']??'')));
if(!isset($services[$key])){header('Location: services.php');exit;}
$service=$services[$key];
$title=$service['title'];
require_once 'partials/header.php';
require_login();
?>
<section class="service-detail-hero reveal">
  <div class="service-detail-copy">
    <a class="service-back" href="services.php">← All services</a>
    <span class="service-detail-kicker"><?=e($service['number'])?> / <?=e($service['category'])?></span>
    <h1><?=e($service['title'])?></h1>
    <p class="service-detail-summary"><?=e($service['summary'])?></p>
    <a class="btn" href="<?=e($service['action'])?>"><?=e($service['action_label'])?> <span>→</span></a>
  </div>
  <div class="service-detail-image"><img src="<?=e($service['image'])?>" alt="<?=e($service['title'])?>"></div>
</section>

<section class="service-detail-intro reveal">
  <div><small>PETCARE+ / WHY IT MATTERS</small><h2>Care that fits<br><span>real life.</span></h2></div>
  <p><?=e($service['intro'])?></p>
</section>

<section class="service-detail-content">
  <div class="service-feature-grid">
    <?php foreach($service['features'] as $index=>$feature): ?>
    <article class="service-feature-card reveal">
      <span><?=sprintf('%02d',$index+1)?></span>
      <h3><?=e($feature['title'])?></h3>
      <p><?=e($feature['text'])?></p>
    </article>
    <?php endforeach; ?>
  </div>
  <div class="service-steps-panel reveal">
    <div><small>PETCARE+ / START HERE</small><h2>A simple next step.</h2><p>Use your PetCare account to keep this part of your pet’s care organised.</p></div>
    <ol>
      <?php foreach($service['steps'] as $step): ?><li><?=e($step)?></li><?php endforeach; ?>
    </ol>
    <a class="btn alt" href="<?=e($service['action'])?>"><?=e($service['action_label'])?> <span>→</span></a>
  </div>
</section>
<?php require 'partials/footer.php'; ?>