<?php
require_once __DIR__.'/../../config/app.php';
$title=$title??'PetCare+ Reference Screens';
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="assets/slides.css"></head><body><div class="ref-shell"><header class="ref-nav"><a class="ref-brand" href="index.php"><small>PETCARE+</small>Pet care, thoughtfully designed</a><nav class="ref-links"><a href="veterinary-care.php">Care</a><a href="doctors.php">Doctors</a><a href="services-pricing.php">Services</a><a href="blog.php">Journal</a><a href="shop.php">Shop</a><a href="contact-us.php">Contact</a></nav><a class="ref-cta" href="<?=htmlspecialchars('../../appointments.php')?>">Book a Call</a></header>
