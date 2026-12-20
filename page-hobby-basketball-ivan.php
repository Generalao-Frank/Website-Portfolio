
<?php
/**
 * Template Name: Hobby - Basketball - Ivan
 * Template Post Type: page
 * Basketball Edition — Ivan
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
html, body {
    overflow-x: hidden;
    max-width: 100vw;
    scroll-behavior: smooth;
}

.hobby-basketball {
    --ivory:#F7F4EC;
    --paper:#FBFAF5;
    --ink:#14120E;
    --ink-3:#4A443A;
    --gold:#A8874E;
    --gold-2:#C4A566;
    --line:rgba(168,135,78,.16);
    --muted:#7A7266;
    --serif:'Fraunces',Georgia,serif;
    --sans:'Inter',system-ui,sans-serif;
    --ease:cubic-bezier(.22,.8,.2,1);
    --shadow-1:0 8px 24px -8px rgba(20,18,14,.12),
               0 20px 40px -20px rgba(20,18,14,.18);
    --shadow-2:0 16px 40px -10px rgba(20,18,14,.18),
               0 40px 80px -40px rgba(20,18,14,.24);

    background:var(--ivory);
    color:var(--ink);
    font-family:var(--sans);
    min-height:100vh;
    position:relative;
    -webkit-font-smoothing:antialiased;
}

.hobby-basketball::before {
    content:"";
    position:fixed;
    inset:0;
    pointer-events:none;
    z-index:0;
    background:
      radial-gradient(800px 600px at 15% 5%,rgba(196,165,102,.10),transparent 70%),
      radial-gradient(600px 500px at 85% 10%,rgba(212,188,139,.10),transparent 70%);
}

.basketball-bg {
    position:fixed;
    inset:-20%;
    pointer-events:none;
    z-index:0;
    background-image:
      linear-gradient(45deg,rgba(168,135,78,.04) 25%,transparent 25%),
      linear-gradient(-45deg,rgba(168,135,78,.04) 25%,transparent 25%);
    background-size:120px 120px;
}

.basketball-symbol {
    position:absolute;
    color:var(--gold);
    opacity:.06;
    font-size:9rem;
    pointer-events:none;
    animation:floatBall 15s infinite ease-in-out;
}

.bb-1 {top:10%;left:5%;}
.bb-2 {top:35%;right:8%;font-size:11rem;}
.bb-3 {bottom:20%;left:10%;}

@keyframes floatBall {
    0%,100% {transform:translateY(0) rotate(0);}
    50% {transform:translateY(-30px) rotate(15deg);}
}

.read-progress {
    position:fixed;
    top:0;
    left:0;
    height:3px;
    width:0%;
    background:linear-gradient(90deg,#8f6f3a,var(--gold),var(--gold-2));
    z-index:9999;
}

.cursor-glow {
    position:fixed;
    width:400px;
    height:400px;
    border-radius:50%;
    background:radial-gradient(circle,rgba(168,135,78,.10),transparent 70%);
    pointer-events:none;
    z-index:1;
    transform:translate(-50%,-50%);
}

.container {
    max-width:1200px;
    margin:0 auto;
    padding:0 clamp(24px,6vw,96px);
    position:relative;
    z-index:2;
}

.back-link {
    display:inline-flex;
    align-items:center;
    gap:12px;
    margin-top:140px;
    font-size:.76rem;
    font-weight:600;
    letter-spacing:.14em;
    text-transform:uppercase;
    color:var(--ink);
    text-decoration:none;
    padding:14px 22px;
    background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.7));
    border:1px solid rgba(168,135,78,.2);
    border-radius:12px;
    box-shadow:var(--shadow-1);
    transition:all .4s var(--ease);
}

.back-link::before {
    content:"←";
    font-size:1.1rem;
}

.back-link:hover {
    color:var(--gold);
    transform:translateY(-3px);
    border-color:rgba(168,135,78,.45);
}

.hobby-hero {
    padding:clamp(40px,6vw,72px) 0 100px;
    text-align:center;
}

.icon-wrapper {
    width:120px;
    height:120px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 32px;
    border-radius:50%;
    color:var(--gold);
    background:rgba(255,255,255,.6);
    border:1px solid rgba(168,135,78,.3);
    box-shadow:0 10px 30px -10px rgba(168,135,78,.3);
    animation:floatIcon 4s ease-in-out infinite;
}

.icon-wrapper svg {
    width:60px;
    height:60px;
}

@keyframes floatIcon {
    0%,100% {transform:translateY(0);}
    50% {transform:translateY(-10px);}
}

.kicker {
    display:inline-block;
    padding:10px 18px;
    margin-bottom:24px;
    border-radius:999px;
    font-size:.7rem;
    font-weight:600;
    letter-spacing:.22em;
    text-transform:uppercase;
    color:var(--gold);
    background:rgba(255,255,255,.8);
    border:1px solid rgba(168,135,78,.22);
}

.hobby-hero h1 {
    font-family:var(--serif);
    font-weight:300;
    font-size:clamp(3.5rem,8vw,6.5rem);
    line-height:1.05;
    margin:0;
}

.hobby-hero h1 em,
.section-title em,
.content-card h2 em {
    font-style:italic;
    background:linear-gradient(135deg,#8f6f3a,var(--gold),var(--gold-2));
    -webkit-background-clip:text;
    background-clip:text;
    -webkit-text-fill-color:transparent;
}

.hero-image-frame {
    position:relative;
    width:100%;
    max-width:850px;
    margin:56px auto 0;
    border-radius:24px;
    overflow:hidden;
    border:1px solid rgba(255,255,255,.8);
    box-shadow:var(--shadow-2);
    transition:transform .6s var(--ease);
}

.hero-image-frame:hover {
    transform:translateY(-6px) scale(1.02);
}

.hero-image-frame img {
    width:100%;
    height:auto;
    display:block;
    filter:grayscale(10%) contrast(1.05);
    transition:transform .8s;
}

.hero-image-frame:hover img {
    transform:scale(1.04);
    filter:grayscale(0%);
}

.hobby-quote {
    font-family:var(--serif);
    font-size:clamp(1.4rem,3vw,2.2rem);
    line-height:1.5;
    text-align:center;
    margin:0 auto 100px;
    max-width:900px;
    padding:40px 20px;
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
    font-style:italic;
}

.hobby-quote em {color:var(--gold);}

.marquee-section {
    padding:24px 0;
    background:rgba(255,255,255,.4);
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
    overflow:hidden;
    margin-bottom:100px;
}

.marquee-track {
    display:flex;
    gap:48px;
    white-space:nowrap;
    width:max-content;
    animation:marquee 30s linear infinite;
}

.marquee-track span {
    font-family:var(--serif);
    font-style:italic;
    font-size:1.2rem;
    color:var(--gold);
}

.marquee-track span::after {
    content:"🏀";
    margin-left:48px;
}

@keyframes marquee {
    to {transform:translateX(-50%);}
}

.content-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
    margin-bottom:100px;
}

.content-card {
    padding:clamp(32px,4vw,48px) clamp(24px,3vw,32px);
    border-radius:24px;
    background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));
    border:1px solid rgba(255,255,255,.7);
    box-shadow:var(--shadow-1);
    transition:transform .5s var(--ease),box-shadow .5s;
    position:relative;
}

.content-card::before {
    content:"";
    position:absolute;
    left:0;
    top:32px;
    bottom:32px;
    width:3px;
    background:linear-gradient(to bottom,var(--gold),var(--gold-2));
}

.content-card:hover {
    box-shadow:var(--shadow-2);
}

.content-card h2 {
    font-family:var(--serif);
    font-weight:300;
    font-size:clamp(1.6rem,3vw,2rem);
    margin:0 0 20px;
    padding-left:16px;
}

.hobby-content {
    font-size:.95rem;
    line-height:1.85;
    color:var(--ink-3);
    padding-left:16px;
    font-weight:300;
}

.hobby-content p {margin:0 0 16px;}

.timeline-section {margin-bottom:100px;}

.section-title {
    font-family:var(--serif);
    font-weight:300;
    font-size:clamp(2rem,4vw,3rem);
    text-align:center;
    margin:0 0 40px;
}

.horizontal-scroll {
    display:flex;
    gap:24px;
    overflow-x:auto;
    padding-bottom:24px;
    scroll-snap-type:x mandatory;
}

.timeline-card {
    flex:0 0 320px;
    scroll-snap-align:start;
    padding:32px;
    border-radius:20px;
    background:linear-gradient(180deg,rgba(255,255,255,.95),rgba(247,244,236,.7));
    border:1px solid rgba(255,255,255,.8);
    box-shadow:var(--shadow-1);
    transition:transform .4s;
}

.timeline-card:hover {
    transform:translateY(-5px);
    box-shadow:var(--shadow-2);
}

.timeline-year {
    display:block;
    font-family:var(--serif);
    font-size:2rem;
    font-style:italic;
    color:var(--gold);
    margin-bottom:12px;
}

.timeline-card h4 {
    font-family:var(--serif);
    font-size:1.2rem;
    margin:0 0 12px;
}

.timeline-card p {
    font-size:.9rem;
    line-height:1.7;
    color:var(--ink-3);
    margin:0;
}

.faq-section {
    margin:0 auto 120px;
    max-width:800px;
}

details.glass-accordion {
    border-radius:20px;
    background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));
    border:1px solid rgba(255,255,255,.7);
    box-shadow:var(--shadow-1);
    margin-bottom:16px;
    overflow:hidden;
}

details.glass-accordion summary {
    padding:24px 32px;
    cursor:pointer;
    font-family:var(--serif);
    font-size:1.2rem;
    list-style:none;
    display:flex;
    justify-content:space-between;
}

details.glass-accordion summary::-webkit-details-marker {
    display:none;
}

details.glass-accordion summary::after {
    content:"+";
    color:var(--gold);
    font-size:1.5rem;
}

details.glass-accordion[open] summary::after {
    content:"−";
}

.accordion-body {
    padding:0 32px 32px;
    font-size:.95rem;
    line-height:1.8;
    color:var(--ink-3);
}

.hobby-stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:24px;
    padding-bottom:120px;
}

.stat-box {
    padding:48px 32px;
    text-align:center;
    border-radius:24px;
    background:linear-gradient(180deg,rgba(255,255,255,.9),rgba(247,244,236,.65));
    border:1px solid rgba(255,255,255,.7);
    box-shadow:var(--shadow-1);
    transition:transform .5s,box-shadow .5s;
}

.stat-box:hover {
    transform:translateY(-6px);
    box-shadow:var(--shadow-2);
}

.stat-icon {
    font-size:2.5rem;
    display:block;
    margin-bottom:20px;
}

.stat-box .label {
    display:block;
    font-size:.74rem;
    font-weight:600;
    letter-spacing:.18em;
    text-transform:uppercase;
    color:var(--muted);
    margin-bottom:12px;
}

.stat-box .value {
    font-family:var(--serif);
    font-size:1.5rem;
}

.reveal {
    opacity:0;
    transform:translateY(30px);
    transition:opacity 1s,transform 1s;
}

.reveal.in {
    opacity:1;
    transform:translateY(0);
}

@media(max-width:1024px) {
    .content-grid {grid-template-columns:repeat(2,1fr);}
    .hobby-stats {grid-template-columns:repeat(2,1fr);}
}

@media(max-width:768px) {
    .content-grid,.hobby-stats {grid-template-columns:1fr;}
    .content-card::before {display:none;}
    .content-card h2,.hobby-content {padding-left:0;}
    .basketball-symbol,.cursor-glow {display:none;}
}

@media(prefers-reduced-motion:reduce) {
    .hobby-basketball *,
    .hobby-basketball *::before,
    .hobby-basketball *::after {
        animation:none!important;
        transition:none!important;
    }
    .reveal {opacity:1;transform:none;}
}
</style>

<div class="read-progress" id="readProgress"></div>
<div class="cursor-glow" id="cursorGlow"></div>
<div class="basketball-bg" id="basketballBg"></div>

<main class="hobby-basketball">

    <span class="basketball-symbol bb-1">🏀</span>
    <span class="basketball-symbol bb-2">🏀</span>
    <span class="basketball-symbol bb-3">🏀</span>

    <div class="container">

        <!-- BACK TO IVAN: PRESERVED -->
        <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link">Back to Ivan</a>

        <!-- HERO SECTION -->
        <section class="hobby-hero">

            <div class="icon-wrapper">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M3.5 8.5c5 1 10 6 12 12"/>
                    <path d="M20.5 8.5c-5 1-10 6-12 12"/>
                    <path d="M12 3v18M3 12h18"/>
                </svg>
            </div>

            <p class="kicker">Passion • Discipline • Teamwork</p>

            <h1 class="reveal">
                Basketball <em>& Beyond.</em>
            </h1>

            <div class="hero-image-frame reveal" data-tilt>
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/ivan-basketball.jpg'); ?>"
                    alt="Ivan's Basketball Hobby"
                >
            </div>

        </section>

        <!-- DYNAMIC QUOTE -->
        <blockquote class="hobby-quote reveal">
            <?php if (!empty($first_para)) : ?>
                <?php echo $first_para; ?>
            <?php else : ?>
                “Basketball is more than just a game. It is about
                <em>passion, hard work, teamwork, and never giving up.</em>”
            <?php endif; ?>
        </blockquote>

    </div>

    <!-- MARQUEE -->
    <div class="marquee-section reveal">
        <div class="marquee-track">
            <span>Play with Passion</span>
            <span>Trust the Team</span>
            <span>Never Stop Improving</span>
            <span>One More Shot</span>
            <span>Game Day</span>
            <span>Play with Passion</span>
            <span>Trust the Team</span>
            <span>Never Stop Improving</span>
            <span>One More Shot</span>
            <span>Game Day</span>
        </div>
    </div>

    <div class="container">

        <!-- CONTENT CARDS -->
        <section class="content-grid">

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Passion.</em></h2>
                <div class="hobby-content">
                    <p>Basketball is one of the activities I enjoy because it gives me excitement and allows me to express myself through the game.</p>
                    <p>Every time I step onto the court, I get the chance to enjoy the moment, challenge myself, and improve my skills.</p>
                </div>
            </div>

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Game.</em></h2>
                <div class="hobby-content">
                    <p>For me, basketball is not only about scoring points. It also requires focus, good decisions, teamwork, and discipline.</p>
                    <p>Every pass, defense, and shot contributes to the team's performance.</p>
                </div>
            </div>

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Lessons.</em></h2>
                <div class="hobby-content">
                    <p>Basketball teaches me to stay determined even when the game becomes difficult.</p>
                    <p>It reminds me that mistakes are part of learning and that success comes from practice, patience, and cooperation.</p>
                </div>
            </div>

        </section>

        <!-- BASKETBALL JOURNEY -->
        <section class="timeline-section reveal">
            <h2 class="section-title">My Basketball <em>Journey.</em></h2>

            <div class="horizontal-scroll">

                <div class="timeline-card">
                    <span class="timeline-year">01</span>
                    <h4>Discovering Basketball</h4>
                    <p>My interest in basketball started with the enjoyment of watching and playing the game.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">02</span>
                    <h4>Learning the Basics</h4>
                    <p>I started learning basic basketball skills such as dribbling, passing, shooting, and defending.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">03</span>
                    <h4>Improving My Skills</h4>
                    <p>Through playing and practicing, I continue to develop my confidence and understanding of the game.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">04</span>
                    <h4>Enjoying Every Game</h4>
                    <p>Whether winning or losing, every game gives me an opportunity to learn and enjoy basketball.</p>
                </div>

            </div>
        </section>

        <!-- FAQ -->
        <section class="faq-section reveal">

            <h2 class="section-title">Basketball <em>Thoughts.</em></h2>

            <details class="glass-accordion">
                <summary>Why do you enjoy playing basketball?</summary>
                <div class="accordion-body">
                    <p>I enjoy basketball because it is exciting, challenging, and a great way to spend time with other people. It also helps me stay active and motivated.</p>
                </div>
            </details>

            <details class="glass-accordion">
                <summary>What does basketball teach you?</summary>
                <div class="accordion-body">
                    <p>It teaches me teamwork, discipline, patience, confidence, and the importance of not giving up when things become difficult.</p>
                </div>
            </details>

            <details class="glass-accordion">
                <summary>What do you enjoy most about the game?</summary>
                <div class="accordion-body">
                    <p>I enjoy the experience of playing with others, making good plays, improving my skills, and creating memorable moments on the court.</p>
                </div>
            </details>

        </section>

        <!-- STATS -->
        <section class="hobby-stats reveal">

            <div class="stat-box" data-tilt>
                <span class="stat-icon">🏀</span>
                <span class="label">Favorite Hobby</span>
                <div class="value">Basketball</div>
            </div>

            <div class="stat-box" data-tilt>
                <span class="stat-icon">🤝</span>
                <span class="label">Core Value</span>
                <div class="value">Teamwork</div>
            </div>

            <div class="stat-box" data-tilt>
                <span class="stat-icon">🔥</span>
                <span class="label">Game Mindset</span>
                <div class="value">Never Give Up</div>
            </div>

        </section>

    </div>
</main>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isDesktop = window.matchMedia('(min-width: 769px)').matches;

    // Reveal animation
    const reveals = document.querySelectorAll('.hobby-basketball .reveal');

    if ('IntersectionObserver' in window && !reduceMotion) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    observer.unobserve(entry.target);
                }
            });
        }, {threshold:0.1});

        reveals.forEach(item => observer.observe(item));
    } else {
        reveals.forEach(item => item.classList.add('in'));
    }

    // Reading progress
    const progressBar = document.getElementById('readProgress');

    if (progressBar) {
        window.addEventListener('scroll', () => {
            const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

            progressBar.style.width =
                (scrollHeight > 0 ? scrollTop / scrollHeight * 100 : 0) + '%';
        }, {passive:true});
    }

    // Cursor glow and background movement
    const cursorGlow = document.getElementById('cursorGlow');
    const bg = document.getElementById('basketballBg');

    if (isDesktop && !reduceMotion) {
        document.addEventListener('mousemove', (e) => {
            if (cursorGlow) {
                cursorGlow.style.left = e.clientX + 'px';
                cursorGlow.style.top = e.clientY + 'px';
            }

            if (bg) {
                const x = (e.clientX / window.innerWidth - 0.5) * 20;
                const y = (e.clientY / window.innerHeight - 0.5) * 20;
                bg.style.transform = `translate(${x}px, ${y}px)`;
            }
        }, {passive:true});
    }

    // 3D tilt
    if (isDesktop && !reduceMotion) {
        document.querySelectorAll('.hobby-basketball [data-tilt]').forEach(card => {
            card.addEventListener('mousemove', e => {
                const r = card.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;

                card.style.transform =
                    `perspective(1000px) rotateY(${x * 5}deg) rotateX(${-y * 5}deg) translateY(-4px)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });
    }

});
</script>

<?php get_footer(); ?>
