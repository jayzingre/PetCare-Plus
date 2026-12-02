</main>
<?php
$footerRoot = isset($root) ? $root : '';
$footerArea = basename(dirname($_SERVER['PHP_SELF']));
$showGlobal = !in_array($footerArea, ['admin','vet'], true);
?>
<?php if($showGlobal): ?>
<section class="global-faq reveal" id="faq"><div class="faq-inner"><div class="faq-heading"><small>PETCARE+ / FAQ</small><h2>Questions before you<br><span>get started?</span></h2><p>Quick answers about appointments, pets, products and your PetCare account.</p><a class="btn" href="<?=$footerRoot?>contact.php">Talk to PetCare →</a></div><div class="faq-list">
<details><summary>How do I book a veterinarian?</summary><p>Open Vets, allow location access if you want nearby sorting, choose a doctor, then select an available slot and consultation mode.</p></details>
<details><summary>Can I manage more than one pet?</summary><p>Yes. My Pets lets you add multiple companions and keep their profiles, vaccinations, medicines and medical records separately.</p></details>
<details><summary>Can appointments be online or in-person?</summary><p>Yes. Each available veterinarian shows the consultation options supported by that profile.</p></details>
<details><summary>Where can I see reminders?</summary><p>Your dashboard highlights upcoming care reminders, while the Reminders page lets you add and complete them.</p></details>
<details><summary>How does the PetCare Shop work?</summary><p>Browse products, open a product for details, add it to your cart and complete checkout from your account.</p></details>
</div></div></section>
<section class="site-rating reveal"><div><small>PETCARE+ / TRUST</small><h2>Loved for simple, connected pet care.</h2><p>Owner feedback helps us improve every part of the PetCare experience.</p></div><div class="rating-score"><strong>4.8</strong><span>★★★★★</span><small>Average PetCare experience rating</small></div><a class="doctor-review-link" href="<?=$footerRoot?>appointments.php">See doctors & reviews →</a></section>
<?php endif; ?>
<footer class="pc-footer"><div class="pc-footer-grid"><div><a class="pc-logo" href="<?=$footerRoot?>index.php">PETCARE<span>+</span></a><p>A complete pet-care platform for owners, veterinarians and everyday wellness.</p></div><div><b>Explore</b><a href="<?=$footerRoot?>services.php">Services</a><a href="<?=$footerRoot?>shop.php">Shop</a><a href="<?=$footerRoot?>my-pets.php">My Pets</a><a href="<?=$footerRoot?>appointments.php">Doctors & Vets</a></div><div><b>Care</b><a href="<?=$footerRoot?>appointments.php">Appointments</a><a href="<?=$footerRoot?>emergency.php">Emergency</a><a href="<?=$footerRoot?>pet-ai.php">AI Pet Care</a><a href="<?=$footerRoot?>contact.php">Contact</a></div><div><b>Account</b><a href="<?=$footerRoot?>profile.php">My Profile</a><a href="<?=$footerRoot?>login.php">Login</a><a href="<?=$footerRoot?>register.php">Register</a><a href="<?=$footerRoot?>dashboard.php">Dashboard</a></div></div><div class="pc-copy">© 2026 PetCare+. All rights reserved.</div></footer>
<?php require __DIR__.'/ai-widget.php'; ?>
<script>
const pm=document.getElementById('pcMenu'),pmm=document.getElementById('pcMobile');if(pm&&pmm){pm.addEventListener('click',()=>{pmm.classList.toggle('open');pm.classList.toggle('open')});document.addEventListener('click',e=>{if(pmm.classList.contains('open')&&!pmm.contains(e.target)&&e.target!==pm){pmm.classList.remove('open');pm.classList.remove('open')}})}
requestAnimationFrame(()=>{requestAnimationFrame(()=>{
  const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('show');obs.unobserve(e.target)}}),{threshold:.08,rootMargin:'0px 0px -40px 0px'});
  document.querySelectorAll('.reveal').forEach(x=>obs.observe(x));
});});
</script></body></html>
