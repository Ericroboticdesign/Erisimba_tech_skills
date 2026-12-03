<?php
$siteName = 'Eric Simba TechHub Digital Skills Center';
$description = 'Digital technology services and practical digital skills training.';
?><!doctype html>
<html lang="rw">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
  <meta name="robots" content="index,follow">
  <title><?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?></title>
  <style>
    :root{color-scheme:dark;--bg:#0b1220;--panel:#121d30;--text:#eef4ff;--muted:#b7c4d8;--accent:#53d6b3;--line:#263750}
    *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--bg);color:var(--text);font:16px/1.65 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    a{color:inherit}.wrap{width:min(1080px,92%);margin:auto}.nav{display:flex;justify-content:space-between;align-items:center;gap:18px;padding:20px 0}.brand{font-weight:800;text-decoration:none}.navlinks{display:flex;gap:18px;flex-wrap:wrap}.navlinks a{color:var(--muted);text-decoration:none}.navlinks a:hover{color:var(--accent)}
    .hero{padding:80px 0 70px;background:radial-gradient(ellipse at 80% 10%,#163d4b 0,transparent 42%)}.tag{color:var(--accent);font-weight:700;letter-spacing:.08em;text-transform:uppercase}.hero h1{max-width:850px;margin:12px 0;font-size:clamp(2.4rem,7vw,5rem);line-height:1.04}.hero p{max-width:700px;color:var(--muted);font-size:1.15rem}.button{display:inline-block;margin:12px 10px 0 0;padding:11px 18px;border-radius:9px;background:var(--accent);color:#082019;text-decoration:none;font-weight:800}.button.secondary{background:transparent;color:var(--text);border:1px solid var(--line)}
    section{padding:54px 0}.section-title{font-size:2rem;margin:0 0 8px}.intro{color:var(--muted);max-width:720px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:16px;margin-top:24px}.card{padding:22px;border:1px solid var(--line);border-radius:14px;background:var(--panel)}.card h3{margin:0 0 8px;color:var(--accent)}.card p{margin:0;color:var(--muted)}.contact{border-top:1px solid var(--line);border-bottom:1px solid var(--line);background:#0e1929}.small{color:var(--muted);font-size:.92rem}footer{padding:28px 0;color:var(--muted)}
    @media(max-width:600px){.nav{align-items:flex-start;flex-direction:column}.hero{padding:55px 0}}
  </style>
</head>
<body>
  <header class="wrap">
    <nav class="nav" aria-label="Main navigation">
      <a class="brand" href="#home">Eric Simba TechHub</a>
      <div class="navlinks"><a href="#about">Ibyerekeye</a><a href="#services">Serivisi</a><a href="#training">Amahugurwa</a><a href="#contact">Twandikire</a></div>
    </nav>
  </header>
  <main>
    <section class="hero" id="home"><div class="wrap">
      <div class="tag">Digital Technology • Skills • Training</div>
      <h1>Eric Simba TechHub Digital Skills Center</h1>
      <p>Dufasha abantu n’ibigo guteza imbere ubumenyi n’imikorere bakoresheje ikoranabuhanga. Twiga, tugakora, tugahanga udushya.</p>
      <a class="button" href="#services">Reba serivisi</a><a class="button secondary" href="#contact">Twandikire</a>
    </div></section>
    <section id="about"><div class="wrap">
      <h2 class="section-title">Ibyerekeye ikigo</h2>
      <p class="intro">Eric Simba TechHub Digital Skills Center ni urubuga rwibanda ku mahugurwa y’ubumenyi bwa mudasobwa n’ikoranabuhanga, serivisi za digitale, no gufasha abantu gutegura ibitekerezo byabo mu buryo bw’ikoranabuhanga.</p>
    </div></section>
    <section id="services"><div class="wrap">
      <h2 class="section-title">Serivisi za Digital Technology</h2>
      <p class="intro">Hitamo ibyo ukeneye; ibisobanuro bya serivisi n’ibiciro bishobora gutangwa igihe utwandikiye.</p>
      <div class="grid">
        <article class="card"><h3>Web Design & Development</h3><p>Gutunganya no kubaka imbuga za internet zijyanye n’ibyo umushinga ukeneye.</p></article>
        <article class="card"><h3>Digital Skills</h3><p>Ubumenyi bw’ibanze bwa mudasobwa, gukoresha internet neza, n’ibikoresho bya digital.</p></article>
        <article class="card"><h3>Software & Coding</h3><p>Amahugurwa n’intangiriro yo gukora porogaramu, harimo HTML, CSS, JavaScript na PHP.</p></article>
        <article class="card"><h3>IT Support</h3><p>Ubufasha n’inama ku bijyanye no gukoresha mudasobwa n’ibikoresho by’ikoranabuhanga.</p></article>
      </div>
    </div></section>
    <section id="training"><div class="wrap">
      <h2 class="section-title">Amahugurwa</h2>
      <p class="intro">Amahugurwa ategurwa mu buryo bufatika, bitewe n’urwego n’ibyo abiga bifuza kumenya.</p>
      <div class="grid">
        <article class="card"><h3>Web Development</h3><p>HTML, CSS, JavaScript na PHP: ubumenyi bwo gutangira gukora website.</p></article>
        <article class="card"><h3>Digital Literacy</h3><p>Gukoresha mudasobwa, email, internet n’ibikoresho byo gukorana kuri internet.</p></article>
        <article class="card"><h3>AI & Machine Learning</h3><p>Intangiriro ku bwenge buhangano (AI), amakuru, n’imyumvire y’ibanze ya machine learning.</p></article>
        <article class="card"><h3>Digital Business</h3><p>Ubumenyi bw’ibanze bwo kumenyekanisha ibikorwa no gukorera kuri internet.</p></article>
      </div>
    </div></section>
    <section class="contact" id="contact"><div class="wrap">
      <h2 class="section-title">Twandikire</h2>
      <p class="intro">Ukeneye serivisi cyangwa ushaka kwitabira amahugurwa? Twandikire ukoresheje email cyangwa telefone.</p>
      <p><strong>Email:</strong> <a href="mailto:REPLACE_WITH_YOUR_EMAIL">REPLACE_WITH_YOUR_EMAIL</a><br>
         <strong>Telefone/WhatsApp:</strong> <a href="tel:+250000000000">REPLACE_WITH_YOUR_PHONE</a><br>
         <strong>Aho dukorera:</strong> REPLACE_WITH_YOUR_LOCATION</p>
      <p class="small">Hindura email, telefone n’aho mukorera mbere yo gusangiza abantu uru rubuga.</p>
    </div></section>
  </main>
  <footer><div class="wrap">&copy; <?= date('Y') ?> <?= htmlspecialchars($siteName, ENT_QUOTES, 'UTF-8') ?>. All rights reserved.</div></footer>
</body>
</html>
