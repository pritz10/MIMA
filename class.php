<?php
$title = "Class";
require_once 'include/header.php';
$form = 'https://forms.gle/j4pdq6c4mpSUvvoF6';

// image, title, description
$main = [
  'hip'  => ['hip.PNG', 'All style dance training', "Hip-hop dance is one of the most popular styles of dance today, using high energy, dynamic moves set to today’s current music. It is a great way to get started in dance for those who just want to have fun."],
  'gym'  => ['gym.PNG', 'Gymnastics', 'Gymnastics is a type of sport that includes physical exercises requiring balance, strength, flexibility, agility, coordination, artistry and endurance. The movements contribute to the development of the arms, legs, shoulders, back, chest, and abdominal muscle groups.'],
  'semi' => ['sa.png', 'Semi-Classical Dance', 'Semi-classical dance has some similarities to classical but also incorporates elements from modern and folk dances. The term refers to an amalgamation of classical and contemporary styles.'],
];
$more = [
  ['pv.png', 'Private Class', 'Unlike group dance lessons, private lessons have a face-to-face setting where your instructor focuses only on you.'],
  ['wed.png', 'Wedding Choreography', 'Add a special and memorable touch to the wedding festivities. Couples often perform a choreographed dance during key moments of the reception, such as the first dance as a married couple.'],
  ['ev.JPG', 'Dance Events', 'We host dance events in the state and cities. Our successful events include Street Dance Battle Vol. 1, Next Generation Dance Battle Vol. 1, 2 and 3, and Sikkim Big Dance Camp Season 1.'],
  ['fl.JPG', 'Folk Dance', 'Sikkim is a beautiful state of river valleys and blue peaks, home to diverse tribes and communities, each with distinctive dance forms, culture and crafts. We have performed all types of folk dance in Sikkim and cities, and organised folk dance workshops.'],
  ['bol.PNG', 'Bollywood Dance', 'The dance of Indian films is a fusion of styles including bhangra, hip-hop, Arabic and jazz. Beginners to intermediate can join our Bollywood class.'],
  ['hs.PNG', 'House Dance', 'House began in the late 70s and early 80s in the underground clubs of Chicago and New York, influenced by tap, African dance, Latin dance and martial arts. It is about freedom, improvisation and feeling the music.'],
];
// styles taught, schedule lines
$details = [
  'hip'  => [['Breaking','Locking','Popping','Krumping','Harlem Shake','Electric Boogaloo','Footwork','Charleston','Gangsta Walking'], []],
  'gym'  => [['Parkour','Breakdancing','Hip Hop Dancing','Stretching','Exercise','Joint Health','Taekwondo','Kickboxing','Karate','Callisthenics','Gangsta Walking'],
             ['Weekdays, Thu to Fri: 3:30 pm to 5:00 pm', 'Saturday: 11:30 am to 12:45 pm', 'Sunday: 12:40 pm to 2:00 pm']],
  'semi' => [['Bharatanatyam','Kuchipudi','Kathak','Odissi','Sattriya','Kathakali','Manipuri','Mohiniyattam'],
             ['Saturday: 4:30 pm to 5:40 pm', 'Sunday: 11:00 am to 12:20 pm']],
];
?>
<link rel="stylesheet" href="css/mim-theme.css">
<main class="mx">
<div class="hero"><h1>Dance Class</h1><p><a href="index">Home</a> / Class</p></div>

<section class="t-floor"><div class="container"><div class="row">
<?php foreach ($main as $key => [$img, $name, $text]): ?>
  <div class="col-md-4 mb-4 reveal"><div class="box">
    <img class="round" src="files/Images/<?= $img ?>" alt="<?= $name ?>"><h4><?= $name ?></h4><p><?= $text ?></p>
    <a class="btn-m" href="#m-<?= $key ?>" data-toggle="modal">Read more</a>
  </div></div>
<?php endforeach; ?>
</div></div></section>

<section class="t-purple"><div class="container">
  <h2 class="reveal">More ways to dance</h2>
  <div class="row">
  <?php foreach ($more as [$img, $name, $text]): ?>
    <div class="col-md-6 col-lg-4 mb-4 reveal"><div class="box">
      <img class="round" src="files/Images/<?= $img ?>" alt="<?= $name ?>"><h4><?= $name ?></h4><p><?= $text ?></p>
      <a class="btn-m" href="<?= $form ?>" target="_blank" rel="noopener">Register</a>
    </div></div>
  <?php endforeach; ?>
  </div>
</div></section>

<section class="t-stage"><div class="container text-center">
  <h2 class="reveal">Schedule program</h2>
  <img class="img-fluid rounded reveal" src="files/Images/routine.png" alt="Class routine">
</div></section>

<section class="t-floor"><div class="container">
  <h2 class="reveal">Dance for the satisfaction of your soul</h2>
  <div class="embed-responsive embed-responsive-16by9 reveal"><iframe class="embed-responsive-item" src="https://www.youtube.com/embed/PpNRfTO5-y8?si=yKMNGa5KOgP-gFGa" title="YouTube video player" referrerpolicy="no-referrer-when-downgrade" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>
</div></section>
</main>

<?php foreach ($details as $key => [$styles, $times]): ?>
<div class="modal fade mim-modal" id="m-<?= $key ?>" tabindex="-1" role="dialog" aria-labelledby="t-<?= $key ?>" aria-hidden="true">
  <div class="modal-dialog" role="document"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title" id="t-<?= $key ?>"><?= $main[$key][1] ?></h5><button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button></div>
    <div class="modal-body">
      <p><?= $main[$key][2] ?></p><p><strong>Students also learn</strong></p>
      <?php foreach ($styles as $s) echo "<span class='chip'>$s</span>"; ?>
      <?php if ($times): ?><p class="mt-3 mb-0"><strong>Class schedule</strong></p><?php foreach ($times as $t) echo "<div class='time'>$t</div>"; endif; ?>
    </div>
    <div class="modal-footer"><a class="btn-m" href="<?= $form ?>" target="_blank" rel="noopener">Register</a></div>
  </div></div>
</div>
<?php endforeach; ?>
<script src="js/mim-theme.js"></script>
<?php require_once 'include/footer.php'; ?>