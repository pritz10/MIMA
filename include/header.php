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
<style>
:root { --ink:#14081a; --pink:#ff2e88; --orange:#ff8a1f; --yellow:#ffd23f; --text:#fff4fa; }

/* Floating glass bar */
.mim-nav.navbar {
    top: 12px; left: 16px; right: 16px; padding: 8px 12px 8px 18px;
    font-family: Montserrat, sans-serif;
    background: rgba(20,8,26,.88);
    -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px);
    border: 1px solid rgba(255,255,255,.12); border-radius: 22px;
    box-shadow: 0 14px 34px rgba(20,8,26,.45);
}
/* Signature: spray-paint gradient edge */
.mim-nav::after {
    content: ''; position: absolute; left: 28px; right: 28px; bottom: -2px; height: 3px;
    border-radius: 3px; background: linear-gradient(90deg, var(--pink), var(--orange), var(--yellow));
}
.mim-nav .navbar-brand { display: flex; align-items: center; gap: 10px; margin: 0; padding: 0; }
.mim-nav .navbar-brand img { height: 56px; width: auto; transition: transform .25s; }
.mim-nav .navbar-brand:hover img { transform: rotate(-6deg) scale(1.08); }
.mim-name { color: var(--text); font-weight: 800; font-size: 15px; line-height: 1.15; }
.mim-name small { display: block; font-weight: 500; font-size: 11px; color: var(--yellow); }

.mim-nav .navbar-nav { align-items: center; gap: 2px; }
.mim-nav .nav-link {
    color: var(--text) !important; font-size: 14px; font-weight: 600; white-space: nowrap;
    padding: 9px 13px !important; border: 0; border-radius: 30px; background: transparent;
    text-decoration: none !important; transition: background .2s;
}
.mim-nav .nav-link:hover, .mim-nav .show > .nav-link { background: rgba(255,255,255,.12); }
.mim-nav .nav-link.is-active { background: linear-gradient(100deg, var(--pink), #e0246f); }
.mim-nav .donate i { color: var(--pink); margin-right: 6px; }
.mim-nav .donate.is-active i { color: #fff; }

.mim-nav .dropdown-menu {
    background: var(--ink); border: 1px solid rgba(255,255,255,.12);
    border-radius: 16px; padding: 8px; margin-top: 14px; min-width: 215px;
    box-shadow: 0 18px 36px rgba(0,0,0,.5);
}
.mim-nav .dropdown-item { color: var(--text); font-size: 14px; font-weight: 500; padding: 10px 14px; border-radius: 10px; }
.mim-nav .dropdown-item:hover, .mim-nav .dropdown-item:focus { background: rgba(255,46,136,.22); color: #fff; }
.mim-nav .dropdown-item.is-active { background: var(--pink); color: #fff; }

.mim-register {
    display: inline-block; white-space: nowrap; padding: 11px 24px; border-radius: 30px;
    background: linear-gradient(100deg, var(--orange), var(--yellow));
    color: var(--ink) !important; font-weight: 800; font-size: 14px;
    text-decoration: none !important; box-shadow: 0 6px 18px rgba(255,138,31,.45);
    transition: transform .2s, box-shadow .2s;
}
.mim-register:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(255,138,31,.65); }
.mim-nav a:focus-visible, .mim-nav button:focus-visible { outline: 2px solid var(--yellow); outline-offset: 2px; }

.mim-toggle { border: 0; background: rgba(255,255,255,.1); border-radius: 14px; width: 44px; height: 44px; color: var(--text); font-size: 18px; }

/* Mobile and tablet */
@media (max-width: 1199px) {
    .mim-nav.navbar { top: 8px; left: 8px; right: 8px; padding: 6px 10px; }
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
</style>
</head>
<body>
<div class="header-outs" id="home">
   <nav class="mim-nav navbar fixed-top navbar-expand-xl navbar-dark">
      <a class="navbar-brand" href="index">
         <img src="files/Images/log.PNG" alt="MIM Dance Academy">
         <span class="mim-name">Music In Motion<small>Dance Academy</small></span>
      </a>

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