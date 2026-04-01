<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>The Midnight Library — Folio & Co.</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,800;1,400;1,600&family=Lato:wght@300;400;700&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
  <style>
    :root {
      --cream:       #FAF6F0;
      --warm-white:  #FDF9F4;
      --parchment:   #F0E8DA;
      --sand:        #E2D4C0;
      --tan:         #C9B99A;
      --brown-light: #A08060;
      --brown:       #7A5C3E;
      --brown-dark:  #4E3620;
      --espresso:    #2C1A0E;
      --amber:       #C97B2E;
      --amber-light: #E8A04A;
      --gold:        #D4A84B;
      --sage:        #8A9B7A;
      --text-main:   #2C1A0E;
      --text-muted:  #7A5C3E;
    }
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Lato', sans-serif;
      background: var(--cream);
      color: var(--text-main);
      overflow-x: hidden;
    }

    /* ── HEADER ── */
    header {
      position: fixed; top: 0; left: 0; width: 100%; z-index: 100;
      background: rgba(250,246,240,0.93);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid var(--sand);
    }
    nav {
      max-width: 1280px; margin: 0 auto;
      display: flex; align-items: center; justify-content: space-between;
      padding: 1rem 2.5rem;
    }
    .nav-logo { display: flex; flex-direction: column; line-height: 1; text-decoration: none; }
    .nav-logo span:first-child {
      font-family: 'DM Serif Display', serif;
      font-size: 1.6rem; color: var(--espresso);
    }
    .nav-logo span:last-child {
      font-size: 0.6rem; letter-spacing: 0.35em;
      text-transform: uppercase; color: var(--brown-light);
    }
    .nav-links { display: flex; gap: 2rem; list-style: none; align-items: center; }
    .nav-links a {
      font-size: 0.8rem; font-weight: 700; letter-spacing: 0.1em;
      text-transform: uppercase; color: var(--brown-dark);
      text-decoration: none; position: relative; padding-bottom: 3px;
      transition: color 0.3s;
    }
    .nav-links a::after {
      content: ''; position: absolute; bottom: 0; left: 0;
      width: 0; height: 1.5px; background: var(--amber);
      transition: width 0.3s;
    }
    .nav-links a:hover { color: var(--amber); }
    .nav-links a:hover::after { width: 100%; }
    .nav-cta {
      background: var(--brown-dark); color: var(--cream) !important;
      padding: 0.5rem 1.4rem; transition: background 0.3s !important;
    }
    .nav-cta:hover { background: var(--amber) !important; }
    .nav-cta::after { display: none !important; }
    .breadcrumb {
      font-size: 0.7rem; color: var(--brown-light);
      letter-spacing: 0.08em; display: flex; align-items: center; gap: 0.5rem;
    }
    .breadcrumb a { color: var(--brown-light); text-decoration: none; transition: color 0.2s; }
    .breadcrumb a:hover { color: var(--amber); }
    .breadcrumb span { color: var(--tan); }

    /* ── HERO SECTION ── */
    .book-hero {
      padding-top: 7rem;
      background: var(--warm-white);
      position: relative; overflow: hidden;
    }
    .book-hero::before {
      content: '';
      position: absolute; top: 0; right: 0;
      width: 55%; height: 100%;
      background: linear-gradient(135deg, var(--parchment) 0%, var(--sand) 100%);
      clip-path: polygon(8% 0, 100% 0, 100% 100%, 0% 100%);
    }
    .hero-inner {
      max-width: 1280px; margin: 0 auto; padding: 3rem 2.5rem 5rem;
      display: grid; grid-template-columns: auto 1fr auto;
      gap: 4rem; align-items: start; position: relative; z-index: 2;
    }

    /* Book cover */
    .book-cover-wrap {
      position: relative; flex-shrink: 0;
    }
    .book-3d {
      width: 260px;
      position: relative;
      animation: floatBook 6s ease-in-out infinite;
    }
    @keyframes floatBook {
      0%,100% { transform: translateY(0) rotate(-2deg); }
      50%      { transform: translateY(-12px) rotate(-2deg); }
    }
    .book-face {
      width: 260px; height: 380px;
      background: linear-gradient(145deg, #4E3620 0%, #C97B2E 60%, #D4A84B 100%);
      box-shadow:
        -12px 0 0 #2a1a08,
        -14px 2px 30px rgba(0,0,0,0.4),
        0 30px 60px rgba(44,26,14,0.35);
      position: relative; overflow: hidden;
      border-radius: 2px 4px 4px 2px;
    }
    .book-face::before {
      content: '';
      position: absolute; left: 0; top: 0; bottom: 0; width: 20px;
      background: linear-gradient(90deg, rgba(0,0,0,0.3), transparent);
    }
    .book-face::after {
      content: '';
      position: absolute; inset: 0;
      background:
        repeating-linear-gradient(
          0deg,
          transparent,
          transparent 28px,
          rgba(255,255,255,0.04) 28px,
          rgba(255,255,255,0.04) 29px
        );
    }
    .book-face-content {
      position: absolute; inset: 0;
      display: flex; flex-direction: column;
      justify-content: space-between;
      padding: 2rem 1.5rem;
      z-index: 1;
    }
    .book-face-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.4rem; font-weight: 800; font-style: italic;
      color: #fff; line-height: 1.2;
      text-shadow: 0 2px 8px rgba(0,0,0,0.4);
    }
    .book-face-deco {
      width: 40px; height: 2px;
      background: var(--gold); margin: 0.8rem 0;
    }
    .book-face-author {
      font-size: 0.75rem; color: rgba(255,255,255,0.7);
      letter-spacing: 0.15em; text-transform: uppercase;
    }
    .book-face-emblem {
      font-family: 'DM Serif Display', serif;
      font-size: 2.5rem; color: rgba(255,255,255,0.1);
      text-align: right; line-height: 1;
    }
    .book-badge-wrap {
      position: absolute; top: -14px; right: -14px;
      width: 72px; height: 72px;
      background: var(--amber);
      border-radius: 50%;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      box-shadow: 0 4px 20px rgba(201,123,46,0.4);
      animation: pulse-badge 2s ease-in-out infinite;
    }
    @keyframes pulse-badge {
      0%,100% { transform: scale(1); }
      50%      { transform: scale(1.06); }
    }
    .book-badge-wrap span:first-child {
      font-family: 'Playfair Display', serif;
      font-size: 1rem; font-weight: 800; color: var(--cream); line-height: 1;
    }
    .book-badge-wrap span:last-child {
      font-size: 0.5rem; letter-spacing: 0.08em;
      text-transform: uppercase; color: rgba(255,255,255,0.8);
    }

    /* Hero right info */
    .book-info { padding-top: 0.5rem; }
    .book-genre-tags { display: flex; gap: 0.5rem; margin-bottom: 1.2rem; flex-wrap: wrap; }
    .genre-tag {
      font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em;
      text-transform: uppercase; padding: 0.3rem 0.8rem;
      border: 1.5px solid var(--amber); color: var(--amber);
    }
    .book-title-main {
      font-family: 'Playfair Display', serif;
      font-size: clamp(2.4rem, 4vw, 3.6rem);
      font-weight: 800; line-height: 1.08;
      color: var(--espresso); margin-bottom: 0.4rem;
    }
    .book-title-main em { font-style: italic; color: var(--amber); }
    .book-subtitle {
      font-family: 'Playfair Display', serif;
      font-style: italic; font-size: 1.1rem;
      color: var(--brown-light); margin-bottom: 1.5rem;
    }
    .author-line {
      display: flex; align-items: center; gap: 1rem;
      margin-bottom: 1.5rem;
    }
    .author-avatar {
      width: 44px; height: 44px; border-radius: 50%;
      background: linear-gradient(135deg, var(--brown-dark), var(--amber));
      display: flex; align-items: center; justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem; color: var(--cream); flex-shrink: 0;
    }
    .author-name {
      font-family: 'Playfair Display', serif;
      font-size: 1rem; color: var(--espresso);
    }
    .author-name span {
      display: block; font-family: 'Lato', sans-serif;
      font-size: 0.7rem; letter-spacing: 0.1em;
      text-transform: uppercase; color: var(--brown-light);
      font-style: normal; margin-top: 1px;
    }
    .rating-inline {
      display: flex; align-items: center; gap: 0.75rem;
      margin-bottom: 1.8rem; padding-bottom: 1.8rem;
      border-bottom: 1px solid var(--sand);
    }
    .stars-sm { color: var(--gold); font-size: 1rem; letter-spacing: 0.05em; }
    .rating-val {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem; color: var(--espresso); font-weight: 600;
    }
    .rating-ct {
      font-size: 0.75rem; color: var(--brown-light);
    }
    .rating-pill {
      background: rgba(201,123,46,0.1); border: 1px solid rgba(201,123,46,0.25);
      color: var(--amber); font-size: 0.65rem;
      font-weight: 700; letter-spacing: 0.1em;
      text-transform: uppercase; padding: 0.25rem 0.65rem;
    }
    .book-blurb {
      font-size: 0.95rem; line-height: 1.95;
      color: var(--text-muted); font-weight: 300;
      max-width: 600px; margin-bottom: 2rem;
    }
    .book-blurb strong { color: var(--espresso); font-weight: 700; }

    .price-row {
      display: flex; align-items: baseline; gap: 1rem; margin-bottom: 1.8rem;
    }
    .price-main {
      font-family: 'Playfair Display', serif;
      font-size: 2.4rem; color: var(--espresso); font-weight: 800;
    }
    .price-original {
      font-size: 1rem; color: var(--tan);
      text-decoration: line-through;
    }
    .price-save {
      background: var(--sage); color: var(--cream);
      font-size: 0.65rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      padding: 0.25rem 0.65rem;
    }
    .action-row { display: flex; gap: 1rem; align-items: center; margin-bottom: 1.5rem; }
    .qty-control {
      display: flex; align-items: center;
      border: 1.5px solid var(--sand);
    }
    .qty-btn {
      width: 38px; height: 46px; background: none;
      border: none; cursor: pointer;
      font-size: 1.1rem; color: var(--brown-dark);
      transition: background 0.2s;
    }
    .qty-btn:hover { background: var(--sand); }
    .qty-val {
      width: 42px; text-align: center;
      font-family: 'Playfair Display', serif;
      font-size: 1rem; color: var(--espresso);
      border: none; border-left: 1.5px solid var(--sand);
      border-right: 1.5px solid var(--sand);
      height: 46px; line-height: 46px;
    }
    .btn-cart {
      flex: 1; background: var(--brown-dark); color: var(--cream);
      border: none; padding: 0 2rem; height: 46px;
      font-family: 'Lato', sans-serif; font-size: 0.75rem;
      font-weight: 700; letter-spacing: 0.15em;
      text-transform: uppercase; cursor: pointer;
      transition: background 0.3s;
    }
    .btn-cart:hover { background: var(--amber); }
    .btn-wish {
      width: 46px; height: 46px;
      border: 1.5px solid var(--sand); background: none;
      cursor: pointer; font-size: 1.1rem; color: var(--tan);
      transition: all 0.3s; display: flex; align-items: center; justify-content: center;
    }
    .btn-wish:hover { border-color: var(--amber); color: var(--amber); background: rgba(201,123,46,0.05); }
    .delivery-note {
      display: flex; align-items: center; gap: 0.5rem;
      font-size: 0.75rem; color: var(--brown-light); font-weight: 300;
    }
    .delivery-note::before {
      content: '✓'; color: var(--sage);
      font-weight: 700; font-size: 0.8rem;
    }

    /* Hero side panel */
    .book-side-panel {
      width: 220px; flex-shrink: 0;
    }
    .side-card {
      background: var(--parchment);
      border: 1px solid var(--sand);
      padding: 1.5rem; margin-bottom: 1rem;
    }
    .side-card h5 {
      font-size: 0.65rem; font-weight: 700;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--amber); margin-bottom: 1rem;
    }
    .meta-row {
      display: flex; justify-content: space-between;
      align-items: flex-start;
      padding: 0.55rem 0; border-bottom: 1px solid var(--sand);
      gap: 0.5rem;
    }
    .meta-row:last-child { border-bottom: none; padding-bottom: 0; }
    .meta-key {
      font-size: 0.68rem; color: var(--brown-light);
      font-weight: 700; letter-spacing: 0.06em;
      text-transform: uppercase; white-space: nowrap;
    }
    .meta-val {
      font-size: 0.75rem; color: var(--espresso);
      font-weight: 400; text-align: right; line-height: 1.4;
    }
    .stock-indicator {
      display: flex; align-items: center; gap: 0.4rem;
      margin-top: 0.75rem;
    }
    .stock-dot {
      width: 8px; height: 8px; border-radius: 50%;
      background: var(--sage);
      animation: pulse-dot 1.5s ease-in-out infinite;
    }
    @keyframes pulse-dot {
      0%,100% { opacity: 1; } 50% { opacity: 0.4; }
    }
    .stock-text { font-size: 0.72rem; color: var(--sage); font-weight: 700; }
    .formats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
    .format-btn {
      background: var(--cream); border: 1.5px solid var(--sand);
      padding: 0.5rem 0.4rem; text-align: center;
      cursor: pointer; transition: all 0.25s;
    }
    .format-btn.active { border-color: var(--amber); background: rgba(201,123,46,0.06); }
    .format-btn p:first-child {
      font-size: 0.95rem; margin-bottom: 2px;
    }
    .format-btn p:last-child {
      font-size: 0.62rem; font-weight: 700; letter-spacing: 0.06em;
      text-transform: uppercase; color: var(--brown-light);
    }
    .format-btn.active p:last-child { color: var(--amber); }

    /* ── TABS DETAIL ── */
    .book-detail-tabs {
      background: var(--warm-white);
      border-top: 1px solid var(--sand);
      position: sticky; top: 68px; z-index: 50;
    }
    .detail-tabs-inner {
      max-width: 1280px; margin: 0 auto;
      padding: 0 2.5rem;
      display: flex; gap: 0;
    }
    .dtab {
      padding: 1.1rem 1.8rem;
      font-size: 0.75rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: var(--brown-light); cursor: pointer;
      border: none; background: none;
      border-bottom: 2px solid transparent;
      transition: all 0.25s;
    }
    .dtab.active { color: var(--espresso); border-bottom-color: var(--amber); }
    .dtab:hover { color: var(--espresso); }

    /* ── MAIN CONTENT ── */
    .book-content {
      max-width: 1280px; margin: 0 auto;
      padding: 4rem 2.5rem;
      display: grid;
      grid-template-columns: 1fr 360px;
      gap: 5rem;
    }

    /* Synopsis */
    .section-label {
      font-size: 0.68rem; font-weight: 700;
      letter-spacing: 0.25em; text-transform: uppercase;
      color: var(--amber);
    }
    .content-title {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem; font-weight: 800;
      color: var(--espresso); margin: 0.5rem 0 1.5rem;
    }
    .content-title em { font-style: italic; color: var(--amber); }
    .prose {
      font-size: 0.95rem; line-height: 2;
      color: var(--text-muted); font-weight: 300;
    }
    .prose p { margin-bottom: 1.2rem; }
    .prose p:last-child { margin-bottom: 0; }
    .pullquote {
      margin: 2.5rem 0;
      padding: 1.5rem 2rem;
      border-left: 3px solid var(--amber);
      background: var(--parchment);
    }
    .pullquote p {
      font-family: 'Playfair Display', serif;
      font-style: italic; font-size: 1.15rem;
      line-height: 1.7; color: var(--espresso);
      margin: 0;
    }
    .pullquote cite {
      display: block; margin-top: 0.75rem;
      font-size: 0.72rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: var(--amber);
    }

    /* Themes */
    .themes-list { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1.2rem; }
    .theme-chip {
      padding: 0.4rem 1rem;
      background: var(--parchment); border: 1px solid var(--sand);
      font-size: 0.72rem; color: var(--brown-dark); font-weight: 700;
      letter-spacing: 0.06em;
    }

    /* About author */
    .author-card {
      display: flex; gap: 1.5rem; margin-top: 1.5rem;
      padding: 2rem; background: var(--parchment);
      border: 1px solid var(--sand);
    }
    .author-card-avatar {
      width: 80px; height: 80px; flex-shrink: 0;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--brown-dark), var(--amber));
      display: flex; align-items: center; justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 2rem; color: var(--cream);
    }
    .author-card-info h4 {
      font-family: 'Playfair Display', serif;
      font-size: 1.2rem; color: var(--espresso); margin-bottom: 0.2rem;
    }
    .author-card-info span {
      font-size: 0.7rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      color: var(--amber);
    }
    .author-card-info p {
      font-size: 0.85rem; line-height: 1.8;
      color: var(--text-muted); font-weight: 300; margin-top: 0.75rem;
    }

    /* Reviews */
    .reviews-header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;
    }
    .review-sort {
      display: flex; gap: 0.4rem;
    }
    .sort-btn {
      padding: 0.35rem 0.9rem;
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em;
      text-transform: uppercase; background: none;
      border: 1.5px solid var(--sand); color: var(--brown-light);
      cursor: pointer; transition: all 0.25s;
    }
    .sort-btn.active, .sort-btn:hover {
      background: var(--brown-dark); border-color: var(--brown-dark); color: var(--cream);
    }
    .review-card {
      padding: 1.8rem 0; border-bottom: 1px solid var(--sand);
    }
    .review-card:last-child { border-bottom: none; }
    .review-top {
      display: flex; justify-content: space-between;
      align-items: flex-start; margin-bottom: 1rem;
    }
    .reviewer-info { display: flex; align-items: center; gap: 0.75rem; }
    .reviewer-av {
      width: 38px; height: 38px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Playfair Display', serif;
      font-size: 0.9rem; color: var(--cream);
    }
    .reviewer-name {
      font-size: 0.82rem; font-weight: 700; color: var(--espresso);
    }
    .reviewer-date {
      font-size: 0.68rem; color: var(--brown-light); margin-top: 1px;
    }
    .review-stars { color: var(--gold); font-size: 0.85rem; }
    .review-title {
      font-family: 'Playfair Display', serif;
      font-size: 1rem; color: var(--espresso);
      margin-bottom: 0.5rem; font-weight: 600;
    }
    .review-body {
      font-size: 0.85rem; line-height: 1.85;
      color: var(--text-muted); font-weight: 300;
    }
    .review-helpful {
      display: flex; align-items: center; gap: 0.75rem;
      margin-top: 0.9rem;
    }
    .helpful-label {
      font-size: 0.68rem; color: var(--brown-light);
    }
    .helpful-btn {
      background: none; border: 1px solid var(--sand);
      padding: 0.25rem 0.7rem;
      font-size: 0.65rem; font-weight: 700; letter-spacing: 0.08em;
      text-transform: uppercase; color: var(--brown-light);
      cursor: pointer; transition: all 0.25s;
    }
    .helpful-btn:hover { background: var(--parchment); }

    /* Sidebar */
    .book-sidebar {}
    .sidebar-widget {
      background: var(--parchment);
      border: 1px solid var(--sand);
      padding: 1.8rem; margin-bottom: 1.5rem;
    }
    .sidebar-widget h4 {
      font-size: 0.68rem; font-weight: 700;
      letter-spacing: 0.2em; text-transform: uppercase;
      color: var(--amber); margin-bottom: 1.2rem;
    }
    .progress-ring-wrap {
      display: flex; justify-content: center; margin-bottom: 1.5rem;
    }
    .score-circle {
      width: 100px; height: 100px; position: relative;
    }
    .score-circle svg { transform: rotate(-90deg); }
    .score-circle-text {
      position: absolute; inset: 0;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
    }
    .score-circle-text strong {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem; color: var(--espresso); line-height: 1;
    }
    .score-circle-text span {
      font-size: 0.6rem; letter-spacing: 0.1em;
      text-transform: uppercase; color: var(--brown-light);
    }
    .mini-bar-row {
      display: flex; justify-content: space-between;
      align-items: center; margin-bottom: 0.5rem;
    }
    .mini-bar-label {
      font-size: 0.68rem; color: var(--brown-light); font-weight: 700;
      letter-spacing: 0.05em; text-transform: uppercase;
    }
    .mini-bar-track {
      flex: 1; height: 4px;
      background: var(--sand); border-radius: 2px;
      margin: 0 0.6rem; overflow: hidden;
    }
    .mini-bar-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--amber), var(--gold));
      border-radius: 2px;
    }
    .mini-bar-val {
      font-size: 0.68rem; color: var(--brown-dark); font-weight: 700; width: 24px; text-align: right;
    }
    .also-liked { list-style: none; }
    .also-liked li {
      display: flex; align-items: center; gap: 0.9rem;
      padding: 0.75rem 0; border-bottom: 1px solid var(--sand);
      cursor: pointer; transition: opacity 0.2s;
    }
    .also-liked li:last-child { border-bottom: none; padding-bottom: 0; }
    .also-liked li:hover { opacity: 0.7; }
    .mini-cover {
      width: 38px; height: 52px; border-radius: 1px; flex-shrink: 0;
    }
    .mini-book-title {
      font-family: 'Playfair Display', serif;
      font-size: 0.82rem; color: var(--espresso); line-height: 1.3;
    }
    .mini-book-author {
      font-size: 0.65rem; color: var(--brown-light);
      margin-top: 2px; letter-spacing: 0.05em;
    }
    .mini-book-price {
      font-family: 'Playfair Display', serif;
      font-size: 0.85rem; color: var(--amber);
      margin-left: auto; flex-shrink: 0;
    }

    /* ── RELATED BOOKS ── */
    .related {
      background: var(--espresso); padding: 5rem 0;
    }
    .related .section-label { color: var(--amber-light); }
    .related-title {
      font-family: 'Playfair Display', serif;
      font-size: 2rem; font-weight: 800; color: var(--cream);
      margin: 0.5rem 0 3rem;
    }
    .related-title em { font-style: italic; color: var(--amber); }
    .related-grid {
      display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem;
    }
    .related-card {
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.08);
      cursor: pointer; transition: transform 0.3s, background 0.3s;
    }
    .related-card:hover { transform: translateY(-4px); background: rgba(255,255,255,0.08); }
    .related-cover {
      width: 100%; aspect-ratio: 3/4;
      display: flex; align-items: flex-end; padding: 1rem;
      position: relative; overflow: hidden;
    }
    .related-cover::after {
      content: ''; position: absolute; inset: 0;
      background: linear-gradient(to top, rgba(0,0,0,0.55) 0%, transparent 60%);
    }
    .related-cover-title {
      font-family: 'Playfair Display', serif;
      font-size: 0.9rem; color: #fff;
      line-height: 1.2; position: relative; z-index: 1;
    }
    .related-body { padding: 1rem; }
    .related-author {
      font-size: 0.68rem; font-weight: 700;
      letter-spacing: 0.08em; text-transform: uppercase;
      color: var(--amber); margin-bottom: 0.5rem;
    }
    .related-footer {
      display: flex; justify-content: space-between; align-items: center;
    }
    .related-price {
      font-family: 'Playfair Display', serif;
      font-size: 1rem; color: var(--cream);
    }
    .related-stars { color: var(--gold); font-size: 0.75rem; }

    /* ── FOOTER ── */
    footer {
      background: var(--espresso); padding: 5rem 0 2rem;
      border-top: 1px solid rgba(255,255,255,0.06);
    }
    .footer-grid {
      max-width: 1280px; margin: 0 auto; padding: 0 2.5rem;
      display: grid; grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem; margin-bottom: 4rem;
    }
    .footer-brand .logo-title { font-family: 'DM Serif Display', serif; font-size: 1.8rem; color: var(--cream); }
    .footer-brand .logo-sub { font-size: 0.6rem; letter-spacing: 0.35em; text-transform: uppercase; color: rgba(250,246,240,0.35); }
    .footer-brand p { margin-top: 1rem; font-size: 0.82rem; line-height: 1.9; color: rgba(250,246,240,0.45); font-weight: 300; max-width: 270px; }
    .footer-col h4 { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; color: var(--amber); margin-bottom: 1.3rem; }
    .footer-col ul { list-style: none; }
    .footer-col li { margin-bottom: 0.65rem; }
    .footer-col a { font-size: 0.82rem; color: rgba(250,246,240,0.45); text-decoration: none; font-weight: 300; transition: color 0.25s; }
    .footer-col a:hover { color: var(--cream); }
    .footer-bottom {
      max-width: 1280px; margin: 0 auto; padding: 2rem 2.5rem 0;
      border-top: 1px solid rgba(255,255,255,0.07);
      display: flex; justify-content: space-between; align-items: center;
    }
    .footer-bottom p { font-size: 0.73rem; color: rgba(250,246,240,0.28); }
    .footer-bottom-links { display: flex; gap: 1.5rem; }
    .footer-bottom-links a { font-size: 0.7rem; color: rgba(250,246,240,0.28); text-decoration: none; transition: color 0.25s; }
    .footer-bottom-links a:hover { color: var(--amber); }

    /* ── Scroll fade ── */
    .fade-up { opacity: 0; transform: translateY(28px); transition: opacity 0.7s ease, transform 0.7s ease; }
    .fade-up.visible { opacity: 1; transform: translateY(0); }

    .container { max-width: 1280px; margin: 0 auto; padding: 0 2.5rem; }
    hr.divider { width: 44px; height: 2px; background: linear-gradient(90deg, var(--amber), var(--gold)); border: none; margin: 0.75rem 0 1.5rem; }
  </style>
</head>
<body>

  <!-- ░░ HEADER ░░ -->
  <header>
    <nav>
      <a href="index.html" class="nav-logo">
        <span>Folio & Co.</span>
        <span>Est. 2008 · Rare & New Titles</span>
      </a>
      <ul class="nav-links">
        <li><a href="#">Browse</a></li>
        <li><a href="#">New Arrivals</a></li>
        <li><a href="#">Authors</a></li>
        <li><a href="#">Events</a></li>
        <li><a href="#" class="nav-cta">Visit Store</a></li>
      </ul>
    </nav>
  </header>

  <!-- ░░ BOOK HERO ░░ -->
  <section class="book-hero">
    <div class="hero-inner">

      <!-- Cover -->
      <div class="book-cover-wrap">
        <div class="book-3d">
          <div class="book-face">
            <div class="book-face-content">
              <div>
                <div class="book-face-title">{{ $book_specified -> Book_name }}</div>
                <div class="book-face-deco">{{ $book_specified -> Author_name }}</div>
                <div class="book-face-author"></div>
              </div>
              <div class="book-face-emblem">F&amp;C</div>
            </div>
          </div>
        </div>
        <div class="book-badge-wrap">
          <span>★4.9</span>
          <span>Top Pick</span>
        </div>
      </div>

      <!-- Info -->
      <div class="book-info">
        <div class="breadcrumb" style="margin-bottom:1.2rem;">
          <a href="index.html">Home</a>
          <span>/</span>
          <a href="#">Fiction</a>
          <span>/</span>
          <a href="#">Contemporary</a>
          <span>/</span>
          <span style="color:var(--brown-dark);">{{ $book_specified -> Book_name }}</span>
        </div>
        <div class="book-genre-tags">
          <span class="genre-tag">Fiction</span>
          <span class="genre-tag">Fantasy</span>
          <span class="genre-tag">Philosophy</span>
          <span class="genre-tag">Bestseller</span>
        </div>
        <h1 class="book-title-main">{{ $book_specified -> Book_name }}</h1>
        <p class="book-subtitle"> {{ $book_specified -> description }}</p>
        <div class="author-line">
          <div class="author-avatar">M</div>
          <div class="author-name">
            {{ $book_specified -> Author_name }}
            <span>Author · 8 Books Published</span>
          </div>
        </div>
        <div class="rating-inline">
          <span class="stars-sm">★★★★★</span>
          <span class="rating-val">4.9</span>
          <span class="rating-ct">{{ $book_specified -> rating }} reviews</span>
          <span class="rating-pill">Folio's Pick</span>
        </div>
        <p class="book-blurb">
          {{ $book_specified -> detail }}
        </p>
        <div class="price-row">
          <span class="price-main">${{ $book_specified -> price }}</span>
        </div>
        <div class="action-row">
          <div class="qty-control">
            <button class="qty-btn" onclick="changeQty(-1)">−</button>
            <div class="qty-val" id="qty">1</div>
            <button class="qty-btn" onclick="changeQty(1)">+</button>
          </div>
          <button class="btn-cart">Add to Cart</button>
          <button class="btn-wish" title="Wishlist">♡</button>
        </div>
        <p class="delivery-note">Free delivery on orders over $35 · Ships within 24 hours</p>
        <p class="delivery-note" style="margin-top:0.4rem;">In stock — only 12 copies remaining</p>
      </div>

      <!-- Side Panel -->
      <div class="book-side-panel">
        <div class="side-card">
          <h5>Book Details</h5>
          <div class="meta-row">
            <span class="meta-key">Publisher</span>
            <span class="meta-val">{{ $book_specified -> Author_name }}</span>
          </div>
          <div class="meta-row">
            <span class="meta-key">Published</span>
            <span class="meta-val">{{ $book_specified -> created_at }}</span>
          </div>
          <div class="meta-row">
            <span class="meta-key">Pages</span>
            <span class="meta-val">304 pages</span>
          </div>
          <div class="meta-row">
            <span class="meta-key">Language</span>
            <span class="meta-val">English</span>
          </div>
          <div class="meta-row">
            <span class="meta-key">ISBN{{ $book_specified -> id }}</span>
            <span class="meta-val">978-0525559474</span>
          </div>
          <div class="meta-row">
            <span class="meta-key">Edition</span>
            <span class="meta-val">First Hardcover</span>
          </div>
          <div class="stock-indicator">
            <div class="stock-dot"></div>
            <span class="stock-text">In Stock — Ready to Ship</span>
          </div>
        </div>
        <div class="side-card">
          <h5>Format</h5>
          <div class="formats-grid">
            <div class="format-btn active">
              <p>📖</p>
              <p>Hardcover</p>
            </div>
            <div class="format-btn">
              <p>📚</p>
              <p>Paperback</p>
            </div>
            <div class="format-btn">
              <p>📱</p>
              <p>eBook</p>
            </div>
            <div class="format-btn">
              <p>🎧</p>
              <p>Audio</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- ░░ RELATED BOOKS ░░ -->
  <section class="related">
    <div class="container">
      <span class="section-label">You May Also Enjoy</span>
      <h2 class="related-title">More <em>Reads</em> Like This</h2>
      <div class="related-grid">
        <div class="related-card">
          <div class="related-cover" style="background:linear-gradient(145deg,#3B5323,#8A9B7A)">
            <p class="related-cover-title">A Gentleman<br>in Moscow</p>
          </div>
          <div class="related-body">
            <p class="related-author">Amor Towles</p>
            <div class="related-footer">
              <span class="related-price">$14.99</span>
              <span class="related-stars">★★★★★</span>
            </div>
          </div>
        </div>
        <div class="related-card">
          <div class="related-cover" style="background:linear-gradient(145deg,#4A4A6A,#9090B0)">
            <p class="related-cover-title">Anxious People</p>
          </div>
          <div class="related-body">
            <p class="related-author">Fredrik Backman</p>
            <div class="related-footer">
              <span class="related-price">$13.99</span>
              <span class="related-stars">★★★★★</span>
            </div>
          </div>
        </div>
        <div class="related-card">
          <div class="related-cover" style="background:linear-gradient(145deg,#6B2D2D,#C4706A)">
            <p class="related-cover-title">The Alchemist</p>
          </div>
          <div class="related-body">
            <p class="related-author">Paulo Coelho</p>
            <div class="related-footer">
              <span class="related-price">$12.50</span>
              <span class="related-stars">★★★★☆</span>
            </div>
          </div>
        </div>
        <div class="related-card">
          <div class="related-cover" style="background:linear-gradient(145deg,#2C4A3E,#6B9E8A)">
            <p class="related-cover-title">Eleanor Oliphant is Completely Fine</p>
          </div>
          <div class="related-body">
            <p class="related-author">Gail Honeyman</p>
            <div class="related-footer">
              <span class="related-price">$13.99</span>
              <span class="related-stars">★★★★★</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ░░ FOOTER ░░ -->
  <footer>
    <div class="footer-grid">
      <div class="footer-brand">
        <p class="logo-title" style="font-family:'DM Serif Display',serif;font-size:1.8rem;color:var(--cream);">Folio & Co.</p>
        <p class="logo-sub" style="font-size:0.6rem;letter-spacing:0.35em;text-transform:uppercase;color:rgba(250,246,240,0.35);">Est. 2008 · Rare & New Titles</p>
        <p>A sanctuary for book lovers. We believe every story deserves a home, and every reader deserves a story that changes them.</p>
      </div>
      <div class="footer-col">
        <h4>Browse</h4>
        <ul>
          <li><a href="#">New Arrivals</a></li>
          <li><a href="#">Bestsellers</a></li>
          <li><a href="#">Fiction</a></li>
          <li><a href="#">Non-Fiction</a></li>
          <li><a href="#">Rare Editions</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Help</h4>
        <ul>
          <li><a href="#">My Account</a></li>
          <li><a href="#">Track Order</a></li>
          <li><a href="#">Returns</a></li>
          <li><a href="#">Gift Cards</a></li>
          <li><a href="#">Contact Us</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Connect</h4>
        <ul>
          <li><a href="#">Instagram</a></li>
          <li><a href="#">Twitter / X</a></li>
          <li><a href="#">Facebook</a></li>
          <li><a href="#">Newsletter</a></li>
          <li><a href="#">Book Club</a></li>
        </ul>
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
  </footer>

  <script>
    // Quantity control
    function changeQty(d) {
      const el = document.getElementById('qty');
      let v = parseInt(el.textContent) + d;
      if (v < 1) v = 1;
      el.textContent = v;
    }

    // Format buttons
    document.querySelectorAll('.format-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.format-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });

    // Tab switching
    const tabIds = ['synopsis','author','reviews','awards'];
    function switchTab(btn, id) {
      document.querySelectorAll('.dtab').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      tabIds.forEach(t => {
        const el = document.getElementById('tab-' + t);
        if (el) el.style.display = t === id ? 'block' : 'none';
      });
    }

    // Review sort buttons
    document.querySelectorAll('.sort-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.sort-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
      });
    });

    // Wishlist toggle
    const wishBtn = document.querySelector('.btn-wish');
    wishBtn.addEventListener('click', () => {
      wishBtn.textContent = wishBtn.textContent === '♡' ? '♥' : '♡';
      wishBtn.style.color = wishBtn.textContent === '♥' ? 'var(--amber)' : '';
      wishBtn.style.borderColor = wishBtn.textContent === '♥' ? 'var(--amber)' : '';
    });

    // Scroll fade-in
    const obs = new IntersectionObserver(entries => {
      entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.12 });
    document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));
  </script>
</body>
</html>
