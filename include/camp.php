<?php
// Shared camp page. Expects $table, $intro (array), $listTitle, $perks ([heading, text])
$r = mysqli_query($connect, "SELECT * FROM `$table` ORDER BY Id DESC LIMIT 10");
$slides = $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : [];
?>
<link rel="stylesheet" href="css/mim-theme.css?v=5">
<main class="mx">
<?php require __DIR__ . '/banner.php'; ?>
<section class="t-floor"><div class="container"><div class="row">
  <div class="col-lg-6 mb-4 reveal">
    <div id="camp" class="carousel slide carousel-fade shot" data-ride="carousel">
      <div class="carousel-inner text-center">
      <?php foreach ($slides as $i => $s): ?>
        <div class="carousel-item <?= $i ? '' : 'active' ?>"><img src="<?= htmlspecialchars($s['ImageUrl']) ?>" alt="" loading="lazy"><h5 class="mt-3 text-white"><?= $s['Title'] ?></h5></div>
      <?php endforeach; ?>
      </div>
      <?php foreach (['prev' => 'Previous', 'next' => 'Next'] as $k => $t) echo "<a class='carousel-control-$k' href='#camp' role='button' data-slide='$k'><span class='carousel-control-$k-icon'></span><span class='sr-only'>$t</span></a>"; ?>
    </div>
    <p class="text-center mt-3"><a class="btn-m" href="https://forms.gle/j4pdq6c4mpSUvvoF6" target="_blank" rel="noopener">Register for our dance camps</a></p>
  </div>
  <div class="col-lg-6 reveal"><div class="story"><?php foreach ($intro as $p) echo "<p>$p</p>"; ?></div></div>
</div></div></section>
<section class="t-purple"><div class="container" style="max-width:820px">
  <h2 class="reveal"><?= $listTitle ?></h2>
  <ul class="perks">
  <?php foreach ($perks as [$h, $text]): ?>
    <li class="reveal"><strong><?= $h ?></strong><?= $text ?></li>
  <?php endforeach; ?>
  </ul>
</div></section>
</main>
<script src="js/mim-theme.js"></script>
