<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./db_connect.php');
ob_start();
if(!isset($_SESSION['system'])){
    $system = $conn->query("SELECT * FROM system_settings limit 1")->fetch_array();
    foreach($system as $k => $v){
        $_SESSION['system'][$k] = $v;
    }
}
ob_end_flush();
?>
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>ACBT Student Management System</title>
  <?php include('./header.php'); ?>
  <?php 
  if(isset($_SESSION['login_id']))
    header("location:index.php?page=home");
  ?>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

    :root {
      --green-deep:    #083d22;
      --green-mid:     #147a46;
      --green-bright:  #1db954;
      --green-glow:    #22c55e;
      --gold:          #d4a843;
      --gold-light:    #f0c96a;
      --white:         #ffffff;
    }

    html, body {
      height: 100%; width: 100%;
      font-family: 'Outfit', sans-serif;
      overflow: hidden;
      margin: 0; padding: 0;
    }

    /* ═══════════════════════════
       SPLIT LAYOUT
    ═══════════════════════════ */
    .split-wrap {
      display: flex;
      width: 100vw;
      height: 100vh;
    }

    /* ── LEFT PHOTO PANEL ── */
    .photo-panel {
      flex: 1.1;
      position: relative;
      overflow: hidden;
    }

    .photo-panel .bg-img {
      position: absolute; inset: 0;
      background: url('photos/acbt.png.jpg') center center / cover no-repeat;
      transform: scale(1.05);
      animation: slowZoom 20s ease-in-out infinite alternate;
    }
    @keyframes slowZoom {
      from { transform: scale(1.05); }
      to   { transform: scale(1.13); }
    }

    /* layered gradient for depth & readability */
    .photo-panel .overlay {
      position: absolute; inset: 0;
      background:
        linear-gradient(to right,  rgba(4,20,10,.55) 0%,  transparent 100%),
        linear-gradient(to top,    rgba(4,18,9,.85)  0%,  transparent 55%),
        linear-gradient(160deg,    rgba(5,30,14,.50) 0%,  rgba(8,61,34,.35) 100%);
    }

    /* grain texture */
    .photo-panel .grain {
      position: absolute; inset: 0; opacity: .15; pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }

    /* gold vertical edge line */
    .photo-panel::after {
      content: '';
      position: absolute; top: 0; right: 0; bottom: 0; width: 2px;
      background: linear-gradient(to bottom, transparent 0%, var(--gold) 40%, var(--gold) 60%, transparent 100%);
      opacity: .45; z-index: 4;
    }

    .photo-content {
      position: absolute; inset: 0; z-index: 3;
      display: flex; flex-direction: column;
      justify-content: space-between;
      padding: 40px 48px;
    }

    /* ── top brand in photo ── */
    .photo-top {
      display: flex; align-items: center; gap: 13px;
    }
    .logo-circle {
      width: 50px; height: 50px; border-radius: 50%;
      border: 2px solid var(--gold);
      overflow: hidden;
      box-shadow: 0 0 18px rgba(212,168,67,.45);
      flex-shrink: 0;
    }
    .logo-circle img { width: 100%; height: 100%; object-fit: cover; }
    .brand-text {
      font-family: 'DM Serif Display', serif;
      font-size: 1.05rem; color: var(--white); line-height: 1.2;
    }
    .brand-text small {
      display: block;
      font-family: 'Outfit', sans-serif;
      font-size: .62rem; font-weight: 600;
      letter-spacing: 2.5px; text-transform: uppercase;
      color: var(--gold-light); margin-top: 2px;
    }

    /* ── bottom copy in photo ── */
    .photo-bottom { max-width: 400px; }

    .photo-badge {
      display: inline-flex; align-items: center; gap: 7px;
      background: rgba(212,168,67,.16);
      border: 1px solid rgba(212,168,67,.38);
      border-radius: 30px; padding: 5px 14px;
      font-size: .63rem; font-weight: 700; letter-spacing: 2.2px;
      text-transform: uppercase; color: var(--gold-light);
      margin-bottom: 16px;
    }
    .photo-badge::before {
      content:''; width:6px; height:6px; border-radius:50%;
      background: var(--gold-light);
      animation: blink 2s ease-in-out infinite;
    }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:.25} }

    .photo-headline {
      font-family: 'DM Serif Display', serif;
      font-size: 2.8rem; line-height: 1.12;
      color: var(--white); margin-bottom: 14px;
      text-shadow: 0 3px 24px rgba(0,0,0,.5);
    }
    .photo-headline em { color: var(--gold-light); font-style: normal; }

    .photo-sub {
      font-size: .86rem; line-height: 1.7;
      color: rgba(255,255,255,.6); margin-bottom: 30px; max-width: 330px;
    }

    .photo-stats { display: flex; gap: 26px; align-items: center; }
    .stat-item .num {
      font-size: 1.45rem; font-weight: 800; color: var(--white); line-height: 1;
    }
    .stat-item .lbl {
      font-size: .65rem; font-weight: 600; letter-spacing: 1.2px;
      text-transform: uppercase; color: rgba(255,255,255,.4); margin-top: 3px;
    }
    .stat-div { width:1px; height:32px; background: rgba(255,255,255,.14); }

    /* ── RIGHT FORM PANEL ── */
    .form-panel {
      width: 440px; flex-shrink: 0;
      background: #050f08;
      display: flex; align-items: center; justify-content: center;
      padding: 48px 50px;
      position: relative; overflow: hidden;
    }

    /* ambient green glow behind form */
    .form-panel::before {
      content: '';
      position: absolute;
      width: 480px; height: 480px; border-radius: 50%;
      background: radial-gradient(circle, rgba(29,185,84,.10) 0%, transparent 70%);
      top:50%; left:50%; transform: translate(-50%,-50%);
      pointer-events: none;
    }

    .form-inner {
      width: 100%; position: relative; z-index: 1;
      animation: slideUp .65s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes slideUp {
      from { opacity:0; transform: translateY(22px); }
      to   { opacity:1; transform: translateY(0); }
    }

    /* greeting */
    .form-greeting { margin-bottom: 30px; }
    .welcome-tag {
      display: block;
      font-size: .63rem; font-weight: 700; letter-spacing: 3px;
      text-transform: uppercase; color: var(--green-glow);
      margin-bottom: 8px;
    }
    .form-greeting h2 {
      font-family: 'DM Serif Display', serif;
      font-size: 1.95rem; color: var(--white); line-height: 1.18;
      margin-bottom: 7px;
    }
    .form-greeting p {
      font-size: .78rem; color: rgba(255,255,255,.32); font-weight: 400;
    }

    /* divider */
    .divider {
      display: flex; align-items: center; gap: 12px; margin-bottom: 24px;
    }
    .divider-line { flex:1; height:1px; background: rgba(255,255,255,.07); }
    .divider-text {
      font-size: .63rem; font-weight: 700; letter-spacing: 2.5px;
      text-transform: uppercase; color: rgba(255,255,255,.2);
    }

    /* error alert */
    .alert-error {
      background: rgba(239,68,68,.11);
      border: 1px solid rgba(239,68,68,.28);
      border-radius: 10px; color: #fca5a5;
      font-size: .8rem; padding: 10px 14px;
      margin-bottom: 14px; display: none;
    }
    .alert-error.show { display:block; animation: shake .35s; }
    @keyframes shake {
      0%,100%{ transform:translateX(0) }
      20%    { transform:translateX(-5px) }
      40%    { transform:translateX(5px) }
      60%    { transform:translateX(-3px) }
      80%    { transform:translateX(3px) }
    }

    /* fields */
    .form-field { margin-bottom: 15px; }
    .form-field label {
      display: block;
      font-size: .65rem; font-weight: 700; letter-spacing: 1.8px;
      text-transform: uppercase; color: rgba(255,255,255,.35);
      margin-bottom: 7px;
    }
    .input-wrap { position: relative; }
    .input-wrap .ico {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      width: 16px; height: 16px; stroke: rgba(255,255,255,.22);
      transition: stroke .25s; pointer-events: none; fill: none;
    }
    .input-wrap input {
      width: 100%; height: 50px;
      background: rgba(255,255,255,.05);
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 12px;
      padding: 0 42px;
      font-family: 'Outfit', sans-serif;
      font-size: .9rem; color: var(--white);
      outline: none;
      transition: border-color .25s, background .25s, box-shadow .25s;
    }
    .input-wrap input::placeholder { color: rgba(255,255,255,.18); }
    .input-wrap input:focus {
      background: rgba(255,255,255,.08);
      border-color: var(--green-glow);
      box-shadow: 0 0 0 3px rgba(34,197,94,.11);
    }
    .input-wrap:focus-within .ico { stroke: var(--green-glow); }

    .toggle-pw {
      position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
      background: none; border: none; padding: 0; cursor: pointer;
      display: flex; align-items: center;
    }
    .toggle-pw svg { width:16px; height:16px; stroke: rgba(255,255,255,.22); transition: stroke .2s; fill:none; }
    .toggle-pw:hover svg { stroke: rgba(255,255,255,.6); }

    /* submit button */
    .btn-login {
      width: 100%; height: 52px; margin-top: 10px;
      background: linear-gradient(135deg, var(--green-mid) 0%, var(--green-bright) 100%);
      border: none; border-radius: 12px;
      color: var(--white);
      font-family: 'Outfit', sans-serif;
      font-size: .95rem; font-weight: 700; letter-spacing: .4px;
      cursor: pointer; position: relative; overflow: hidden;
      box-shadow: 0 6px 26px rgba(29,185,84,.30);
      transition: transform .18s, box-shadow .18s;
    }
    .btn-login::after {
      content:''; position: absolute; inset:0;
      background: linear-gradient(135deg, rgba(255,255,255,.18), transparent);
      opacity: 0; transition: opacity .2s;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 34px rgba(29,185,84,.42); }
    .btn-login:hover::after { opacity:1; }
    .btn-login:active { transform: translateY(0); }
    .btn-login:disabled { opacity:.5; cursor:not-allowed; transform:none; }

    /* footer links */
    .form-footer {
      margin-top: 28px; text-align: center;
    }
    .form-footer a {
      font-size: .72rem; font-weight: 500;
      color: rgba(255,255,255,.28); text-decoration: none;
      transition: color .2s; margin: 0 5px;
    }
    .form-footer a:hover { color: var(--green-glow); }
    .form-footer .sep { color: rgba(255,255,255,.12); }

    .form-copy {
      position: absolute; bottom: 18px; left:0; right:0;
      text-align: center;
      font-size: .6rem; letter-spacing: 2px; text-transform: uppercase;
      color: rgba(255,255,255,.12);
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 860px) {
      .photo-panel { display: none; }
      .form-panel  { width: 100vw; }
    }
    @media (max-width: 480px) {
      .form-panel { padding: 32px 26px; }
    }
  </style>
</head>

<body>
<div class="split-wrap">

  <!-- ══ LEFT PHOTO PANEL ══ -->
  <div class="photo-panel">
    <div class="bg-img"></div>
    <div class="overlay"></div>
    <div class="grain"></div>

    <div class="photo-content">
      <!-- Brand top -->
      <div class="photo-top">
        <div class="logo-circle">
          <img src="photos/images.jpg.jpeg" alt="ACBT Logo">
        </div>
        <div class="brand-text">
          ACBT
          <small>Student Management System</small>
        </div>
      </div>

      <!-- Headline bottom -->
      <div class="photo-bottom">
        <div class="photo-badge">Now Active</div>
        <h2 class="photo-headline">
          Empowering<br><em>Future Leaders</em>
        </h2>
        <p class="photo-sub">
          Track attendance, manage students, and connect with Moodle LMS — all in one modern platform built for ACBT.
        </p>
        <div class="photo-stats">
          <div class="stat-item">
            <div class="num">100%</div>
            <div class="lbl">Digital</div>
          </div>
          <div class="stat-div"></div>
          <div class="stat-item">
            <div class="num">Live</div>
            <div class="lbl">Tracking</div>
          </div>
          <div class="stat-div"></div>
          <div class="stat-item">
            <div class="num">Secure</div>
            <div class="lbl">Access</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ══ RIGHT FORM PANEL ══ -->
  <div class="form-panel">
    <div class="form-inner">

      <div class="form-greeting">
        <span class="welcome-tag">Welcome Back</span>
        <h2>Sign in to<br>your account</h2>
        <p>Enter your credentials to access the portal</p>
      </div>

      <div class="divider">
        <div class="divider-line"></div>
        <div class="divider-text">Login</div>
        <div class="divider-line"></div>
      </div>

      <div class="alert-error" id="login-error">
        ⚠&nbsp; Username or password is incorrect.
      </div>

      <form id="login-form" autocomplete="off">

        <div class="form-field">
          <label for="username">Username</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/>
            </svg>
            <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="username">
          </div>
        </div>

        <div class="form-field">
          <label for="password">Password</label>
          <div class="input-wrap">
            <svg class="ico" viewBox="0 0 24 24" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
            </svg>
            <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password">
            <button type="button" class="toggle-pw" id="togglePw" aria-label="Toggle password">
              <svg id="eye-icon" viewBox="0 0 24 24" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
              </svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-login" id="login-btn">Sign In</button>
      </form>

      <div class="form-footer">
        <a href="https://www.acbt.net/">Home</a>
        <span class="sep">|</span>
        <a href="#">Review Class</a>
        <span class="sep">|</span>
        <a href="https://www.acbt.net/contact-us">Contact Us</a>
      </div>
    </div>

    <div class="form-copy">ACBT &nbsp;·&nbsp; <?php echo date('Y'); ?></div>
  </div>

</div><!-- /split-wrap -->

<script>
  // Toggle password
  document.getElementById('togglePw').addEventListener('click', function(){
    const pw   = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if(pw.type === 'password'){
      pw.type = 'text';
      icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>`;
    } else {
      pw.type = 'password';
      icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>`;
    }
  });

  // Login AJAX
  $('#login-form').submit(function(e){
    e.preventDefault();
    const btn    = document.getElementById('login-btn');
    const errBox = document.getElementById('login-error');
    btn.disabled = true;
    btn.textContent = 'Signing in…';
    errBox.classList.remove('show');

    $.ajax({
      url: 'ajax.php?action=login',
      method: 'POST',
      data: $(this).serialize(),
      error: function(err){
        console.log(err);
        btn.disabled = false;
        btn.textContent = 'Sign In';
      },
      success: function(resp){
        if(resp == 1){
          location.href = 'index.php?page=home';
        } else {
          errBox.classList.add('show');
          btn.disabled = false;
          btn.textContent = 'Sign In';
        }
      }
    });
  });
</script>
</body>
</html>
