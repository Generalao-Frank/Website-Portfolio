```php
<?php
/**
 * Template Name: Hobby - TikTok Creator - Ivan
 * Template Post Type: page
 * Ultra 3D Aesthetic Edition — TikTok
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Creating TikTok videos is one of the ways I express my creativity, share entertaining moments, and connect with people through short-form content.';
}
?>

<style>
.hobby-tiktok {
    --black: #08090d;
    --dark: #11131a;
    --card: #191c25;
    --white: #f5f5f7;
    --muted: #a2a5b0;
    --cyan: #25f4ee;
    --pink: #fe2c55;

    background: var(--black);
    color: var(--white);
    overflow: hidden;
    font-family: 'Inter', sans-serif;
}

.hobby-tiktok * {
    box-sizing: border-box;
}

.hobby-tiktok .tiktok-hero {
    min-height: 700px;
    padding: 100px 8%;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 65px;
    position: relative;
    background:
        radial-gradient(circle at 15% 25%, rgba(37,244,238,.10), transparent 30%),
        radial-gradient(circle at 85% 75%, rgba(254,44,85,.12), transparent 35%),
        var(--black);
}

.hobby-tiktok .eyebrow {
    color: var(--cyan);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
}

.hobby-tiktok h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 25px 0;
    font-weight: 600;
}

.hobby-tiktok h1 span {
    color: var(--pink);
    text-shadow: 3px 3px 0 rgba(37,244,238,.7);
    font-style: italic;
}

.hobby-tiktok .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 520px;
}

.hobby-tiktok .hero-image {
    height: 510px;
    position: relative;
    border-radius: 25px;
    overflow: hidden;
    border: 1px solid rgba(37,244,238,.35);
    box-shadow:
        12px 12px 0 rgba(254,44,85,.65),
        -8px -8px 0 rgba(37,244,238,.45),
        0 30px 80px rgba(0,0,0,.6);
    transform: rotate(2deg);
}

.hobby-tiktok .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-tiktok .floating-icon {
    position: absolute;
    font-size: 55px;
    color: var(--cyan);
    text-shadow: 3px 3px var(--pink);
    animation: tiktokFloat 4s ease-in-out infinite;
    pointer-events: none;
}

.hobby-tiktok .icon-one {
    top: 13%;
    right: 8%;
}

.hobby-tiktok .icon-two {
    bottom: 12%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes tiktokFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-20px) rotate(8deg); }
}

.hobby-tiktok .section {
    padding: 100px 8%;
}

.hobby-tiktok .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-tiktok .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-tiktok .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-tiktok .pink-line {
    width: 65px;
    height: 3px;
    background: linear-gradient(90deg, var(--cyan), var(--pink));
    margin: 20px auto;
}

.hobby-tiktok .tiktok-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-tiktok .tiktok-card {
    background: linear-gradient(145deg, #1b1e28, #11131a);
    padding: 38px 30px;
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 20px;
    transition: .4s ease;
    position: relative;
    overflow: hidden;
}

.hobby-tiktok .tiktok-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, var(--cyan), var(--pink));
}

.hobby-tiktok .tiktok-card:hover {
    transform: translateY(-12px) perspective(800px) rotateX(4deg);
    border-color: rgba(37,244,238,.4);
    box-shadow: 0 25px 50px rgba(37,244,238,.08);
}

.hobby-tiktok .card-icon {
    font-size: 40px;
    margin-bottom: 20px;
}

.hobby-tiktok .tiktok-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-tiktok .tiktok-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-tiktok .quote-section {
    background:
        radial-gradient(circle at center, rgba(254,44,85,.15), transparent 60%),
        #11131a;
    text-align: center;
    padding: 110px 12%;
    border-top: 1px solid rgba(37,244,238,.12);
    border-bottom: 1px solid rgba(254,44,85,.12);
}

.hobby-tiktok .quote-mark {
    color: var(--cyan);
    font-family: Georgia, serif;
    font-size: 80px;
    line-height: .7;
}

.hobby-tiktok .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-tiktok .process-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-tiktok .process-card {
    padding: 30px;
    background: var(--card);
    border-left: 3px solid var(--pink);
    border-radius: 0 15px 15px 0;
    transition: .3s;
}

.hobby-tiktok .process-card:hover {
    border-left-color: var(--cyan);
    transform: translateX(8px);
}

.hobby-tiktok .process-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-tiktok .process-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-tiktok .creator-section {
    padding: 90px 8%;
    background: linear-gradient(135deg, #151820, #08090d);
}

.hobby-tiktok .creator-box {
    max-width: 850px;
    margin: auto;
    text-align: center;
    padding: 60px 40px;
    border: 1px solid rgba(37,244,238,.25);
    border-radius: 25px;
    background: rgba(255,255,255,.025);
    box-shadow: 0 20px 70px rgba(0,0,0,.3);
}

.hobby-tiktok .creator-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(32px, 4vw, 50px);
    margin: 20px 0;
}

.hobby-tiktok .creator-box h2 span {
    color: var(--cyan);
}

.hobby-tiktok .creator-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-tiktok .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(255,255,255,.08);
}

.hobby-tiktok .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--cyan);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-tiktok .back-link:hover {
    gap: 20px;
    color: var(--pink);
}

.hobby-tiktok .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-tiktok .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-tiktok .tiktok-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-tiktok .hero-image {
        height: 420px;
    }

    .hobby-tiktok .tiktok-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-tiktok .section {
        padding: 70px 6%;
    }

    .hobby-tiktok .tiktok-hero {
        padding: 65px 6%;
    }

    .hobby-tiktok .hero-image {
        height: 340px;
    }

    .hobby-tiktok .process-grid {
        grid-template-columns: 1fr;
    }

    .hobby-tiktok .creator-box {
        padding: 40px 22px;
    }
}
</style>

<main class="hobby-tiktok">

    <section class="tiktok-hero">

        <div class="hero-copy reveal">
            <span class="eyebrow">Ivan's Personal Hobby</span>

            <h1>Creating <span>Moments.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/ivan-tiktok.jpg')); ?>"
                alt="Ivan's TikTok Creator Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-icon icon-one">♪</span>
        <span class="floating-icon icon-two">♫</span>

    </section>

    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">Behind the Videos</span>
            <h2>Why I Love TikTok</h2>
            <div class="pink-line"></div>
            <p>Short videos, creative ideas, and moments worth sharing.</p>
        </div>

        <div class="tiktok-grid">

            <article class="tiktok-card reveal">
                <div class="card-icon">🎬</div>
                <h3>Creativity</h3>
                <p>
                    TikTok gives me a platform to explore creative ideas
                    and turn simple concepts into entertaining videos.
                </p>
            </article>

            <article class="tiktok-card reveal">
                <div class="card-icon">📱</div>
                <h3>Entertainment</h3>
                <p>
                    I enjoy watching and creating entertaining content
                    that makes ordinary moments more enjoyable.
                </p>
            </article>

            <article class="tiktok-card reveal">
                <div class="card-icon">🌎</div>
                <h3>Connection</h3>
                <p>
                    Sharing videos allows me to connect with other people,
                    discover trends, and enjoy different perspectives.
                </p>
            </article>

        </div>

    </section>

    <section class="quote-section">
        <div class="quote-mark">“</div>

        <blockquote>
            Create something simple, make it meaningful, and share a moment with the world.
        </blockquote>

        <span class="eyebrow">Create • Express • Share</span>
    </section>

    <section class="section">

        <div class="section-heading reveal">
            <span class="eyebrow">From Idea to Video</span>
            <h2>My Content Creation Process</h2>
            <div class="pink-line"></div>
            <p>Every video starts with an idea and becomes a creative experience.</p>
        </div>

        <div class="process-grid">

            <article class="process-card reveal">
                <h3>01. Finding Inspiration</h3>
                <p>
                    I discover ideas from everyday experiences,
                    interesting trends, and things that inspire me.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>02. Planning the Content</h3>
                <p>
                    I think about what kind of video I want to create
                    and how I can make it interesting.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>03. Recording and Editing</h3>
                <p>
                    I record video clips and arrange them with music,
                    transitions, and other creative elements.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>04. Sharing the Video</h3>
                <p>
                    I share my finished content and enjoy the experience
                    of expressing my creativity through videos.
                </p>
            </article>

        </div>

    </section>

    <section class="creator-section">

        <div class="creator-box reveal">
            <span class="eyebrow">A Creator's Perspective</span>

            <h2>My Creativity, <span>My Content.</span></h2>

            <p>
                Being a TikTok creator is not just about following trends.
                It is also about having fun, expressing personality,
                and sharing memorable experiences. Every video is
                an opportunity to try something new and show a little
                part of who I am.
            </p>
        </div>

    </section>

    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link">← Back to Ivan</a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = document.querySelectorAll('.hobby-tiktok .reveal');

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