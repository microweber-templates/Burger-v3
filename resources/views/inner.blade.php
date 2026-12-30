<?php
/*
type: layout
content_type: static
name: Inner page
position: 2
description: Inner page with site header & footer
*/
?>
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

    .inner-main { padding: 120px 0 80px; background: #fff; }
    .inner-main .wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
    .inner-main .main-content { color: #2b2b2b; }
    .inner-main h1, .inner-main h2, .inner-main h3 { font-family: Oswald, "Arial Narrow", sans-serif; color: #1c1c1c; }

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
        .bh-cta h2 { font-size: 25px; }
        .bh-contact-grid { grid-template-columns: 1fr; }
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
                    <li><a href="{{ site_url() }}blog">BLOG</a></li>
                    <li><a href="{{ site_url() }}#contacts">CONTACTS</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="inner-main" id="top">
        <div class="wrap">
            <div class="edit main-content" data-layout-container rel="content" field="content">
                <module type="layouts" template="clean"/>
            </div>
        </div>
    </main>

    <footer>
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
            <h2>I&rsquo;d love to show you how this can transform your life.</h2>
            <a class="bh-call" href="tel:+123456789">CALL US</a>
        </section>
        <p class="bh-fine">&copy; All Rights Reserved.</p>
    </footer>
</div>
<script>
    (function () {
        var btn = document.querySelector('.bh-menu-btn');
        var header = document.querySelector('.bh-header');
        if (!btn || !header) return;
        btn.addEventListener('click', function () {
            var open = header.classList.toggle('is-open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
            this.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
        header.addEventListener('click', function (event) {
            if (event.target.closest('a')) header.classList.remove('is-open');
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') header.classList.remove('is-open');
        });
    })();
</script>
@endsection
