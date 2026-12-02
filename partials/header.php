<?php
require_once __DIR__.'/../config/app.php';
$flash=getflash();
$current=basename($_SERVER['PHP_SELF']);
$root=(in_array(basename(dirname($_SERVER['PHP_SELF'])),['admin','vet'],true)?'../':'');
$active=function($pages) use ($current){return in_array($current,(array)$pages,true)?' is-active':'';};
$pageDescriptions=[
 'my-pets.php'=>'Manage profiles, health details and everything that makes your companion unique.',
 'medical-records.php'=>'Keep consultations, prescriptions and important health information together.',
 'reminders.php'=>'Stay ahead of medicines, vaccines, checkups and grooming.',
 'orders.php'=>'Track everything you have ordered for your pet.',
 'profile.php'=>'Manage your PetCare+ owner information and contact details.',
 'cart.php'=>'Review your selected pet-care essentials before checkout.',
 'checkout.php'=>'Complete your PetCare+ order securely.',
 'services.php'=>'Thoughtful veterinary care, wellness and everyday support for your pet.',
 'contact.php'=>'Questions, appointments or urgent help? Our PetCare team is here for you.'
];
$isPublic=in_array($current,['index.php','login.php','register.php','forgot-password.php'],true);
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title??'PetCare+')?></title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600&family=Lato:wght@700;900&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?=$root?>assets/style.css"></head><body class="app-body page-<?=e(preg_replace('/[^a-z0-9]+/i','-',pathinfo($current,PATHINFO_FILENAME)))?> area-<?=e(basename(dirname($_SERVER['PHP_SELF'])))?>">
<header class="pc-nav"><div class="pc-nav-inner"><a class="pc-logo" href="<?=$root?>index.php" aria-label="PetCare home"><span class="pc-logo-word">PETCARE<span>+</span></span></a><nav class="pc-links">
<a class="<?=$active('index.php')?>" href="<?=$root?>index.php">Home</a>
<a class="<?=$active(['services.php','service-detail.php'])?>" href="<?=$root?>services.php">Services</a>
<a class="<?=$active('shop.php')?>" href="<?=$root?>shop.php">Shop</a>
<a class="<?=$active('my-pets.php')?>" href="<?=$root?>my-pets.php">My Pets</a>
<a class="<?=$active(['appointments.php','vet-profile.php'])?>" href="<?=$root?>appointments.php">Vets</a>
<a class="<?=$active('contact.php')?>" href="<?=$root?>contact.php">Contact</a>
</nav><div class="pc-actions">
<?php if(user()):?><a class="pc-cart" href="<?=$root?>cart.php" aria-label="Cart">🛒</a><a class="pc-cta" href="<?=$root?>dashboard.php">Dashboard</a><a class="pc-user" href="<?=$root?>profile.php" title="My Profile"><span><?=e(user()['name'])?></span><i><?=e(strtoupper(substr(user()['name'],0,1)))?></i></a><?php else:?><a class="pc-cta" href="<?=$root?>login.php">Login</a><?php endif;?>
</div><button class="pc-menu" id="pcMenu" type="button" aria-label="Open menu">☰</button></div><div class="pc-mobile" id="pcMobile"><a href="<?=$root?>index.php">Home</a><a href="<?=$root?>services.php">Services</a><a href="<?=$root?>shop.php">Shop</a><a href="<?=$root?>my-pets.php">My Pets</a><a href="<?=$root?>appointments.php">Vets</a><a href="<?=$root?>contact.php">Contact</a><?php if(user()):?><a href="<?=$root?>dashboard.php">Dashboard</a><a href="<?=$root?>cart.php">Cart</a><a href="<?=$root?>profile.php">My Profile</a><a href="<?=$root?>logout.php">Logout</a><?php else:?><a href="<?=$root?>login.php">Login</a><a href="<?=$root?>register.php">Register</a><?php endif;?></div></header>
<?php if($flash):?><div class="notice pc-notice"><?=e($flash[0])?></div><?php endif;?>
<?php if(!$isPublic && $current!=='dashboard.php' && !in_array($current,['appointments.php','shop.php','pet-ai.php','emergency.php','pet-profile.php','services.php','service-detail.php','contact.php','vet-profile.php','profile.php'],true)):?><section class="page-hero-auto"><div class="page-hero-media"></div><div class="page-hero-content"><small>PetCare+ / <?=e($title??'PetCare+')?></small><h1><?=e($title??'PetCare+')?></h1><p><?=e($pageDescriptions[$current]??'Everything your pet needs, brought together in one calm place.')?></p></div></section><?php endif;?>
<main class="main pc-main">
