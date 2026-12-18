```php
<?php
/**
 * Template Name: Hobby - Singing - Kim
 * Template Post Type: page
 * Cinematic 3D Aesthetic Edition — Singing
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Singing is one of my favorite ways to express myself and enjoy my free time. I love listening to melodies, practicing songs, and expressing different emotions through music. It gives me a chance to relax, have fun, and share a little part of myself through every song.';
}
?>

<style>
.hobby-singing {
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

.hobby-singing * {
    box-sizing: border-box;
}

.hobby-singing .singing-hero {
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

.hobby-singing .eyebrow {
    color: var(--gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-singing h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 25px 0;
    font-weight: 500;
}

.hobby-singing h1 span {
    color: var(--gold);
    font-style: italic;
}

.hobby-singing .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 520px;
}

.hobby-singing .hero-image {
    height: 510px;
    position: relative;
    border-radius: 180px 18px 180px 18px;
    overflow: hidden;
    border: 1px solid rgba(212,173,104,.35);
    box-shadow: 20px 25px 65px rgba(0,0,0,.5);
    transform: rotate(2deg);
}

.hobby-singing .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-singing .floating-symbol {
    position: absolute;
    font-size: 48px;
    color: var(--gold);
    animation: singingFloat 4s ease-in-out infinite;
    pointer-events: none;
}

.hobby-singing .symbol-one {
    top: 13%;
    right: 8%;
}

.hobby-singing .symbol-two {
    bottom: 13%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes singingFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-18px) rotate(8deg); }
}

.hobby-singing .section {
    padding: 100px 8%;
}

.hobby-singing .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-singing .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-singing .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-singing .gold-line {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto;
}

.hobby-singing .singing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-singing .singing-card {
    background: linear-gradient(145deg, #29251f, #191714);
    padding: 38px 30px;
    border: 1px solid rgba(212,173,104,.16);
    border-radius: 18px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.hobby-singing .singing-card:hover {
    transform: translateY(-12px) perspective(800px) rotateX(3deg);
    border-color: rgba(212,173,104,.55);
    box-shadow: 0 25px 50px rgba(0,0,0,.35);
}

.hobby-singing .card-icon {
    font-size: 40px;
    margin-bottom: 20px;
}

.hobby-singing .singing-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-singing .singing-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-singing .quote-section {
    background:
        radial-gradient(circle at center, rgba(212,173,104,.12), transparent 60%),
        #1b1916;
    text-align: center;
    padding: 110px 12%;
    border-top: 1px solid rgba(212,173,104,.12);
    border-bottom: 1px solid rgba(212,173,104,.12);
}

.hobby-singing .quote-mark {
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 80px;
    line-height: .7;
}

.hobby-singing .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-singing .experience-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-singing .experience-card {
    padding: 30px;
    background: var(--card);
    border-left: 3px solid var(--gold);
    border-radius: 0 15px 15px 0;
    transition: .3s;
}

.hobby-singing .experience-card:hover {
    transform: translateX(8px);
    background: #302a22;
}

.hobby-singing .experience-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-singing .experience-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-singing .music-section {
    padding: 90px 8%;
    background: linear-gradient(135deg, #201b16, #11100f);
}

.hobby-singing .music-box {
    max-width: 850px;
    margin: auto;
    text-align: center;
    padding: 60px 40px;
    border: 1px solid rgba(212,173,104,.3);
    border-radius: 20px;
    background: rgba(255,255,255,.025);
    box-shadow: 0 20px 70px rgba(0,0,0,.3);
}

.hobby-singing .music-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(32px, 4vw, 50px);
    margin: 20px 0;
}

.hobby-singing .music-box h2 span {
    color: var(--gold);
}

.hobby-singing .music-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-singing .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(255,255,255,.08);
}

.hobby-singing .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-singing .back-link:hover {
    gap: 20px;
    color: var(--gold-light);
}

.hobby-singing .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-singing .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-singing .singing-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-singing .hero-image {
        height: 420px;
    }

    .hobby-singing .singing-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-singing .section {
        padding: 70px 6%;
    }

    .hobby-singing .singing-hero {
        padding: 65px 6%;
    }

    .hobby-singing .hero-image {
        height: 340px;
    }

    .hobby-singing .experience-grid {
        grid-template-columns: 1fr;
    }

    .hobby-singing .music-box {
        padding: 40px 22px;
    }
}

@media(prefers-reduced-motion: reduce) {
    .hobby-singing *,
    .hobby-singing *::before,
    .hobby-singing *::after {
        animation: none !important;
        transition: none !important;
    }

    .hobby-singing .reveal {
        opacity: 1;
        transform: none;
    }
}
</style>

<main class="hobby-singing">

    <!-- HERO SECTION -->
    <section class="singing-hero">

        <div class="hero-copy reveal">
            <span class="eyebrow">Kim's Personal Hobby</span>

            <h1>Melodies of <span>Me.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/kim-singing.jpg')); ?>"
                alt="Kim's Singing Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-symbol symbol-one">♫</span>
        <span class="floating-symbol symbol-two">♪</span>

    </section>

    <!-- WHY I LOVE SINGING -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Love for Music</span>
            <h2>Why I Love Singing</h2>
            <div class="gold-line"></div>
            <p>Every melody brings a feeling, and every song tells a story.</p>
        </div>

        <div class="singing-grid">

            <article class="singing-card reveal">
                <div class="card-icon">🎤</div>
                <h3>Self-Expression</h3>
                <p>
                    Singing gives me a way to express my thoughts and emotions
                    through music. It allows me to share feelings that
                    sometimes are difficult to explain with words.
                </p>
            </article>

            <article class="singing-card reveal">
                <div class="card-icon">🎵</div>
                <h3>Love for Music</h3>
                <p>
                    I enjoy discovering melodies and singing songs that I like.
                    Music makes ordinary moments more enjoyable and memorable.
                </p>
            </article>

            <article class="singing-card reveal">
                <div class="card-icon">✨</div>
                <h3>Confidence</h3>
                <p>
                    Singing helps me become more comfortable expressing myself.
                    It gives me the confidence to enjoy my voice and appreciate
                    what I can do.
                </p>
            </article>

        </div>

    </section>

    <!-- QUOTE SECTION -->
    <section class="quote-section">
        <div class="quote-mark">“</div>

        <blockquote>
            Music speaks when words cannot, and singing gives every feeling a voice.
        </blockquote>

        <span class="eyebrow">Let the Music Speak</span>
    </section>

    <!-- SINGING EXPERIENCE -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Musical Moments</span>
            <h2>The Joy of Singing</h2>
            <div class="gold-line"></div>
            <p>Small moments that make singing a special part of my life.</p>
        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">
                <h3>01. Choosing Favorite Songs</h3>
                <p>
                    I enjoy choosing songs that match my mood and
                    listening to melodies that I find meaningful.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>02. Singing Along</h3>
                <p>
                    Singing along with my favorite songs makes
                    listening to music more fun and entertaining.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>03. Learning the Lyrics</h3>
                <p>
                    I enjoy learning song lyrics and following
                    the rhythm and melody of each song.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>04. Enjoying the Moment</h3>
                <p>
                    Whether I am singing alone or with others,
                    I appreciate the happiness and relaxation
                    that music brings.
                </p>
            </article>

        </div>

    </section>

    <!-- MUSIC SECTION -->
    <section class="music-section">

        <div class="music-box reveal">
            <span class="eyebrow">A Personal Expression</span>

            <h2>One Voice. <span>Endless Melodies.</span></h2>

            <p>
                Singing is more than just making music. It is a simple
                way for me to express myself, enjoy my free time, and
                connect with the songs I love. Every melody brings
                its own feeling, and every song gives me another
                reason to appreciate music.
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

    const items = document.querySelectorAll('.hobby-singing .reveal');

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