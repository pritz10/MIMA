<?php
$title = 'Summer Dance Camp';
require_once 'include/header.php';
$table = 'summer';
$intro = [
  'Summer is quickly approaching and you’re probably wondering how to keep your kids and teens occupied and entertained. Why not beat the heat with a summer dance camp at the Music In Motion Academy?',
  'Summer dance camps allow kids and teens to try different styles of dance, learn new skills and have fun!',
];
$listTitle = '5 benefits of summer dance camp';
$perks = [
  ['1. Learn new skills quickly', 'You’ll be amazed at what your child learns in only four days. Camps are highly focused on a particular goal, and what your child learns sticks with them into regular classes.'],
  ['2. Stay physically active', 'Dancing improves flexibility, strength, stamina and coordination, and is a much better way to pass the summer than a screen.'],
  ['3. Beat summer boredom', 'Two hours a day for four days, dance camp truly reinvigorates a boring week.'],
  ['4. Improve social skills and make new friends', 'Children and teens meet other dancers, make new friends and create special memories.'],
  ['5. Maximize creativity', 'Many chances to share creativity through movement, games, and arts and crafts.'],
];
require 'include/camp.php';
require_once 'include/footer.php';