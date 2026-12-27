<?php
$title = "Store";
require_once 'include/header.php';
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
$r = mysqli_query($connect, "SELECT Id, ImageUrl, Title, Description, Price FROM store ORDER BY Id DESC");
$items = $r ? mysqli_fetch_all($r, MYSQLI_ASSOC) : [];
function buy($p) { ?>
  <p class="price">₹<?= number_format((float)$p['Price'], 2) ?></p>
  <div class="sizes mb-3"><?php foreach (['XS','S','M','L','XL','XXL'] as $s) echo "<button type='button'>$s</button>"; ?></div>
  <a class="btn-m order" data-item="<?= e($p['Title']) ?>" data-id="<?= (int)$p['Id'] ?>" data-price="<?= number_format((float)$p['Price'], 2) ?>" data-image="<?= e($p['ImageUrl']) ?>" href="https://api.whatsapp.com/send?phone=918918212479" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Order</a>
  <small class="size-msg d-block text-warning mt-2" role="alert"></small>
<?php } ?>
<link rel="stylesheet" href="css/mim-theme.css?v=5">
<main class="mx">
<?php require 'include/banner.php'; ?>
<section class="t-floor"><div class="container">
  <h2 class="reveal">Our collection</h2>
  <div class="row justify-content-center">
  <?php foreach ($items as $p): ?>
    <div class="col-md-6 col-lg-4 mb-4 reveal"><div class="box product">
      <img src="<?= e($p['ImageUrl']) ?>" alt="<?= e($p['Title']) ?>">
      <h4><?= e($p['Title']) ?></h4><p><?= e($p['Description']) ?></p>
      <a href="#productModal<?= (int)$p['Id'] ?>" data-toggle="modal" class="mb-2 text-warning">Quick view</a>
      <div class="mt-auto"><?php buy($p); ?></div>
    </div></div>
  <?php endforeach; if (!$items) echo '<p>No products available yet.</p>'; ?>
  </div>
</div></section>
<section class="t-purple"><div class="container"><div class="row">
  <?php foreach ([['truck','Fast delivery','Quick shipping across India'],['undo-alt','Easy returns','7-day return policy'],['thumbs-up','Quality assurance','Premium materials guaranteed']] as [$i,$h,$t]): ?>
    <div class="col-md-4 mb-4 reveal"><div class="box"><i class="fas fa-<?= $i ?> icon"></i><h4><?= $h ?></h4><p class="mb-0"><?= $t ?></p></div></div>
  <?php endforeach; ?>
</div></div></section>
</main>
<?php foreach ($items as $p): ?>
<div class="modal fade mim-modal" id="productModal<?= (int)$p['Id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title"><?= e($p['Title']) ?></h5><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>
    <div class="modal-body"><div class="row">
      <div class="col-md-6"><img class="img-fluid rounded" src="<?= e($p['ImageUrl']) ?>" alt="<?= e($p['Title']) ?>"></div>
      <div class="col-md-6"><p><?= e($p['Description']) ?></p><?php buy($p); ?></div>
    </div></div>
  </div></div>
</div>
<?php endforeach; ?>
<script>
/* Pick a size, then Order sends the full details to WhatsApp */
document.addEventListener('click', function (ev) {
  var size = ev.target.closest('.sizes button');
  if (size) {
    size.parentNode.querySelectorAll('button').forEach(function (x) { x.classList.toggle('on', x === size); });
    size.parentNode.parentNode.querySelector('.size-msg').textContent = '';
    return;
  }
  var link = ev.target.closest('.order');
  if (!link) return;
  var box = link.parentNode, picked = box.querySelector('.sizes button.on');
  if (!picked) {
    ev.preventDefault();
    box.querySelector('.size-msg').textContent = 'Please choose a size first.';
    return;
  }
  var d = link.dataset;
  var message = [
    'Hello MIM Dance Academy, I would like to order:',
    '',
    'Product: ' + d.item,
    'Size: ' + picked.textContent,
    'Price: ₹' + d.price,
    'Photo: ' + new URL(d.image, location.href).href,
    '',
    'Product page: ' + location.origin + location.pathname + '#productModal' + d.id
  ].join('\n');
  link.href = 'https://api.whatsapp.com/send?phone=918918212479&text=' + encodeURIComponent(message);
});
/* Home page "View product" links open the matching pop-up */
window.addEventListener('load', function () {
  if (/^#productModal\d+$/.test(location.hash) && window.jQuery) jQuery(location.hash).modal('show');
});
</script>
<script src="js/mim-theme.js"></script>
<?php require_once 'include/footer.php'; ?>