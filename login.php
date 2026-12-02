<?php
require_once 'config/app.php';

if(user()){
  header('Location: '.(user()['role']==='vet'?'vet/index.php':(user()['role']==='admin'?'admin/index.php':'dashboard.php')));
  exit;
}

$err='';
$flash=getflash();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $st=db()->prepare('SELECT * FROM users WHERE email=?');
  $st->execute([trim($_POST['email']??'')]);
  $u=$st->fetch(PDO::FETCH_ASSOC);
  if($u && password_verify($_POST['password']??'',$u['password'])){
    $_SESSION['user']=$u;
    $destination=$u['role']==='vet'?'vet/index.php':($u['role']==='admin'?'admin/index.php':'dashboard.php');
    header('Location: '.$destination);
    exit;
  }
  $err='Invalid email or password.';
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login • PetCare+</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">
  <style>
    .auth-page{min-height:100vh;background:linear-gradient(135deg,#f7fbff 0%,#edf5ff 48%,#fff 100%);display:flex;align-items:flex-start;justify-content:center;padding:34px;overflow-x:hidden;overflow-y:auto;font-family:Inter,Arial,sans-serif;position:relative}
    .auth-page:before,.auth-page:after{content:"";position:absolute;border-radius:50%;pointer-events:none}
    .auth-page:before{width:430px;height:430px;background:#dceaff;left:-170px;top:-170px;animation:authFloat 9s ease-in-out infinite}
    .auth-page:after{width:340px;height:340px;background:#e6f7ff;right:-130px;bottom:-130px;animation:authFloat 11s ease-in-out infinite reverse}
    .auth-shell{width:min(1080px,100%);margin:auto;min-height:650px;background:#fff;border:1px solid rgba(15,92,250,.10);border-radius:30px;box-shadow:0 30px 80px rgba(0,38,83,.14);display:grid;grid-template-columns:1.03fr .97fr;overflow:hidden;position:relative;z-index:1;animation:authIn .75s cubic-bezier(.2,.8,.2,1)}
    .auth-visual{position:relative;min-height:650px;overflow:hidden;background:#082e5b}
    .auth-visual img{width:100%;height:100%;object-fit:cover;display:block;animation:authZoom 14s ease-in-out infinite alternate}
    .auth-visual:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,38,83,.16),rgba(0,38,83,.78))}
    .auth-copy{position:absolute;left:48px;right:42px;bottom:48px;z-index:2;color:#fff}
    .auth-kicker{font-size:12px;letter-spacing:3px;text-transform:uppercase;color:#b9d5ff;font-weight:700}
    .auth-copy h2{font-family:Poppins,sans-serif;font-size:42px;line-height:1.08;margin:13px 0 12px;letter-spacing:-1.5px}
    .auth-copy p{font-size:15px;line-height:1.7;color:#e7f1ff;max-width:450px}
    .auth-pill{display:inline-flex;align-items:center;gap:8px;margin-top:16px;padding:10px 14px;border:1px solid rgba(255,255,255,.25);border-radius:999px;background:rgba(255,255,255,.12);backdrop-filter:blur(10px);font-size:13px}
    .auth-form{min-height:0;padding:58px 58px 46px;display:flex;flex-direction:column;justify-content:center;position:relative}
    .auth-brand{font-weight:800;font-size:25px;color:#092f5e;letter-spacing:-.7px;text-decoration:none}
    .auth-brand span{color:#1261f5}
    .auth-form h1{font-family:Poppins,sans-serif;font-size:36px;color:#082f5e;margin:42px 0 8px;letter-spacing:-1px}
    .auth-sub{color:#7890aa;margin:0 0 28px;font-size:14px;line-height:1.6}
    .auth-label{display:block;font-size:13px;font-weight:700;color:#24496f;margin:16px 0 8px}
    .auth-input{width:100%;height:52px;border:1px solid #dbe6f2;border-radius:13px;padding:0 15px;font-size:14px;outline:none;background:#fbfdff;color:#12395e;transition:.25s;box-sizing:border-box}
    .auth-input:focus{border-color:#1261f5;box-shadow:0 0 0 4px rgba(18,97,245,.10);background:#fff;transform:translateY(-1px)}
    .auth-btn{width:100%;height:52px;border:0;border-radius:13px;background:linear-gradient(135deg,#1763f5,#0f5cfa);color:#fff;font-size:15px;font-weight:700;cursor:pointer;margin-top:23px;box-shadow:0 12px 25px rgba(15,92,250,.22);transition:.25s}
    .auth-btn:hover{transform:translateY(-2px);box-shadow:0 16px 30px rgba(15,92,250,.28)}
    .auth-links{display:flex;justify-content:space-between;align-items:center;margin-top:17px;font-size:13px}
    .auth-links a,.auth-bottom a{color:#1261f5;text-decoration:none;font-weight:700}
    .auth-bottom{text-align:center;color:#7890aa;font-size:13px;margin-top:25px}
    .auth-error,.auth-success{padding:11px 13px;border-radius:11px;font-size:13px;margin-bottom:12px}
    .auth-error{background:#fff1f1;color:#b42318;border:1px solid #ffd1d1}
    .auth-success{background:#eefbf4;color:#197447;border:1px solid #bce8cf}
    .auth-demo{font-size:11px;color:#9aabc0;text-align:center;margin-top:18px}
    @keyframes authIn{from{opacity:0;transform:translateY(25px) scale(.985)}to{opacity:1;transform:none}}
    @keyframes authZoom{from{transform:scale(1.02)}to{transform:scale(1.10)}}
    @keyframes authFloat{50%{transform:translate(25px,18px)}}
    @media(max-width:820px){.auth-page{padding:16px}.auth-shell{grid-template-columns:1fr;max-width:560px}.auth-visual{min-height:250px}.auth-copy{left:30px;bottom:28px}.auth-copy h2{font-size:30px}.auth-form{padding:38px 30px}.auth-form h1{margin-top:28px}.auth-visual img{object-position:center 40%}}
  </style>
</head>
<body class="auth-page">
  <div class="auth-shell">
    <section class="auth-visual">
      <img src="assets/profile-pets.jpg" alt="Happy pets">
      <div class="auth-copy">
        <div class="auth-kicker">PetCare+ / Owner portal</div>
        <h2>Care that feels personal.</h2>
        <p>Keep your pets, appointments, health records and everyday care together in one calm place.</p>
        <div class="auth-pill">🐾 Trusted pet care companion</div>
      </div>
    </section>
    <section class="auth-form">
      <a class="auth-brand" href="index.php">PETCARE<span>+</span></a>
      <h1>Welcome back</h1>
      <p class="auth-sub">Sign in to continue your pet's care journey.</p>
      <?php if($flash): ?><div class="auth-success"><?=e($flash[0])?></div><?php endif; ?>
      <?php if($err): ?><div class="auth-error"><?=e($err)?></div><?php endif; ?>
      <form method="post">
        <label class="auth-label">Email address</label>
        <input class="auth-input" name="email" type="email" autocomplete="email" placeholder="you@example.com" required>
        <label class="auth-label">Password</label>
        <input class="auth-input" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
        <button class="auth-btn" type="submit">Sign in →</button>
      </form>
      <div class="auth-links"><a href="forgot-password.php">Forgot password?</a><span></span></div>
      <div class="auth-bottom">New to PetCare+? <a href="register.php">Create an account</a></div>
      <div class="auth-demo">Demo owner: owner@petcare.test / password</div>
    </section>
  </div>
  <?php require 'partials/ai-widget.php'; ?>
</body>
</html>