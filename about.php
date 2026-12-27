<?php
$title = "About Us";
require_once 'include/header.php';
function rows($sql) { global $connect; $r = mysqli_query($connect, $sql); return $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : []; }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function controls($id) {
  foreach (['prev' => 'Previous', 'next' => 'Next'] as $k => $t)
    echo "<a class='carousel-control-$k' href='#$id' role='button' data-slide='$k'><span class='carousel-control-$k-icon'></span><span class='sr-only'>$t</span></a>";
}
?>
<link rel="stylesheet" href="css/mim-theme.css?v=3">
<main class="mx">
<?php require 'include/banner.php'; ?>

<section class="t-floor"><div class="container"><div class="row">
  <div class="col-lg-6 mb-4 reveal">
    <div id="glimpses" class="carousel slide carousel-fade shot" data-ride="carousel">
      <div class="carousel-inner text-center">
      <?php foreach (rows("SELECT * FROM flowers ORDER BY Id DESC LIMIT 30") as $i => $r): ?>
        <div class="carousel-item <?= $i ? '' : 'active' ?>"><img src="<?= e($r['ImageUrl']) ?>" alt="" loading="lazy"><h5 class="mt-3 text-white"><?= $r['Title'] ?></h5></div>
      <?php endforeach; ?>
      </div>
      <?php controls('glimpses'); ?>
    </div>
    <p class="text-center mt-3"><a class="btn-m" href="gallery">Glimpses of MIM Dance Academy</a></p>
  </div>
  <div class="col-lg-6 reveal"><div class="story">
    <p>Music-In-Motion (MIM) Dance Academy was founded in 2014 and registered in Tadong, Gangtok, East Sikkim (Regd as Book No-IV, Volume No-12 and Serial No-336-IV/12/336), later relocating to MG Marg, New Market, below Karma Salon, Gangtok, East Sikkim.</p>
    <p><a href="founders">Mr Pravesh Tamang</a>, a well-trained and versatile artist, is the Founder of the Academy and <a href="founders">Miss Durga Subba</a>, a talented dancer and choreographer, is the Co-founder. Other faculty are Sagar Sarkar (Dance Teacher), Maya Sonar (Dance Teacher) and Bishal Chettri (Gymnastics Trainer).</p>
    <p>MIM Academy has been actively supporting artists, has represented the state in various cultural events and has taken part in social fund-raising programs. It has conducted workshops all over Sikkim and at national level, giving youths opportunities to showcase their talents. The academy has never held back in supporting the youths or events of social importance, highlighting the rich cultural and traditional aspects of our society.</p>
    <p class="mb-0">Our vision is to offer platforms to aspiring and deserving local artists and to brush their talent so they reach their full potential and live their dreams. The academy has bagged numerous achievements, and the founder believes that “the academy will aspire to grow and showcase our talents at the national &amp; international level in future”.</p>
  </div></div>
</div></div></section>

<section class="t-purple"><div class="container">
  <h2 class="reveal">Choose what you love</h2>
  <div class="row">
  <?php foreach ([
    ['hip.PNG', 'All style dance training', 'High energy, dynamic moves set to today’s music. A great way to start for those who just want to have fun.'],
    ['gym.PNG', 'Gymnastics', 'Balance, strength, flexibility, agility, coordination, artistry and endurance.'],
    ['sa.png', 'Semi-Classical Dance', 'An amalgamation of classical and contemporary styles, with elements of folk dance.']
  ] as [$img, $h, $p]): ?>
    <div class="col-md-4 mb-4 reveal"><div class="box"><img class="round" src="files/Images/<?= $img ?>" alt="<?= $h ?>"><h4><?= $h ?></h4><p><?= $p ?></p><a class="btn-m" href="class">Learn more</a></div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-stage"><div class="container">
  <h2 class="reveal">Dance for the satisfaction of your soul</h2>
  <div class="embed-responsive embed-responsive-16by9 reveal"><iframe class="embed-responsive-item" src="https://www.youtube.com/embed/PpNRfTO5-y8?si=yKMNGa5KOgP-gFGa" title="YouTube video player" referrerpolicy="no-referrer-when-downgrade" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
</div></section>

<section class="t-floor"><div class="container">
  <h2 class="reveal">What our dancers say</h2>
  <div id="says" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner text-center">
    <?php foreach (rows("SELECT * FROM testimonial ORDER BY id DESC LIMIT 5") as $i => $r): ?>
      <div class="carousel-item <?= $i ? '' : 'active' ?>"><div class="px-5"><img class="round quote-img" src="<?= e($r['ImageUrl']) ?>" alt=""><p class="mt-3"><?= $r['Message'] ?></p><h6 class="text-white"><?= $r['Name'] ?></h6><p><?= $r['Designation'] ?></p></div></div>
    <?php endforeach; ?>
    </div>
    <?php controls('says'); ?>
  </div>
</div></section>
</main>
<script src="js/mim-theme.js"></script>
<?php require_once 'include/footer.php'; ?>