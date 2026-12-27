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
<style>
.page-banner .kids{position:absolute;right:3%;bottom:0;width:min(560px,48%)}
.page-banner .kid{transform-box:fill-box;transform-origin:50% 100%;animation:kid .9s ease-in-out infinite alternate}
.page-banner .kid:nth-of-type(2){animation-delay:-.45s}
.page-banner .kid:nth-of-type(3){animation-delay:-.7s}
.page-banner .note{fill:#fff;font-size:30px;animation:note 2.4s ease-in-out infinite alternate}
@keyframes kid{from{transform:rotate(-6deg)}to{transform:translateY(-16px) rotate(6deg)}}
@keyframes note{to{transform:translateY(-18px)}}
@media (max-width:767px){.page-banner .kids{width:70%;right:15%}.page-banner .container{padding-bottom:170px;padding-top:30px}}
@media (prefers-reduced-motion:reduce){.page-banner .kid,.page-banner .note{animation:none}}
</style>
<div class="page-banner" style="position:relative;overflow:hidden;background-image:<?= $bg ?>;background-position:center">
  <?php if (strpos($bg, 'url(') === false): // cartoon dancers, hidden once you add a real photo ?>
  <svg class="kids" viewBox="0 0 420 240" aria-hidden="true">
    <?php
    // x, T-shirt, trousers, hair, skin, arm pose, leg pose
    foreach ([
      [70, '#ffd23f', '#1d3557', '#2b1a12', '#e0a577', 'M-18 112 L-48 80 L-42 52 M18 112 L48 130 L66 104', 'M-10 165 L-22 196 L-24 228 M10 165 L40 188 L52 214'],
      [210, '#ff5a1f', '#0b6e4f', '#111111', '#c98a5e', 'M-18 112 L-46 90 L-64 54 M18 112 L46 90 L64 54', 'M-10 165 L-30 195 L-42 228 M10 165 L30 195 L42 228'],
      [350, '#35d6ff', '#4a1d7a', '#3b2314', '#f0c090', 'M-18 112 L-48 130 L-66 104 M18 112 L46 80 L40 52', 'M-10 165 L-38 190 L-52 214 M10 165 L20 196 L24 228'],
    ] as [$x, $shirt, $pants, $hair, $skin, $arms, $legs]): ?>
    <g transform="translate(<?= $x ?> 0)"><g class="kid" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path d="<?= $legs ?>" stroke="<?= $pants ?>" stroke-width="17"/>
      <path d="<?= $arms ?>" stroke="<?= $skin ?>" stroke-width="11"/>
      <path d="M-13 112 L13 112 L11 166 L-11 166 Z" fill="<?= $shirt ?>" stroke="<?= $shirt ?>" stroke-width="16"/>
      <circle cy="74" r="27" fill="<?= $skin ?>"/>
      <path d="M-27 72 Q-28 42 0 44 Q30 42 27 72 Q10 52 -27 72 Z" fill="<?= $hair ?>"/>
      <path d="M-11 75 h.1 M11 75 h.1" stroke="#222" stroke-width="6"/>
      <path d="M-10 86 Q0 96 10 86" stroke="#7a2e1d" stroke-width="3"/>
    </g></g>
    <?php endforeach; ?>
    <text class="note" x="135" y="50">♪</text><text class="note" x="275" y="40">♫</text>
  </svg>
  <?php endif; ?>
  <div class="container" style="position:relative;text-shadow:0 2px 10px rgba(0,0,0,.45)">
    <h1><?= $heading ?></h1>
    <p><?= $line ?></p>
    <nav><a href="index">Home</a> / <?= htmlspecialchars($title) ?></nav>
  </div>
</div>