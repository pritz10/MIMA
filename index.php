<?php
$title = "Mim Dance Academy";
require_once 'include/header.php';

function rows($sql) {
    global $connect;
    $r = mysqli_query($connect, $sql);
    return $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : [];
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function controls($id) {
    foreach (['prev' => 'Previous', 'next' => 'Next'] as $k => $t)
        echo "<a class='carousel-control-$k' href='#$id' role='button' data-slide='$k'><span class='carousel-control-$k-icon'></span><span class='sr-only'>$t</span></a>";
}
$form = 'https://forms.gle/j4pdq6c4mpSUvvoF6';
?>
<style>
.mx { background:#0f0f0f; color:#f4eee8; font-family:Montserrat,sans-serif; padding-top:75px; overflow:hidden; }
.mx section { padding:64px 0; }
.mx h2 { font-size:clamp(26px,4vw,40px); font-weight:800; color:#fff; text-align:center; margin-bottom:36px; }
.mx h2::after { content:''; display:block; width:64px; height:5px; border-radius:5px; background:#ff7a00; margin:12px auto 0; }
.mx p, .mx li { color:#d9d1ca; line-height:1.75; }
.mx .alt { background:#181818; }
.mx .box { height:100%; background:#1f1f1f; border-radius:20px; padding:24px; box-shadow:0 6px 18px rgba(0,0,0,.45); transition:transform .3s, box-shadow .3s; text-align:center; }
.mx .box:hover { transform:translateY(-8px); box-shadow:0 18px 36px rgba(255,122,0,.28); }
.mx .box h4, .mx .box h5 { color:#fff; font-weight:700; margin:16px 0 10px; }
.mx .btn-m { position:relative; overflow:hidden; display:inline-block; background:#ff7a00; color:#111; font-weight:700; padding:12px 28px; border-radius:40px; box-shadow:0 6px 16px rgba(255,122,0,.35); transition:transform .2s; text-decoration:none; }
.mx .btn-m:hover { transform:translateY(-3px); color:#111; }
.mx .ripple { position:absolute; width:20px; height:20px; margin:-10px; border-radius:50%; background:rgba(255,255,255,.55); animation:rip .6s ease-out forwards; pointer-events:none; }
@keyframes rip { to { transform:scale(14); opacity:0; } }

.mx #myCarousel img { height:clamp(240px,48vw,640px); object-fit:cover; }
.mx #myCarousel .carousel-caption { background:rgba(10,10,10,.6); border-radius:18px; padding:16px; }
.mx .quick { display:flex; flex-wrap:wrap; justify-content:center; gap:16px; padding:24px 12px; background:#ff7a00; }
.mx .quick a { background:#111; color:#fff; }
.mx .quick a:hover { color:#ff7a00; }
.mx .round { width:130px; height:130px; object-fit:cover; border-radius:50%; border:4px solid #ff7a00; }

.mx .strip { display:flex; gap:18px; overflow-x:auto; scroll-snap-type:x mandatory; padding:8px 4px 20px; }
.mx .strip a { flex:0 0 min(300px,80%); scroll-snap-align:start; border-radius:18px; overflow:hidden; }
.mx .strip img { width:100%; height:340px; object-fit:cover; transition:transform .5s; }
.mx .strip a:hover img { transform:scale(1.08); }

.mx .num { font-size:52px; font-weight:800; color:#ff7a00; }
.mx .shop img { width:100%; height:220px; object-fit:contain; background:#fff; border-radius:14px; padding:10px; }
.mx .price { font-size:28px; font-weight:800; color:#ff7a00 !important; }
.mx ul { list-style:none; padding:0; }
.mx .js-hide { opacity:0; transform:translateY(40px); }
.mx .reveal { transition:opacity .7s, transform .7s; }
@media (prefers-reduced-motion:reduce) { .mx * { animation:none !important; transition:none !important; } }

/* ---- Stage theme ---- */
.mx { position:relative; isolation:isolate; background:transparent; }
.mx-bg { position:fixed; inset:-20%; z-index:-1; background:
  radial-gradient(circle at 20% 25%, #6a1bd1 0, transparent 34%),
  radial-gradient(circle at 80% 20%, #ff6a00 0, transparent 30%),
  radial-gradient(circle at 70% 80%, #0077d9 0, transparent 36%),
  radial-gradient(circle at 20% 85%, #b85c00 0, transparent 30%), #100a22;
  animation:drift 16s ease-in-out infinite alternate; }
@keyframes drift { 50% { transform:translate(6%,-5%) rotate(8deg) scale(1.1); } 100% { transform:translate(-6%,5%) rotate(-7deg); } }
.mx .alt { background:rgba(10,6,24,.45); }
.mx .box { background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.16); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); }
.mx .row > .reveal:nth-child(odd) .box { border-radius:34px 10px; }
.mx .row > .reveal:nth-child(even) .box { border-radius:10px 34px; }
.mx .box:hover { transform:translateY(-10px) rotate(-1.5deg); border-color:#ffc22e; }
.mx h2 { font-size:clamp(30px,5.5vw,58px); text-transform:uppercase; transform:rotate(-2deg);
  background:linear-gradient(90deg,#ffd23f,#ff7a00,#b47bff,#35d6ff,#ffd23f); background-size:300% 100%;
  -webkit-background-clip:text; background-clip:text; color:transparent; animation:flow 8s linear infinite; }
.mx h2.js-hide { transform:translateY(40px) rotate(-2deg); }
@keyframes flow { to { background-position:-300% 0; } }

.mx .beat { text-align:center; padding:48px 12px 24px; font-weight:800; font-size:clamp(38px,9vw,112px); line-height:1.05; text-transform:uppercase; }
.mx .beat span { display:inline-block; margin:0 .15em; color:#ffd23f; text-shadow:4px 4px 0 #6a1bd1; animation:bop 1.2s ease-in-out infinite; }
.mx .beat span:nth-child(2) { color:#ff7a00; animation-delay:.15s; }
.mx .beat span:nth-child(3) { color:#35d6ff; animation-delay:.3s; }
.mx .beat span:nth-child(4) { color:transparent; -webkit-text-stroke:2px #fff; text-shadow:none; animation-delay:.45s; }
@keyframes bop { 50% { transform:translateY(-12px) rotate(-3deg); } }
.mx .eq { display:flex; justify-content:center; align-items:flex-end; gap:5px; height:56px; }
.mx .eq i { width:7px; height:100%; border-radius:6px; background:linear-gradient(#ffd23f,#ff7a00,#6a1bd1); transform-origin:bottom; animation:eq .9s ease-in-out infinite alternate; }
@keyframes eq { from { transform:scaleY(.15); } }
.mx .tape { width:110%; margin:36px -5%; transform:rotate(-3deg); overflow:hidden; white-space:nowrap; background:#ffd23f; color:#140a28; font-weight:800; font-size:24px; padding:12px 0; }
.mx .tape div { display:inline-block; animation:run 18s linear infinite; }
@keyframes run { to { transform:translateX(-50%); } }
.mx-spray { position:fixed; inset:0; width:100%; height:100%; pointer-events:none; z-index:1000; }

/* Spotlights: headline band and fees only */
.mx .lit { position:relative; isolation:isolate; overflow:hidden; }
.mx .lit::before, .mx .lit::after { content:''; position:absolute; z-index:-1; top:0; left:12%; width:22%; height:100%; transform-origin:top; pointer-events:none;
  background:linear-gradient(rgba(255,200,80,.22), transparent 80%); clip-path:polygon(46% 0,54% 0,100% 100%,0 100%); animation:sweep 9s ease-in-out infinite alternate; }
.mx .lit::after { left:66%; background:linear-gradient(rgba(60,220,255,.2), transparent 80%); animation-delay:-5s; }
@keyframes sweep { from { transform:rotate(18deg); } to { transform:rotate(-18deg); } }

.mx .panels { display:flex; gap:14px; height:440px; }
.mx .panel { position:relative; flex:1; border-radius:28px; overflow:hidden; cursor:pointer; transition:flex .5s; background:linear-gradient(160deg,#6a1bd1,#24104a); }
.mx .panel:nth-child(2) { background:linear-gradient(160deg,#ff7a00,#6b2a00); }
.mx .panel:nth-child(3) { background:linear-gradient(160deg,#0090d9,#062a52); }
.mx .panel:hover, .mx .panel:focus-within { flex:2.6; }
.mx .panel img { position:absolute; top:28px; left:50%; transform:translateX(-50%); }
.mx .panel div { position:absolute; left:0; right:0; bottom:0; padding:22px; background:linear-gradient(transparent,rgba(0,0,0,.75)); text-align:center; }
.mx .panel h4 { color:#fff; font-weight:800; }
.mx .panel p { color:#fff; font-size:14px; }
.mx .steps { counter-reset:s; }
.mx .steps .box { counter-increment:s; }
.mx .steps .box::before { content:counter(s); display:block; font-size:72px; font-weight:800; color:transparent; -webkit-text-stroke:2px #ffd23f; }
.mx-wa { position:fixed; right:18px; bottom:18px; z-index:999; width:58px; height:58px; border-radius:20px; background:#25d366; color:#fff !important; display:flex; align-items:center; justify-content:center; font-size:30px; box-shadow:0 10px 24px rgba(0,0,0,.4); animation:bop 2s ease-in-out infinite; }
@media (max-width:767px) { .mx .panels { flex-direction:column; height:auto; } .mx .panel, .mx .panel:hover { flex:none; height:360px; } .mx .panel p { font-size:13px; } }

/* ---- Buttons ---- */
.mx .btn-m { isolation:isolate; padding:14px 30px; border:2px solid rgba(255,255,255,.65); text-transform:uppercase; font-size:14px; letter-spacing:.6px; color:#160a02;
  background:linear-gradient(110deg,#ffd23f,#ff7a00,#ff5a00,#ffb000,#ffd23f); background-size:300% 100%;
  box-shadow:0 5px 0 #8a3500, 0 12px 26px rgba(255,122,0,.55); animation:flow 4s linear infinite; transition:transform .15s, box-shadow .15s; }
.mx .btn-m::after { content:'➜'; display:inline-block; margin-left:10px; transition:transform .25s; }
.mx .btn-m::before { content:''; position:absolute; top:0; bottom:0; left:-60%; width:40%; transform:skewX(-20deg); background:linear-gradient(90deg,transparent,rgba(255,255,255,.75),transparent); animation:shine 3s ease-in-out infinite; pointer-events:none; }
@keyframes shine { 0%,55% { left:-60%; } 100% { left:140%; } }
.mx .btn-m:hover, .mx .btn-m:focus-visible { color:#160a02; transform:translateY(-4px) scale(1.05); box-shadow:0 9px 0 #8a3500, 0 20px 40px rgba(255,160,0,.75); }
.mx .btn-m:hover::after { transform:translateX(7px); }
.mx .btn-m:active { transform:translateY(4px); box-shadow:0 1px 0 #8a3500, 0 6px 14px rgba(255,122,0,.5); }
.mx .quick .btn-m { background:#140a28; color:#fff; border-color:#ffd23f; box-shadow:0 5px 0 #050209, 0 12px 26px rgba(0,0,0,.4); }
.mx .quick .btn-m:hover { color:#ffd23f; }

/* ---- A different backdrop for every section ---- */
.mx { background:#0d0b14; }
.mx .t-floor { background:#0b0720; padding-bottom:36px; }
.mx .floor { position:absolute; z-index:-2; left:-50%; right:-50%; bottom:0; height:70%; transform:perspective(320px) rotateX(55deg); transform-origin:bottom;
  background:linear-gradient(#35d6ff 2px,transparent 2px) 0 0/64px 64px, linear-gradient(90deg,#b47bff 2px,transparent 2px) 0 0/64px 64px; opacity:.45; animation:floor 2s linear infinite; }
@keyframes floor { to { background-position:0 64px, 0 0; } }
.mx .t-paper { background:radial-gradient(rgba(255,122,0,.22) 2px,transparent 2.5px) 0 0/22px 22px, #fff6e9; }
.mx .t-brick { background:linear-gradient(90deg,#2a120d 3px,transparent 3px) 0 0/90px 80px, linear-gradient(90deg,#2a120d 3px,transparent 3px) 45px 40px/90px 80px, repeating-linear-gradient(#2a120d 0 3px,#6b2a1c 3px 40px); }
.mx .t-vinyl { position:relative; overflow:hidden; background:#06292d; }
.mx .t-vinyl::before { content:''; position:absolute; width:620px; height:620px; top:-260px; right:-240px; border-radius:50%; pointer-events:none;
  background:conic-gradient(transparent 0 20deg,rgba(255,255,255,.18) 40deg,transparent 60deg 200deg,rgba(255,255,255,.18) 220deg,transparent 240deg), radial-gradient(circle,#ff7a00 0 16%,transparent 16.5%), repeating-radial-gradient(circle,#050505 0 5px,#222 5px 7px); animation:spin 9s linear infinite; }
.mx .t-vinyl .container { position:relative; }
@keyframes spin { to { transform:rotate(360deg); } }
.mx .t-orange { background:repeating-linear-gradient(-45deg,#ff7a00 0 28px,#ff8d1f 28px 56px); }
.mx .t-orange .num, .mx .t-orange p { color:#140a02; font-weight:800; }
.mx .t-purple { background:radial-gradient(rgba(255,210,63,.3) 3px,transparent 4px) 0 0/48px 48px, #2b0f57; }
.mx .t-curtain { background:repeating-linear-gradient(90deg,#2a0505 0,#8c1c0f 40px,#2a0505 80px); }
.mx .t-sun { background:repeating-conic-gradient(from 0deg at 50% 0,#ffd23f 0 8deg,#ffc400 8deg 16deg); }
.mx .t-teal { background:radial-gradient(circle at 50% 0,#0b6b73,#04181c 70%); }
.mx .t-paper p, .mx .t-paper li { color:#3b2a1d; }
.mx .t-paper .box { background:#fff; border:2px solid #140a02; box-shadow:8px 8px 0 #ff7a00; }
.mx .t-paper .box h4, .mx .t-paper .box h5 { color:#140a02; }
.mx .t-paper .panel p { color:#fff; }
.mx .t-paper h2, .mx .t-sun h2 { background:none; color:#140a02; animation:none; text-shadow:3px 3px 0 #fff; }
.mx .t-sun .box { background:#140a28; }
.mx .t-curtain .box { background:rgba(10,4,4,.82); }
.mx-note { position:fixed; bottom:-40px; z-index:998; pointer-events:none; font-size:26px; animation:rise 9s linear forwards; }
@keyframes rise { 10% { opacity:.9; } 100% { transform:translate(60px,-105vh) rotate(40deg); opacity:0; } }

.mx .ticker { overflow:hidden; white-space:nowrap; background:#f5b82e; color:#0a1230; font-weight:800; padding:10px 0; }
.mx .ticker div { display:inline-block; animation:run 30s linear infinite; }
.mx .tiles { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:14px; padding-top:28px; padding-bottom:28px; }
.mx .tiles > div { background:#0a1230; border:2px solid #f5b82e; border-radius:18px; padding:16px; text-align:center; color:#fff; }
.mx .tiles b { display:block; font-size:30px; } .mx .tiles small { display:block; color:#f5b82e; } .mx .tiles strong { font-size:15px; }
.mx .faq { background:#0a1230; border:1px solid #f5b82e; border-radius:16px; padding:16px 20px; margin-bottom:12px; }
.mx .faq summary { color:#fff; font-weight:700; cursor:pointer; }
.mx .faq p { margin:10px 0 0; }
/* ---- Light theme ---- */
[data-theme="light"] .mx { background:#fffaf0; color:#0a1230; }
[data-theme="light"] .mx p, [data-theme="light"] .mx li { color:#33384d; }
[data-theme="light"] .mx .t-floor, [data-theme="light"] .mx .t-teal { background:linear-gradient(#fff3d1,#fffaf0); }
[data-theme="light"] .mx .t-brick, [data-theme="light"] .mx .t-curtain { background:repeating-linear-gradient(90deg,#ffe9c2 0,#fff8e8 40px,#ffe9c2 80px); }
[data-theme="light"] .mx .t-vinyl { background:#e6f4f6; }
[data-theme="light"] .mx .t-purple { background:radial-gradient(rgba(106,27,209,.2) 3px,transparent 4px) 0 0/48px 48px, #f3ecff; }
[data-theme="light"] .mx h2:not(#_) { background:none; color:#0a1230; -webkit-text-fill-color:#0a1230; animation:none; text-shadow:none; }
[data-theme="light"] .mx .box, [data-theme="light"] .mx .tiles > div, [data-theme="light"] .mx .faq { background:#fff; color:#0a1230; }
[data-theme="light"] .mx .box h4, [data-theme="light"] .mx .box h5, [data-theme="light"] .mx .faq summary, [data-theme="light"] .mx h6.text-white, [data-theme="light"] .mx h5.text-white { color:#0a1230 !important; }
[data-theme="light"] .mx .tiles small { color:#a35200; }
[data-theme="light"] .mx .panel p { color:#fff; }
[data-theme="light"] .mx .beat span:nth-child(4) { -webkit-text-stroke:2px #0a1230; }
</style>

<main class="mx">
<canvas class="mx-spray" aria-hidden="true"></canvas>
<div id="myCarousel" class="carousel slide carousel-fade" data-ride="carousel">
  <div class="carousel-inner">
  <?php foreach (rows("SELECT * FROM mainslider ORDER BY id DESC LIMIT 8") as $i => $r): ?>
    <div class="carousel-item <?= $i ? '' : 'active' ?>">
      <img class="d-block w-100" src="<?= e($r['ImageUrl']) ?>" alt="<?= e($r['Title']) ?>">
      <div class="carousel-caption d-none d-md-block">
        <h5><?= $r['Title'] ?></h5><p><?= $r['Description'] ?></p>
        <a class="btn-m" href="<?= $form ?>" target="_blank">Register now</a>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
  <?php controls('myCarousel'); ?>
</div>

<div class="ticker" aria-hidden="true"><div><span><?= str_repeat('★ Dance ★ Learn ★ Grow together ★ Estd 2014 ', 4) ?></span><span><?= str_repeat('★ Dance ★ Learn ★ Grow together ★ Estd 2014 ', 4) ?></span></div></div>
<div class="tiles container">
  <?php foreach ([['📅','Weekend classes','Saturday and Sunday'],['💃','Styles','All style, classical, gymnastics'],['🏆','Since','2014'],['📞','Call us','89182 12479']] as [$ic,$k,$v]): ?>
  <div class="reveal"><b><?= $ic ?></b><small><?= $k ?></small><strong><?= $v ?></strong></div>
  <?php endforeach; ?>
</div>
<div class="quick">
  <a class="btn-m" href="tel:+918918212479"><i class="fas fa-phone"></i> Call 89182 12479</a>
  <a class="btn-m" href="https://api.whatsapp.com/send?phone=918918212479"><i class="fab fa-whatsapp"></i> WhatsApp us</a>
</div>

<div class="lit t-floor"><div class="floor" aria-hidden="true"></div><div class="beat"><span>Dance</span><span>Learn</span><span>Grow</span><span>Together</span></div>
<div class="eq" aria-hidden="true"><i style="animation-delay:-0.00s"></i><i style="animation-delay:-0.37s"></i><i style="animation-delay:-0.74s"></i><i style="animation-delay:-1.11s"></i><i style="animation-delay:-1.48s"></i><i style="animation-delay:-0.05s"></i><i style="animation-delay:-0.42s"></i><i style="animation-delay:-0.79s"></i><i style="animation-delay:-1.16s"></i><i style="animation-delay:-1.53s"></i><i style="animation-delay:-0.10s"></i><i style="animation-delay:-0.47s"></i><i style="animation-delay:-0.84s"></i><i style="animation-delay:-1.21s"></i><i style="animation-delay:-1.58s"></i><i style="animation-delay:-0.15s"></i><i style="animation-delay:-0.52s"></i><i style="animation-delay:-0.89s"></i><i style="animation-delay:-1.26s"></i><i style="animation-delay:-1.63s"></i><i style="animation-delay:-0.20s"></i><i style="animation-delay:-0.57s"></i><i style="animation-delay:-0.94s"></i><i style="animation-delay:-1.31s"></i></div>
</div>
<div class="tape" aria-hidden="true"><div><span>★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE ★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE ★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE </span><span>★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE ★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE ★ HIP-HOP ★ GYMNASTICS ★ SEMI-CLASSICAL ★ FREESTYLE </span></div></div>

<section class="t-paper"><div class="container">
  <h2 class="reveal">What makes MIM different?</h2>
  <p class="text-center reveal">How many times a dance teacher has told you that you need to work on your basics like it's the magic button that will suddenly make you a better dancer?<br>The truth is that basic moves are overrated and most of the time they don't contribute to your growth as a dancer. Don't get us wrong, having a strong foundation as a dancer is extremely important, but most dance teachers only focus on the technical aspect of dancing, and very few are teaching the psychological element. We believe dancing is 70% mental and 30% physical. You can know all the moves and techniques in the world, but if your mindset is not right you don't stand a chance in the dance industry.<br><br><strong>That's why MIM Dance Academy is different: not only do we dive deep into the technical aspect of freestyle dancing, we also equip you with the mental toughness needed to make a name for yourself in the dance industry.</strong></p>
  <div class="panels mt-4 reveal">
  <?php foreach ([
    ['hip.PNG', 'All style dance training', "Hip-hop is one of today's most popular dance styles, using high energy, dynamic moves set to current music. A great way to start for those who just want to have fun."],
    ['gym.PNG', 'Gymnastics', 'Exercises requiring balance, strength, flexibility, agility, coordination, artistry and endurance, developing the whole body.'],
    ['sa.png', 'Semi-Classical Dance', 'An amalgamation of classical and contemporary styles, with elements from modern and folk dances.']
  ] as [$img, $h, $p]): ?>
    <div class="panel" tabindex="0">
      <img class="round" src="files/Images/<?= $img ?>" alt="<?= $h ?>"><div><h4><?= $h ?></h4><p><?= $p ?></p>
      <a class="btn-m" href="class">Learn more</a>
    </div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-brick alt"><div class="container text-center">
  <h2 class="reveal">Upcoming events</h2>
  <div class="strip reveal">
  <?php $events = rows("SELECT * FROM devents ORDER BY Id DESC LIMIT 5");
  foreach ($events as $r): ?>
    <a href="<?= e($r['ImageUrl']) ?>" class="lsb-preview" data-lsb-group="header"><img src="<?= e($r['ImageUrl']) ?>" alt="MIM event"></a>
  <?php endforeach; if (!$events) echo '<p>No events yet.</p>'; ?>
  </div>
  <a class="btn-m" href="<?= $form ?>" target="_blank">Register for our events</a>
</div></section>

<section class="t-vinyl"><div class="container"><div class="row">
  <div class="col-lg-6 mb-4 reveal">
    <h2>Latest achievements</h2>
    <div id="myCarouselw" class="carousel slide carousel-fade" data-ride="carousel">
      <div class="carousel-inner text-center">
      <?php foreach (rows("SELECT * FROM flowers ORDER BY Id DESC LIMIT 5") as $i => $r): ?>
        <div class="carousel-item <?= $i ? '' : 'active' ?>"><img class="img-fluid" src="<?= e($r['ImageUrl']) ?>" alt=""><h5 class="mt-3 text-white"><?= $r['Title'] ?></h5></div>
      <?php endforeach; ?>
      </div>
      <?php controls('myCarouselw'); ?>
    </div>
  </div>
  <div class="col-lg-6 reveal">
    <h2>YouTube event</h2>
    <div class="embed-responsive embed-responsive-16by9"><iframe class="embed-responsive-item" src="https://www.youtube.com/embed/0SvwQVk5XF4" title="YouTube video player" allow="autoplay; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe></div>
  </div>
</div></div></section>

<section class="t-orange alt"><div class="container"><div class="row text-center">
  <?php foreach ([450 => 'Students certified', 700 => 'Students offline', 8 => 'Faculties', 18 => 'Events'] as $n => $t): ?>
    <div class="col-6 col-md-3 reveal"><div class="num" data-n="<?= $n ?>"><?= $n ?></div><p><?= $t ?></p></div>
  <?php endforeach; ?>
</div></div></section>

<section class="t-purple"><div class="container">
  <h2 class="reveal">Opportunities</h2>
  <p class="text-center reveal">The MIM Dance Academy is dedicated to all dancers of any style. The formation is designed so that you can find value in it regardless of your dance level. Our goal is to assist you in creating the best version of yourself and developing a strong identity as a dancer, so the information we share is adaptable to each individual.</p>
  <div class="row mt-4">
  <?php foreach ([4 => 'A chance to participate in local and national reality shows.', 3 => 'Best students get a chance to be featured in music videos.', 2 => 'A chance to teach at schools as a part of the MIM company.', 1 => 'The opportunity to be selected for the Music in Motion Company.'] as $n => $t): ?>
    <div class="col-sm-6 col-lg-3 mb-4 reveal"><div class="box"><img class="round" src="files/Images/<?= $n ?>.PNG" alt=""><p class="mt-3"><?= $t ?></p></div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-paper alt"><div class="container">
  <h2 class="reveal">Explore our initiatives</h2>
  <div class="row shop justify-content-center">
  <?php foreach (rows("SELECT title, description, imageurl FROM serv ORDER BY Id DESC LIMIT 3") as $r): ?>
    <div class="col-md-4 mb-4 reveal"><div class="box"><img src="<?= e($r['imageurl']) ?>" alt="<?= e($r['title']) ?>"><h5><?= e($r['title']) ?></h5><p><?= e(mb_strimwidth($r['description'], 0, 103, '...')) ?></p></div></div>
  <?php endforeach; ?>
  </div>
  <h2 class="reveal mt-4">Our latest products</h2>
  <div class="row shop justify-content-center">
  <?php foreach (rows("SELECT Id, ImageUrl, Title, Price FROM store ORDER BY Id DESC LIMIT 4") as $r): ?>
    <div class="col-sm-6 col-lg-3 mb-4 reveal"><div class="box"><img src="<?= e($r['ImageUrl']) ?>" alt="<?= e($r['Title']) ?>"><h5><?= e($r['Title']) ?></h5><p class="price">₹<?= number_format((float)$r['Price'], 2) ?></p><a class="btn-m" href="store#productModal<?= (int)$r['Id'] ?>">View product</a></div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-curtain lit"><div class="container">
  <h2 class="reveal">Fee structure</h2>
  <div class="row">
  <?php
  $weekend = ['Saturday and Sunday', '2 days in a week', '8 days in a month'];
  foreach ([
    ['All Style Dance', '₹2k', '₹3k one time registration', $weekend, 'all.PNG'],
    ['Classical', '₹1.5k', '₹2.5k one time registration', $weekend, 'all.PNG'],
    ['Gymnastics', '₹2k', '₹3k one time registration', array_merge($weekend, ['Thu to Sun, 4 days a week: ₹3k monthly, 16 days a month']), 'gym.JPG'],
    ['Customized', 'Flexible', 'All packages available', ['Monthly', 'Quarterly', 'Half yearly', 'Annually'], 'all.PNG']
  ] as [$name, $fee, $reg, $list, $file]): ?>
    <div class="col-sm-6 col-lg-3 mb-4 reveal"><div class="box d-flex flex-column">
      <h4><?= $name ?></h4><p class="price mb-0"><?= $fee ?></p><p><?= $reg ?></p>
      <ul><?php foreach ($list as $li) echo "<li>$li</li>"; ?></ul>
      <a class="btn-m mt-auto" href="files/Images/<?= $file ?>">Download</a>
    </div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-sun"><div class="container">
  <h2 class="reveal">Join in three steps</h2>
  <div class="row steps">
    <div class="col-md-4 mb-4 reveal"><div class="box"><h4>Register</h4><p>Fill in the online form.</p><a class="btn-m" href="<?= $form ?>" target="_blank">Register now</a></div></div>
    <div class="col-md-4 mb-4 reveal"><div class="box"><h4>Choose your class</h4><p>All style, classical, gymnastics or a customized plan.</p><a class="btn-m" href="class">See classes</a></div></div>
    <div class="col-md-4 mb-4 reveal"><div class="box"><h4>Start dancing</h4><p>Ask us about your first day and batch timing.</p><a class="btn-m" href="contact">Contact us</a></div></div>
  </div>
</div></section>

<section class="t-teal alt"><div class="container text-center">
  <h2 class="reveal">Schedule program</h2>
  <img class="img-fluid rounded reveal" src="files/Images/rs.PNG" alt="Class schedule">
</div></section>

<section class="t-teal"><div class="container" style="max-width:760px">
  <h2 class="reveal">Good to know</h2>
  <?php foreach ([['When are classes held?','Regular classes run on Saturday and Sunday, 8 days a month.'],['What are the fees?','All style and gymnastics are ₹2k a month with ₹3k one time registration. Classical is ₹1.5k a month with ₹2.5k registration.'],['How do I register?','Tap any Register button and fill in the online form.'],['Are there other packages?','Yes: monthly, quarterly, half yearly and annual packages.']] as [$q,$ans]): ?>
  <details class="faq reveal"><summary><?= $q ?></summary><p><?= $ans ?></p></details>
  <?php endforeach; ?>
</div></section>

<section class="t-vinyl"><div class="container">
  <h2 class="reveal">What our dancers say</h2>
  <div id="says" class="carousel slide reveal" data-ride="carousel">
    <div class="carousel-inner text-center">
    <?php foreach (rows("SELECT * FROM testimonial ORDER BY id DESC LIMIT 5") as $i => $r): ?>
      <div class="carousel-item <?= $i ? '' : 'active' ?>"><div class="px-5">
        <img class="round" src="<?= e($r['ImageUrl']) ?>" alt="">
        <p class="mt-3"><?= $r['Message'] ?></p><h6 class="text-white"><?= $r['Name'] ?></h6><p><?= $r['Designation'] ?></p>
      </div></div>
    <?php endforeach; ?>
    </div>
    <?php controls('says'); ?>
  </div>
</div></section>
<a class="mx-wa" href="https://api.whatsapp.com/send?phone=918918212479" aria-label="WhatsApp us"><i class="fab fa-whatsapp"></i></a>
</main>

<script>
(function () {
  document.querySelectorAll('.mx .btn-m').forEach(function (b) {
    b.addEventListener('pointerdown', function (ev) {
      var s = document.createElement('span'), r = b.getBoundingClientRect();
      s.className = 'ripple';
      s.style.left = (ev.clientX - r.left) + 'px';
      s.style.top = (ev.clientY - r.top) + 'px';
      b.appendChild(s);
      setTimeout(function () { s.remove(); }, 600);
    });
  });
  if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  function count(el) {
    var end = +el.dataset.n, t0 = null;
    requestAnimationFrame(function step(t) {
      t0 = t0 || t;
      var p = Math.min((t - t0) / 1500, 1);
      el.textContent = Math.round(end * p);
      if (p < 1) requestAnimationFrame(step);
    });
  }
  var io = new IntersectionObserver(function (list) {
    list.forEach(function (x) {
      if (!x.isIntersecting) return;
      x.target.classList.remove('js-hide');
      x.target.querySelectorAll('[data-n]').forEach(count);
      io.unobserve(x.target);
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.mx .reveal').forEach(function (el) {
    el.classList.add('js-hide');
    io.observe(el);
  });
})();
</script>
<script>
/* Spray-paint trail, a nod to the MIM spray can */
(function () {
  var c = document.querySelector('.mx-spray');
  if (!c || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var x = c.getContext('2d'), dots = [], on = false, colors = ['#ffd23f', '#ff7a00', '#b47bff', '#35d6ff'];
  function size() { c.width = innerWidth; c.height = innerHeight; }
  size(); addEventListener('resize', size);
  addEventListener('pointermove', function (e) {
    var col = colors[Math.floor(Date.now() / 700) % 4];
    for (var i = 0; i < 9; i++) {
      var a = Math.random() * 6.28, r = Math.random() * 22;
      dots.push({ x: e.clientX + Math.cos(a) * r, y: e.clientY + Math.sin(a) * r, s: Math.random() * 2.6 + .5, l: 1, c: col });
    }
    if (!on) { on = true; requestAnimationFrame(draw); }
  });
  function draw() {
    x.clearRect(0, 0, c.width, c.height);
    dots = dots.filter(function (d) { return (d.l -= .025) > 0; });
    dots.forEach(function (d) { x.globalAlpha = d.l; x.fillStyle = d.c; x.beginPath(); x.arc(d.x, d.y, d.s, 0, 6.3); x.fill(); });
    on = dots.length > 0;
    if (on) requestAnimationFrame(draw);
  }
})();
</script>
<script>
/* Music notes floating up */
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(function () {
  if (document.hidden) return;
  var n = document.createElement('span');
  n.className = 'mx-note'; n.setAttribute('aria-hidden', 'true');
  n.textContent = Math.random() < .5 ? '♪' : '♫';
  n.style.left = Math.random() * 92 + 'vw';
  n.style.color = ['#ffd23f', '#ff7a00', '#35d6ff', '#b47bff'][Math.floor(Math.random() * 4)];
  document.body.appendChild(n);
  setTimeout(function () { n.remove(); }, 9000);
}, 1400);
</script>
<?php require_once 'include/footer.php'; ?>