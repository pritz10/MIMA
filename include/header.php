<?php
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('Strict-Transport-Security: max-age=63072000; includeSubDomains');
header('Referrer-Policy: same-origin');
header("Cache-Control: no-cache");
header("Pragma: no-cache");
header("Expires: 0");
require_once 'include/db.php';

// Highlights the current page automatically
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
function on(...$pages) { global $page; return in_array($page, $pages) ? ' is-active' : ''; }

$registerUrl = 'https://docs.google.com/forms/d/e/1FAIpQLSeZ9knl-kDLgbtfdbNGWk527XV9ZtfLQ0K8Yass5d6Kz6BPZQ/viewform?usp=send_form';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title><?php echo $title; ?> | Music In Motion Dance Academy| mim dance academy | mimdanceacademy </title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="MIMA, mima, Author Pritam Shah Music in motion dance academy, dance academy in sikkim, sikkim, gangtok , mim dance academy" />
<script>
   addEventListener("load", function () { setTimeout(hideURLbar, 0); }, false);
   function hideURLbar() { window.scrollTo(0, 1); }
</script>
<link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" media="all">
<link href="css/fontawesome-all.min.css" rel="stylesheet" type="text/css" media="all">
<link href="css/lsb.css" rel="stylesheet" type="text/css">
<link href="css/style.css" rel="stylesheet" type="text/css" media="all">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,600,800" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;900&display=swap" rel="stylesheet">
<script>
try { if (localStorage.getItem('mimTheme') === 'light') document.documentElement.setAttribute('data-theme', 'light'); } catch (e) {}
function mimToggleTheme() {
   var r = document.documentElement, light = r.getAttribute('data-theme') !== 'light';
   if (light) r.setAttribute('data-theme', 'light'); else r.removeAttribute('data-theme');
   try { localStorage.setItem('mimTheme', light ? 'light' : 'dark'); } catch (e) {}
}
</script>
<style>
:root { --ink:#101010; --orange:#ff7a00; --amber:#ffa733; --text:#fff7ef; }
body { margin-top:0 !important; padding-top:0 !important; }
.header-outs { margin:0 !important; padding:0 !important; border:0 !important; }

/* Flush full-width dark bar */
.mim-nav.navbar {
    top: 0; left: 0; right: 0; margin: 0; padding: 8px 20px;
    font-family: Montserrat, sans-serif; background: var(--ink);
    border: 0; border-bottom: 3px solid var(--orange); border-radius: 0;
    box-shadow: 0 8px 24px rgba(0,0,0,.35);
}
.mim-nav .navbar-brand { display: flex; align-items: center; gap: 10px; margin: 0; padding: 0; }
.mim-nav .navbar-brand img { height: 56px; width: auto; transition: transform .25s; }
.mim-nav .navbar-brand:hover img { transform: rotate(-6deg) scale(1.08); }
.mim-name { color: var(--text); font-weight: 800; font-size: 15px; line-height: 1.15; }
.mim-name small { display: block; font-weight: 500; font-size: 11px; color: var(--amber); }

.mim-nav .navbar-nav { align-items: center; gap: 2px; }
.mim-nav .nav-link {
    color: var(--text) !important; font-size: 14px; font-weight: 600; white-space: nowrap;
    padding: 9px 13px !important; border: 0; border-radius: 30px; background: transparent;
    text-decoration: none !important; transition: background .2s;
}
.mim-nav .nav-link:hover, .mim-nav .show > .nav-link { background: rgba(255,255,255,.12); }
.mim-nav .nav-link.is-active { background: var(--orange); color: var(--ink) !important; }
.mim-nav .donate i { color: var(--orange); margin-right: 6px; }
.mim-nav .donate.is-active i { color: var(--ink); }

.mim-nav .dropdown-menu {
    background: var(--ink); border: 1px solid rgba(255,255,255,.12);
    border-radius: 16px; padding: 8px; margin-top: 14px; min-width: 215px;
    box-shadow: 0 18px 36px rgba(0,0,0,.5);
}
.mim-nav .dropdown-item { color: var(--text); font-size: 14px; font-weight: 500; padding: 10px 14px; border-radius: 10px; }
.mim-nav .dropdown-item:hover, .mim-nav .dropdown-item:focus { background: rgba(255,122,0,.22); color: #fff; }
.mim-nav .dropdown-item.is-active { background: var(--orange); color: var(--ink); }

.mim-register {
    display: inline-block; white-space: nowrap; padding: 11px 24px; border-radius: 30px;
    background: var(--orange);
    color: var(--ink) !important; font-weight: 800; font-size: 14px;
    text-decoration: none !important; box-shadow: 0 6px 18px rgba(255,122,0,.45);
    transition: transform .2s, box-shadow .2s;
}
.mim-register:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(255,122,0,.65); }
.mim-nav a:focus-visible, .mim-nav button:focus-visible { outline: 2px solid var(--amber); outline-offset: 2px; }

.mim-toggle { border: 0; background: rgba(255,255,255,.1); border-radius: 14px; width: 44px; height: 44px; color: var(--text); font-size: 18px; }

/* Mobile and tablet */
@media (max-width: 1199px) {
    .mim-nav.navbar { padding: 6px 10px; }
    .mim-nav .navbar-brand img { height: 46px; }
    .mim-nav .navbar-collapse { flex-basis: 100%; max-height: 75vh; overflow-y: auto; }
    .mim-nav .navbar-nav { align-items: stretch; padding: 12px 0 6px; }
    .mim-nav .nav-link { display: block; width: 100%; text-align: left; padding: 12px 16px !important; }
    .mim-nav .dropdown-menu { position: static; float: none; margin: 4px 0; background: rgba(255,255,255,.06); box-shadow: none; }
}
@media (max-width: 575px) {
    .mim-name { display: none; }
    .mim-register { padding: 9px 18px; font-size: 13px; }
}
@media (min-width: 1200px) and (max-width: 1399px) {
    .mim-name { display: none; }
    .mim-nav .nav-link { padding: 9px 10px !important; font-size: 13px; }
}
@media (prefers-reduced-motion: reduce) { .mim-nav * { transition: none !important; } }

/* Register button, used on every page */
.mim-nav .mim-register { position:relative; overflow:hidden; text-transform:uppercase; border:2px solid rgba(255,255,255,.7); color:#160a02 !important;
    background:linear-gradient(110deg,#ffd23f,#ff7a00,#ff5a00,#ffb000,#ffd23f); background-size:300% 100%; animation:regflow 3s linear infinite, regpulse 1.8s ease-out infinite; }
.mim-register::after { content:'➜'; display:inline-block; margin-left:8px; transition:transform .25s; }
.mim-register:hover::after { transform:translateX(5px); }
@keyframes regflow { to { background-position:-300% 0; } }
@keyframes regpulse { 0% { box-shadow:0 0 0 0 rgba(255,150,0,.8); } 100% { box-shadow:0 0 0 13px rgba(255,150,0,0); } }
@media (prefers-reduced-motion:reduce) { .mim-nav .mim-register { animation:none; } }

/* Gold and navy accents, theme button */
.mim-nav.navbar { background:#0a1230; border-bottom-color:#f5b82e; }
.mim-nav .dropdown-menu { background:#0a1230; }
.mim-theme { width:42px; height:42px; flex:none; border-radius:50%; border:2px solid #f5b82e; background:transparent; font-size:18px; line-height:1; margin:0 8px; cursor:pointer; }
.mim-theme::before { content:'☀️'; }
[data-theme="light"] .mim-theme::before { content:'🌙'; }
[data-theme="light"] .mim-nav.navbar, [data-theme="light"] .mim-nav .dropdown-menu { background:#fffaf0; }
[data-theme="light"] .mim-name, [data-theme="light"] .mim-nav .nav-link:not(.is-active), [data-theme="light"] .mim-nav .dropdown-item:not(.is-active) { color:#0a1230 !important; }
[data-theme="light"] .mim-name small { color:#a35200; }
[data-theme="light"] .mim-toggle { background:#0a1230; }
@media (max-width:1199px) { .mim-theme { margin-left:auto; } .mim-nav .mim-register.ml-auto { margin-left:0 !important; } }
</style>
</head>
<body>
<div class="header-outs" id="home">
   <nav class="mim-nav navbar fixed-top navbar-expand-xl navbar-dark">
      <a class="navbar-brand" href="index">
         <img src="files/Images/log.PNG" alt="MIM Dance Academy">
         <span class="mim-name">Music In Motion<small>Dance Academy</small></span>
      </a>

      <button type="button" class="mim-theme order-xl-last" onclick="mimToggleTheme()" aria-label="Switch light or dark theme"></button>

      <a href="<?php echo $registerUrl; ?>" class="mim-register d-xl-none ml-auto mr-2" target="_blank" rel="noopener">Register</a>

      <button class="navbar-toggler mim-toggle" type="button" data-toggle="collapse"
              data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
              aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars"></i></button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
         <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link<?php echo on('index'); ?>" href="index">Home</a></li>
            <li class="nav-item"><a class="nav-link<?php echo on('class'); ?>" href="class">Classes</a></li>
            <li class="nav-item dropdown">
               <button class="nav-link dropdown-toggle<?php echo on('about','founders','faculty'); ?>" type="button"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">About</button>
               <div class="dropdown-menu">
                  <a href="about" class="dropdown-item<?php echo on('about'); ?>">Our academy</a>
                  <a href="founders" class="dropdown-item<?php echo on('founders'); ?>">Founders</a>
                  <a href="faculty" class="dropdown-item<?php echo on('faculty'); ?>">Faculty</a>
               </div>
            </li>
            <li class="nav-item dropdown">
               <button class="nav-link dropdown-toggle<?php echo on('summer','winter','bigdance'); ?>" type="button"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dance Camps</button>
               <div class="dropdown-menu">
                  <a href="summer" class="dropdown-item<?php echo on('summer'); ?>">Summer Camp</a>
                  <a href="winter" class="dropdown-item<?php echo on('winter'); ?>">Winter Camp</a>
                  <a href="bigdance" class="dropdown-item<?php echo on('bigdance'); ?>">Sikkim Big Dance Camp</a>
               </div>
            </li>
            <li class="nav-item"><a class="nav-link<?php echo on('gallery'); ?>" href="gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link<?php echo on('store'); ?>" href="store">Store</a></li>
            <li class="nav-item"><a class="nav-link<?php echo on('contact'); ?>" href="contact">Contact</a></li>
            <li class="nav-item"><a class="nav-link donate<?php echo on('serv'); ?>" href="serv"><i class="fas fa-heart"></i>Donate</a></li>
            <li class="nav-item d-none d-xl-block ml-2">
               <a href="<?php echo $registerUrl; ?>" class="mim-register" target="_blank" rel="noopener">Register</a>
            </li>
         </ul>
      </div>
   </nav>
</div>
<!-- //Navigation -->
<!-- Slideshow 4 -->