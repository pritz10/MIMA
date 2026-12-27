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
$photo = "files/Images/banners/$key.jpg";
$bg = file_exists(__DIR__ . "/../$photo")
  ? "linear-gradient(90deg,rgba(0,0,0,.75),rgba(0,0,0,.2)),url('$photo')"
  : "radial-gradient(circle at 80% 30%,rgba(255,255,255,.28) 0 90px,transparent 91px),radial-gradient(circle at 62% 85%,rgba(255,255,255,.18) 0 60px,transparent 61px),linear-gradient(120deg,$c1,$c2)";
?>
<style>@media (max-width:767px){.page-banner .bicon{display:none}}</style>
<div class="page-banner" style="position:relative;overflow:hidden;background-image:<?= $bg ?>;background-position:center">
  <?php foreach ($icons as $i => $icon): ?>
    <span class="bicon" aria-hidden="true" style="position:absolute;right:<?= 6 + $i * 10 ?>%;top:<?= $i % 2 ? 58 : 20 ?>%;font-size:clamp(28px,6vw,72px);transform:rotate(<?= $i % 2 ? 12 : -12 ?>deg);opacity:.9"><?= $icon ?></span>
  <?php endforeach; ?>
  <div class="container" style="position:relative;text-shadow:0 2px 10px rgba(0,0,0,.45)">
    <h1><?= $heading ?></h1>
    <p><?= $line ?></p>
    <nav><a href="index">Home</a> / <?= htmlspecialchars($title) ?></nav>
  </div>
</div>