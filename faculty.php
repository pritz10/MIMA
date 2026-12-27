<?php
$title = "Faculty";
require_once 'include/header.php';
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
$result = mysqli_query($connect, "SELECT * FROM staff WHERE Category='Mim' ORDER BY Knox");
$staff = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
?>
<link rel="stylesheet" href="css/mim-theme.css?v=4">
<main class="mx">
<?php require 'include/banner.php'; ?>
<section class="t-purple"><div class="container"><div class="row justify-content-center">
<?php foreach ($staff as $d): ?>
  <div class="col-sm-6 col-lg-4 mb-4 reveal"><div class="box">
    <img class="round" src="<?= e($d['ImageUrl']) ?>" alt="<?= e($d['Name']) ?>">
    <h4><?= e($d['Name']) ?></h4>
    <p class="mb-1"><strong><?= e($d['Designation']) ?></strong></p>
    <p class="mb-1"><?= e($d['Email']) ?></p>
    <?php if ($d['Phone']): ?><p><a class="link" href="tel:<?= e($d['Phone']) ?>"><?= e($d['Phone']) ?></a></p><?php endif; ?>
    <div class="social mt-auto">
      <?php if ($d['Flink']): ?><a href="<?= e($d['Flink']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><span class="fab fa-facebook-f"></span></a><?php endif; ?>
      <?php if ($d['Ilink']): ?><a href="<?= e($d['Ilink']) ?>" target="_blank" rel="noopener" aria-label="YouTube"><span class="fab fa-youtube"></span></a><?php endif; ?>
    </div>
  </div></div>
<?php endforeach; if (!$staff) echo '<p>No faculty listed yet.</p>'; ?>
</div></div></section>
</main>
<script src="js/mim-theme.js"></script>
<?php require_once 'include/footer.php'; ?>