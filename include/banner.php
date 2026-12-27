<?php
// One banner per page: [Unsplash photo id, heading, line, focus]
$banners = [
  'class'   => ['1756314355464-96764066ed21', 'Dance Classes', 'Find your style and start moving.', 'center 30%'],
  'about'   => ['1522642888367-8d98750c243c', 'About Us', 'We’re here to learn from each other.', 'center'],
  'faculty' => ['1574909524182-c557eb865c5b', 'Our Faculty', 'The people who teach you every step.', 'center'],
  'contact' => ['1767784097019-f19285b71a12', 'Contact Us', 'Come and dance with us in Gangtok.', 'center'],
  'store'    => ['1767784097135-0d89bf307e1e', 'MIM Store', 'Dance apparel made for comfort and movement.', 'center'],
  'bigdance' => ['1542401520-748c0bec181e', 'Sikkim Big Dance Camp', 'Say no to drugs, yes to art.', 'center'],
  'summer'   => ['1756314355464-96764066ed21', 'Summer Dance Camp', 'Beat summer boredom.', 'center'],
  'winter'   => ['1767784097087-8c1588215083', 'Winter Dance Camp', 'Spend your winter break dancing.', 'center'],
];
[$id, $heading, $line, $focus] = $banners[basename($_SERVER['SCRIPT_NAME'], '.php')] ?? $banners['class'];
$src = strpos($id, 'http') === 0 ? $id : "https://images.unsplash.com/photo-$id?auto=format&fit=crop&w=1920&q=70";
?>
<div class="page-banner" style="background-color:#1a0d05;background-image:linear-gradient(90deg,rgba(10,6,4,.88),rgba(10,6,4,.25)),url('<?= $src ?>');background-position:<?= $focus ?>">
  <div class="container">
    <h1><?= $heading ?></h1>
    <p><?= $line ?></p>
    <nav><a href="index">Home</a> / <?= htmlspecialchars($title) ?></nav>
  </div>
</div>