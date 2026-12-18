```php
<?php
/**
 * Template Name: Hobby - Online Games - Kim
 * Template Post Type: page
 * Ultra 3D Gaming Edition — Dark Gold Aesthetic
 */
get_header();

// Dynamic Quote from WordPress Editor
$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Playing online games is one of my favorite hobbies. I enjoy exploring different games, completing challenges, and having fun while improving my skills. Gaming gives me a chance to relax, enjoy my free time, and connect with other players.';
}
?>

<style>
.hobby-games {
    --black: #101010;
    --dark: #191817;
    --card: #24211e;
    --gold: #d4ad68;
    --gold-light: #f0d49d;
    --white: #f7f3eb;
    --muted: #b4aa9b;

    background: var(--black);
    color: var(--white);
    overflow: hidden;
    font-family: 'Inter', sans-serif;
}

.hobby-games * {
    box-sizing: border-box;
}

.hobby-games .games-hero {
    min-height: 700px;
    padding: 100px 8%;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 65px;
    position: relative;
    background:
        radial-gradient(circle at 15% 25%, rgba(212,173,104,.14), transparent 32%),
        linear-gradient(120deg, #101010, #211b16);
}

.hobby-games .eyebrow {
    color: var(--gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-games h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 25px 0;
    font-weight: 500;
}

.hobby-games h1 span {
    color: var(--gold);
    font-style: italic;
}

.hobby-games .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 520px;
}

.hobby-games .hero-image {
    height: 510px;
    position: relative;
    border-radius: 18px 180px 18px 180px;
    overflow: hidden;
    border: 1px solid rgba(212,173,104,.35);
    box-shadow: 20px 25px 65px rgba(0,0,0,.5);
    transform: rotate(-2deg);
}

.hobby-games .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-games .floating-symbol {
    position: absolute;
    font-size: 48px;
    color: var(--gold);
    animation: gamesFloat 4s ease-in-out infinite;
    pointer-events: none;
}

.hobby-games .symbol-one {
    top: 13%;
    right: 8%;
}

.hobby-games .symbol-two {
    bottom: 13%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes gamesFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-18px) rotate(8deg); }
}

.hobby-games .section {
    padding: 100px 8%;
}

.hobby-games .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-games .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-games .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-games .gold-line {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto;
}

.hobby-games .games-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-games .games-card {
    background: linear-gradient(145deg, #29251f, #191714);
    padding: 38px 30px;
    border: 1px solid rgba(212,173,104,.16);
    border-radius: 18px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.hobby-games .games-card:hover {
    transform: translateY(-12px) perspective(800px) rotateX(3deg);
    border-color: rgba(212,173,104,.55);
    box-shadow: 0 25px 50px rgba(0,0,0,.35);
}

.hobby-games .card-icon {
    font-size: 40px;
    margin-bottom: 20px;
}

.hobby-games .games-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-games .games-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-games .quote-section {
    background:
        radial-gradient(circle at center, rgba(212,173,104,.12), transparent 60%),
        #1b1916;
    text-align: center;
    padding: 110px 12%;
    border-top: 1px solid rgba(212,173,104,.12);
    border-bottom: 1px solid rgba(212,173,104,.12);
}

.hobby-games .quote-mark {
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 80px;
    line-height: .7;
}

.hobby-games .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-games .experience-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-games .experience-card {
    padding: 30px;
    background: var(--card);
    border-left: 3px solid var(--gold);
    border-radius: 0 15px 15px 0;
    transition: .3s;
}

.hobby-games .experience-card:hover {
    transform: translateX(8px);
    background: #302a22;
}

.hobby-games .experience-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-games .experience-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-games .gaming-section {
    padding: 90px 8%;
    background: linear-gradient(135deg, #201b16, #11100f);
}

.hobby-games .gaming-box {
    max-width: 850px;
    margin: auto;
    text-align: center;
    padding: 60px 40px;
    border: 1px solid rgba(212,173,104,.3);
    border-radius: 20px;
    background: rgba(255,255,255,.025);
    box-shadow: 0 20px 70px rgba(0,0,0,.3);
}

.hobby-games .gaming-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(32px, 4vw, 50px);
    margin: 20px 0;
}

.hobby-games .gaming-box h2 span {
    color: var(--gold);
}

.hobby-games .gaming-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-games .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(255,255,255,.08);
}

.hobby-games .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-games .back-link:hover {
    gap: 20px;
    color: var(--gold-light);
}

.hobby-games .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-games .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-games .games-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-games .hero-image {
        height: 420px;
    }

    .hobby-games .games-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-games .section {
        padding: 70px 6%;
    }

    .hobby-games .games-hero {
        padding: 65px 6%;
    }

    .hobby-games .hero-image {
        height: 340px;
    }

    .hobby-games .experience-grid {
        grid-template-columns: 1fr;
    }

    .hobby-games .gaming-box {
        padding: 40px 22px;
    }
}
</style>

<main class="hobby-games">

    <!-- HERO SECTION -->
    <section class="games-hero">

        <div class="hero-copy reveal">
            <span class="eyebrow">Kim's Personal Hobby</span>

            <h1>Play. Explore. <span>Win.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/kim-online-games.jpg')); ?>"
                alt="Kim enjoying online games"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-symbol symbol-one">✦</span>
        <span class="floating-symbol symbol-two">✧</span>

    </section>

    <!-- WHY I LOVE GAMING -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">Inside My Gaming World</span>
            <h2>Why I Love Online Games</h2>
            <div class="gold-line"></div>
            <p>More than just playing, gaming brings fun, challenges, and memorable experiences.</p>
        </div>

        <div class="games-grid">

            <article class="games-card reveal">
                <div class="card-icon">🎮</div>
                <h3>Entertainment</h3>
                <p>
                    Playing online games is a fun way to spend my free time.
                    It helps me relax and enjoy something different from
                    my everyday routine.
                </p>
            </article>

            <article class="games-card reveal">
                <div class="card-icon">🏆</div>
                <h3>Challenges</h3>
                <p>
                    I enjoy completing missions, reaching new levels,
                    and overcoming difficult challenges that make
                    every game more exciting.
                </p>
            </article>

            <article class="games-card reveal">
                <div class="card-icon">🤝</div>
                <h3>Connection</h3>
                <p>
                    Online games give me opportunities to interact
                    with other players, work together, and share
                    enjoyable gaming moments.
                </p>
            </article>

        </div>

    </section>

    <!-- QUOTE SECTION -->
    <section class="quote-section">
        <div class="quote-mark">“</div>

        <blockquote>
            Every game is a new adventure, every challenge is a chance to improve, and every victory is worth celebrating.
        </blockquote>

        <span class="eyebrow">Enjoy the Game, Enjoy the Moment</span>
    </section>

    <!-- GAMING EXPERIENCES -->
    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">My Gaming Experience</span>
            <h2>Moments I Enjoy</h2>
            <div class="gold-line"></div>
            <p>Every gaming session brings something new to experience and enjoy.</p>
        </div>

        <div class="experience-grid">

            <article class="experience-card reveal">
                <h3>01. Exploring New Games</h3>
                <p>
                    I enjoy discovering different online games
                    and exploring their features, environments,
                    and unique gameplay.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>02. Completing Challenges</h3>
                <p>
                    Finishing missions and overcoming difficult
                    levels gives me a sense of achievement
                    and encourages me to improve.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>03. Playing with Others</h3>
                <p>
                    Playing with other people makes gaming
                    more enjoyable, especially when teamwork
                    and communication are important.
                </p>
            </article>

            <article class="experience-card reveal">
                <h3>04. Celebrating Victories</h3>
                <p>
                    Winning a match or reaching a goal
                    makes the experience rewarding and
                    motivates me to keep playing.
                </p>
            </article>

        </div>

    </section>

    <!-- FINAL SECTION -->
    <section class="gaming-section">

        <div class="gaming-box reveal">
            <span class="eyebrow">A Gamer's Perspective</span>

            <h2>One Game. <span>Endless Adventures.</span></h2>

            <p>
                Online gaming is one of the activities I enjoy
                during my free time. It allows me to explore
                different virtual worlds, test my abilities,
                face exciting challenges, and connect with
                other players. For me, gaming is not only
                about winning but also about enjoying the
                experience and making every moment count.
            </p>
        </div>

    </section>

    <!-- BACK TO PROFILE -->
    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/kim/')); ?>" class="back-link">
            ← Back to Kim Profile
        </a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = document.querySelectorAll('.hobby-games .reveal');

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