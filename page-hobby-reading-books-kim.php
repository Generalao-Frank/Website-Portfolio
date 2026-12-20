```php
<?php
/**
 * Template Name: Hobby - Reading Books - Kim
 * Template Post Type: page
 * Cinematic 3D Aesthetic Edition — Reading Books
 */

get_header();

// Dynamic introduction from WordPress Editor
$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>');
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap');

.reading-kim {
    --gold: #d8b56d;
    --gold-light: #f2dca8;
    background: #090909;
    color: #f5f0e8;
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
}

.reading-kim * {
    box-sizing: border-box;
}

.reading-kim .rk-container {
    width: min(1180px, 90%);
    margin: auto;
}

/* HERO */
.reading-kim .rk-hero {
    min-height: 690px;
    display: flex;
    align-items: center;
    position: relative;
    isolation: isolate;
    background:
        linear-gradient(90deg, rgba(5,5,5,.97) 5%, rgba(5,5,5,.83) 48%, rgba(5,5,5,.35)),
        url('<?php echo esc_url(get_template_directory_uri() . '/assets/images/kim-reading-books.jpg'); ?>');
    background-size: cover;
    background-position: center;
}

.reading-kim .rk-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(0deg, #090909 0%, transparent 35%);
    z-index: -1;
}

.reading-kim .rk-hero-content {
    max-width: 720px;
    padding: 100px 0 130px;
    animation: rkFadeUp 1s ease both;
}

.reading-kim .rk-label {
    color: var(--gold);
    letter-spacing: 5px;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 12px;
}

.reading-kim .rk-label::before {
    content: '';
    width: 35px;
    height: 1px;
    background: var(--gold);
}

.reading-kim h1,
.reading-kim h2,
.reading-kim h3 {
    font-family: 'Playfair Display', serif;
}

.reading-kim .rk-hero h1 {
    font-size: clamp(55px, 8vw, 100px);
    line-height: .98;
    margin: 28px 0;
    font-weight: 600;
    letter-spacing: -3px;
}

.reading-kim .rk-hero h1 span {
    display: block;
    color: var(--gold);
    font-style: italic;
}

.reading-kim .rk-intro {
    max-width: 570px;
    color: #c2bdb4;
    line-height: 1.9;
    font-size: 15px;
}

.reading-kim .rk-back {
    display: inline-block;
    margin-top: 35px;
    color: var(--gold-light);
    text-decoration: none;
    border: 1px solid rgba(216,181,109,.5);
    padding: 13px 23px;
    border-radius: 3px;
    font-size: 12px;
    letter-spacing: 1px;
    transition: .3s ease;
}

.reading-kim .rk-back:hover {
    background: var(--gold);
    color: #111;
    transform: translateY(-4px);
}

/* SECTIONS */
.reading-kim .rk-section {
    padding: 105px 0;
}

.reading-kim .rk-heading {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 55px;
}

.reading-kim .rk-heading h2 {
    font-size: clamp(35px, 5vw, 55px);
    margin: 17px 0;
}

.reading-kim .rk-heading p {
    color: #aaa49a;
    line-height: 1.8;
    font-size: 14px;
}

/* CARDS */
.reading-kim .rk-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
}

.reading-kim .rk-card {
    background: linear-gradient(145deg, #171614, #0d0d0c);
    border: 1px solid rgba(216,181,109,.15);
    padding: 36px 30px;
    min-height: 260px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.reading-kim .rk-card:hover {
    transform: translateY(-9px);
    border-color: rgba(216,181,109,.65);
    box-shadow: 0 20px 50px rgba(0,0,0,.35);
}

.reading-kim .rk-card .rk-number {
    color: var(--gold);
    font-size: 12px;
    letter-spacing: 3px;
}

.reading-kim .rk-card h3 {
    font-size: 25px;
    margin: 28px 0 14px;
    color: #f4ead8;
}

.reading-kim .rk-card p {
    color: #aaa49a;
    line-height: 1.8;
    font-size: 13px;
}

.reading-kim .rk-card::after {
    content: '✦';
    position: absolute;
    right: 20px;
    bottom: 5px;
    font-size: 65px;
    color: rgba(216,181,109,.07);
}

/* QUOTE */
.reading-kim .rk-quote {
    padding: 85px 25px;
    text-align: center;
    background:
        radial-gradient(ellipse at center, rgba(216,181,109,.10), transparent 65%),
        #10100e;
    border-top: 1px solid rgba(216,181,109,.12);
    border-bottom: 1px solid rgba(216,181,109,.12);
}

.reading-kim .rk-quote blockquote {
    max-width: 850px;
    margin: auto;
    font-family: 'Playfair Display', serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    color: #eee4d2;
}

.reading-kim .rk-quote blockquote span {
    color: var(--gold);
    font-style: italic;
}

.reading-kim .rk-quote small {
    display: block;
    margin-top: 25px;
    color: var(--gold);
    letter-spacing: 4px;
    text-transform: uppercase;
    font-size: 10px;
}

/* READING EXPERIENCE */
.reading-kim .rk-experience {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 65px;
    align-items: center;
}

.reading-kim .rk-book-visual {
    min-height: 440px;
    display: flex;
    justify-content: center;
    align-items: center;
    background:
        radial-gradient(circle, rgba(216,181,109,.16), transparent 60%),
        #12110f;
    border: 1px solid rgba(216,181,109,.15);
    position: relative;
}

.reading-kim .rk-book {
    width: 205px;
    height: 285px;
    background: linear-gradient(120deg, #76532c, #bd9659 45%, #5c3c21);
    border-radius: 5px 12px 12px 5px;
    box-shadow: 20px 25px 45px rgba(0,0,0,.65);
    transform: rotate(-8deg);
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 25px;
    border-left: 10px solid #49301c;
    transition: .5s ease;
}

.reading-kim .rk-book:hover {
    transform: rotate(0deg) translateY(-10px);
}

.reading-kim .rk-book span {
    font-family: 'Playfair Display', serif;
    color: #21170e;
    font-size: 27px;
    font-weight: 700;
    line-height: 1.2;
}

.reading-kim .rk-experience-copy h2 {
    font-size: clamp(35px, 5vw, 53px);
    line-height: 1.15;
    margin: 18px 0;
}

.reading-kim .rk-experience-copy h2 span {
    color: var(--gold);
    font-style: italic;
}

.reading-kim .rk-experience-copy p {
    color: #aaa49a;
    line-height: 1.95;
    font-size: 14px;
}

/* BOTTOM */
.reading-kim .rk-bottom {
    padding: 85px 25px;
    text-align: center;
    background: #11100e;
}

.reading-kim .rk-bottom h2 {
    font-size: clamp(32px, 5vw, 50px);
    margin: 15px 0;
}

.reading-kim .rk-bottom p {
    max-width: 650px;
    margin: auto;
    color: #aaa49a;
    font-size: 14px;
    line-height: 1.9;
}

/* REVEAL ANIMATION */
.reading-kim .rk-reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.reading-kim .rk-reveal.active {
    opacity: 1;
    transform: translateY(0);
}

@keyframes rkFadeUp {
    from {
        opacity: 0;
        transform: translateY(35px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* RESPONSIVE */
@media(max-width: 800px) {
    .reading-kim .rk-hero {
        min-height: 620px;
        background-position: 60% center;
    }

    .reading-kim .rk-grid {
        grid-template-columns: 1fr;
    }

    .reading-kim .rk-experience {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .reading-kim .rk-book-visual {
        min-height: 350px;
    }

    .reading-kim .rk-section {
        padding: 75px 0;
    }
}

@media(max-width: 480px) {
    .reading-kim .rk-hero h1 {
        letter-spacing: -2px;
    }

    .reading-kim .rk-container {
        width: 88%;
    }
}
</style>

<div class="reading-kim">

    <!-- HERO SECTION -->
    <section class="rk-hero">
        <div class="rk-container">
            <div class="rk-hero-content">

                <span class="rk-label">Kim's Hobby • Reading Books</span>

                <h1>
                    Beyond the
                    <span>Pages.</span>
                </h1>

                <div class="rk-intro">
                    <?php
                    if (!empty($first_para)) {
                        echo wp_kses_post($first_para);
                    } else {
                        echo 'Reading books is one of the simple pleasures that allows Kim to explore new ideas, discover different perspectives, and enjoy stories beyond everyday life. Every page brings a new experience and every book offers something meaningful to learn.';
                    }
                    ?>
                </div>

                <a href="<?php echo esc_url(home_url('/friends/kim/')); ?>" class="rk-back">
                    ← Back to Kim Profile
                </a>

            </div>
        </div>
    </section>

    <!-- WHY READING -->
    <section class="rk-section">
        <div class="rk-container">

            <div class="rk-heading rk-reveal">
                <span class="rk-label">A Quiet Escape</span>
                <h2>Why Reading Matters</h2>
                <p>
                    For Kim, reading is more than just looking at words on a page.
                    It is a way to relax, learn, imagine, and discover something new.
                </p>
            </div>

            <div class="rk-grid">

                <div class="rk-card rk-reveal">
                    <span class="rk-number">01 / KNOWLEDGE</span>
                    <h3>Learning New Things</h3>
                    <p>
                        Books provide useful information, fresh ideas, and lessons
                        that can help Kim understand the world better.
                    </p>
                </div>

                <div class="rk-card rk-reveal">
                    <span class="rk-number">02 / IMAGINATION</span>
                    <h3>Exploring Stories</h3>
                    <p>
                        Through different stories and characters, Kim can explore
                        places, experiences, and possibilities beyond reality.
                    </p>
                </div>

                <div class="rk-card rk-reveal">
                    <span class="rk-number">03 / RELAXATION</span>
                    <h3>Finding Peace</h3>
                    <p>
                        Reading gives Kim a quiet moment away from daily stress
                        and provides a relaxing way to spend free time.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- QUOTE -->
    <section class="rk-quote rk-reveal">
        <blockquote>
            "A book is a doorway to a world where
            <span>every page</span> holds a new discovery."
        </blockquote>
        <small>Kim's Reading Perspective</small>
    </section>

    <!-- READING EXPERIENCE -->
    <section class="rk-section">
        <div class="rk-container">

            <div class="rk-experience">

                <div class="rk-book-visual rk-reveal">
                    <div class="rk-book">
                        <span>THE<br>BEAUTY<br>OF<br>READING</span>
                    </div>
                </div>

                <div class="rk-experience-copy rk-reveal">
                    <span class="rk-label">One Page at a Time</span>

                    <h2>
                        A Journey Through
                        <span>Every Book</span>
                    </h2>

                    <p>
                        Every book has its own story, message, and lesson.
                        Whether it is fiction, adventure, romance, or an
                        informative book, reading gives Kim the opportunity
                        to experience different ideas and viewpoints.
                    </p>

                    <p>
                        It also helps improve vocabulary, develop imagination,
                        strengthen understanding, and encourage curiosity.
                        Even a few pages can make a meaningful difference.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FINAL SECTION -->
    <section class="rk-bottom rk-reveal">
        <span class="rk-label">A Hobby Worth Keeping</span>

        <h2>Keep Turning the Pages.</h2>

        <p>
            Reading reminds Kim that there is always something new to discover.
            Every finished book is another journey completed, and every new
            book is another opportunity to learn, imagine, and grow.
        </p>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = document.querySelectorAll('.reading-kim .rk-reveal');

    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver((entries) => {

            entries.forEach(entry => {

                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }

            });

        }, {
            threshold: 0.12
        });

        items.forEach(item => observer.observe(item));

    } else {

        items.forEach(item => item.classList.add('active'));

    }

});
</script>

<?php get_footer(); ?>
```