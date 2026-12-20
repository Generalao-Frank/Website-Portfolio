```php
<?php
/**
 * Template Name: Hobby - Dancing - Kim
 * Template Post Type: page
 * Cinematic 3D Aesthetic Edition — Dancing
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Dancing is one of my favorite ways to enjoy my free time and express myself. I love moving with the rhythm, learning different dance steps, and enjoying the energy that music brings. It allows me to have fun, stay active, and express my personality through movement.';
}
?>

<style>
.hobby-dancing {
    --black: #11100f;
    --dark: #1b1916;
    --card: #25211c;
    --gold: #d4ad68;
    --gold-light: #f0d49d;
    --white: #f7f3eb;
    --muted: #b4aa9b;

    background: var(--black);
    color: var(--white);
    overflow: hidden;
    font-family: 'Inter', sans-serif;
}

.hobby-dancing * {
    box-sizing: border-box;
}

.hobby-dancing .dancing-hero {
    min-height: 700px;
    padding: 100px 8%;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 65px;
    position: relative;
    background:
        radial-gradient(circle at 15% 25%, rgba(212,173,104,.13), transparent 32%),
        linear-gradient(120deg, #11100f, #201b16);
}

.hobby-dancing .eyebrow {
    color: var(--gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-dancing h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 25px 0;
    font-weight: 500;
}

.hobby-dancing h1 span {
    color: var(--gold);
    font-style: italic;
}

.hobby-dancing .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 520px;
}

.hobby-dancing .hero-image {
    height: 510px;
    position: relative;
    border-radius: 180px 18px 180px 18px;
    overflow: hidden;
    border: 1px solid rgba(212,173,104,.35);
    box-shadow: 20px 25px 65px rgba(0,0,0,.5);
    transform: rotate(2deg);
}

.hobby-dancing .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-dancing .floating-symbol {
    position: absolute;
    font-size: 48px;
    color: var(--gold);
    animation: dancingFloat 4s ease-in-out infinite;
    pointer-events: none;
}

.hobby-dancing .symbol-one {
    top: 13%;
    right: 8%;
}

.hobby-dancing .symbol-two {
    bottom: 13%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes dancingFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-18px) rotate(8deg); }
}

.hobby-dancing .section {
    padding: 100px 8%;
}

.hobby-dancing .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-dancing .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-dancing .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-dancing .gold-line {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto;
}

.hobby-dancing .dancing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-dancing .dancing-card {
    background: linear-gradient(145deg, #29251f, #191714);
    padding: 38px 30px;
    border: 1px solid rgba(212,173,104,.16);
    border-radius: 18px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.hobby-dancing .dancing-card:hover {
    transform: translateY(-12px) perspective(800px) rotateX(3deg);
    border-color: rgba(212,173,104,.55);
    box-shadow: 0 25px 50px rgba(0,0,0,.35);
}

.hobby-dancing .card-icon {
    font-size: 40px;
    margin-bottom: 20px;
}

.hobby-dancing .dancing-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-dancing .dancing-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-dancing .quote-section {
    background:
        radial-gradient(circle at center, rgba(212,173,104,.12), transparent 60%),
        #1b1916;
    text-align: center;
    padding: 110px 12%;
    border-top: 1px solid rgba(212,173,104,.12);
    border-bottom: 1px solid rgba(212,173,104,.12);
}

.hobby-dancing .quote-mark {
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 80px;
    line-height: .7;
}

.hobby-dancing .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-dancing .experience-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-dancing .experience-card {
    padding: 30px;
    background: var(--card);
    border-left: 3px solid var(--gold);
    border-radius: 0 15px 15px 0;
    transition: .3s;
}

.hobby-dancing .experience-card:hover {
    transform: translateX(8px);
    background: #302a22;
}

.hobby-dancing .experience-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-dancing .experience-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-dancing .dance-section {
    padding: 90px 8%;
    background: linear-gradient(135deg, #201b16, #11100f);
}

.hobby-dancing .dance-box {
    max-width: 850px;
    margin: auto;
    text-align: center;
    padding: 60px 40px;
    border: 1px solid rgba(212,173,104,.3);
    border-radius: 20px;
    background: rgba(255,255,255,.025);
    box-shadow: 0 20px 70px rgba(0,0,0,.3);
}

.hobby-dancing .dance-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(32px, 4vw, 50px);
    margin: 20px 0;
}

.hobby-dancing .dance-box h2 span {
    color: var(--gold);
}

.hobby-dancing .dance-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-dancing .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(255,255,255,.08);
}

.hobby-dancing .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-dancing .back-link:hover {
    gap: 20px;
    color: var(--gold-light);
}

.hobby-dancing .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-dancing .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-dancing .dancing-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-dancing .hero-image {
        height: 420px;
    }

    .hobby-dancing .dancing-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-dancing .section {
        padding: 70px 6%;
    }

    .hobby-dancing .dancing-hero {
        padding: 65px 6%;
    }

    .hobby-dancing .hero-image {
        height: 340px;
    }

    .hobby-dancing .experience-grid {
        grid-template-columns: 1fr;
    }

    .hobby-dancing .dance-box {
        padding: 40px 22px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .hobby-dancing *,
    .hobby-dancing *::before,
    .hobby-dancing *::after {
        animation: none !important;
        transition: none !important;
    }

    .hobby-dancing .reveal {
        opacity: 1;
        transform: none;
    }
}
</style>

<main class="hobby-dancing">

    <!-- HERO SECTION -->
    <section class="dancing-hero">

        <div class="hero-copy reveal">
            <span class="eyebrow">Kim's Personal Hobby</span>

            <h1>Move with <span>Grace.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/kim-dancing.jpg')); ?>"
                alt="Kim's Dancing Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-symbol symbol-one">✦</span>
        <span class="floating-symbol symbol-two">♫</span>

    </section>

    <!-- WHY I LOVE DANCING -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Passion for Movement</span>
            <h2>Why I Love Dancing</h2>
            <div class="gold-line"></div>
            <p>Every movement has a rhythm, and every dance brings its own energy.</p>
        </div>

        <div class="dancing-grid">

            <article class="dancing-card reveal">
                <div class="card-icon">💃</div>
                <h3>Self-Expression</h3>
                <p>
                    Dancing gives me a way to express my personality,
                    emotions, and creativity through movement.
                    It allows me to show how I feel without needing words.
                </p>
            </article>

            <article class="dancing-card reveal">
                <div class="card-icon">🎶</div>
                <h3>Love for Rhythm</h3>
                <p>
                    I enjoy moving along with music and following
                    different beats and melodies. The rhythm makes
                    every moment more exciting and enjoyable.
                </p>
            </article>

            <article class="dancing-card reveal">
                <div class="card-icon">✨</div>
                <h3>Fun and Confidence</h3>
                <p>
                    Dancing helps me feel more confident and comfortable
                    expressing myself. It is also a fun way to stay active
                    and enjoy my free time.
                </p>
            </article>

        </div>

    </section>

    <!-- QUOTE SECTION -->
    <section class="quote-section">
        <div class="quote-mark">“</div>

        <blockquote>
            Dance is the hidden language of the soul, where every movement tells a story.
        </blockquote>

        <span class="eyebrow">Feel the Rhythm</span>
    </section>

    <!-- DANCING EXPERIENCE -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Dancing Moments</span>
            <h2>The Joy of Dancing</h2>
            <div class="gold-line"></div>
            <p>Simple moments that make dancing a special part of my life.</p>
        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">
                <h3>01. Enjoying the Music</h3>
                <p>
                    I enjoy listening to songs with interesting beats
                    and rhythms that make me want to move and dance.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>02. Learning New Moves</h3>
                <p>
                    Learning different dance steps gives me a chance
                    to explore new movements and improve my coordination.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>03. Following the Rhythm</h3>
                <p>
                    I enjoy matching my movements to the beat of the music
                    and finding the right flow for every song.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>04. Enjoying Every Moment</h3>
                <p>
                    Whether I am dancing alone or with others,
                    I appreciate the happiness and positive energy
                    that dancing brings.
                </p>
            </article>

        </div>

    </section>

    <!-- DANCE SECTION -->
    <section class="dance-section">

        <div class="dance-box reveal">
            <span class="eyebrow">A Personal Expression</span>

            <h2>One Rhythm. <span>Endless Moves.</span></h2>

            <p>
                Dancing is more than just moving to music.
                It is a way for me to express myself, enjoy the rhythm,
                and create happy moments. Every beat brings energy,
                every movement tells a story, and every dance gives
                me another reason to enjoy life.
            </p>
        </div>

    </section>

    <!-- BACK TO PROFILE -->
    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/kim/')); ?>"
           class="back-link">
            ← Back to Kim Profile
        </a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = document.querySelectorAll('.hobby-dancing .reveal');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        items.forEach(function (item) {
            item.classList.add('visible');
        });
    }

});
</script>

<?php get_footer(); ?>
```