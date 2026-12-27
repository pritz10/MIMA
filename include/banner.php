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
[$heading, $line, $c1, $c2, $icons] = $banners[basename($_SERVER['SCRIPT_NAME'], '.php')] ?? $banners['class'];
?>
<style>
/* Mobile first: text on top, bouncing items in a row below */
.mx .page-banner { position:relative; overflow:hidden; display:flex; flex-direction:column; justify-content:center; align-items:stretch; min-height:320px; padding:36px 0 24px; }
.mx .page-banner::before, .mx .page-banner::after { content:''; position:absolute; border-radius:50%; background:rgba(255,255,255,.18); animation:blob 5s ease-in-out infinite alternate; }
.mx .page-banner::before { width:140px; height:140px; top:-30px; right:-30px; }
.mx .page-banner::after { width:90px; height:90px; bottom:-20px; left:55%; animation-delay:-2.5s; }
.mx .page-banner .container { position:relative; z-index:1; text-shadow:0 2px 10px rgba(0,0,0,.4); }
.mx .page-banner .items { position:relative; z-index:1; display:flex; justify-content:space-around; align-items:flex-end; height:90px; margin-top:18px; }
.mx .page-banner .items span { font-size:44px; line-height:1; transform-origin:bottom; animation:bounce 1.2s cubic-bezier(.4,0,.4,1) infinite; }
.mx .page-banner .items span:nth-child(2) { animation-delay:.15s; }
.mx .page-banner .items span:nth-child(3) { animation-delay:.3s; }
.mx .page-banner .items span:nth-child(4) { animation-delay:.45s; }
@keyframes bounce { 0%,100% { transform:translateY(0) scale(1.12,.88); } 50% { transform:translateY(-34px) scale(.95,1.05) rotate(10deg); } }
@keyframes blob { to { transform:translate(-20px,24px) scale(1.2); } }
@media (min-width:768px) {
  .mx .page-banner { min-height:400px; }
  .mx .page-banner .items { position:absolute; right:4%; bottom:70px; width:44%; height:160px; margin:0; }
  .mx .page-banner .items span { font-size:clamp(52px,6vw,84px); }
}
@media (prefers-reduced-motion:reduce) { .mx .page-banner::before, .mx .page-banner::after, .mx .page-banner .items span { animation:none; } }
</style>
<div class="page-banner" style="background-image:linear-gradient(120deg,<?= $c1 ?>,<?= $c2 ?>)">
  <div class="container">
    <h1><?= $heading ?></h1>
    <p><?= $line ?></p>
    <nav><a href="index">Home</a> / <?= htmlspecialchars($title) ?></nav>
  </div>
  <div class="items" aria-hidden="true">
    <?php foreach ($icons as $icon): ?><span><?= $icon ?></span><?php endforeach; ?>
  </div>
</div>