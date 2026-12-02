<?php
require_once 'config/app.php';
$logged = user();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PetCare+ — We care because you care your pet</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--blue:#087cff;--navy:#0d2948;--ink:#152235;--muted:#66768a;--bg:#f7fbff;--white:#fff;--line:#e5edf5;--radius:3px}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;font-family:'DM Sans',Arial,sans-serif;color:var(--ink);background:var(--white)}a{text-decoration:none;color:inherit}button{font:inherit;border:0;cursor:pointer}.container{width:min(1180px,calc(100% - 48px));margin:auto}
.nav{position:absolute;top:0;left:0;right:0;z-index:20;color:#fff;padding:32px 0}.nav-inner{display:flex;align-items:center;justify-content:space-between;gap:30px}.logo{font-size:25px;font-weight:700;letter-spacing:.4px}.links{display:flex;align-items:center;gap:38px;font-size:16px}.links a{opacity:.96;transition:.25s}.links a:hover{opacity:1;transform:translateY(-1px)}.nav-actions{display:flex;align-items:center;gap:20px}.cart{font-size:21px}.primary{background:var(--blue);color:#fff;padding:15px 28px;border-radius:4px;font-weight:600;box-shadow:0 12px 30px rgba(8,124,255,.22);transition:.25s}.primary:hover{transform:translateY(-2px);box-shadow:0 16px 34px rgba(8,124,255,.3)}.primary,.outline,.journey-login,.service-more{display:inline-flex;align-items:center;justify-content:center}.hero-buttons a{min-width:150px}.intro-start{margin-top:12px}.contact-card .primary{margin-top:12px}.split .primary{margin-top:10px}.newsletter button{cursor:pointer;transition:.25s}.newsletter button:hover{transform:translateY(-1px)}
.hero{min-height:790px;position:relative;display:flex;align-items:center;color:#fff;background-image:linear-gradient(rgba(9,42,77,.66),rgba(9,42,77,.70)),url('https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=2200&q=85');background-size:cover;background-position:center}.hero:after{content:'';position:absolute;inset:auto 0 0;height:120px;background:linear-gradient(transparent,#fff)}.hero-content{position:relative;z-index:2;text-align:center;width:min(760px,100%);margin:30px auto 0}.eyebrow{font-size:19px;font-weight:600;margin-bottom:38px;animation:rise .8s both}.hero h1{font-size:66px;line-height:1.16;letter-spacing:-2.4px;margin:0 auto 38px;font-weight:600;animation:rise .9s .1s both}.hero p{font-size:18px;line-height:1.65;max-width:650px;margin:0 auto 34px;color:#f3f7fb;animation:rise .9s .2s both}.hero-buttons{display:flex;justify-content:center;gap:20px;animation:rise .9s .3s both}.outline{padding:15px 30px;border:1px solid rgba(255,255,255,.65);color:#fff;border-radius:4px;background:rgba(255,255,255,.05);backdrop-filter:blur(3px);font-weight:600}.outline:hover{background:#fff;color:var(--navy)}
.intro{padding:120px 0 80px}.intro-grid{display:grid;grid-template-columns:1fr 1fr;gap:90px;align-items:center}.kicker{color:var(--blue);font-size:15px;font-weight:700;text-transform:uppercase;letter-spacing:1.8px}.intro h2,.section-title{font-size:46px;line-height:1.16;letter-spacing:-1.6px;margin:14px 0 20px;font-weight:600}.intro p,.section-copy{color:var(--muted);font-size:17px;line-height:1.8}.intro-photo{height:500px;background:url('https://images.unsplash.com/photo-1628009368231-7bb7cfcb0def?auto=format&fit=crop&w=1200&q=85') center/cover;border-radius:4px;box-shadow:0 24px 70px rgba(17,48,78,.12)}
.services{padding:90px 0;background:#f4f9fd}.section-head{text-align:center;max-width:680px;margin:0 auto 55px}.service-track{display:flex;gap:22px;overflow:hidden}.service{min-width:calc(25% - 17px);background:#fff;padding:0 0 26px;box-shadow:0 12px 40px rgba(18,45,73,.06);transition:.35s}.service:hover{transform:translateY(-8px)}.service-img{height:230px;background-size:cover;background-position:center}.service:nth-child(1) .service-img{background-image:url('https://images.unsplash.com/photo-1760615303229-8b32553033a6?auto=format&fit=crop&w=900&q=85')}.service:nth-child(2) .service-img{background-image:url('https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80')}.service:nth-child(3) .service-img{background-image:url('https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=800&q=80')}.service:nth-child(4) .service-img{background-image:url('https://images.unsplash.com/photo-1559234938-b60fff04894d?auto=format&fit=crop&w=800&q=80')}.service h3{font-size:21px;margin:22px 24px 10px}.service p{color:var(--muted);line-height:1.65;margin:0 24px}.service-more{margin:24px;display:inline-block;color:var(--blue);font-weight:700}
.stats{padding:85px 0;background:var(--navy);color:#fff}.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);text-align:center}.stat strong{font-size:48px;display:block}.stat span{color:#b7c6d6;font-size:15px}.split{padding:110px 0}.split-grid{display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center}.split-image{height:570px;background:url('https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=1200&q=85') center/cover}.checklist{display:grid;gap:15px;margin:28px 0}.check{display:flex;gap:12px;align-items:flex-start;color:#45566a}.check b{color:var(--blue)}
.testimonials{padding:100px 0;background:#f5f9fc}.quote{background:#fff;max-width:820px;margin:auto;padding:48px;text-align:center;box-shadow:0 20px 60px rgba(18,45,73,.08);min-height:260px}.quote-mark{font-size:54px;color:var(--blue);line-height:1}.quote p{font-size:22px;line-height:1.6;color:#33475d}.quote small{color:#718197}.team{padding:110px 0}.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}.doctor img{width:100%;height:330px;object-fit:cover;display:block}.doctor h3{margin:17px 0 4px}.doctor p{margin:0;color:var(--muted)}
.faq{padding:100px 0;background:#f4f9fd}.faq-wrap{max-width:850px;margin:auto}.faq-item{background:#fff;border-bottom:1px solid var(--line)}.faq-q{width:100%;background:#fff;padding:23px;text-align:left;display:flex;justify-content:space-between;font-weight:600;color:#26384c}.faq-a{max-height:0;overflow:hidden;padding:0 23px;color:var(--muted);line-height:1.7;transition:max-height .4s,padding .4s}.faq-item.open .faq-a{max-height:180px;padding:0 23px 23px}.contact{padding:100px 0}.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px}.contact-card{background:var(--navy);color:#fff;padding:50px}.contact-card p{color:#c2cfdd;line-height:1.8}.newsletter{padding:90px 0;background:var(--blue);color:#fff;text-align:center}.newsletter h2{font-size:42px;margin:0 0 12px}.newsletter p{color:#dcecff}.newsletter form{display:flex;max-width:560px;margin:28px auto 0}.newsletter input{flex:1;padding:16px 18px;border:0;outline:0}.newsletter button{padding:16px 25px;background:var(--navy);color:#fff;font-weight:700}
footer{background:#071c31;color:#fff;padding:55px 0 25px}.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px}.footer-grid p,.footer-grid a{color:#9db0c3;line-height:1.9;font-size:14px}.copy{margin-top:45px;padding-top:20px;border-top:1px solid rgba(255,255,255,.12);color:#7890a6;font-size:13px}
.reveal{opacity:0;transform:translateY(35px);transition:opacity .8s,transform .8s}.reveal.show{opacity:1;transform:none}@keyframes rise{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:none}}
@media(max-width:900px){.links{display:none}.hero h1{font-size:48px}.intro-grid,.split-grid,.contact-grid{grid-template-columns:1fr}.service{min-width:70%}.stats-grid,.team-grid{grid-template-columns:1fr 1fr}.intro-photo{height:380px}.split-image{height:400px}.footer-grid{grid-template-columns:1fr 1fr}}
@media(max-width:560px){.container{width:min(100% - 28px,1180px)}.nav-actions .primary{padding:11px 15px}.hero{min-height:700px}.hero h1{font-size:39px;letter-spacing:-1.2px}.hero p{font-size:16px}.hero-buttons{flex-direction:column;align-items:center}.intro h2,.section-title{font-size:35px}.service{min-width:86%}.stats-grid,.team-grid{grid-template-columns:1fr}.stat{padding:15px}.footer-grid{grid-template-columns:1fr}}

/* Cinematic Get Started journey */
.intro-start{border:0;cursor:pointer}
.intro-journey{position:fixed;inset:0;z-index:9999;background:#f7f9fc;display:none;overflow:hidden;color:#10243b}
.intro-journey.active{display:block}
.intro-journey .journey-noise{position:absolute;inset:0;background:radial-gradient(circle at 50% 48%,rgba(255,255,255,.98),rgba(239,245,251,.96) 48%,rgba(229,237,246,.98));}
.journey-stage{position:absolute;inset:0;display:flex;align-items:center;justify-content:center}
.journey-copy{position:relative;z-index:6;width:min(610px,82vw);text-align:center;pointer-events:none;transform:translateY(20px);opacity:0;transition:opacity .75s ease,transform .9s cubic-bezier(.2,.75,.2,1)}
.journey-copy.show{opacity:1;transform:none}
.journey-kicker{font-size:12px;letter-spacing:2.8px;text-transform:uppercase;font-weight:700;color:#0f5cfa;margin-bottom:17px}
.journey-copy h2{font-size:clamp(35px,5.1vw,72px);line-height:1.02;letter-spacing:-3px;margin:0 0 17px;font-weight:600;color:#10243b}
.journey-copy p{font-size:clamp(15px,1.35vw,19px);line-height:1.6;color:#63758a;margin:0 auto;max-width:520px}
.journey-photo{position:absolute;z-index:3;width:clamp(165px,18vw,285px);height:clamp(220px,28vw,390px);object-fit:cover;border-radius:4px;box-shadow:0 30px 80px rgba(26,54,82,.22);opacity:0;will-change:transform,opacity;transition:opacity .8s ease,transform 1.2s cubic-bezier(.16,.8,.18,1);}
.journey-photo.p1{left:7%;top:14%;transform:translate(-90px,70px) rotate(-8deg)}
.journey-photo.p2{right:7%;top:11%;transform:translate(90px,60px) rotate(8deg)}
.journey-photo.p3{left:12%;bottom:8%;transform:translate(-80px,-65px) rotate(7deg)}
.journey-photo.p4{right:12%;bottom:8%;transform:translate(80px,-65px) rotate(-7deg)}.journey-photo.p5{left:24%;top:7%;transform:translate(-70px,55px) rotate(-4deg)}.journey-photo.p6{right:24%;bottom:7%;transform:translate(70px,-55px) rotate(4deg)}
.journey-photo.show{opacity:1}
.journey-photo.show.p1{transform:translate(0,0) rotate(-8deg)}
.journey-photo.show.p2{transform:translate(0,0) rotate(8deg)}
.journey-photo.show.p3{transform:translate(0,0) rotate(7deg)}
.journey-photo.show.p4{transform:translate(0,0) rotate(-7deg)}.journey-photo.show.p5{transform:translate(0,0) rotate(-4deg)}.journey-photo.show.p6{transform:translate(0,0) rotate(4deg)}
.journey-photo.stable{opacity:1;transform:translate(0,0) rotate(0deg)!important;width:min(390px,34vw);height:min(500px,63vh);left:50%;top:50%;margin-left:min(-195px,-17vw);margin-top:min(-250px,-31.5vh);z-index:5;box-shadow:0 40px 100px rgba(22,48,78,.28)}
.journey-progress{position:absolute;z-index:20;left:50%;bottom:35px;transform:translateX(-50%);display:flex;gap:7px;align-items:center}
.journey-progress span{width:28px;height:2px;background:#c9d5e1;transition:.35s}.journey-progress span.on{background:#0f5cfa;width:45px}
.journey-skip{position:absolute;z-index:30;top:28px;right:35px;background:rgba(255,255,255,.7);border:1px solid rgba(16,36,59,.12);backdrop-filter:blur(12px);padding:10px 17px;border-radius:999px;color:#36516d;font-size:13px;font-weight:600;cursor:pointer}
.journey-modal{position:absolute;inset:0;z-index:50;display:flex;align-items:center;justify-content:center;background:rgba(8,25,43,.2);backdrop-filter:blur(7px);opacity:0;pointer-events:none;transition:opacity .45s ease}
.journey-modal.open{opacity:1;pointer-events:auto}
.journey-modal-card{width:min(460px,calc(100% - 32px));background:rgba(255,255,255,.95);border:1px solid rgba(255,255,255,.8);box-shadow:0 35px 100px rgba(4,22,42,.28);padding:42px;border-radius:8px;text-align:center;transform:translateY(28px) scale(.96);transition:.55s cubic-bezier(.2,.8,.2,1)}
.journey-modal.open .journey-modal-card{transform:none}
.journey-modal-card .mini-paw{width:54px;height:54px;margin:0 auto 18px;border-radius:50%;background:#0f5cfa;display:grid;place-items:center;font-size:25px;box-shadow:0 14px 32px rgba(15,92,250,.25)}
.journey-modal-card h3{font-size:30px;letter-spacing:-1px;margin:0 0 9px}.journey-modal-card p{color:#6c7d90;line-height:1.6;margin:0 auto 25px;max-width:350px}
.journey-actions{display:grid;gap:10px}.journey-actions a{display:block}.journey-login{padding:14px;border:1px solid #d8e2ec;color:#17324e;font-weight:700;border-radius:4px}.journey-close{margin-top:18px;background:none;color:#77899b;font-size:13px;cursor:pointer}
@media(max-width:760px){.journey-photo{width:125px;height:175px}.journey-photo.p1{left:2%;top:9%}.journey-photo.p2{right:2%;top:9%}.journey-photo.p3{left:3%;bottom:12%}.journey-photo.p4{right:3%;bottom:12%}.journey-copy{width:72vw}.journey-copy h2{letter-spacing:-1.8px}.journey-photo.stable{width:250px;height:350px;margin-left:-125px;margin-top:-175px}.journey-modal-card{padding:32px 25px}}
@media(max-width:520px){.journey-photo{opacity:.55}.journey-photo.p1,.journey-photo.p2{top:7%}.journey-photo.p3,.journey-photo.p4,.journey-photo.p6{bottom:10%}.journey-photo.p5{top:8%}.journey-copy{width:86vw}.journey-copy h2{font-size:39px}.journey-copy p{font-size:14px}.journey-photo.stable{width:220px;height:305px;margin-left:-110px;margin-top:-153px;opacity:1}}

</style>
</head>
<body>
<header class="nav"><div class="container nav-inner"><a class="logo" href="index.php">PETCARE+</a><nav class="links"><a href="services.php">Services</a><a href="#about">About Us</a><a href="shop.php">Shop</a><a href="appointments.php">Vets</a><a href="contact.php">Contact</a></nav><div class="nav-actions"><?php if($logged): ?><a class="cart" href="cart.php">🛒</a><a class="primary" href="dashboard.php">Dashboard</a><a class="primary" href="profile.php">Profile</a><?php endif; ?></div></div></header>
<section class="hero"><div class="container"><div class="hero-content"><div class="eyebrow">We're Open — Book Now!</div><h1>We care because<br>You care your pet</h1><p>We work with you to provide quality pet care and individualised treatment plans for your pet.</p><div class="hero-buttons"><a class="primary" href="appointments.php">Book a Call</a><a class="outline" href="#about">Who We Are</a></div></div></div></section>
<section class="intro" id="about"><div class="container intro-grid reveal"><div><div class="kicker">Full-service pet care</div><h2>We keep your best friends feeling their best.</h2><p>From preventive care to everyday wellness, PetCare+ brings veterinary services, reminders, records, shopping and expert guidance together in one friendly place.</p><button class="primary intro-start" type="button">Get Started</button></div><div class="intro-photo"></div></div></section>
<section class="services" id="services"><div class="container"><div class="section-head reveal"><div class="kicker">Our services</div><h2 class="section-title">Care designed around your pet</h2><p class="section-copy">Professional care, convenient appointments and everyday support for dogs, cats and the pets you love.</p></div><div class="service-track reveal"><article class="service"><div class="service-img"></div><h3>Pet Walk</h3><p>Keep your pet active with simple daily-care support.</p><a class="service-more" href="appointments.php">Learn more →</a></article><article class="service"><div class="service-img"></div><h3>Home Visit</h3><p>Comfortable veterinary support without leaving home.</p><a class="service-more" href="appointments.php">Learn more →</a></article><article class="service"><div class="service-img"></div><h3>Grooming</h3><p>Routine grooming and wellness care for a happier pet.</p><a class="service-more" href="shop.php">Explore care →</a></article><article class="service"><div class="service-img"></div><h3>Comprehensive Exams</h3><p>Preventive checkups and records in one place.</p><a class="service-more" href="appointments.php">Book now →</a></article></div></div></section>
<section class="stats"><div class="container stats-grid"><div class="stat reveal"><strong data-count="84">0</strong><span>Pet parents</span></div><div class="stat reveal"><strong data-count="30">0</strong><span>Care professionals</span></div><div class="stat reveal"><strong data-count="99">0</strong><span>Care satisfaction</span></div><div class="stat reveal"><strong data-count="24">0</strong><span>Hours support</span></div></div></section>
<section class="split"><div class="container split-grid reveal"><div class="split-image"></div><div><div class="kicker">Personalised care</div><h2 class="section-title">Everything your pet needs, in one place.</h2><p class="section-copy">Manage pets, medical records, vaccinations, reminders, appointments and products without jumping between different services.</p><div class="checklist"><div class="check"><b>✓</b><span>Multiple pet profiles with health history</span></div><div class="check"><b>✓</b><span>Vet appointments with online or in-person options</span></div><div class="check"><b>✓</b><span>Vaccination, medicine and grooming reminders</span></div><div class="check"><b>✓</b><span>AI pet-care assistant for general guidance</span></div></div><a class="primary" href="<?= $logged ? 'dashboard.php' : 'login.php' ?>"><?= $logged ? 'Explore PetCare+' : 'Get started →' ?></a></div></div></section>
<section class="testimonials"><div class="container"><div class="section-head reveal"><div class="kicker">Happy pet parents</div><h2 class="section-title">Loved by people and pets</h2></div><div class="quote reveal" id="quote"><div class="quote-mark">“</div><p id="quoteText">The whole team made our cat feel comfortable and kept us informed at every step.</p><small id="quoteName">Robert Fox · Pet Parent</small></div></div></section>
<section class="team"><div class="container"><div class="section-head reveal"><div class="kicker">Our team</div><h2 class="section-title">Meet our wonderful veterinarians</h2></div><div class="team-grid reveal"><div class="doctor"><img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=800&q=80"><h3>Dr. Sarah Miller</h3><p>Veterinary Medicine</p></div><div class="doctor"><img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=800&q=80"><h3>Dr. James Wilson</h3><p>Pet Surgery</p></div><div class="doctor"><img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=800&q=80"><h3>Dr. Emily Carter</h3><p>Pet Wellness</p></div><div class="doctor"><img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?auto=format&fit=crop&w=800&q=80"><h3>Dr. Alex Brown</h3><p>Emergency Care</p></div></div></div></section>
<section class="faq" id="faq"><div class="container faq-wrap"><div class="section-head reveal"><div class="kicker">Questions</div><h2 class="section-title">Frequently asked questions</h2></div><div class="reveal"><div class="faq-item"><button class="faq-q">What is your appointment cancellation policy?<span>＋</span></button><div class="faq-a">Appointments can be rescheduled or cancelled from your account. Availability depends on the selected veterinarian and time slot.</div></div><div class="faq-item"><button class="faq-q">Why does veterinary care cost what it costs?<span>＋</span></button><div class="faq-a">Pricing depends on the consultation, service, tests and treatment required. You will see the applicable fee before booking.</div></div><div class="faq-item"><button class="faq-q">What do I do if my pet is having an emergency?<span>＋</span></button><div class="faq-a">Use Emergency Help to quickly find nearby veterinary services and contact details. For life-threatening situations, seek immediate veterinary care.</div></div><div class="faq-item"><button class="faq-q">Can I manage multiple pets?<span>＋</span></button><div class="faq-a">Yes. Your account supports multiple pet profiles, each with its own records, reminders and appointments.</div></div></div></div></section>
<section class="contact" id="contact"><div class="container contact-grid reveal"><div><div class="kicker">Get in touch</div><h2 class="section-title">Find us, or just get in touch.</h2><p class="section-copy">Have a question about appointments, pet care or products? Our team is here to help.</p><p><b>Email</b><br>petcare@example.com</p><p><b>Phone</b><br>+91 80000 00000</p></div><div class="contact-card"><h2>Book your pet's next visit</h2><p>Choose a veterinarian, select a convenient slot and keep the whole care journey in one place.</p><a class="primary" href="appointments.php">Book Appointment</a></div></div></section>
<section class="newsletter"><div class="container"><h2>Stay in the loop</h2><p>Get useful pet-care tips, reminders and updates.</p><form onsubmit="event.preventDefault();this.innerHTML='<strong>Thank you! You\'re subscribed.</strong>'"><input type="email" placeholder="Your email address" required><button>Subscribe</button></form></div></section>
<footer><div class="container footer-grid"><div><div class="logo">PETCARE+</div><p>A connected home for pet health, appointments, reminders and everyday care.</p></div><div><b>Explore</b><p><a href="services.php">Services</a><br><a href="appointments.php">Doctors & Vets</a><br><a href="shop.php">Shop</a></p></div><div><b>Care</b><p><a href="emergency.php">Emergency</a><br><a href="pet-ai.php">AI Assistant</a><br><a href="contact.php">Contact</a></p></div><div><b>Account</b><p><?php if($logged): ?><a href="dashboard.php">Dashboard</a><br><a href="profile.php">My Profile</a><?php else: ?><a href="login.php">Login</a><br><a href="register.php">Register</a><?php endif; ?></p></div></div><div class="container copy">© 2026 PetCare+. Built for the Pet Care internship project.</div></footer>
<script>
requestAnimationFrame(()=>{requestAnimationFrame(()=>{
const obs=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('show');obs.unobserve(e.target)}}),{threshold:.12,rootMargin:'0px 0px -40px 0px'});document.querySelectorAll('.reveal').forEach(x=>obs.observe(x));
});});
document.querySelectorAll('.faq-q').forEach(q=>q.onclick=()=>q.parentElement.classList.toggle('open'));
let quotes=[['The whole team made our cat feel comfortable and kept us informed at every step.','Robert Fox · Pet Parent'],['Booking a vet and keeping vaccination reminders in one place made pet care much easier for us.','Aarav Mehta · Pet Parent'],['The consultation experience was smooth, friendly and genuinely helpful.','Priya Shah · Pet Parent']];let qi=0;setInterval(()=>{qi=(qi+1)%quotes.length;document.getElementById('quoteText').textContent=quotes[qi][0];document.getElementById('quoteName').textContent=quotes[qi][1]},3800);
const counters=document.querySelectorAll('[data-count]');let done=false;const co=new IntersectionObserver(es=>{if(done)return;es.forEach(e=>{if(e.isIntersecting){done=true;counters.forEach(el=>{let target=+el.dataset.count,start=0,step=Math.max(1,Math.ceil(target/35));let t=setInterval(()=>{start+=step;if(start>=target){start=target;clearInterval(t)}el.textContent=start+(target===99?'%':target===24?'+':'K+')},35)})}})},{threshold:.4});co.observe(document.querySelector('.stats'));
</script>
<!-- Get Started cinematic intro -->
<div class="intro-journey" id="introJourney" aria-hidden="true">
  <div class="journey-noise"></div>
  <button class="journey-skip" id="journeySkip" type="button">Skip intro</button>
  <div class="journey-stage">
    <img class="journey-photo p1" id="journeyP1" src="https://images.unsplash.com/photo-1558788353-f76d92427f16?auto=format&fit=crop&w=900&q=85" alt="Happy dog">
    <img class="journey-photo p2" id="journeyP2" src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=900&q=85" alt="Dogs playing">
    <img class="journey-photo p3" id="journeyP3" src="https://images.unsplash.com/photo-1583337130417-3346a1be7dee?auto=format&fit=crop&w=900&q=85" alt="Pet care">
    <img class="journey-photo p4" id="journeyP4" src="https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=900&q=85" alt="Cat care">
    <img class="journey-photo p5" id="journeyP5" src="https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?auto=format&fit=crop&w=900&q=85" alt="Pet grooming">
    <img class="journey-photo p6" id="journeyP6" src="https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=900&q=85" alt="Pet wellness">
    <div class="journey-copy" id="journeyCopy">
      <div class="journey-kicker" id="journeyKicker">PetCare / Welcome</div>
      <h2 id="journeyTitle">Better care starts with knowing your pet.</h2>
      <p id="journeyText">Keep everyday care, health information and appointments together in one calm, simple place.</p>
    </div>
  </div>
  <div class="journey-progress" id="journeyProgress"><span class="on"></span><span></span><span></span><span></span><span></span><span></span></div>
  <div class="journey-modal" id="journeyModal">
    <div class="journey-modal-card">
      
      <h3>Welcome to PetCare</h3>
      <p>Your pet's care journey starts here. Create an account or sign in to continue.</p>
      <div class="journey-actions">
        <a class="primary" href="register.php">Create Account</a>
        <a class="journey-login" href="login.php">Login</a>
      </div>
      <button class="journey-close" id="journeyClose" type="button">Continue browsing</button>
    </div>
  </div>
</div>

<?php require 'partials/ai-widget.php'; ?>
<script>
(function(){
  const start=document.querySelector('.intro-start');
  const overlay=document.getElementById('introJourney');
  if(!start||!overlay)return;
  const copy=document.getElementById('journeyCopy'), kicker=document.getElementById('journeyKicker'), title=document.getElementById('journeyTitle'), text=document.getElementById('journeyText');
  const photos=[1,2,3,4,5,6].map(n=>document.getElementById('journeyP'+n));
  const dots=[...document.querySelectorAll('#journeyProgress span')];
  const modal=document.getElementById('journeyModal');
  const slides=[
    ['PetCare / 01','Know your pet','Create a profile with the details that make your pet unique — from age and breed to weight and gender.'],
    ['PetCare / 02','Keep every record close','Vaccinations, medical notes and care history stay organised instead of getting lost in messages and papers.'],
    ['PetCare / 03','Find the right care','Explore veterinarians, compare profiles, check slots and choose online or in-person care.'],
    ['PetCare / 04','Never miss important care','Get reminders for vaccinations, medicines, deworming, grooming and routine checkups.'],
    ['PetCare / 05','Everyday essentials, too','Shop food, toys, grooming items, accessories and other pet-care essentials in one place.'],
    ['PetCare / 06','One calmer place for pet care','PetCare brings your pet\'s health, appointments, reminders and everyday needs together.']
  ];
  let timer=[],running=false;
  const slideDuration=1500;
  function clearTimers(){timer.forEach(clearTimeout);timer=[]}
  function setCopy(i){
    copy.classList.remove('show');
    setTimeout(()=>{kicker.textContent=slides[i][0];title.textContent=slides[i][1];text.textContent=slides[i][2];copy.classList.add('show')},180);
    dots.forEach((d,n)=>d.classList.toggle('on',n===i));
  }
  function showSlide(i){
    setCopy(i);
    photos.forEach(p=>p.classList.remove('show','stable'));
    if(i<5){
      photos[i].classList.add('show');
      if(i===4){photos[0].classList.add('show');photos[1].classList.add('show');photos[2].classList.add('show');photos[3].classList.add('show');photos[4].classList.add('show');}
    }else{
      photos[5].classList.add('stable');
      photos[0].classList.add('show');photos[1].classList.add('show');photos[2].classList.add('show');photos[3].classList.add('show');photos[4].classList.add('show');
    }
  }
  function finish(){
    clearTimers();
    showSlide(5);
    timer.push(setTimeout(()=>modal.classList.add('open'),650));
  }
  function open(){
    if(running)return; running=true; clearTimers(); modal.classList.remove('open'); overlay.classList.add('active'); overlay.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden';
    setTimeout(()=>{
      showSlide(0);
      for(let i=1;i<5;i++) timer.push(setTimeout(()=>showSlide(i),i*slideDuration));
      timer.push(setTimeout(finish,5*slideDuration));
    },80);
  }
  function close(){clearTimers();modal.classList.remove('open');overlay.classList.remove('active');overlay.setAttribute('aria-hidden','true');document.body.style.overflow='';running=false;photos.forEach(p=>p.classList.remove('show','stable'));copy.classList.remove('show')}
  start.addEventListener('click',open);
  document.getElementById('journeySkip').addEventListener('click',finish);
  document.getElementById('journeyClose').addEventListener('click',close);
  overlay.addEventListener('click',e=>{if(e.target===overlay)close()});
})();
</script>
</body></html>
