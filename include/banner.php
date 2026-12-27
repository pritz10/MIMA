<?php
// One banner per page: [heading, line, colour 1, colour 2, icons]
$banners = [
  'class'    => ['Dance Classes', 'Find your style and start moving.', '#6a1bd1', '#ff7a00', ['🎵','👟','🎶','⭐']],
  'about'    => ['About Us', 'We’re here to learn from each other.', '#0077b6', '#00b4a0', ['🤝','🎵','🌟','💛']],
  'faculty'  => ['Our Faculty', 'The people who teach you every step.', '#1d3557', '#7b2cbf', ['🎓','🎶','⭐','👏']],
  'contact'  => ['Contact Us', 'Come and dance with us in Gangtok.', '#087f5b', '#f59f00', ['📍','📞','✉️','🎵']],
  'store'    => ['MIM Store', 'Dance wear made for comfort and movement.', '#c2410c', '#f5b82e', ['👕','👟','🧢','🎒']],
  'bigdance' => ['Sikkim Big Dance Camp', 'Say no to drugs, yes to art.', '#3a0ca3', '#f77f00', ['🏆','🎤','🎨','🎶']],
  'summer'   => ['Summer Dance Camp', 'Beat summer boredom.', '#0096c7', '#ffb703', ['☀️','🍉','🎵','🪁']],
  'winter'   => ['Winter Dance Camp', 'Spend your winter break dancing.', '#023e8a', '#48cae4', ['❄️','⛄','🎶','🧣']],
];
$key = basename($_SERVER['SCRIPT_NAME'], '.php');
[$heading, $line, $c1, $c2, $icons] = $banners[$key] ?? $banners['class'];

// Your own photo replaces the design: files/Images/banners/<page>.jpg
$lights = ['class' => '1599739291060-4578e77dac5d', 'about' => '1766583459867-a1c6ee074e5a', 'faculty' => '1471877325906-aee7c2240b5f', 'contact' => '1765391024047-dd93686559a4', 'store' => '1774967550635-182fb37cf31f', 'bigdance' => '1761998535969-11ca31e89f78', 'summer' => '1657208431551-cbf415b8ef26', 'winter' => '1773769234826-65edeac80f99'];
$stock = "https://images.unsplash.com/photo-" . ($lights[$key] ?? $lights['class']) . "?auto=format&fit=crop&w=1920&q=70";
$photo = "files/Images/banners/$key.jpg";
$bg = file_exists(__DIR__ . "/../$photo")
  ? "linear-gradient(90deg,rgba(0,0,0,.75),rgba(0,0,0,.2)),url('$photo')"
  : "linear-gradient(90deg,rgba(10,6,20,.75),rgba(10,6,20,.15)),url('$stock'),linear-gradient(120deg,$c1,$c2)";
?>
<div class="page-banner" style="background-image:<?= $bg ?>;background-position:center">
  <div class="container" style="position:relative;text-shadow:0 2px 10px rgba(0,0,0,.45)">
    <h1><?= $heading ?></h1>
    <p><?= $line ?></p>
    <nav><a href="index">Home</a> / <?= htmlspecialchars($title) ?></nav>
  </div>
</div>