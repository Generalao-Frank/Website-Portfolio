```php
<?php
/**
 * Template Name: Hobby - Blogging - Ivan
 * Template Post Type: page
 * Ultra 3D Aesthetic Edition — Blogging
 */
get_header();

$content = get_the_content();
$first_para = '';

if (!empty($content)) {
    $first_para = explode('</p>', $content)[0];
    $first_para = strip_tags($first_para, '<em><strong><i><b>') . '</p>';
}

if (empty(trim(strip_tags($first_para)))) {
    $first_para = 'Blogging is a creative way for me to share ideas, express my thoughts, and turn everyday experiences into stories worth reading.';
}
?>

<style>
.hobby-blogging {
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

.hobby-blogging * {
    box-sizing: border-box;
}

.hobby-blogging .blog-hero {
    min-height: 680px;
    padding: 100px 8%;
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 60px;
    position: relative;
}

.hobby-blogging .eyebrow {
    color: var(--dark-gold);
    letter-spacing: 5px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
}

.hobby-blogging h1 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(55px, 7vw, 100px);
    line-height: .98;
    margin: 22px 0;
    font-weight: 500;
}

.hobby-blogging h1 span {
    color: var(--gold);
    font-style: italic;
}

.hobby-blogging .hero-description {
    color: var(--muted);
    font-size: 16px;
    line-height: 1.9;
    max-width: 510px;
}

.hobby-blogging .hero-image {
    height: 490px;
    position: relative;
    border-radius: 18px 180px 18px 180px;
    overflow: hidden;
    box-shadow: 25px 30px 65px rgba(80,60,30,.18);
    transform: rotate(2deg);
}

.hobby-blogging .hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hobby-blogging .floating-symbol {
    position: absolute;
    color: var(--gold);
    font-family: Georgia, serif;
    font-size: 55px;
    animation: blogFloat 4s ease-in-out infinite;
}

.hobby-blogging .symbol-one {
    top: 12%;
    right: 8%;
}

.hobby-blogging .symbol-two {
    bottom: 13%;
    left: 45%;
    animation-delay: 1s;
}

@keyframes blogFloat {
    0%,100% { transform: translateY(0) rotate(-8deg); }
    50% { transform: translateY(-20px) rotate(8deg); }
}

.hobby-blogging .section {
    padding: 100px 8%;
}

.hobby-blogging .section-heading {
    text-align: center;
    margin-bottom: 55px;
}

.hobby-blogging .section-heading h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(38px, 5vw, 60px);
    font-weight: 500;
    margin: 15px 0;
}

.hobby-blogging .section-heading p {
    color: var(--muted);
    line-height: 1.8;
}

.hobby-blogging .gold-line {
    width: 65px;
    height: 2px;
    background: var(--gold);
    margin: 20px auto;
}

.hobby-blogging .blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.hobby-blogging .blog-card {
    background: var(--paper);
    padding: 38px 30px;
    border: 1px solid rgba(189,150,82,.25);
    border-radius: 18px;
    transition: .4s ease;
    box-shadow: 0 10px 30px rgba(50,40,20,.04);
}

.hobby-blogging .blog-card:hover {
    transform: translateY(-12px) rotateX(3deg);
    box-shadow: 0 25px 45px rgba(50,40,20,.12);
}

.hobby-blogging .card-icon {
    font-size: 38px;
    margin-bottom: 20px;
}

.hobby-blogging .blog-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 26px;
    margin-bottom: 14px;
}

.hobby-blogging .blog-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.hobby-blogging .quote-section {
    background: #27251f;
    color: #fff;
    text-align: center;
    padding: 100px 12%;
}

.hobby-blogging .quote-mark {
    font-family: Georgia, serif;
    color: var(--gold);
    font-size: 75px;
    line-height: .7;
}

.hobby-blogging .quote-section blockquote {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(25px, 4vw, 43px);
    line-height: 1.5;
    font-style: italic;
    margin: 25px auto;
    max-width: 900px;
}

.hobby-blogging .process-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    max-width: 950px;
    margin: auto;
}

.hobby-blogging .process-card {
    padding: 30px;
    border-left: 3px solid var(--gold);
    background: rgba(255,255,255,.65);
}

.hobby-blogging .process-card h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 24px;
    margin-bottom: 10px;
}

.hobby-blogging .process-card p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.hobby-blogging .writing-section {
    background: #eee7d8;
    padding: 90px 8%;
    text-align: center;
}

.hobby-blogging .writing-box {
    max-width: 800px;
    margin: auto;
    padding: 55px 40px;
    background: var(--paper);
    border: 1px solid rgba(189,150,82,.3);
    box-shadow: 15px 20px 50px rgba(50,40,20,.08);
    border-radius: 8px;
    transform: rotate(-1deg);
}

.hobby-blogging .writing-box h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(30px, 4vw, 48px);
    margin: 15px 0;
}

.hobby-blogging .writing-box p {
    color: var(--muted);
    line-height: 1.9;
}

.hobby-blogging .back-area {
    padding: 35px 8%;
    border-top: 1px solid rgba(189,150,82,.25);
}

.hobby-blogging .back-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--dark-gold);
    text-decoration: none;
    font-weight: 700;
    transition: .3s;
}

.hobby-blogging .back-link:hover {
    gap: 20px;
    color: var(--ink);
}

.hobby-blogging .reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s ease;
}

.hobby-blogging .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

@media(max-width: 850px) {
    .hobby-blogging .blog-hero {
        grid-template-columns: 1fr;
        padding-top: 70px;
    }

    .hobby-blogging .hero-image {
        height: 400px;
    }

    .hobby-blogging .blog-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 600px) {
    .hobby-blogging .section {
        padding: 70px 6%;
    }

    .hobby-blogging .blog-hero {
        padding: 65px 6%;
    }

    .hobby-blogging .hero-image {
        height: 330px;
    }

    .hobby-blogging .process-grid {
        grid-template-columns: 1fr;
    }

    .hobby-blogging .writing-box {
        padding: 35px 22px;
    }
}
</style>

<main class="hobby-blogging">

    <section class="blog-hero">
        <div class="hero-copy reveal">
            <span class="eyebrow">Ivan's Personal Hobby</span>

            <h1>The Art of <span>Blogging.</span></h1>

            <p class="hero-description">
                <?php echo wp_kses_post($first_para); ?>
            </p>
        </div>

        <div class="hero-image reveal">
            <img
                src="<?php echo esc_url(get_theme_file_uri('/assets/images/ivan-blogging.jpg')); ?>"
                alt="Ivan's Blogging Hobby"
                onerror="this.style.display='none';"
            >
        </div>

        <span class="floating-symbol symbol-one">✎</span>
        <span class="floating-symbol symbol-two">✧</span>
    </section>

    <section class="section">
        <div class="section-heading reveal">
            <span class="eyebrow">A Creative Way to Share</span>
            <h2>Why I Love Blogging</h2>
            <div class="gold-line"></div>
            <p>Every thought can become a story, and every story can inspire someone.</p>
        </div>

        <div class="blog-grid">

            <article class="blog-card reveal">
                <div class="card-icon">✍️</div>
                <h3>Creative Expression</h3>
                <p>
                    Blogging gives me the freedom to express my thoughts,
                    share my ideas, and explore my creativity through writing.
                </p>
            </article>

            <article class="blog-card reveal">
                <div class="card-icon">📖</div>
                <h3>Sharing Experiences</h3>
                <p>
                    I can turn personal experiences and everyday moments
                    into stories that other people can read and understand.
                </p>
            </article>

            <article class="blog-card reveal">
                <div class="card-icon">💡</div>
                <h3>Learning New Things</h3>
                <p>
                    Writing encourages me to explore different topics,
                    learn new information, and improve my communication skills.
                </p>
            </article>

        </div>
    </section>

    <section class="quote-section">
        <div class="quote-mark">“</div>
        <blockquote>
            Every great story begins with a simple thought and the courage to write it down.
        </blockquote>
        <span class="eyebrow">Words Create Stories</span>
    </section>

    <section class="section">
        <div class="section-heading reveal">
            <span class="eyebrow">Behind Every Blog</span>
            <h2>My Blogging Process</h2>
            <div class="gold-line"></div>
            <p>From a simple idea to a story worth sharing.</p>
        </div>

        <div class="process-grid">

            <article class="process-card reveal">
                <h3>01. Finding Ideas</h3>
                <p>
                    I look for interesting topics, experiences, and ideas
                    that I would like to share with others.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>02. Writing My Thoughts</h3>
                <p>
                    I organize my ideas and turn them into words
                    that communicate my message clearly.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>03. Editing and Improving</h3>
                <p>
                    I review my writing, correct mistakes, and improve
                    the content before sharing it.
                </p>
            </article>

            <article class="process-card reveal">
                <h3>04. Sharing Stories</h3>
                <p>
                    I share my finished work so other people can read,
                    learn, and connect with my ideas.
                </p>
            </article>

        </div>
    </section>

    <section class="writing-section">
        <div class="writing-box reveal">
            <span class="eyebrow">A Writer's Perspective</span>
            <h2>My Words, My Stories.</h2>
            <p>
                Blogging is more than writing paragraphs. It is about
                expressing ideas, preserving memories, and sharing
                experiences in a meaningful way. Through every post,
                I can create something that represents my thoughts
                and personality.
            </p>
        </div>
    </section>

    <div class="back-area">
        <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link">← Back to Ivan</a>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.hobby-blogging .reveal');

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