```php
<?php
/**
 * Template Name: Hobby - Singing - Ivan
 * Template Post Type: page
 * Elegant 3D Aesthetic Edition — Singing
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Singing is one of the ways I express myself, enjoy music, and share my emotions through every melody.';
}
?>

<style>
.hobby-singing {
    --cream: #f7f3e9;
    --paper: #fffdf7;
    --gold: #bd9652;
    --dark-gold: #80602d;
    --ink: #25231f;
    --muted: #777168;

    background: var(--cream);
    color: var(--ink);
    overflow: hidden;
    font-family: 'Inter', sans-serif;
}

.hobby-singing * {
    box-sizing: border-box;
}

.hobby-singing .music-hero {
    min-height: 680px;
    padding: 100px 8%;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 60px;
    position: relative;
}

.hobby-singing .eyebrow {
    color: var(--dark-gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-singing h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 22px 0;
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
    max-width: 510px;
}

.hobby-singing .hero-image {
    position: relative;
    height: 490px;
    border-radius: 220px 220px 18px 18px;
    overflow: hidden;
    box-shadow: 25px 30px 65px rgba(80,60,30,.18);
    transform: rotate(2deg);
}

.hobby-singing .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-singing .hero-image::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 55%, rgba(0,0,0,.3));
}

.hobby-singing .floating-note {
    position: absolute;
    color: var(--gold);
    font-size: 45px;
    animation: singingFloat 4s ease-in-out infinite;
}

.hobby-singing .note-one {
    top: 12%;
    right: 8%;
}

.hobby-singing .note-two {
    bottom: 15%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes singingFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-20px) rotate(10deg); }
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
    background: var(--paper);
    padding: 38px 30px;
    border: 1px solid rgba(189,150,82,.25);
    border-radius: 18px;
    transition: .4s ease;
    box-shadow: 0 10px 30px rgba(50,40,20,.04);
}

.hobby-singing .singing-card:hover {
    transform: translateY(-12px) rotateX(3deg);
    box-shadow: 0 25px 45px rgba(50,40,20,.12);
}

.hobby-singing .card-icon {
    font-size: 38px;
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
    background: #27251f;
    color: #fff;
    text-align: center;
    padding: 100px 12%;
}

.hobby-singing .quote-section .quote-mark {
    font-family: Georgia, serif;
    color: var(--gold);
    font-size: 75px;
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

.hobby-singing .moments {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-singing .moment {
    padding: 30px;
    border-left: 3px solid var(--gold);
    background: rgba(255,255,255,.65);
}

.hobby-singing .moment h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-singing .moment p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-singing .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(189,150,82,.25);
}

.hobby-singing .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--dark-gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-singing .back-link:hover {
    gap: 20px;
    color: var(--ink);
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
    .hobby-singing .music-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-singing .hero-image {
        height: 400px;
    }

    .hobby-singing .singing-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-singing .section {
        padding: 70px 6%;
    }

    .hobby-singing .music-hero {
        padding: 65px 6%;
    }

    .hobby-singing .hero-image {
        height: 330px;
    }

    .hobby-singing .moments {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="hobby-singing">

    <section class="music-hero">
        <div class="hero-copy reveal">
            <span class="eyebrow">Ivan's Personal Hobby</span>

            <h1>The Art of <span>Singing.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/ivan-singing.jpg')); ?>"
                alt="Ivan's Singing Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-note note-one">♪</span>
        <span class="floating-note note-two">♫</span>
    </section>

    <section class="section">
        <div class="section-heading reveal">
            <span class="eyebrow">More Than Just a Hobby</span>
            <h2>Why I Love Singing</h2>
            <div class="gold-line"></div>
            <p>Every song brings a different feeling and every melody tells a story.</p>
        </div>

        <div class="singing-grid">

            <article class="singing-card reveal">
                <div class="card-icon">🎤</div>
                <h3>Self Expression</h3>
                <p>
                    Singing allows me to express my thoughts and emotions.
                    It gives me a way to share what I feel through music.
                </p>
            </article>

            <article class="singing-card reveal">
                <div class="card-icon">🎶</div>
                <h3>Enjoyment</h3>
                <p>
                    I enjoy singing because it makes my free time more
                    meaningful and gives me happiness.
                </p>
            </article>

            <article class="singing-card reveal">
                <div class="card-icon">✨</div>
                <h3>Confidence</h3>
                <p>
                    Singing helps me become more confident and comfortable
                    expressing myself in front of other people.
                </p>
            </article>

        </div>
    </section>

    <section class="quote-section">
        <div class="quote-mark">“</div>
        <blockquote>
            Music gives a voice to the feelings that words sometimes cannot express.
        </blockquote>
        <span class="eyebrow">A Song, A Feeling, A Memory</span>
    </section>

    <section class="section">
        <div class="section-heading reveal">
            <span class="eyebrow">My Singing Moments</span>
            <h2>Every Moment Has a Melody</h2>
            <div class="gold-line"></div>
        </div>

        <div class="moments">
            <article class="moment reveal">
                <h3>01. Singing During Free Time</h3>
                <p>
                    I enjoy singing whenever I have free time.
                    It helps me relax and enjoy the moment.
                </p>
            </article>

            <article class="moment reveal">
                <h3>02. Singing Favorite Songs</h3>
                <p>
                    Singing my favorite songs makes the experience
                    more enjoyable and memorable.
                </p>
            </article>

            <article class="moment reveal">
                <h3>03. Learning New Songs</h3>
                <p>
                    Learning different songs allows me to discover
                    new melodies and improve my singing.
                </p>
            </article>

            <article class="moment reveal">
                <h3>04. Sharing Music</h3>
                <p>
                    Singing with friends and sharing music makes
                    every experience more fun.
                </p>
            </article>
        </div>
    </section>

    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link">← Back to Ivan</a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.hobby-singing .reveal');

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
});
</script>

<?php get_footer(); ?>
```