@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oswald:400,500,600|Jost:400|Source+Sans+3:400,600&display=swap">
<style>
    body.Burger .navigation-holder,
    body.Burger .footer-background,
    body.Burger .mw-powered-by { display: none !important; }
    .bh-page { background: #fff; color: #2b2b2b; font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .bh-page h1, .bh-page h2, .bh-page h3, .bh-page p, .bh-page a, .bh-page li { font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .bh-page h1, .bh-page h2, .bh-page h3 { font-family: Oswald, "Arial Narrow", sans-serif; }
    .bh-page a { text-decoration: none; }
    .bh-header { background: #333; position: relative; }
    .bh-bar {
        width: min(1200px, calc(100% - 48px));
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 74px;
        gap: 16px;
        flex-wrap: nowrap;
    }
    .bh-page a.bh-word {
        color: #ffae00;
        font-family: Oswald, "Arial Narrow", sans-serif;
        font-size: 28px;
        letter-spacing: 0.02em;
        white-space: nowrap;
    }
    .bh-nav { display: flex; gap: 8px; list-style: none; margin: 0; padding: 0; }
    .bh-page .bh-nav a { color: #fff; font-size: 15px; letter-spacing: 0.06em; padding: 8px 12px; }
    .bh-menu-btn {
        display: none;
        width: 25px;
        height: 25px;
        border: 0;
        background: transparent;
        padding: 0;
        flex-direction: column;
        justify-content: center;
        gap: 4px;
    }
    .bh-menu-btn span { display: block; width: 18px; height: 2px; background: #fff; }
    .bh-hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background: #111 center / cover no-repeat;
        position: relative;
    }
    .bh-hero:after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.43); }
    .bh-hero div { position: relative; z-index: 1; padding: 24px; }
    .bh-hero h1, .bh-hero p { color: #fff; }
    .bh-hero h1 { margin: 0 0 18px; font-size: 92px; letter-spacing: 0.02em; line-height: 1; }
    .bh-hero p { margin: 0; font-size: 22px; }
    .bh-story { padding: 70px 20px; text-align: center; }
    .bh-mark { color: #ffae00; margin-bottom: 12px; }
    .bh-story h2 {
        margin: 0 auto 16px;
        max-width: 609px;
        font-size: 64px;
        font-weight: 400;
        line-height: 96px;
        letter-spacing: 0.03em;
        color: #1c1c1c;
    }
    .bh-story p { margin: 0 auto; max-width: 640px; color: #333; font-size: 20px; line-height: 1.5; }
    .bh-menu-band {
        min-height: 450px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #222 center / cover no-repeat;
        position: relative;
    }
    .bh-menu-band:after { content: ""; position: absolute; inset: 0; background: rgba(34,34,34,0.5); }
    .bh-menu-band h2 {
        position: relative;
        z-index: 1;
        margin: 0;
        padding: 0;
        width: fit-content;
        color: #fff;
        font-family: Jost, sans-serif;
        font-size: 92px;
        font-weight: 400;
        line-height: 133px;
        letter-spacing: normal;
        text-align: center;
    }
    .bh-dishes-wrap { background: #333; padding: 36px 0 48px; }
    .bh-dishes {
        width: min(1140px, calc(100% - 32px));
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        column-gap: 24px;
        row-gap: 106px;
    }
    .bh-dishes h3 { margin: 0 0 8px; color: #fff; font-size: 16px; font-weight: 500; }
    .bh-dishes p { margin: 0; color: #fff; line-height: 1.55; }
    .bh-gallery { background: #333; padding: 48px 0 36px; position: relative; }
    .bh-slide { display: none; justify-content: center; }
    .bh-slide.is-on { display: flex; }
    .bh-slide img { width: min(880px, 86vw); height: auto; max-height: 70vh; object-fit: cover; display: block; }
    .bh-gal-nav { display: flex; justify-content: center; gap: 12px; margin-top: 16px; }
    .bh-gal-nav button {
        width: 42px;
        height: 42px;
        border: 1px solid #ffae00;
        background: transparent;
        color: #ffae00;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
    }
    .bh-contact { background: #333; color: #fff; padding: 50px 0 20px; }
    .bh-contact-grid {
        display: grid;
        grid-template-columns: 5fr 7fr;
        gap: 24px;
        align-items: stretch;
        width: min(1200px, calc(100% - 24px));
        margin: 0 auto;
    }
    .bh-contact h2 { color: #fff; font-size: 52px; margin: 0 0 16px; }
    .bh-contact p, .bh-contact a { color: #fff; font-size: 20px; margin: 0 0 8px; display: block; }
    .bh-contact a { color: #ffc800; }
    .bh-social { display: flex; gap: 16px; margin-top: 18px; }
    .bh-social a {
        width: 40px;
        height: 40px;
        color: #ffae00;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .bh-social svg { width: 36px; height: 36px; display: block; fill: currentColor; }
    .bh-map { min-height: 400px; background: #222; }
    .bh-map img { width: 100%; height: 100%; min-height: 400px; border: 0; display: block; object-fit: cover; }
    .bh-cta { background: #333; text-align: center; padding: 64px 20px 28px; }
    .bh-cta h2 { color: #fff; font-size: 52px; max-width: 760px; margin: 0 auto 28px; line-height: 78px; }
    .bh-call {
        display: inline-block;
        background: #ffae00;
        color: #fff;
        padding: 12px 28px;
        font-weight: 700;
        letter-spacing: 0.04em;
    }
    .bh-page p.bh-fine { margin: 0; padding: 16px 12px 28px; text-align: center; color: #ddd; background: #333; font-size: 14px; }
    @media (max-width: 1024px) {
        .bh-menu-btn { display: inline-flex; }
        .bh-header nav { display: none; }
        .bh-header.is-open nav {
            display: block;
            position: absolute;
            left: 0;
            right: 0;
            top: 74px;
            background: #333;
            z-index: 5;
            padding: 8px 16px 16px;
        }
        .bh-header.is-open .bh-nav { flex-direction: column; }
        .bh-hero h1 { font-size: 32px; }
        .bh-menu-band h2 { font-size: 48px; }
        .bh-cta h2 { font-size: 25px; }
        .bh-dishes, .bh-contact-grid { grid-template-columns: 1fr; }
    }
/* mw-menu-close */
.bh-header.is-open .bh-menu-btn { position: relative; }
.bh-header.is-open .bh-menu-btn span { visibility: hidden; }
.bh-header.is-open .bh-menu-btn::before {
    content: "\00d7";
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 32px;
    line-height: 1;
    font-weight: 300;
    pointer-events: none;
}

</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="bh-page">
    <header class="bh-header">
        <div class="bh-bar">
            <a class="bh-word" href="{{ site_url() }}">BURGER HOUSE</a>
            <button class="bh-menu-btn" type="button" aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
            <nav aria-label="Primary">
                <ul class="bh-nav">
                    <li><a href="{{ site_url() }}">HOME</a></li>
                    <li><a href="{{ site_url() }}#about">ABOUT</a></li>
                    <li><a href="{{ site_url() }}#menu">MENU</a></li>
                    <li><a href="{{ site_url() }}#gallery">GALLERY</a></li>
                    <li><a href="{{ site_url() }}#contacts">CONTACTS</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="bh-hero" style="background-image: url('{{ template_asset('img/content/83365160-094b-4f66-bacf-a854fa376ae9jpg.jpg') }}');">
        <div>
            <h1>BURGER HOUSE</h1>
            <p>London WC1E 5DN, United Kingdom</p>
        </div>
    </section>

    <section class="bh-story" id="about">
        <div class="bh-mark" aria-hidden="true">
            <svg width="64" height="48" viewBox="0 0 64 48" fill="currentColor"><path d="M6 18c0-8 10-14 26-14s26 6 26 14-10 10-26 10S6 26 6 18zm4 4c2 6 10 10 22 10s20-4 22-10H10zm2 8h40v4c0 6-8 10-20 10S12 36 12 30v-0z"/></svg>
        </div>
        <h2>THE BEST BURGERS IN TOWN</h2>
        <p>We cook delicious and somewhat healthy. All burgers are prepared by baking not fried. Welcome to try our latest product. Bigarmag burger with 100 percent beef, aged for at least 35 days and cooked according to the special technology of our proven chefs.</p>
    </section>

    <section class="bh-menu-band" id="menu" style="background-image: url('{{ template_asset('img/content/oliver-sjostrom-cff-w0adwia-unsplash-1jpg.jpg') }}');">
        <h2>MENU</h2>
    </section>

    <section class="bh-dishes-wrap">
        <div class="bh-dishes">
            <article>
                <h3>Buttermilk Flapjacks — 8€</h3>
                <p>Two flapjacks served with molasses and our signature sassafras-infused whipped cream.</p>
            </article>
            <article>
                <h3>Sourdough Biscuits — 8€</h3>
                <p>Four small biscuits served with boysenberry and blackberry compote and rosemary lard or apple maple butter.</p>
            </article>
            <article>
                <h3>Grits &amp; Strawberries — 9€</h3>
                <p>Corn grits and local beans known as Arizona Strawberries. Served with onion, garlic, poblano, and ham gravy.</p>
            </article>
            <article>
                <h3>Hotcakes &amp; Sausage — 9€</h3>
                <p>Cornmeal and molasses hotcakes served with sweet fennel pork sausage.</p>
            </article>
            <article>
                <h3>Baked Eggs &amp; Bacon — 6€</h3>
                <p>Cage-free eggs, house-smoked bacon, and spinach baked in an iron skillet and topped with aged cheddar. Served with two pieces of cowboy fry bread.</p>
            </article>
            <article>
                <h3>Scrapple Scramble — 9€</h3>
                <p>Cornmeal-based pork scrapple cut into chunks and scrambled with cage-free eggs. Served with a fresh tomato and two sourdough biscuits.</p>
            </article>
        </div>
    </section>

    <section class="bh-gallery" id="gallery">
        <div class="bh-slide is-on"><img src="{{ template_asset('img/content/image6jpg.jpg') }}" alt=""></div>
        <div class="bh-slide"><img src="{{ template_asset('img/content/image5-1jpg.jpg') }}" alt=""></div>
        <div class="bh-slide"><img src="{{ template_asset('img/content/image4-1jpg.jpg') }}" alt=""></div>
        <div class="bh-slide"><img src="{{ template_asset('img/content/image3-1jpg.jpg') }}" alt=""></div>
        <div class="bh-slide"><img src="{{ template_asset('img/content/image2-1jpg.jpg') }}" alt=""></div>
        <div class="bh-slide"><img src="{{ template_asset('img/content/83365160-094b-4f66-bacf-a854fa376ae9jpg.jpg') }}" alt=""></div>
        <div class="bh-gal-nav">
            <button type="button" class="bh-prev" aria-label="Previous">‹</button>
            <button type="button" class="bh-next" aria-label="Next">›</button>
        </div>
    </section>

    <section class="bh-contact" id="contacts">
        <div class="bh-contact-grid">
            <div>
                <h2>CONTACT US:</h2>
                <p>+12 345 6789</p>
                <a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a>
                <p>www.yourwebsite.com</p>
                <p>Greece, Athens</p>
                <p>We love to place promotions on our social networks.</p>
                <p>To follow them and know about them follow us.</p>
                <div class="bh-social">
                    <a href="https://facebook.com/" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg></a>
                    <a href="https://twitter.com/" aria-label="Twitter"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7.4c-.6.3-1.2.4-1.9.5a3.3 3.3 0 0 0 1.4-1.8 6.6 6.6 0 0 1-2.1.8 3.3 3.3 0 0 0-5.6 3 9.3 9.3 0 0 1-6.8-3.4 3.3 3.3 0 0 0 1 4.4 3.3 3.3 0 0 1-1.5-.4v.1a3.3 3.3 0 0 0 2.6 3.2 3.3 3.3 0 0 1-1.5.1 3.3 3.3 0 0 0 3.1 2.3A6.6 6.6 0 0 1 4 17.5 9.3 9.3 0 0 0 9 19c6 0 9.3-5 9.3-9.3v-.4A6.5 6.5 0 0 0 20 7.4z"/></svg></a>
                    <a href="https://linkedin.com/" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 9H4v11h2.5V9zM5.2 3.5A1.6 1.6 0 1 0 5.2 6.7 1.6 1.6 0 0 0 5.2 3.5zM20 13.3c0-2.7-1.4-4-3.4-4-1.6 0-2.3.9-2.7 1.5V9.2H11.4V20H14v-5.7c0-.3 0-.6.1-.8.3-.6.9-1.3 1.9-1.3 1.3 0 1.9 1 1.9 2.5V20H20v-6.7z"/></svg></a>
                </div>
            </div>
            <div class="bh-map">
                <img alt="Map of One Infinite Loop, Cupertino" src="{{ template_asset('img/map-cupertino.jpg') }}">
            </div>
        </div>
    </section>

    <section class="bh-cta">
        <h2>I’d love to show you how this can transform your life.</h2>
        <a class="bh-call" href="tel:+123456789">CALL US</a>
    </section>
    <p class="bh-fine">© All Rights Reserved.</p>
</div>
<script>
    document.querySelector('.bh-menu-btn').addEventListener('click', function () {
        var header = document.querySelector('.bh-header');
        var open = header.classList.toggle('is-open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    (function () {
        var slides = Array.prototype.slice.call(document.querySelectorAll('.bh-slide'));
        var index = 0;
        function show(next) {
            index = (next + slides.length) % slides.length;
            slides.forEach(function (slide, i) { slide.classList.toggle('is-on', i === index); });
        }
        document.querySelector('.bh-prev').addEventListener('click', function () { show(index - 1); });
        document.querySelector('.bh-next').addEventListener('click', function () { show(index + 1); });
    })();
</script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.bh-header');
    var btn = document.querySelector('.bh-menu-btn');
    var nav = document.querySelector('.bh-nav');
    if (!root || !nav) return;
    function isOpen() { return root.classList.contains('is-open'); }
    function closeMenu() {
        root.classList.remove('is-open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</div>
@endsection
