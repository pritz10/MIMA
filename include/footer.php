<!--footer -->
<style>
.mim-foot { position:relative; background:radial-gradient(ellipse at 50% 0,#2a1403,#0c0c0c 60%); color:#d9d1ca; font-family:Montserrat,sans-serif; border-top:4px solid #ff7a00; padding:0; }
.mim-foot .cta { display:flex; flex-wrap:wrap; gap:16px; align-items:center; justify-content:space-between; background:linear-gradient(110deg,#ffd23f,#ff7a00); border-radius:24px; padding:24px 28px; margin-top:40px; }
.mim-foot .cta h3 { color:#140a02; font-weight:800; margin:0; font-size:26px; }
.mim-foot .cta a { background:#101010; color:#ffd23f; font-weight:800; text-transform:uppercase; padding:13px 28px; border-radius:40px; text-decoration:none; transition:transform .2s; }
.mim-foot .cta a:hover { transform:translateY(-3px) scale(1.04); }
.mim-foot h4 { color:#fff; font-weight:800; font-size:18px; margin-bottom:16px; }
.mim-foot h4::after { content:''; display:block; width:36px; height:4px; border-radius:4px; background:#ff7a00; margin-top:8px; }
.mim-foot p { color:#d9d1ca; line-height:1.75; font-size:14px; }
.mim-foot ul { list-style:none; padding:0; margin:0; }
.mim-foot .links a { display:inline-block; color:#d9d1ca; padding:6px 0; font-size:14px; transition:transform .2s,color .2s; }
.mim-foot .links a:hover { color:#ffa733; transform:translateX(6px); text-decoration:none; }
.mim-foot .social { display:flex; flex-wrap:wrap; gap:12px; margin-top:18px; }
.mim-foot .social a { width:44px; height:44px; border-radius:14px; display:flex; align-items:center; justify-content:center; background:#1f1f1f; color:#fff; font-size:18px; transition:transform .2s,background .2s; }
.mim-foot .social a:hover { background:#ff7a00; color:#101010; transform:translateY(-5px) rotate(-8deg); }
.mim-foot .copy { border-top:1px solid rgba(255,255,255,.1); text-align:center; padding:16px 12px 84px; }
.mx-wa { left:18px; right:auto !important; }
</style>
<footer class="mim-foot">
  <div class="container">
    <div class="cta">
      <h3>Ready to dance with us?</h3>
      <a href="https://docs.google.com/forms/d/e/1FAIpQLSeZ9knl-kDLgbtfdbNGWk527XV9ZtfLQ0K8Yass5d6Kz6BPZQ/viewform?usp=send_form" target="_blank" rel="noopener">Register now ➜</a>
    </div>
    <div class="row py-5">
      <div class="col-lg-6 mb-4">
        <h4>MiM Dance Academy</h4>
        <p>The vision of the Music in Motion Dance Academy has been to offer platforms to aspiring and deserving local artists and to brush their talent to keep them growing to reach their full potential and help them live their dreams. From its early stages, the academy has proudly achieved remarkable success, earning national and international titles and representing excellence on global platforms. However, our founder believes that these achievements are not just accolades, but pathways to unlocking the potential of the next generation.</p>
        <p><a class="text-warning" href="tel:+918918212479"><i class="fas fa-phone"></i> 89182 12479</a></p>
        <div class="social">
        <?php foreach ([
          ['WhatsApp', 'fa-whatsapp', 'https://api.whatsapp.com/send?phone=918918212479'],
          ['Facebook', 'fa-facebook-f', 'https://www.facebook.com/musicinmotiondanceacademy?mibextid=LQQJ4d'],
          ['Google', 'fa-google', 'https://www.google.com/localservices/prolist?spp=Cg0vZy8xMWpsbnNwbjJx&scp=CgAaHU1VU0lDIElOIE1PVElPTiBEQU5DRSBBQ0FERU1ZKh1NVVNJQyBJTiBNT1RJT04gREFOQ0UgQUNBREVNWQ%3D%3D&q=MUSIC+IN+MOTION+DANCE+ACADEMY&src=2&slp=UhUIARIREg8iDS9nLzExamxuc3BuMnE'],
          ['Instagram', 'fa-instagram', 'https://www.instagram.com/musicinmotion77/?igshid=YmMyMTA2M2Y%3D'],
          ['YouTube', 'fa-youtube', 'https://www.youtube.com/@musicinmotion6391']
        ] as [$name, $icon, $url]): ?>
          <a href="<?= htmlspecialchars($url) ?>" target="_blank" rel="noopener" aria-label="<?= $name ?>"><span class="fab <?= $icon ?>"></span></a>
        <?php endforeach; ?>
        </div>
      </div>
      <?php foreach ([
        'Website links' => ['about' => 'About', 'class' => 'Class', 'contact' => 'Contact', 'gallery' => 'Gallery', 'rules' => 'Instruction'],
        'Useful links' => ['faculty' => 'Faculty', 'summer' => 'Summer Dance Camp', 'winter' => 'Winter Dance Camp', 'store' => 'Store']
      ] as $head => $links): ?>
      <div class="col-6 col-lg-3 links">
        <h4><?= $head ?></h4>
        <ul><?php foreach ($links as $href => $text) echo "<li><a href='$href'>$text</a></li>"; ?></ul>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="copy"><p class="mb-0">All Rights Reserved. © <?= date('Y') ?> Music in Motion Dance Academy</p></div>
</footer>
<!--//footer-->

<script src="js/jquery-2.2.3.min.js"></script>
<script src="js/responsiveslides.min.js"></script>
<script>
   $(function () {
      $("#slider4").responsiveSlides({
         auto: true, pager: false, nav: true, speed: 900, namespace: "callbacks",
         before: function () { $('.events').append("<li>before event fired.</li>"); },
         after: function () { $('.events').append("<li>after event fired.</li>"); }
      });
   });
</script>
<script src="js/jquery.waypoints.min.js"></script>
<script src="js/jquery.countup.js"></script>
<script>
   $('.counter').countUp();
</script>
<script src="js/jquery.flexisel.js"></script>
<script>
   $(window).load(function () {
      $("#flexiselDemo1").flexisel({
         visibleItems: 4,
         animationSpeed: 3000,
         autoPlay: true,
         autoPlaySpeed: 2000,
         pauseOnHover: true,
         enableResponsiveBreakpoints: true,
         responsiveBreakpoints: {
            portrait: { changePoint: 480, visibleItems: 1 },
            landscape: { changePoint: 640, visibleItems: 2 },
            tablet: { changePoint: 768, visibleItems: 3 }
         }
      });
   });
</script>
<script src="js/lsb.min.js"></script>
<script>
   $(window).load(function () { $.fn.lightspeedBox(); });
</script>
<script src="js/move-top.js"></script>
<script src="js/easing.js"></script>
<script>
   jQuery(document).ready(function ($) {
      $(".scroll").click(function (event) {
         event.preventDefault();
         $('html,body').animate({ scrollTop: $(this.hash).offset().top }, 900);
      });
   });
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
   $(document).ready(function () {
      AOS.init();
      $(window).on('load', function () { AOS.refresh(); });
      $().UItoTop({ easingType: 'easeOutQuart' });
   });
</script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>