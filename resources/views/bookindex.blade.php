<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Folio & Co. — Bookstore</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,800;1,400;1,600&family=Lato:wght@300;400;700&family=DM+Serif+Display:ital@0;1&display=swap"
        rel="stylesheet">
    <style>
        /* ─── CSS Variables ─── */
        :root {
            --cream: #FAF6F0;
            --warm-white: #FDF9F4;
            --parchment: #F0E8DA;
            --sand: #E2D4C0;
            --tan: #C9B99A;
            --brown-light: #A08060;
            --brown: #7A5C3E;
            --brown-dark: #4E3620;
            --espresso: #2C1A0E;
            --amber: #C97B2E;
            --amber-light: #E8A04A;
            --gold: #D4A84B;
            --sage: #8A9B7A;
            --text-main: #2C1A0E;
            --text-muted: #7A5C3E;
        }

        /* ─── Reset & Base ─── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--cream);
            color: var(--text-main);
            overflow-x: hidden;
        }

        img {
            display: block;
            max-width: 100%;
        }

        /* ─── Utility ─── */
        .section-label {
            font-family: 'Lato', sans-serif;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.25em;
            text-transform: uppercase;
            color: var(--amber);
        }

        .divider {
            width: 50px;
            height: 2px;
            background: linear-gradient(90deg, var(--amber), var(--gold));
            border: none;
            margin: 1rem 0;
        }

        .divider.center {
            margin: 1rem auto;
        }

        /* ─── HEADER / NAV ─── */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 100;
            background: rgba(250, 246, 240, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--sand);
        }

        nav {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2.5rem;
        }

        .nav-logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .nav-logo span:first-child {
            font-family: 'DM Serif Display', serif;
            font-size: 1.6rem;
            color: var(--espresso);
            letter-spacing: 0.02em;
        }

        .nav-logo span:last-child {
            font-family: 'Lato', sans-serif;
            font-size: 0.6rem;
            letter-spacing: 0.35em;
            text-transform: uppercase;
            color: var(--brown-light);
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            font-family: 'Lato', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--brown-dark);
            text-decoration: none;
            position: relative;
            padding-bottom: 3px;
            transition: color 0.3s;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1.5px;
            background: var(--amber);
            transition: width 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--amber);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-cta {
            background: var(--brown-dark);
            color: var(--cream) !important;
            padding: 0.5rem 1.4rem;
            border-radius: 2px;
            transition: background 0.3s !important;
        }

        .nav-cta:hover {
            background: var(--amber) !important;
            color: var(--cream) !important;
        }

        .nav-cta::after {
            display: none !important;
        }

        /* ─── HERO ─── */
        .hero {
            min-height: 100vh;
            background-color: var(--warm-white);
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            overflow: hidden;
        }

        .hero-bg-text {
            position: absolute;
            top: 50%;
            left: -2%;
            transform: translateY(-50%);
            font-family: 'Playfair Display', serif;
            font-size: clamp(100px, 18vw, 220px);
            font-weight: 800;
            color: transparent;
            -webkit-text-stroke: 1px var(--sand);
            line-height: 1;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
        }

        .hero-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 9rem 3rem 5rem 5rem;
            position: relative;
            z-index: 2;
        }

        .hero-left .section-label {
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.8rem, 5vw, 4.5rem);
            font-weight: 800;
            line-height: 1.1;
            color: var(--espresso);
            margin-bottom: 1.5rem;
        }

        .hero-title em {
            font-style: italic;
            color: var(--amber);
        }

        .hero-desc {
            font-family: 'Lato', sans-serif;
            font-size: 1rem;
            font-weight: 300;
            line-height: 1.9;
            color: var(--text-muted);
            max-width: 440px;
            margin-bottom: 2.5rem;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-primary {
            background: var(--brown-dark);
            color: var(--cream);
            padding: 0.85rem 2rem;
            font-family: 'Lato', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-primary:hover {
            background: var(--amber);
            transform: translateY(-2px);
        }

        .btn-ghost {
            color: var(--brown-dark);
            font-family: 'Lato', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            border-bottom: 1.5px solid var(--brown-dark);
            padding-bottom: 2px;
            transition: color 0.3s, border-color 0.3s;
        }

        .btn-ghost:hover {
            color: var(--amber);
            border-color: var(--amber);
        }

        .hero-stats {
            display: flex;
            gap: 2.5rem;
            margin-top: 3.5rem;
            padding-top: 2rem;
            border-top: 1px solid var(--sand);
        }

        .hero-stat strong {
            display: block;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--espresso);
        }

        .hero-stat span {
            font-size: 0.7rem;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--brown-light);
        }

        .hero-right {
            position: relative;
            overflow: hidden;
            background: var(--parchment);
        }

        .hero-right::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--parchment) 0%, var(--sand) 100%);
        }

        .book-grid {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-template-rows: repeat(4, 1fr);
            gap: 1px;
            padding: 5rem 2rem 2rem;
        }

        .book-spine {
            border-radius: 2px;
            position: relative;
            overflow: hidden;
            animation: float-in 0.8s ease forwards;
            opacity: 0;
        }

        .book-spine:nth-child(1) {
            background: #8B4513;
            animation-delay: 0.1s;
            grid-row: span 2;
        }

        .book-spine:nth-child(2) {
            background: #556B2F;
            animation-delay: 0.2s;
        }

        .book-spine:nth-child(3) {
            background: #4A4A6A;
            animation-delay: 0.15s;
            grid-row: span 2;
        }

        .book-spine:nth-child(4) {
            background: #8B7355;
            animation-delay: 0.3s;
        }

        .book-spine:nth-child(5) {
            background: #704214;
            animation-delay: 0.25s;
            grid-row: span 2;
        }

        .book-spine:nth-child(6) {
            background: #5C4033;
            animation-delay: 0.35s;
        }

        .book-spine:nth-child(7) {
            background: #6B4226;
            animation-delay: 0.4s;
        }

        .book-spine:nth-child(8) {
            background: #3B5323;
            animation-delay: 0.45s;
        }

        .book-spine:nth-child(9) {
            background: #8B6914;
            animation-delay: 0.5s;
        }

        .book-spine::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.15) 0%, transparent 40%);
        }

        @keyframes float-in {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-featured-book {
            position: absolute;
            bottom: 3rem;
            right: 2rem;
            width: 140px;
            background: var(--cream);
            box-shadow: 0 20px 60px rgba(44, 26, 14, 0.25);
            padding: 1rem;
            transform: rotate(-4deg);
            animation: float-in 1s 0.6s ease forwards;
            opacity: 0;
        }

        .hero-featured-book .book-cover {
            width: 100%;
            aspect-ratio: 2/3;
            background: linear-gradient(135deg, var(--brown-dark), var(--amber));
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-featured-book .book-cover span {
            font-family: 'Playfair Display', serif;
            color: var(--cream);
            font-size: 0.7rem;
            text-align: center;
            padding: 0.5rem;
            line-height: 1.4;
        }

        .hero-featured-book p {
            font-size: 0.62rem;
            color: var(--brown-dark);
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        /* ─── READERS VIEW (Featured Books) ─── */
        .readers-view {
            padding: 7rem 0;
            background: var(--cream);
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--espresso);
            line-height: 1.15;
        }

        .section-title em {
            font-style: italic;
            color: var(--amber);
        }

        .section-sub {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 300;
            margin-top: 0.75rem;
            max-width: 480px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 2.5rem;
        }

        .tabs {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-bottom: 3rem;
        }

        .tab-btn {
            padding: 0.5rem 1.4rem;
            font-family: 'Lato', sans-serif;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            background: none;
            border: 1.5px solid var(--sand);
            color: var(--brown-light);
            cursor: pointer;
            transition: all 0.3s;
        }

        .tab-btn.active,
        .tab-btn:hover {
            background: var(--brown-dark);
            border-color: var(--brown-dark);
            color: var(--cream);
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        .book-card {
            background: var(--warm-white);
            border: 1px solid var(--sand);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(44, 26, 14, 0.12);
        }

        .book-card-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--amber);
            color: var(--cream);
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.25rem 0.6rem;
        }

        .book-card-cover {
            width: 100%;
            aspect-ratio: 3/4;
            display: flex;
            align-items: flex-end;
            padding: 1.2rem;
            position: relative;
            overflow: hidden;
        }

        .book-card-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.5) 0%, transparent 60%);
        }

        .book-card-cover-title {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: #fff;
            line-height: 1.2;
            position: relative;
            z-index: 1;
            font-weight: 600;
        }

        .book-card-body {
            padding: 1.2rem;
        }

        .book-author {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--amber);
            margin-bottom: 0.4rem;
        }

        .book-desc {
            font-size: 0.82rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 1rem;
        }

        .book-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .book-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            color: var(--espresso);
            font-weight: 600;

        }

        .book-add {
            background: var(--espresso);
            color: var(--cream);
            border: none;
            padding: 0.45rem 0.9rem;
            font-size: 0.9rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
             text-decoration: none;
        }

        .book-add:hover {
            background: var(--amber);
        }

        /* Book cover colors */
        .c1 {
            background: linear-gradient(145deg, #6B4226 0%, #C97B2E 100%);
        }

        .c2 {
            background: linear-gradient(145deg, #3B5323 0%, #8A9B7A 100%);
        }

        .c3 {
            background: linear-gradient(145deg, #4A4A6A 0%, #9090B0 100%);
        }

        .c4 {
            background: linear-gradient(145deg, #8B4513 0%, #D4A84B 100%);
        }

        .c5 {
            background: linear-gradient(145deg, #5C4033 0%, #A08060 100%);
        }

        .c6 {
            background: linear-gradient(145deg, #2C4A3E 0%, #6B9E8A 100%);
        }

        .c7 {
            background: linear-gradient(145deg, #6B2D2D 0%, #C4706A 100%);
        }

        .c8 {
            background: linear-gradient(145deg, #4E3620 0%, #9B7040 100%);
        }

        /* ─── REMARKS / TESTIMONIALS ─── */
        .remarks {
            padding: 7rem 0;
            background: var(--espresso);
            position: relative;
            overflow: hidden;
        }

        .remarks::before {
            content: '"';
            position: absolute;
            top: -2rem;
            left: 3rem;
            font-family: 'Playfair Display', serif;
            font-size: 28rem;
            color: rgba(255, 255, 255, 0.03);
            line-height: 1;
            pointer-events: none;
        }

        .remarks .section-label {
            color: var(--amber-light);
        }

        .remarks .section-title {
            color: var(--cream);
        }

        .remarks .divider.center {
            background: linear-gradient(90deg, var(--amber), var(--gold));
        }

        .remarks-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr 1fr;
            gap: 1.5rem;
            margin-top: 3.5rem;
        }

        .remark-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            padding: 2rem;
            transition: background 0.3s, transform 0.3s;
        }

        .remark-card:hover {
            background: rgba(255, 255, 255, 0.07);
            transform: translateY(-4px);
        }

        .remark-card.featured {
            background: rgba(201, 123, 46, 0.12);
            border-color: rgba(201, 123, 46, 0.3);
            grid-row: span 1;
        }

        .remark-quote {
            font-family: 'Playfair Display', serif;
            font-style: italic;
            font-size: 1.05rem;
            line-height: 1.8;
            color: rgba(250, 246, 240, 0.85);
            margin-bottom: 1.5rem;
        }

        .remark-card.featured .remark-quote {
            font-size: 1.2rem;
        }

        .remark-author {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .remark-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--cream);
            flex-shrink: 0;
        }

        .remark-name {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--cream);
        }

        .remark-role {
            font-size: 0.68rem;
            color: rgba(250, 246, 240, 0.45);
            margin-top: 1px;
        }

        /* ─── RATING SECTION ─── */
        .ratings {
            padding: 7rem 0;
            background: var(--parchment);
        }

        .ratings-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6rem;
            align-items: center;
        }

        .ratings-overall {
            text-align: center;
        }

        .big-rating {
            font-family: 'Playfair Display', serif;
            font-size: 8rem;
            font-weight: 800;
            color: var(--espresso);
            line-height: 1;
            position: relative;
            display: inline-block;
        }

        .big-rating sup {
            font-size: 2rem;
            vertical-align: super;
            color: var(--amber);
        }

        .stars-row {
            display: flex;
            justify-content: center;
            gap: 0.35rem;
            margin: 1rem 0;
        }

        .star {
            font-size: 1.4rem;
            color: var(--gold);
        }

        .rating-count {
            font-size: 0.8rem;
            color: var(--brown-light);
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-weight: 700;
        }

        .rating-badges {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .rating-badge {
            background: var(--cream);
            border: 1px solid var(--tan);
            padding: 0.5rem 1rem;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--brown-dark);
        }

        .ratings-breakdown {}

        .rating-row {
            display: grid;
            grid-template-columns: 60px 1fr 50px;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.1rem;
        }

        .rating-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--brown-dark);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .rating-label span {
            color: var(--gold);
            font-size: 0.85rem;
        }

        .rating-bar-track {
            height: 6px;
            background: var(--sand);
            border-radius: 3px;
            overflow: hidden;
        }

        .rating-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--amber), var(--gold));
            border-radius: 3px;
            animation: grow-bar 1.2s ease forwards;
            transform-origin: left;
        }

        @keyframes grow-bar {
            from {
                width: 0 !important;
            }
        }

        .rating-pct {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--brown-light);
            text-align: right;
        }

        .ratings-right-text {
            margin-top: 2.5rem;
        }

        .ratings-right-text p {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.9;
            font-weight: 300;
            margin-bottom: 1.5rem;
        }

        /* ─── FOOTER ─── */
        footer {
            background: var(--espresso);
            padding: 5rem 0 2rem;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            margin-bottom: 4rem;
        }

        .footer-brand .nav-logo span:first-child {
            color: var(--cream);
            font-size: 1.8rem;
        }

        .footer-brand .nav-logo span:last-child {
            color: rgba(250, 246, 240, 0.4);
        }

        .footer-brand p {
            margin-top: 1.2rem;
            font-size: 0.85rem;
            line-height: 1.9;
            color: rgba(250, 246, 240, 0.5);
            font-weight: 300;
            max-width: 280px;
        }

        .footer-social {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
        }

        .social-btn {
            width: 36px;
            height: 36px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(250, 246, 240, 0.5);
            text-decoration: none;
            font-size: 0.75rem;
            font-weight: 700;
            transition: all 0.3s;
        }

        .social-btn:hover {
            background: var(--amber);
            border-color: var(--amber);
            color: var(--cream);
        }

        .footer-col h4 {
            font-family: 'Lato', sans-serif;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--amber);
            margin-bottom: 1.5rem;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.75rem;
        }

        .footer-col ul li a {
            font-size: 0.85rem;
            color: rgba(250, 246, 240, 0.5);
            text-decoration: none;
            font-weight: 300;
            transition: color 0.3s;
        }

        .footer-col ul li a:hover {
            color: var(--cream);
        }

        .footer-newsletter input {
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.7rem 1rem;
            color: var(--cream);
            font-family: 'Lato', sans-serif;
            font-size: 0.82rem;
            outline: none;
            margin-bottom: 0.6rem;
            transition: border-color 0.3s;
        }

        .footer-newsletter input::placeholder {
            color: rgba(250, 246, 240, 0.3);
        }

        .footer-newsletter input:focus {
            border-color: var(--amber);
        }

        .footer-newsletter button {
            width: 100%;
            background: var(--amber);
            color: var(--cream);
            border: none;
            padding: 0.7rem;
            font-family: 'Lato', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.3s;
        }

        .footer-newsletter button:hover {
            background: var(--brown-light);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            padding-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-bottom p {
            font-size: 0.75rem;
            color: rgba(250, 246, 240, 0.3);
        }

        .footer-bottom-links {
            display: flex;
            gap: 1.5rem;
        }

        .footer-bottom-links a {
            font-size: 0.72rem;
            color: rgba(250, 246, 240, 0.3);
            text-decoration: none;
            letter-spacing: 0.05em;
            transition: color 0.3s;
        }

        .footer-bottom-links a:hover {
            color: var(--amber);
        }

        /* ─── Scroll animations ─── */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

    <!-- ░░ HEADER ░░ -->
    <header>
        <nav>
            <div class="nav-logo">
                <span>Folio & Co.</span>
                <span>Est. 2008 · Rare & New Titles</span>
            </div>
            <ul class="nav-links">
                <li><a href="#">Browse</a></li>
                <li><a href="#">New Arrivals</a></li>
                <li><a href="#">Authors</a></li>
                <li><a href="#">Events</a></li>
                <li><a href="#" class="nav-cta">Visit Store</a></li>
            </ul>
        </nav>
    </header>

    <!-- ░░ HERO ░░ -->
    <section class="hero">
        <div class="hero-bg-text">READ</div>
        <div class="hero-left">
            <span class="section-label">Welcome to Folio & Co.</span>
            <h1 class="hero-title">
                Every story<br>
                <em>deserves</em><br>
                a reader.
            </h1>
            <p class="hero-desc">
                A curated bookshop nestled in the heart of the city — where classic literature, contemporary fiction,
                and rare first editions find their devoted readers.
            </p>
            <div class="hero-actions">
                <a href="#" class="btn-primary">Explore Collection</a>
                <a href="#" class="btn-ghost">Learn Our Story</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <strong>12,400+</strong>
                    <span>Titles in Stock</span>
                </div>
                <div class="hero-stat">
                    <strong>340+</strong>
                    <span>Authors Featured</span>
                </div>
                <div class="hero-stat">
                    <strong>18yr</strong>
                    <span>Est. Legacy</span>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <div class="book-grid">
                <div class="book-spine c1"></div>
                <div class="book-spine c2"></div>
                <div class="book-spine c3"></div>
                <div class="book-spine c4"></div>
                <div class="book-spine c5"></div>
                <div class="book-spine c6"></div>
                <div class="book-spine c7"></div>
                <div class="book-spine c8"></div>
                <div class="book-spine c1"></div>
            </div>
            <div class="hero-featured-book">
                <div class="book-cover c1">
                    <span>The Old Man &amp; The Sea</span>
                </div>
                <p>Staff Pick ★★★★★</p>
            </div>
        </div>
    </section>

    <!-- ░░ READERS VIEW ░░ -->
    <section class="readers-view" id="browse">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Curated Selection</span>
                <hr class="divider center">
                <h2 class="section-title">Readers' <em>Favourites</em></h2>
                <p class="section-sub">Handpicked titles beloved by our community — from debut novels to timeless
                    classics.</p>
            </div>
            <div class="tabs fade-up">
                <button class="tab-btn active">All</button>
                <button class="tab-btn">Fiction</button>
                <button class="tab-btn">Non-Fiction</button>
                <button class="tab-btn">Poetry</button>
                <button class="tab-btn">Rare Editions</button>
            </div>
            <div class="books-grid fade-up">
                <!-- Card 1 -->
                @if ($allBooks -> isNotEmpty())
                @foreach ($allBooks as $books)


                <div class="book-card">
                    <span class="book-card-badge">Bestseller</span>
                    <div class="book-card-cover c1">
                        <p class="book-card-cover-title">{{ $books -> Book_name }}</p>
                    </div>
                    <div class="book-card-body">
                        <p class="book-author">{{ $books -> Author_name }}</p>
                        <p class="book-desc">{{ $books -> description}}</p>
                        <div class="book-footer">
                            <span class="book-price">${{ $books -> price }}</span>
                            <a href="{{ route("showpage" , $books -> slug) }}" class="book-add">PREVIEW</a>
                        </div>
                    </div>
                </div>

                @endforeach
                @else
                <h1>No data</h1>
                @endif

            </div>
        </div>
    </section>

    <!-- ░░ REMARKS ░░ -->
    <section class="remarks" id="remarks">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">What Readers Say</span>
                <hr class="divider center">
                <h2 class="section-title" style="color:var(--cream);">Words from our <em
                        style="color:var(--amber-light)">community</em></h2>
                <p class="section-sub" style="color:rgba(250,246,240,0.55);">Thousands of readers trust Folio & Co. to
                    find their next great read.</p>
            </div>
            <div class="remarks-grid fade-up">
                <div class="remark-card">
                    <p class="remark-quote">"Folio & Co. is simply the best independent bookstore I've ever visited.
                        Every staff recommendation has been a delight."</p>
                    <div class="remark-author">
                        <div class="remark-avatar" style="background:var(--amber);">S</div>
                        <div>
                            <p class="remark-name">Sarah Mitchell</p>
                            <p class="remark-role">Literary Blogger · London</p>
                        </div>
                    </div>
                </div>
                <div class="remark-card featured">
                    <p class="remark-quote">"There is a certain magic in walking into Folio & Co. — the smell of aged
                        paper, the warm lighting, the impeccable curation. It is not merely a store, it is a sanctuary
                        for those who truly love books."</p>
                    <div class="remark-author">
                        <div class="remark-avatar" style="background:var(--sage);">J</div>
                        <div>
                            <p class="remark-name">James Okafor</p>
                            <p class="remark-role">Novelist · Author of "Still Waters"</p>
                        </div>
                    </div>
                </div>
                <div class="remark-card">
                    <p class="remark-quote">"I ordered three books online and they arrived beautifully wrapped with a
                        handwritten note. That kind of touch is rare and unforgettable."</p>
                    <div class="remark-author">
                        <div class="remark-avatar" style="background:var(--brown-light);">P</div>
                        <div>
                            <p class="remark-name">Priya Sharma</p>
                            <p class="remark-role">Educator · Mumbai</p>
                        </div>
                    </div>
                </div>
                <div class="remark-card">
                    <p class="remark-quote">"Their rare editions section is extraordinary. Found a first print of
                        Nabokov I had been searching for over a decade."</p>
                    <div class="remark-author">
                        <div class="remark-avatar" style="background:#6B4A8E;">D</div>
                        <div>
                            <p class="remark-name">Dr. Elan Weiss</p>
                            <p class="remark-role">Professor of Literature</p>
                        </div>
                    </div>
                </div>
                <div class="remark-card">
                    <p class="remark-quote">"The monthly reading box subscription is absolutely worth it. Every
                        selection feels personal, not just commercial."</p>
                    <div class="remark-author">
                        <div class="remark-avatar" style="background:var(--sage);">C</div>
                        <div>
                            <p class="remark-name">Clara Jensen</p>
                            <p class="remark-role">Subscriber · Copenhagen</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ RATINGS ░░ -->
    <section class="ratings" id="ratings">
        <div class="container">
            <div class="section-header fade-up">
                <span class="section-label">Trusted by Readers</span>
                <hr class="divider center">
                <h2 class="section-title">Our <em>Rating</em></h2>
                <p class="section-sub">Honest reviews from verified customers across all platforms.</p>
            </div>
            <div class="ratings-layout fade-up">
                <div class="ratings-overall">
                    <div class="big-rating">4<sup>.9</sup></div>
                    <div class="stars-row">
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star">★</span>
                        <span class="star" style="color:var(--tan);">★</span>
                    </div>
                    <p class="rating-count">Based on 3,847 Reviews</p>
                    <div class="rating-badges">
                        <span class="rating-badge">Google ★ 4.9</span>
                        <span class="rating-badge">Trustpilot ★ 4.8</span>
                        <span class="rating-badge">Goodreads ★ 4.9</span>
                    </div>
                </div>
                <div>
                    <div class="ratings-breakdown">
                        <div class="rating-row">
                            <span class="rating-label"><span>★</span> 5</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:82%"></div>
                            </div>
                            <span class="rating-pct">82%</span>
                        </div>
                        <div class="rating-row">
                            <span class="rating-label"><span>★</span> 4</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:12%"></div>
                            </div>
                            <span class="rating-pct">12%</span>
                        </div>
                        <div class="rating-row">
                            <span class="rating-label"><span>★</span> 3</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:4%"></div>
                            </div>
                            <span class="rating-pct">4%</span>
                        </div>
                        <div class="rating-row">
                            <span class="rating-label"><span>★</span> 2</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:1.5%"></div>
                            </div>
                            <span class="rating-pct">1.5%</span>
                        </div>
                        <div class="rating-row">
                            <span class="rating-label"><span>★</span> 1</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:0.5%"></div>
                            </div>
                            <span class="rating-pct">0.5%</span>
                        </div>
                    </div>
                    <div class="ratings-right-text">
                        <p>Our readers' satisfaction is our deepest commitment. From first-time buyers to loyal
                            collectors, every experience at Folio & Co. is designed to feel extraordinary.</p>
                        <a href="#" class="btn-primary" style="display:inline-block;text-decoration:none;">Read
                            All Reviews</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ░░ FOOTER ░░ -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="nav-logo">
                        <span>Folio & Co.</span>
                        <span>Est. 2008 · Rare & New Titles</span>
                    </div>
                    <p>A sanctuary for book lovers. We believe every story deserves a home, and every reader deserves a
                        story that changes them.</p>
                    <div class="footer-social">
                        <a href="#" class="social-btn">Ig</a>
                        <a href="#" class="social-btn">Tw</a>
                        <a href="#" class="social-btn">Fb</a>
                        <a href="#" class="social-btn">Yt</a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Browse</h4>
                    <ul>
                        <li><a href="#">New Arrivals</a></li>
                        <li><a href="#">Bestsellers</a></li>
                        <li><a href="#">Fiction</a></li>
                        <li><a href="#">Non-Fiction</a></li>
                        <li><a href="#">Children's</a></li>
                        <li><a href="#">Rare Editions</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Help</h4>
                    <ul>
                        <li><a href="#">My Account</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Gift Cards</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Newsletter</h4>
                    <p
                        style="font-size:0.82rem;color:rgba(250,246,240,0.4);line-height:1.7;margin-bottom:1rem;font-weight:300;">
                        New titles, author events &amp; exclusive offers — straight to your inbox.</p>
                    <div class="footer-newsletter">
                        <input type="email" placeholder="Your email address">
                        <button type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 Folio & Co. All rights reserved.</p>
                <div class="footer-bottom-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Settings</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        // Scroll fade-in
        const observer = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    const children = e.target.querySelectorAll('.book-card, .remark-card');
                    children.forEach((child, i) => {
                        child.style.transitionDelay = `${i * 0.1}s`;
                        child.style.opacity = '0';
                        child.style.transform = 'translateY(20px)';
                        child.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                        setTimeout(() => {
                            child.style.opacity = '1';
                            child.style.transform = 'translateY(0)';
                        }, i * 100);
                    });
                }
            });
        }, {
            threshold: 0.15
        });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>
</body>

</html>
