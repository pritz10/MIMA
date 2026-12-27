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
</style>

<main class="mx">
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

<div class="quick">
  <a class="btn-m" href="tel:+918918212479"><i class="fas fa-phone"></i> Call 89182 12479</a>
  <a class="btn-m" href="https://api.whatsapp.com/send?phone=918918212479"><i class="fab fa-whatsapp"></i> WhatsApp us</a>
</div>

<section><div class="container">
  <h2 class="reveal">What makes MIM different?</h2>
  <p class="text-center reveal">How many times a dance teacher has told you that you need to work on your basics like it's the magic button that will suddenly make you a better dancer?<br>The truth is that basic moves are overrated and most of the time they don't contribute to your growth as a dancer. Don't get us wrong, having a strong foundation as a dancer is extremely important, but most dance teachers only focus on the technical aspect of dancing, and very few are teaching the psychological element. We believe dancing is 70% mental and 30% physical. You can know all the moves and techniques in the world, but if your mindset is not right you don't stand a chance in the dance industry.<br><br><strong>That's why MIM Dance Academy is different: not only do we dive deep into the technical aspect of freestyle dancing, we also equip you with the mental toughness needed to make a name for yourself in the dance industry.</strong></p>
  <div class="row mt-4">
  <?php foreach ([
    ['hip.PNG', 'All style dance training', "Hip-hop is one of today's most popular dance styles, using high energy, dynamic moves set to current music. A great way to start for those who just want to have fun."],
    ['gym.PNG', 'Gymnastics', 'Exercises requiring balance, strength, flexibility, agility, coordination, artistry and endurance, developing the whole body.'],
    ['sa.png', 'Semi-Classical Dance', 'An amalgamation of classical and contemporary styles, with elements from modern and folk dances.']
  ] as [$img, $h, $p]): ?>
    <div class="col-md-4 mb-4 reveal"><div class="box">
      <img class="round" src="files/Images/<?= $img ?>" alt="<?= $h ?>"><h4><?= $h ?></h4><p><?= $p ?></p>
      <a class="btn-m" href="class">Learn more</a>
    </div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="alt"><div class="container text-center">
  <h2 class="reveal">Upcoming events</h2>
  <div class="strip reveal">
  <?php $events = rows("SELECT * FROM devents ORDER BY Id DESC LIMIT 5");
  foreach ($events as $r): ?>
    <a href="<?= e($r['ImageUrl']) ?>" class="lsb-preview" data-lsb-group="header"><img src="<?= e($r['ImageUrl']) ?>" alt="MIM event"></a>
  <?php endforeach; if (!$events) echo '<p>No events yet.</p>'; ?>
  </div>
  <a class="btn-m" href="<?= $form ?>" target="_blank">Register for our events</a>
</div></section>

<section><div class="container"><div class="row">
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

<section class="alt"><div class="container"><div class="row text-center">
  <?php foreach ([450 => 'Students certified', 700 => 'Students offline', 8 => 'Faculties', 18 => 'Events'] as $n => $t): ?>
    <div class="col-6 col-md-3 reveal"><div class="num" data-n="<?= $n ?>"><?= $n ?></div><p><?= $t ?></p></div>
  <?php endforeach; ?>
</div></div></section>

<section><div class="container">
  <h2 class="reveal">Opportunities</h2>
  <p class="text-center reveal">The MIM Dance Academy is dedicated to all dancers of any style. The formation is designed so that you can find value in it regardless of your dance level. Our goal is to assist you in creating the best version of yourself and developing a strong identity as a dancer, so the information we share is adaptable to each individual.</p>
  <div class="row mt-4">
  <?php foreach ([4 => 'A chance to participate in local and national reality shows.', 3 => 'Best students get a chance to be featured in music videos.', 2 => 'A chance to teach at schools as a part of the MIM company.', 1 => 'The opportunity to be selected for the Music in Motion Company.'] as $n => $t): ?>
    <div class="col-sm-6 col-lg-3 mb-4 reveal"><div class="box"><img class="round" src="files/Images/<?= $n ?>.PNG" alt=""><p class="mt-3"><?= $t ?></p></div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="alt"><div class="container">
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

<section><div class="container">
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

<section class="alt"><div class="container text-center">
  <h2 class="reveal">Schedule program</h2>
  <img class="img-fluid rounded reveal" src="files/Images/rs.PNG" alt="Class schedule">
</div></section>

<section><div class="container">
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
<?php require_once 'include/footer.php'; ?>