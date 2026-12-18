@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Oswald:500,600|Source+Sans+3:400,600&display=swap">
<style>
    body.Burger .navigation-holder,
    body.Burger .footer-background { display: none !important; }
    .bh-page { background: #fff; color: #2b2b2b; font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .bh-page h1, .bh-page h2, .bh-page h3, .bh-page p, .bh-page a, .bh-page li { font-family: "Source Sans 3", "Segoe UI", sans-serif; }
    .bh-page h1, .bh-page h2, .bh-page h3 { font-family: Oswald, "Arial Narrow", sans-serif; color: #1c1c1c; }
    .bh-page p { color: #3a3a3a; }
    .bh-page a { color: #1c1c1c; text-decoration: none; }
    .bh-wrap { width: min(1100px, calc(100% - 40px)); margin: 0 auto; }
    .bh-header { background: #fff; border-bottom: 1px solid #eee; }
    .bh-bar { display: flex; align-items: center; justify-content: space-between; min-height: 74px; gap: 20px; }
    .bh-page a.bh-word { color: #ffae00; font-family: Oswald, "Arial Narrow", sans-serif; font-size: 28px; letter-spacing: 0.04em; }
    .bh-nav { display: flex; gap: 22px; list-style: none; margin: 0; padding: 0; }
    .bh-page .bh-nav a { color: #2a2a2a; font-size: 14px; letter-spacing: 0.08em; }
    .bh-hero { display: grid; grid-template-columns: 0.42fr 1fr; min-height: 520px; background: #111; }
    .bh-hero img { width: 100%; height: 100%; object-fit: cover; display: block; min-height: 420px; }
    .bh-room { position: relative; background: #222 center / cover no-repeat; display: flex; align-items: center; justify-content: center; text-align: center; min-height: 420px; }
    .bh-room:after { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.35); }
    .bh-room div { position: relative; z-index: 1; padding: 24px; }
    .bh-room h1, .bh-room p { color: #fff; }
    .bh-room h1 { margin: 0 0 12px; font-size: 64px; letter-spacing: 0.04em; color: #fff; }
    .bh-room p { margin: 0; font-size: 20px; color: #fff; }
    .bh-story, .bh-menu, .bh-gallery, .bh-contact { padding: 64px 0; }
    .bh-story { text-align: center; }
    .bh-story h2 { margin: 0 0 18px; font-size: 36px; letter-spacing: 0.04em; color: #1c1c1c; }
    .bh-page .bh-story p { margin: 0 auto 8px; max-width: 720px; color: #444; font-size: 18px; }
    .bh-menu h2, .bh-gallery h2, .bh-contact h2 { margin: 0 0 24px; text-align: center; letter-spacing: 0.06em; color: #1c1c1c; }
    .bh-dishes { display: grid; grid-template-columns: 1fr 1fr; gap: 22px 40px; }
    .bh-dishes h3 { margin: 0 0 6px; font-size: 22px; color: #1c1c1c; }
    .bh-page .bh-dishes p { margin: 0; color: #555; }
    .bh-photos { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; }
    .bh-photos img { width: 100%; height: 160px; object-fit: cover; display: block; }
    .bh-contact { background: #1c1c1c; text-align: center; }
    .bh-contact h2, .bh-contact p, .bh-contact a { color: #fff; }
    .bh-contact h2 { color: #ffae00; }
    .bh-page .bh-contact p { color: #f2f2f2; margin: 0 0 8px; }
    .bh-page .bh-contact a { color: #ffae00; }
    .bh-fine { background: #111; }
    .bh-page p.bh-fine { margin: 0; padding: 14px 0; text-align: center; color: #9a9a9a; font-size: 13px; }
    @media (max-width: 800px) {
        .bh-hero, .bh-dishes, .bh-photos { grid-template-columns: 1fr; }
        .bh-room h1 { font-size: 40px; }
        .bh-nav { gap: 12px; flex-wrap: wrap; justify-content: flex-end; }
    }
</style>
@endsection

@section('content')
<div class="bh-page">
    <header class="bh-header">
        <div class="bh-wrap bh-bar">
            <a class="bh-word" href="{{ site_url() }}">BURGER HOUSE</a>
            <ul class="bh-nav">
                <li><a href="{{ site_url() }}">HOME</a></li>
                <li><a href="{{ site_url() }}#about">ABOUT</a></li>
                <li><a href="{{ site_url() }}#menu">MENU</a></li>
                <li><a href="{{ site_url() }}#gallery">GALLERY</a></li>
                <li><a href="{{ site_url() }}#contacts">CONTACTS</a></li>
            </ul>
        </div>
    </header>

    <section class="bh-hero">
        <img src="{{ template_asset('img/content/83365160-094b-4f66-bacf-a854fa376ae9jpg.jpg') }}" alt="Burger House neon sign">
        <div class="bh-room" style="background-image: url('{{ template_asset('img/content/oliver-sjostrom-cff-w0adwia-unsplash-1jpg.jpg') }}');">
            <div>
                <h1>BURGER HOUSE</h1>
                <p>London WC1E 5DN, United Kingdom</p>
            </div>
        </div>
    </section>

    <section class="bh-story" id="about">
        <div class="bh-wrap">
            <h2>THE BEST BURGERS IN TOWN</h2>
            <p>We cook delicious and somewhat healthy.</p>
            <p>All burgers are prepared by baking not fried.</p>
            <p>Welcome to try our latest product. Bigarmag burger with 100 percent beef, aged for at least 35 days and cooked according to the special technology of our proven chefs.</p>
        </div>
    </section>

    <section class="bh-menu" id="menu">
        <div class="bh-wrap">
            <h2>MENU</h2>
            <div class="bh-dishes">
                <article>
                    <h3>Buttermilk Flapjacks — 8€</h3>
                    <p>Two flapjacks served with molasses and our signature sassafras-infused whipped cream.</p>
                </article>
                <article>
                    <h3>Hotcakes &amp; Sausage — 9€</h3>
                    <p>Cornmeal and molasses hotcakes served with sweet fennel pork sausage.</p>
                </article>
                <article>
                    <h3>Sourdough Biscuits — 8€</h3>
                    <p>Four small biscuits served with boysenberry and blackberry compote and rosemary lard or apple maple butter.</p>
                </article>
                <article>
                    <h3>Baked Eggs &amp; Bacon — 6€</h3>
                    <p>Cage-free eggs, house-smoked bacon, and spinach baked in an iron skillet and topped with aged cheddar. Served with two pieces of cowboy fry bread.</p>
                </article>
                <article>
                    <h3>Grits &amp; Strawberries — 9€</h3>
                    <p>Corn grits and local beans known as Arizona Strawberries. Served with onion, garlic, poblano, and ham gravy.</p>
                </article>
                <article>
                    <h3>Scrapple Scramble — 9€</h3>
                    <p>Cornmeal-based pork scrapple cut into chunks and scrambled with cage-free eggs. Served with a fresh tomato and two sourdough biscuits.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="bh-gallery" id="gallery">
        <div class="bh-wrap">
            <h2>GALLERY</h2>
            <div class="bh-photos">
                <img src="{{ template_asset('img/content/image2-1jpg.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/image3-1jpg.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/image4-1jpg.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/image5-1jpg.jpg') }}" alt="">
                <img src="{{ template_asset('img/content/image6jpg.jpg') }}" alt="">
            </div>
        </div>
    </section>

    <section class="bh-contact" id="contacts">
        <div class="bh-wrap">
            <h2>CONTACT US</h2>
            <p><a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a></p>
            <p>We love to place promotions on our social networks.</p>
            <p>To follow them and know about them follow us.</p>
            <p>I’d love to show you how this can transform your life.</p>
        </div>
    </section>
    <p class="bh-fine">© {{ date('Y') }} All Rights Reserved.</p>
</div>
@endsection
