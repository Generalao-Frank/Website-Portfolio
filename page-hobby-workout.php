
<?php
/**
 * Template Name: Hobby - Home Workout - jay
 * Template Post Type: page
 * Modern Fitness Edition — Dark Athletic Aesthetic
 */
get_header();

// Dynamic Quote from WordPress Editor
$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}
?>

<style>
/* =====================================================
   HOME WORKOUT — MODERN FITNESS EDITION
===================================================== */

.hobby-page {
  --bg: #090D0C;
  --bg-soft: #101715;
  --card: #151E1B;
  --card-light: #1C2924;
  --text: #F3F7F3;
  --muted: #A0ADA5;
  --accent: #C5F946;
  --accent-dark: #91C927;
  --line: rgba(197,249,70,.16);
  --serif: 'Fraunces', Georgia, serif;
  --sans: 'Inter', system-ui, sans-serif;
  --ease: cubic-bezier(.22,.8,.2,1);
  --shadow: 0 20px 60px rgba(0,0,0,.35);

  background: var(--bg);
  color: var(--text);
  font-family: var(--sans);
  min-height: 100vh;
  overflow: hidden;
  position: relative;
  -webkit-font-smoothing: antialiased;
}

.hobby-page * {
  box-sizing: border-box;
}

.hobby-page .container {
  max-width: 1180px;
  margin: auto;
  padding: 0 clamp(22px, 6vw, 80px);
  position: relative;
  z-index: 2;
}

/* BACKGROUND EFFECTS */

.hobby-page::before {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  background:
    radial-gradient(circle at 15% 10%, rgba(197,249,70,.08), transparent 30%),
    radial-gradient(circle at 85% 35%, rgba(40,180,130,.07), transparent 30%),
    linear-gradient(180deg, #090D0C, #0D1411 55%, #090D0C);
}

.hobby-page::after {
  content: "";
  position: absolute;
  inset: 0;
  opacity: .035;
  pointer-events: none;
  background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.5'/%3E%3C/svg%3E");
}

/* CURSOR GLOW */

.cursor-glow {
  position: fixed;
  width: 380px;
  height: 380px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(197,249,70,.09), transparent 70%);
  pointer-events: none;
  z-index: 1;
  transform: translate(-50%,-50%);
}

@media(max-width:768px) {
  .cursor-glow { display:none; }
}

/* FLOATING ORBS */

.hobby-orb {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
  background: radial-gradient(circle, rgba(197,249,70,.15), transparent 70%);
  filter: blur(10px);
  animation: floatOrb 12s ease-in-out infinite;
}

.hobby-orb.o1 {
  width: 320px;
  height: 320px;
  top: 5%;
  right: 5%;
}

.hobby-orb.o2 {
  width: 220px;
  height: 220px;
  bottom: 15%;
  left: 2%;
  animation-delay: 3s;
}

.hobby-orb.o3 {
  width: 180px;
  height: 180px;
  top: 45%;
  right: 15%;
  animation-delay: 6s;
}

@keyframes floatOrb {
  0%,100% { transform: translateY(0); }
  50% { transform: translateY(-30px); }
}

/* BACK BUTTON */

.back-link {
  position: absolute;
  top: clamp(90px, 10vw, 125px);
  left: clamp(22px, 6vw, 80px);
  z-index: 10;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: var(--muted);
  text-decoration: none;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .16em;
  text-transform: uppercase;
  transition: .3s var(--ease);
}

.back-link:hover {
  color: var(--accent);
  transform: translateX(-5px);
}

/* HERO */

.hobby-hero {
  padding: clamp(170px, 19vw, 230px) 0 clamp(90px, 12vw, 140px);
  text-align: center;
  position: relative;
}

.hobby-icon-large {
  width: 130px;
  height: 130px;
  margin: 0 auto 40px;
  display: grid;
  place-items: center;
  color: var(--accent);
  background: linear-gradient(145deg, #1C2924, #101714);
  border: 1px solid var(--line);
  border-radius: 35px;
  box-shadow:
    0 20px 50px rgba(0,0,0,.4),
    0 0 45px rgba(197,249,70,.08),
    inset 0 1px rgba(255,255,255,.06);
  animation: iconFloat 5s ease-in-out infinite;
}

.hobby-icon-large svg {
  width: 65px;
  height: 65px;
  fill: currentColor;
  filter: drop-shadow(0 0 12px rgba(197,249,70,.35));
}

@keyframes iconFloat {
  0%,100% { transform: translateY(0) rotate(-3deg); }
  50% { transform: translateY(-12px) rotate(3deg); }
}

.hero-label {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 10px 17px;
  margin-bottom: 25px;
  border: 1px solid var(--line);
  border-radius: 50px;
  background: rgba(197,249,70,.06);
  color: var(--accent);
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .18em;
  text-transform: uppercase;
}

.hero-label::before {
  content: "";
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--accent);
  box-shadow: 0 0 12px var(--accent);
}

.hobby-hero h1 {
  font-family: var(--sans);
  font-size: clamp(3rem, 8vw, 6.8rem);
  font-weight: 900;
  line-height: .98;
  letter-spacing: -.075em;
  text-transform: uppercase;
  margin: 0 0 30px;
  color: var(--text);
}

.hobby-hero h1 em {
  font-style: normal;
  color: var(--accent);
  display: block;
  text-shadow: 0 0 35px rgba(197,249,70,.15);
}

.hobby-hero .desc {
  max-width: 660px;
  margin: auto;
  color: var(--muted);
  font-size: 1.05rem;
  font-weight: 400;
  line-height: 1.9;
}

/* SECTION HEADINGS */

.section-heading {
  margin-bottom: 42px;
}

.section-heading .eyebrow {
  color: var(--accent);
  font-size: .7rem;
  font-weight: 800;
  letter-spacing: .2em;
  text-transform: uppercase;
  margin-bottom: 12px;
  display: block;
}

.section-heading h2 {
  color: var(--text);
  font-size: clamp(2rem, 4vw, 3.5rem);
  line-height: 1.05;
  letter-spacing: -.06em;
  font-weight: 850;
  text-transform: uppercase;
  margin: 0;
}

.section-heading h2 em {
  color: var(--accent);
  font-style: normal;
}

/* STATS */

.hobby-stats {
  padding: 0 0 clamp(90px, 12vw, 130px);
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  max-width: 950px;
  margin: auto;
}

.stat-box {
  padding: 35px 20px;
  text-align: center;
  border: 1px solid rgba(255,255,255,.07);
  border-radius: 18px;
  background: linear-gradient(145deg, #19231F, #101714);
  box-shadow: var(--shadow);
  transition: transform .4s var(--ease), border-color .4s;
}

.stat-box:hover {
  transform: translateY(-8px);
  border-color: var(--line);
}

.stat-box .num {
  display: block;
  color: var(--accent);
  font-size: clamp(2.1rem, 4vw, 3rem);
  font-weight: 900;
  letter-spacing: -.06em;
  line-height: 1;
}

.stat-box .label {
  display: block;
  margin-top: 13px;
  color: var(--muted);
  font-size: .68rem;
  font-weight: 800;
  letter-spacing: .15em;
  text-transform: uppercase;
}

/* QUOTE */

.hobby-quote-section {
  padding: 0 0 clamp(100px, 12vw, 150px);
}

.hobby-quote-box {
  padding: clamp(45px, 7vw, 85px);
  border-radius: 25px;
  border: 1px solid var(--line);
  background:
    radial-gradient(circle at 90% 10%, rgba(197,249,70,.1), transparent 35%),
    linear-gradient(135deg, #17211C, #0F1512);
  box-shadow: var(--shadow);
  text-align: center;
  position: relative;
  overflow: hidden;
}

.quote-mark {
  display: block;
  color: var(--accent);
  font-family: var(--serif);
  font-size: 5rem;
  line-height: .7;
  margin-bottom: 25px;
  opacity: .8;
}

.hobby-quote-box blockquote {
  color: var(--text);
  font-family: var(--serif);
  font-size: clamp(1.6rem, 3.5vw, 2.7rem);
  font-weight: 400;
  line-height: 1.4;
  margin: 0;
}

.hobby-quote-box em {
  color: var(--accent);
}

/* GALLERY */

.hobby-gallery {
  padding: 0 0 clamp(100px, 12vw, 160px);
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 22px;
}

.gallery-card {
  overflow: hidden;
  border-radius: 20px;
  background: var(--card);
  border: 1px solid rgba(255,255,255,.07);
  box-shadow: var(--shadow);
  transition: transform .45s var(--ease), border-color .45s;
}

.gallery-card:hover {
  transform: translateY(-9px);
  border-color: var(--line);
}

.gallery-item {
  aspect-ratio: 4/5;
  overflow: hidden;
  position: relative;
  background: var(--card-light);
}

.gallery-item::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 55%, rgba(0,0,0,.55));
  pointer-events: none;
}

.gallery-item img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: cover;
  filter: grayscale(25%);
  transition: transform .8s var(--ease), filter .5s;
}

.gallery-card:hover .gallery-item img {
  transform: scale(1.07);
  filter: grayscale(0%);
}

.gallery-caption {
  padding: 24px;
}

.gallery-caption .number {
  color: var(--accent);
  font-size: .65rem;
  font-weight: 800;
  letter-spacing: .18em;
}

.gallery-caption h3 {
  color: var(--text);
  font-size: 1.3rem;
  font-weight: 800;
  letter-spacing: -.04em;
  margin: 10px 0;
}

.gallery-caption p {
  color: var(--muted);
  font-size: .88rem;
  line-height: 1.8;
  margin: 0;
}

/* CONTENT */

.hobby-content-section {
  padding: 0 0 clamp(100px, 13vw, 170px);
}

.glass-panel {
  padding: clamp(35px, 6vw, 70px);
  border-radius: 25px;
  background: linear-gradient(145deg, #19231F, #101714);
  border: 1px solid rgba(255,255,255,.07);
  box-shadow: var(--shadow);
  position: relative;
  overflow: hidden;
}

.glass-panel::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: linear-gradient(180deg, var(--accent), transparent);
  box-shadow: 0 0 20px rgba(197,249,70,.25);
}

.glass-panel h2 {
  color: var(--text);
  font-size: clamp(2.2rem, 5vw, 3.6rem);
  font-weight: 900;
  letter-spacing: -.07em;
  text-transform: uppercase;
  margin: 0 0 30px;
}

.glass-panel h2 em {
  color: var(--accent);
  font-style: normal;
}

.glass-panel p {
  color: var(--muted);
  font-size: 1rem;
  font-weight: 400;
  line-height: 2;
  margin: 0 0 23px;
}

.glass-panel p:last-child {
  margin-bottom: 0;
}

.glass-panel strong {
  color: var(--accent);
}

/* REVEAL ANIMATION */

.hobby-js .reveal {
  opacity: 0;
  transform: translateY(35px);
  transition: opacity .8s var(--ease), transform .8s var(--ease);
}

.hobby-js .reveal.in {
  opacity: 1;
  transform: translateY(0);
}

/* 3D TILT */

.hobby-page [data-tilt] {
  transform-style: preserve-3d;
  transition: transform .2s ease;
}

/* RESPONSIVE */

@media(max-width:900px) {
  .gallery-grid {
    grid-template-columns: repeat(2, 1fr);
  }

  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media(max-width:768px) {
  .back-link {
    top: 85px;
  }

  .gallery-grid,
  .stats-grid {
    grid-template-columns: 1fr;
  }

  .gallery-card {
    max-width: 500px;
    width: 100%;
    margin: auto;
  }

  .hobby-hero {
    padding-top: 170px;
  }

  .hobby-orb {
    display: none;
  }
}

@media(prefers-reduced-motion:reduce) {
  .hobby-page *,
  .hobby-page *::before,
  .hobby-page *::after {
    animation: none !important;
    transition: none !important;
  }

  .hobby-js .reveal {
    opacity: 1;
    transform: none;
  }

  .cursor-glow {
    display: none;
  }
}
</style>

<!-- CURSOR GLOW -->
<div class="cursor-glow" id="hobbyCursorGlow"></div>

<main class="hobby-page">

  <!-- BACK BUTTON -->
  <a href="<?php echo esc_url(home_url('/friends/jay/')); ?>" class="back-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
      stroke="currentColor" stroke-width="2">
      <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Back to Jay
  </a>

  <!-- HERO -->
  <section class="hobby-hero">

    <div class="hobby-orb o1"></div>
    <div class="hobby-orb o2"></div>
    <div class="hobby-orb o3"></div>

    <div class="container">

      <div class="hobby-icon-large reveal" data-tilt="8">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path d="M20.57,14.86L22,13.43L20.57,12L17,15.57L8.43,7L12,3.43L10.57,2L9.14,3.43L7.71,2L5.57,4.14L4.14,2.71L2.71,4.14L4.14,5.57L2,7.71L3.43,9.14L2,10.57L3.43,12L7,8.43L15.57,17L12,20.57L13.43,22L14.86,20.57L16.29,22L18.43,19.86L19.86,21.29L21.29,19.86L19.86,18.43L22,16.29L20.57,14.86Z"/>
        </svg>
      </div>

      <span class="hero-label reveal">Lifestyle / Fitness</span>

      <h1 class="reveal">
        Home Workout
        <em>& Discipline.</em>
      </h1>

      <p class="desc reveal">
        Progress takes patience and dedication. Every workout is a step
        toward becoming a stronger, healthier version of myself.
        No gym required — just consistency, discipline, and determination.
      </p>

    </div>
  </section>

  <!-- STATS -->
  <section class="hobby-stats">
    <div class="container">

      <div class="stats-grid">

        <div class="stat-box reveal" data-tilt="5">
          <span class="num">4x</span>
          <span class="label">Weekly Routine</span>
        </div>

        <div class="stat-box reveal" data-tilt="5">
          <span class="num">Calis</span>
          <span class="label">Main Style</span>
        </div>

        <div class="stat-box reveal" data-tilt="5">
          <span class="num">Abs</span>
          <span class="label">Main Goal</span>
        </div>

      </div>
    </div>
  </section>

  <!-- QUOTE -->
  <section class="hobby-quote-section">
    <div class="container">

      <div class="hobby-quote-box reveal">
        <span class="quote-mark">“</span>

        <blockquote>
          <?php if (!empty($first_para)) : ?>
            <?php echo $first_para; ?>
          <?php else : ?>
            Progress takes patience and dedication.
            Every workout is a step toward becoming a
            <em>stronger, healthier version of myself.</em>
          <?php endif; ?>
        </blockquote>

      </div>
    </div>
  </section>

  <!-- WORKOUT GALLERY -->
  <section class="hobby-gallery">
    <div class="container">

      <div class="section-heading reveal">
        <span class="eyebrow">My Training Routine</span>
        <h2>Home Workout <em>Exercises.</em></h2>
      </div>

      <div class="gallery-grid">

        <!-- IMAGE 1: PUSH-UPS -->
        <div class="gallery-card reveal" data-tilt="5">

          <div class="gallery-item">
            <img
              src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/chessworkou.jpg'); ?>"
              alt="Push Up Exercise">
          </div>

          <div class="gallery-caption">
            <span class="number">01 / UPPER BODY</span>
            <h3>Push-Ups</h3>
            <p>
              Push-ups help me build upper-body strength by
              targeting my chest, shoulders, and triceps.
              I include them in my routine to improve strength
              and endurance.
            </p>
          </div>

        </div>

        <!-- IMAGE 2: ABDOMINAL WORKOUT -->
        <div class="gallery-card reveal" data-tilt="5">

          <div class="gallery-item">
            <img
              src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/absworkout.png'); ?>"
              alt="Abdominal Workout">
          </div>

          <div class="gallery-caption">
            <span class="number">02 / CORE TRAINING</span>
            <h3>Abdominal Workout</h3>
            <p>
              Core exercises help strengthen my abdominal muscles
              and improve stability. I practice different movements
              to develop my core and work toward my fitness goals.
            </p>
          </div>

        </div>

        <!-- IMAGE 3: BACK WORKOUT -->
        <div class="gallery-card reveal" data-tilt="5">

          <div class="gallery-item">
            <img
              src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/backworkout.jpg'); ?>"
              alt="Back Workout">
          </div>

          <div class="gallery-caption">
            <span class="number">03 / BACK TRAINING</span>
            <h3>Back Workout</h3>
            <p>
              Back exercises help improve my posture and strengthen
              my upper body. I focus on movements that develop my
              back muscles and support my overall fitness.
            </p>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- ABOUT MY WORKOUT -->
  <section class="hobby-content-section">
    <div class="container">

      <div class="glass-panel reveal">

        <h2>Why I <em>Love It.</em></h2>

        <p>
          Working out at home taught me that discipline is built
          in the small, quiet moments. No audience, just progress.
          It's not about having the perfect equipment or the biggest
          space. It's about showing up for yourself every day.
        </p>

        <p>
          I focus on pure <strong>calisthenics</strong> — push-ups,
          pull-ups, squats, and core exercises to build strength
          and work toward my fitness goals. No fancy equipment needed.
          The trick is progressive overload: adding reps, slowing down
          the tempo, and staying consistent four times a week.
        </p>

        <p>
          My goal isn't just to look good, but to feel strong and healthy.
          Cardiovascular health is just as important as building muscle.
          I mix in jump rope, shadow boxing, and high-intensity interval
          training (HIIT) to keep my body active and challenged.
        </p>

      </div>
    </div>
  </section>

</main>

<script>
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.add('hobby-js');

  var reduce = window.matchMedia(
    '(prefers-reduced-motion: reduce)'
  ).matches;

  var fine = window.matchMedia(
    '(hover: hover) and (pointer: fine)'
  ).matches;

  var desktop = window.matchMedia(
    '(min-width: 769px)'
  ).matches;

  var rich = fine && desktop && !reduce;

  var $ = function (selector, context) {
    return (context || document).querySelector(selector);
  };

  var $$ = function (selector, context) {
    return Array.prototype.slice.call(
      (context || document).querySelectorAll(selector)
    );
  };

  var lerp = function (a, b, t) {
    return a + (b - a) * t;
  };

  /* REVEAL ANIMATION */

  if ('IntersectionObserver' in window) {

    var observer = new IntersectionObserver(function (entries) {

      entries.forEach(function (entry) {

        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          observer.unobserve(entry.target);
        }

      });

    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -50px 0px'
    });

    $$('.reveal').forEach(function (element) {
      observer.observe(element);
    });

  } else {
    $$('.reveal').forEach(function (element) {
      element.classList.add('in');
    });
  }

  /* CURSOR GLOW */

  if (rich) {

    var glow = $('#hobbyCursorGlow');

    var mouseX = window.innerWidth / 2;
    var mouseY = window.innerHeight / 2;

    var currentX = mouseX;
    var currentY = mouseY;

    document.addEventListener('pointermove', function (event) {
      mouseX = event.clientX;
      mouseY = event.clientY;
    });

    (function glowLoop() {

      if (glow) {

        currentX = lerp(currentX, mouseX, 0.08);
        currentY = lerp(currentY, mouseY, 0.08);

        glow.style.transform =
          'translate3d(' +
          (currentX - 190) + 'px,' +
          (currentY - 190) + 'px,0)';

      }

      requestAnimationFrame(glowLoop);

    })();

  }

  /* 3D TILT EFFECT */

  if (rich) {

    $$('[data-tilt]').forEach(function (element) {

      var maxTilt = parseFloat(
        element.getAttribute('data-tilt')
      ) || 5;

      element.addEventListener('pointermove', function (event) {

        var rect = element.getBoundingClientRect();

        var x = (event.clientX - rect.left) / rect.width;
        var y = (event.clientY - rect.top) / rect.height;

        var rotateY = (x - 0.5) * maxTilt * 2;
        var rotateX = -(y - 0.5) * maxTilt * 2;

        element.style.transform =
          'perspective(1000px) rotateX(' +
          rotateX + 'deg) rotateY(' +
          rotateY + 'deg) translateY(-5px)';

      });

      element.addEventListener('pointerleave', function () {
        element.style.transform = '';
      });

    });

  }

})();
</script>

<?php get_footer(); ?>
