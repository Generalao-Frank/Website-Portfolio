```php
<?php
/**
 * Template Name: Hobby - Watching Drama - Kim
 * Template Post Type: page
 * Cinematic 3D Aesthetic Edition — Watching Drama
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Watching dramas is one of my favorite ways to relax and enjoy my free time. I love following different stories, discovering interesting characters, and experiencing the emotions that every episode brings.';
}
?>

<style>
.hobby-drama {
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

.hobby-drama * {
    box-sizing: border-box;
}

.hobby-drama .drama-hero {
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

.hobby-drama .eyebrow {
    color: var(--gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-drama h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 25px 0;
    font-weight: 500;
}

.hobby-drama h1 span {
    color: var(--gold);
    font-style: italic;
}

.hobby-drama .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 520px;
}

.hobby-drama .hero-image {
    height: 510px;
    position: relative;
    border-radius: 180px 18px 180px 18px;
    overflow: hidden;
    border: 1px solid rgba(212,173,104,.35);
    box-shadow: 20px 25px 65px rgba(0,0,0,.5);
    transform: rotate(2deg);
}

.hobby-drama .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-drama .floating-symbol {
    position: absolute;
    font-size: 48px;
    color: var(--gold);
    animation: dramaFloat 4s ease-in-out infinite;
    pointer-events: none;
}

.hobby-drama .symbol-one {
    top: 13%;
    right: 8%;
}

.hobby-drama .symbol-two {
    bottom: 13%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes dramaFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-18px) rotate(8deg); }
}

.hobby-drama .section {
    padding: 100px 8%;
}

.hobby-drama .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-drama .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-drama .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-drama .gold-line {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto;
}

.hobby-drama .drama-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-drama .drama-card {
    background: linear-gradient(145deg, #29251f, #191714);
    padding: 38px 30px;
    border: 1px solid rgba(212,173,104,.16);
    border-radius: 18px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.hobby-drama .drama-card:hover {
    transform: translateY(-12px) perspective(800px) rotateX(3deg);
    border-color: rgba(212,173,104,.55);
    box-shadow: 0 25px 50px rgba(0,0,0,.35);
}

.hobby-drama .card-icon {
    font-size: 40px;
    margin-bottom: 20px;
}

.hobby-drama .drama-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-drama .drama-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-drama .quote-section {
    background:
        radial-gradient(circle at center, rgba(212,173,104,.12), transparent 60%),
        #1b1916;
    text-align: center;
    padding: 110px 12%;
    border-top: 1px solid rgba(212,173,104,.12);
    border-bottom: 1px solid rgba(212,173,104,.12);
}

.hobby-drama .quote-mark {
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 80px;
    line-height: .7;
}

.hobby-drama .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-drama .experience-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-drama .experience-card {
    padding: 30px;
    background: var(--card);
    border-left: 3px solid var(--gold);
    border-radius: 0 15px 15px 0;
    transition: .3s;
}

.hobby-drama .experience-card:hover {
    transform: translateX(8px);
    background: #302a22;
}

.hobby-drama .experience-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-drama .experience-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-drama .cinema-section {
    padding: 90px 8%;
    background: linear-gradient(135deg, #201b16, #11100f);
}

.hobby-drama .cinema-box {
    max-width: 850px;
    margin: auto;
    text-align: center;
    padding: 60px 40px;
    border: 1px solid rgba(212,173,104,.3);
    border-radius: 20px;
    background: rgba(255,255,255,.025);
    box-shadow: 0 20px 70px rgba(0,0,0,.3);
}

.hobby-drama .cinema-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(32px, 4vw, 50px);
    margin: 20px 0;
}

.hobby-drama .cinema-box h2 span {
    color: var(--gold);
}

.hobby-drama .cinema-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-drama .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(255,255,255,.08);
}

.hobby-drama .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-drama .back-link:hover {
    gap: 20px;
    color: var(--gold-light);
}

.hobby-drama .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-drama .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-drama .drama-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-drama .hero-image {
        height: 420px;
    }

    .hobby-drama .drama-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-drama .section {
        padding: 70px 6%;
    }

    .hobby-drama .drama-hero {
        padding: 65px 6%;
    }

    .hobby-drama .hero-image {
        height: 340px;
    }

    .hobby-drama .experience-grid {
        grid-template-columns: 1fr;
    }

    .hobby-drama .cinema-box {
        padding: 40px 22px;
    }
}
</style>

<main class="hobby-drama">

    <section class="drama-hero">

        <div class="hero-copy reveal">
            <span class="eyebrow">Kim's Personal Hobby</span>

            <h1>Stories on <span>Screen.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/kim-watching-drama.jpg')); ?>"
                alt="Kim's Watching Drama Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-symbol symbol-one">✦</span>
        <span class="floating-symbol symbol-two">✧</span>

    </section>

    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Favorite Way to Relax</span>
            <h2>Why I Love Watching Drama</h2>
            <div class="gold-line"></div>
            <p>Different stories, unforgettable characters, and emotions in every episode.</p>
        </div>

        <div class="drama-grid">

            <article class="drama-card reveal">
                <div class="card-icon">🎭</div>
                <h3>Interesting Stories</h3>
                <p>
                    I enjoy following different storylines and discovering
                    how every episode brings new surprises and experiences.
                </p>
            </article>

            <article class="drama-card reveal">
                <div class="card-icon">❤️</div>
                <h3>Emotional Connection</h3>
                <p>
                    Dramas allow me to experience different emotions
                    and understand the characters' journeys and challenges.
                </p>
            </article>

            <article class="drama-card reveal">
                <div class="card-icon">🌙</div>
                <h3>Relaxation</h3>
                <p>
                    Watching drama helps me take a break from daily
                    responsibilities and enjoy my personal time.
                </p>
            </article>

        </div>

    </section>

    <section class="quote-section">
        <div class="quote-mark">“</div>

        <blockquote>
            Every drama has a story, every character has a journey, and every episode creates a memory.
        </blockquote>

        <span class="eyebrow">Every Story Has a Feeling</span>
    </section>

    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">The Drama Experience</span>
            <h2>My Favorite Moments</h2>
            <div class="gold-line"></div>
            <p>There is always something special about watching a good drama.</p>
        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">
                <h3>01. Discovering New Dramas</h3>
                <p>
                    I enjoy finding new dramas with interesting stories,
                    unique characters, and exciting plots.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>02. Following the Story</h3>
                <p>
                    I like watching how the story develops and seeing
                    how the characters overcome different situations.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>03. Unexpected Plot Twists</h3>
                <p>
                    Unexpected events and surprising moments make
                    every episode more exciting and enjoyable.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>04. Enjoying Every Episode</h3>
                <p>
                    Whether the story is romantic, dramatic, funny,
                    or full of action, I enjoy every moment of watching.
                </p>
            </article>

        </div>

    </section>

    <section class="cinema-section">

        <div class="cinema-box reveal">
            <span class="eyebrow">A Viewer’s Perspective</span>

            <h2>One Screen. <span>Countless Stories.</span></h2>

            <p>
                Watching dramas is more than just entertainment.
                It allows me to explore different worlds, experience
                different emotions, and appreciate the lessons behind
                every story. It is one of my favorite ways to spend
                my free time and enjoy a moment of relaxation.
            </p>
        </div>

    </section>

    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/kim/')); ?>" class="back-link">← Back to Kim Profile</a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = document.querySelectorAll('.hobby-drama .reveal');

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