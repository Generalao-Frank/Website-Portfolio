<?php

/**
 * Template Name: Hobby - Listening Music - Ivan
 * Template Post Type: page
 * Ultra 3D Aesthetic Edition — Music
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
    html,
    body {
        overflow-x: hidden;
        max-width: 100vw;
        scroll-behavior: smooth;
    }

    .hobby-music {
        --ivory: #F7F4EC;
        --paper: #FBFAF5;
        --ink: #14120E;
        --ink-3: #4A443A;
        --gold: #A8874E;
        --gold-2: #C4A566;
        --line: rgba(168, 135, 78, .16);
        --muted: #7A7266;
        --serif: 'Fraunces', Georgia, serif;
        --sans: 'Inter', system-ui, sans-serif;
        --ease: cubic-bezier(.22, .8, .2, 1);
        --shadow-1: 0 8px 24px -8px rgba(20, 18, 14, .12),
            0 20px 40px -20px rgba(20, 18, 14, .18);
        --shadow-2: 0 16px 40px -10px rgba(20, 18, 14, .18),
            0 40px 80px -40px rgba(20, 18, 14, .24);

        background: var(--ivory);
        color: var(--ink);
        font-family: var(--sans);
        min-height: 100vh;
        position: relative;
        -webkit-font-smoothing: antialiased;
    }

    .hobby-music::before {
        content: "";
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 0;
        background:
            radial-gradient(800px 600px at 15% 5%, rgba(196, 165, 102, .10), transparent 70%),
            radial-gradient(600px 500px at 85% 10%, rgba(212, 188, 139, .10), transparent 70%),
            radial-gradient(900px 700px at 50% 100%, rgba(196, 165, 102, .06), transparent 70%);
    }

    .music-bg {
        position: fixed;
        inset: -20%;
        pointer-events: none;
        z-index: 0;
        background-image:
            linear-gradient(45deg, rgba(168, 135, 78, .04) 25%, transparent 25%),
            linear-gradient(-45deg, rgba(168, 135, 78, .04) 25%, transparent 25%);
        background-size: 120px 120px;
    }

    .floating-note {
        position: absolute;
        font-family: var(--serif);
        color: var(--gold);
        opacity: .07;
        font-size: 9rem;
        pointer-events: none;
        animation: floatMusic 15s infinite ease-in-out;
        user-select: none;
    }

    .note-1 {
        top: 10%;
        left: 5%;
    }

    .note-2 {
        top: 35%;
        right: 8%;
        font-size: 11rem;
        animation-delay: 3s;
    }

    .note-3 {
        bottom: 20%;
        left: 10%;
        animation-delay: 6s;
    }

    .note-4 {
        top: 70%;
        right: 15%;
        font-size: 7rem;
        animation-delay: 9s;
    }

    @keyframes floatMusic {

        0%,
        100% {
            transform: translateY(0) rotate(0deg);
        }

        50% {
            transform: translateY(-30px) rotate(12deg);
        }
    }

    .read-progress {
        position: fixed;
        top: 0;
        left: 0;
        height: 3px;
        width: 0%;
        background: linear-gradient(90deg, #8f6f3a, var(--gold), var(--gold-2));
        z-index: 9999;
        box-shadow: 0 0 12px rgba(196, 165, 102, .6);
    }

    .cursor-glow {
        position: fixed;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(168, 135, 78, .10), transparent 70%);
        pointer-events: none;
        z-index: 1;
        transform: translate(-50%, -50%);
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 clamp(24px, 6vw, 96px);
        position: relative;
        z-index: 2;
    }

    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        margin-top: 140px;
        font-size: .76rem;
        font-weight: 600;
        letter-spacing: .14em;
        text-transform: uppercase;
        color: var(--ink);
        text-decoration: none;
        padding: 14px 22px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .9), rgba(247, 244, 236, .7));
        border: 1px solid rgba(168, 135, 78, .2);
        border-radius: 12px;
        box-shadow: var(--shadow-1);
        transition: all .4s var(--ease);
    }

    .back-link::before {
        content: "←";
        font-size: 1.1rem;
        transition: transform .4s;
    }

    .back-link:hover {
        color: var(--gold);
        transform: translateY(-2px) translateX(-4px);
        border-color: rgba(168, 135, 78, .45);
    }

    .back-link:hover::before {
        transform: translateX(-4px);
    }

    .hobby-hero {
        padding: clamp(40px, 6vw, 72px) 0 clamp(60px, 8vw, 100px);
        text-align: center;
    }

    .icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin: 0 auto 32px;
        background: rgba(255, 255, 255, .6);
        border: 1px solid rgba(168, 135, 78, .3);
        box-shadow: 0 10px 30px -10px rgba(168, 135, 78, .3);
        animation: floatIcon 4s ease-in-out infinite;
    }

    .icon-wrapper svg {
        width: 56px;
        height: 56px;
        color: var(--gold);
    }

    @keyframes floatIcon {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .kicker {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 10px 18px;
        margin: 0 0 24px;
        border-radius: 999px;
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .22em;
        text-transform: uppercase;
        color: var(--gold);
        background: rgba(255, 255, 255, .8);
        border: 1px solid rgba(168, 135, 78, .22);
    }

    .kicker::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--gold);
        box-shadow: 0 0 0 4px rgba(168, 135, 78, .15);
    }

    .hobby-hero h1 {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(3.5rem, 8vw, 6.5rem);
        line-height: 1.05;
        letter-spacing: -.03em;
        margin: 0 auto;
    }

    .hobby-hero h1 em,
    .section-title em,
    .content-card h2 em {
        font-style: italic;
        background: linear-gradient(135deg, #8f6f3a, var(--gold), var(--gold-2));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-image-frame {
        position: relative;
        width: 100%;
        max-width: 800px;
        margin: 56px auto 0;
        border-radius: 24px;
        overflow: hidden;
        background: rgba(255, 255, 255, .7);
        border: 1px solid rgba(255, 255, 255, .8);
        box-shadow: var(--shadow-2);
        transition: transform .6s var(--ease);
    }

    .hero-image-frame::after {
        content: "";
        position: absolute;
        inset: 12px;
        border: 1px solid rgba(168, 135, 78, .2);
        border-radius: 16px;
        pointer-events: none;
    }

    .hero-image-frame:hover {
        transform: translateY(-6px) scale(1.02);
    }

    .hero-image-frame img {
        width: 100%;
        height: auto;
        display: block;
        filter: grayscale(15%) contrast(1.05);
        transition: filter .6s, transform .8s;
    }

    .hero-image-frame:hover img {
        filter: grayscale(0%) contrast(1);
        transform: scale(1.04);
    }

    .hobby-quote {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(1.4rem, 3vw, 2.2rem);
        line-height: 1.5;
        text-align: center;
        margin: 0 auto 100px;
        max-width: 900px;
        padding: 40px 20px;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
        font-style: italic;
    }

    .hobby-quote em {
        color: var(--gold);
    }

    .marquee-section {
        padding: 24px 0;
        background: rgba(255, 255, 255, .4);
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
        overflow: hidden;
        margin-bottom: 100px;
        position: relative;
        z-index: 2;
        backdrop-filter: blur(10px);
    }

    .marquee-track {
        display: flex;
        gap: 48px;
        white-space: nowrap;
        animation: marquee 30s linear infinite;
        width: max-content;
    }

    .marquee-track:hover {
        animation-play-state: paused;
    }

    .marquee-track span {
        font-family: var(--serif);
        font-style: italic;
        font-size: 1.2rem;
        color: var(--gold);
        display: inline-flex;
        align-items: center;
        gap: 48px;
    }

    .marquee-track span::after {
        content: "♫";
        font-size: 1.4rem;
        color: var(--ink-3);
    }

    @keyframes marquee {
        to {
            transform: translateX(-50%);
        }
    }

    .content-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 100px;
    }

    .content-card {
        padding: clamp(32px, 4vw, 48px) clamp(24px, 3vw, 32px);
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .9), rgba(247, 244, 236, .65));
        border: 1px solid rgba(255, 255, 255, .7);
        box-shadow: var(--shadow-1);
        transition: transform .5s var(--ease), box-shadow .5s;
        position: relative;
        overflow: hidden;
        transform-style: preserve-3d;
    }

    .content-card::before {
        content: "";
        position: absolute;
        left: 0;
        top: 32px;
        bottom: 32px;
        width: 3px;
        border-radius: 3px;
        background: linear-gradient(to bottom, var(--gold), var(--gold-2));
    }

    .content-card:hover {
        box-shadow: var(--shadow-2);
    }

    .content-card h2 {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(1.6rem, 3vw, 2rem);
        margin: 0 0 20px;
        padding-left: 16px;
    }

    .hobby-content {
        font-size: .95rem;
        font-weight: 300;
        line-height: 1.85;
        color: var(--ink-3);
        padding-left: 16px;
    }

    .hobby-content p {
        margin: 0 0 16px;
    }

    .hobby-content p:last-child {
        margin: 0;
    }

    .timeline-section {
        margin-bottom: 100px;
    }

    .section-title {
        font-family: var(--serif);
        font-weight: 300;
        font-size: clamp(2rem, 4vw, 3rem);
        text-align: center;
        margin: 0 0 40px;
    }

    .horizontal-scroll {
        display: flex;
        gap: 24px;
        overflow-x: auto;
        padding-bottom: 24px;
        scroll-snap-type: x mandatory;
        scrollbar-width: thin;
        scrollbar-color: var(--gold) transparent;
    }

    .horizontal-scroll::-webkit-scrollbar {
        height: 6px;
    }

    .horizontal-scroll::-webkit-scrollbar-thumb {
        background: var(--gold);
        border-radius: 10px;
    }

    .timeline-card {
        flex: 0 0 320px;
        scroll-snap-align: start;
        padding: 32px;
        border-radius: 20px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .95), rgba(247, 244, 236, .7));
        border: 1px solid rgba(255, 255, 255, .8);
        box-shadow: var(--shadow-1);
        transition: transform .4s var(--ease);
    }

    .timeline-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-2);
    }

    .timeline-year {
        font-family: var(--serif);
        font-size: 2rem;
        font-style: italic;
        color: var(--gold);
        margin-bottom: 12px;
        display: block;
    }

    .timeline-card h4 {
        font-family: var(--serif);
        font-size: 1.2rem;
        margin: 0 0 12px;
    }

    .timeline-card p {
        font-size: .9rem;
        font-weight: 300;
        color: var(--ink-3);
        line-height: 1.7;
        margin: 0;
    }

    .faq-section {
        margin-bottom: 120px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    details.glass-accordion {
        border-radius: 20px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .9), rgba(247, 244, 236, .65));
        border: 1px solid rgba(255, 255, 255, .7);
        box-shadow: var(--shadow-1);
        margin-bottom: 16px;
        overflow: hidden;
        transition: box-shadow .3s;
    }

    details.glass-accordion[open] {
        box-shadow: var(--shadow-2);
    }

    details.glass-accordion summary {
        padding: 24px 32px;
        cursor: pointer;
        font-family: var(--serif);
        font-size: 1.2rem;
        color: var(--ink);
        display: flex;
        justify-content: space-between;
        align-items: center;
        list-style: none;
    }

    details.glass-accordion summary::-webkit-details-marker {
        display: none;
    }

    details.glass-accordion summary::after {
        content: "+";
        font-family: var(--sans);
        font-size: 1.5rem;
        color: var(--gold);
        transition: transform .4s;
    }

    details.glass-accordion[open] summary::after {
        transform: rotate(45deg);
    }

    .accordion-body {
        padding: 0 32px 32px;
        font-size: .95rem;
        font-weight: 300;
        line-height: 1.8;
        color: var(--ink-3);
    }

    .hobby-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        padding-bottom: 120px;
    }

    .stat-box {
        position: relative;
        padding: 48px 32px;
        text-align: center;
        border-radius: 24px;
        background: linear-gradient(180deg, rgba(255, 255, 255, .9), rgba(247, 244, 236, .65));
        border: 1px solid rgba(255, 255, 255, .7);
        box-shadow: var(--shadow-1);
        transition: transform .5s, box-shadow .5s;
    }

    .stat-box:hover {
        transform: translateY(-6px);
        box-shadow: var(--shadow-2);
    }

    .stat-icon {
        font-size: 2.5rem;
        display: block;
        margin: 0 auto 20px;
    }

    .stat-box .label {
        font-size: .74rem;
        font-weight: 600;
        letter-spacing: .18em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 12px;
        display: block;
    }

    .stat-box .value {
        font-family: var(--serif);
        font-size: 1.5rem;
        color: var(--ink);
    }

    .reveal {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 1s, transform 1s;
    }

    .reveal.in {
        opacity: 1;
        transform: translateY(0);
    }

    @media(max-width:1024px) {
        .content-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .hobby-stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:768px) {

        .content-grid,
        .hobby-stats {
            grid-template-columns: 1fr;
        }

        .content-card::before {
            display: none;
        }

        .content-card h2,
        .hobby-content {
            padding-left: 0;
        }

        .floating-note,
        .cursor-glow {
            display: none;
        }
    }

    @media(prefers-reduced-motion:reduce) {

        .hobby-music *,
        .hobby-music *::before,
        .hobby-music *::after {
            animation: none !important;
            transition: none !important;
        }

        .reveal {
            opacity: 1;
            transform: none;
        }

        .marquee-track {
            animation: none;
        }
    }
</style>

<!-- Reading Progress -->
<div class="read-progress" id="readProgress"></div>

<!-- Cursor Glow -->
<div class="cursor-glow" id="cursorGlow"></div>

<!-- Background -->
<div class="music-bg" id="musicBg" aria-hidden="true"></div>

<main class="hobby-music">

    <!-- Floating Music Notes -->
    <span class="floating-note note-1">♪</span>
    <span class="floating-note note-2">♫</span>
    <span class="floating-note note-3">♬</span>
    <span class="floating-note note-4">♪</span>

    <div class="container">

        <!-- BACK TO IVAN - PRESERVED -->
        <a href="<?php echo esc_url(home_url('/friends/john/')); ?>" class="back-link">Back to Ivan</a>

        <!-- HERO SECTION -->
        <section class="hobby-hero">

            <div class="icon-wrapper">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M9 18V5l12-2v13" />
                    <circle cx="6" cy="18" r="3" />
                    <circle cx="18" cy="16" r="3" />
                </svg>
            </div>

            <div class="hero-text">
                <p class="kicker">Melodies • Emotions • Memories</p>
                <h1 class="reveal">Listening to <em>Music.</em></h1>
            </div>

            <!-- HERO IMAGE -->
            <div class="hero-image-frame reveal" data-tilt>
                <img
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/ivan-music.jpg'); ?>"
                    alt="Ivan listening to music">
            </div>

        </section>

        <!-- DYNAMIC QUOTE -->
        <blockquote class="hobby-quote reveal">
            <?php if (!empty($first_para)) : ?>
                <?php echo $first_para; ?>
            <?php else : ?>
                “Sometimes, all you need is a good song to make the moment better.
                Music gives every feeling <em>its own melody.</em>”
            <?php endif; ?>
        </blockquote>

    </div>

    <!-- MARQUEE -->
    <div class="marquee-section reveal">
        <div class="marquee-track">
            <span>Feel the Rhythm</span>
            <span>Every Song Has a Story</span>
            <span>Music and Memories</span>
            <span>Listen and Relax</span>
            <span>Soundtrack of Life</span>
            <span>Feel the Rhythm</span>
            <span>Every Song Has a Story</span>
            <span>Music and Memories</span>
            <span>Listen and Relax</span>
            <span>Soundtrack of Life</span>
        </div>
    </div>

    <div class="container">

        <!-- CONTENT GRID -->
        <section class="content-grid">

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Connection.</em></h2>
                <div class="hobby-content">
                    <p>Music is one of the simple things that makes my everyday life more enjoyable. I like listening to different songs depending on my mood and the kind of day I am having.</p>
                    <p>Sometimes, a familiar melody can bring back memories or make an ordinary moment feel special.</p>
                </div>
            </div>

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Experience.</em></h2>
                <div class="hobby-content">
                    <p>Whether I am relaxing, traveling, studying, or taking a break, listening to music gives me a chance to enjoy my own space.</p>
                    <p>It helps me slow down, focus, and appreciate the little moments throughout the day.</p>
                </div>
            </div>

            <div class="content-card reveal" data-tilt>
                <h2>The <em>Emotion.</em></h2>
                <div class="hobby-content">
                    <p>Every song has its own feeling and message. Some songs bring happiness, while others help me reflect and understand my emotions.</p>
                    <p>That is what makes music special: it can express things that are sometimes difficult to put into words.</p>
                </div>
            </div>

        </section>

        <!-- MUSIC JOURNEY -->
        <section class="timeline-section reveal">

            <h2 class="section-title">My Music <em>Moments.</em></h2>

            <div class="horizontal-scroll">

                <div class="timeline-card">
                    <span class="timeline-year">01</span>
                    <h4>Discovering Music</h4>
                    <p>Music became one of the things I enjoyed during my free time. I started exploring different songs and sounds.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">02</span>
                    <h4>Finding My Favorites</h4>
                    <p>As I listened to more songs, I began discovering the styles and melodies that matched my taste.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">03</span>
                    <h4>Music in Everyday Life</h4>
                    <p>Listening to music became part of my routine, especially during relaxing moments and free time.</p>
                </div>

                <div class="timeline-card">
                    <span class="timeline-year">04</span>
                    <h4>Making Memories</h4>
                    <p>Some songs became connected to special experiences, making them more meaningful every time I hear them.</p>
                </div>

            </div>
        </section>

        <!-- FAQ -->
        <section class="faq-section reveal">

            <h2 class="section-title">Music <em>Thoughts.</em></h2>

            <details class="glass-accordion">
                <summary>Why do you enjoy listening to music?</summary>
                <div class="accordion-body">
                    <p>I enjoy listening to music because it helps me relax, improve my mood, and enjoy my free time. It also gives me something to connect with emotionally.</p>
                </div>
            </details>

            <details class="glass-accordion">
                <summary>When do you usually listen to music?</summary>
                <div class="accordion-body">
                    <p>I enjoy listening to music whenever I have free time, especially when relaxing, traveling, or taking a break from daily activities.</p>
                </div>
            </details>

            <details class="glass-accordion">
                <summary>What makes a song special to you?</summary>
                <div class="accordion-body">
                    <p>A song becomes special when its melody, lyrics, or message connects with my feelings or reminds me of a memorable experience.</p>
                </div>
            </details>

        </section>

        <!-- STATS -->
        <section class="hobby-stats reveal">

            <div class="stat-box" data-tilt>
                <span class="stat-icon">🎧</span>
                <span class="label">Favorite Activity</span>
                <div class="value">Listening to Music</div>
            </div>

            <div class="stat-box" data-tilt>
                <span class="stat-icon">🎵</span>
                <span class="label">Music Brings</span>
                <div class="value">Good Vibes</div>
            </div>

            <div class="stat-box" data-tilt>
                <span class="stat-icon">💭</span>
                <span class="label">Music Connection</span>
                <div class="value">Memories & Emotions</div>
            </div>

        </section>

    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const isDesktop = window.matchMedia('(min-width: 769px)').matches;

        // 1. Reveal Animation
        const reveals = document.querySelectorAll('.hobby-music .reveal');

        if ('IntersectionObserver' in window && !reduceMotion) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -60px 0px'
            });

            reveals.forEach(item => observer.observe(item));
        } else {
            reveals.forEach(item => item.classList.add('in'));
        }

        // 2. Reading Progress
        const progressBar = document.getElementById('readProgress');

        if (progressBar) {
            window.addEventListener('scroll', () => {
                const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;

                progressBar.style.width =
                    (scrollHeight > 0 ? scrollTop / scrollHeight * 100 : 0) + '%';
            }, {
                passive: true
            });
        }

        // 3. Cursor Glow and Background Parallax
        const cursorGlow = document.getElementById('cursorGlow');
        const musicBg = document.getElementById('musicBg');

        if (isDesktop && !reduceMotion) {
            document.addEventListener('mousemove', (e) => {

                if (cursorGlow) {
                    cursorGlow.style.left = e.clientX + 'px';
                    cursorGlow.style.top = e.clientY + 'px';
                }

                if (musicBg) {
                    const x = (e.clientX / window.innerWidth - 0.5) * 2;
                    const y = (e.clientY / window.innerHeight - 0.5) * 2;

                    musicBg.style.transform =
                        `translate(${x * 20}px, ${y * 20}px)`;
                }

            }, {
                passive: true
            });
        }

        // 4. 3D Tilt
        if (isDesktop && !reduceMotion) {
            document.querySelectorAll('.hobby-music [data-tilt]').forEach(card => {

                card.addEventListener('mousemove', e => {
                    const r = card.getBoundingClientRect();
                    const px = (e.clientX - r.left) / r.width - 0.5;
                    const py = (e.clientY - r.top) / r.height - 0.5;

                    card.style.transform =
                        `perspective(1000px) rotateY(${px * 5}deg) rotateX(${-py * 5}deg) translateY(-4px)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = '';
                });

            });
        }

    });
</script>

<?php get_footer(); ?>