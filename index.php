<?php
require_once __DIR__ . '/config/db.php';
$dynamic_reviews = [];
if (!empty($pdo)) {
    try {
        $stmtRev = $pdo->query("SELECT * FROM reviews ORDER BY id DESC LIMIT 30");
        $dynamic_reviews = $stmtRev->fetchAll();
    } catch (Exception $e) {}
}
if (empty($dynamic_reviews)) {
    $revFile = __DIR__ . '/data/reviews.json';
    if (file_exists($revFile)) {
        $dynamic_reviews = array_reverse(json_decode(file_get_contents($revFile), true) ?: []);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Sohail GFX – Graphic Designer</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@700;800&family=Inter+Tight:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=20261217_rev">
</head>
<body>
<main class="creator-hero" id="home">
 <nav>
  <div class="logo">Sohail GFX<sup>°</sup></div>
  <div class="pill">
    <a href="showcase.php" title="Reference Agency Showcase">Agency ✨</a>
    <a href="#work">Work</a>
    <a href="#logos">Logos</a>
    <a href="#services">Services</a>
    <a class="on" href="#about">About</a>
    <a href="#reviews">Reviews</a>
    <a href="#order">Order &amp; Pay</a>
    <a href="#contact">Contact</a>
  </div>
  <div style="display:inline-flex;align-items:center;gap:8px;">
   <a class="btn dark sm btn-open-project" href="#contact">Hire me ↗</a>
   <a class="btn light sm" href="admin.php" title="Admin Portal &amp; Login" style="border-color:#dcdad4;">Login 🔐</a>
  </div>
 </nav>

  <!-- Main Floating White Stage Card -->
 <div class="stage-container">
   <div class="stage-card">
     <div class="stage-grid">
       
       <!-- 3. Left Column: Experience Section -->
       <div class="stage-left">
          <h1 class="stage-hero-heading">
            <span class="heading-line line-1">Design that speaks</span>
            <span class="heading-line line-2">before you do.</span>
          </h1>
          <p class="stage-hero-sub">
            I’m a graphic designer crafting logos, posters and brand identities that make people stop scrolling and remember you.
          </p>
          <div class="stage-hero-cta">
            <a href="#contact" class="btn-hero-dark btn-open-project" id="stageHeroHireBtn">HIRE ME ↗</a>
          </div>
        </div>

       <!-- 2. Center Column: Main Profile Image with 3D elements & orange arc -->
       <div class="stage-center">
         <div class="portrait-container">
           <!-- 3D Chrome Knot (top-left) -->
           <div class="chrome-deco knot-deco" aria-hidden="true">
             <img src="images/ref/chrome_knot.png" alt="" class="chrome-img">
           </div>

           <!-- Orange curved circular arc outline -->
           <div class="orange-arc-ring" aria-hidden="true"></div>

           <!-- Floating Cool Badge (top-right) -->
           <div class="cool-pill-badge">
             <span class="heart-icon">💖</span>
             <span class="cool-label">Cool</span>
           </div>

           <!-- Circular Portrait Photo -->
           <div class="portrait-frame">
             <img src="images/me/photo_field.jpg" alt="Muhammad Sohail - Graphic Designer" class="portrait-avatar">
           </div>

           <!-- 3D Chrome Torus Ring (bottom-right) -->
           <div class="chrome-deco ring-deco" aria-hidden="true">
             <img src="images/ref/chrome_ring.png" alt="" class="chrome-img">
           </div>
         </div>
       </div>
      </div>

      <!-- 5. Bottom Profile Cards -->
     <div class="profile-cards-grid">
       <!-- Card 1: Muhammad Sohail (Photo at Desk) -->
       <div class="creator-card active-card" tabindex="0">
         <div class="card-left">
           <img src="images/me/photo_desk.jpg" alt="Muhammad Sohail" class="card-avatar">
           <div class="card-meta">
             <h4 class="creator-name">Muhammad Sohail</h4>
             <span class="creator-metric">
               <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
               200+ Happy Clients
             </span>
           </div>
         </div>
         <a href="https://www.instagram.com/sohailgfx/" target="_blank" rel="noopener noreferrer" class="card-soc-icon ig-glyph" aria-label="Sohail Instagram">
           <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"></rect><circle cx="12" cy="12" r="3.5"></circle><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
         </a>
       </div>

       <!-- Card 2: Brand & Logos -->
       <div class="creator-card" tabindex="0">
         <div class="card-left">
           <img src="images/me/photo_front.jpg" alt="Brand &amp; Logo Design" class="card-avatar">
           <div class="card-meta">
             <h4 class="creator-name">Brand &amp; Logos</h4>
             <span class="creator-metric">
               <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg>
               500+ Students Taught
             </span>
           </div>
         </div>
         <a href="https://www.youtube.com/@sohailgfx" target="_blank" rel="noopener noreferrer" class="card-soc-icon yt-glyph" aria-label="Sohail YouTube">
           <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
         </a>
       </div>

       <!-- Card 3: Social & Posters -->
       <div class="creator-card" tabindex="0">
         <div class="card-left">
           <img src="images/me/photo_forest.jpg" alt="Social &amp; Poster Art" class="card-avatar">
           <div class="card-meta">
             <h4 class="creator-name">Social &amp; Posters</h4>
             <span class="creator-metric">
               <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"></path><circle cx="6" cy="18" r="3"></circle><circle cx="18" cy="16" r="3"></circle></svg>
               5+ Years Experience
             </span>
           </div>
         </div>
         <a href="https://www.tiktok.com/@sohailgfx" target="_blank" rel="noopener noreferrer" class="card-soc-icon tt-glyph" aria-label="Sohail TikTok">
           <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.86.12V9.36a6.37 6.37 0 0 0-.86-.06A6.34 6.34 0 0 0 3.1 15.64a6.34 6.34 0 0 0 10.82 4.48c1.6-1.53 2.08-3.78 2.08-6.12V8.6a8.28 8.28 0 0 0 4.79 1.54V6.69h-1.2z"/></svg>
         </a>
       </div>
     </div>
   </div>
 </div>
</main>
<section class="strip" id="stats" aria-label="Highlights">
 <div class="row">
  <div class="it"><b><span class="n" data-to="200">200</span>+</b><span class="l">Happy clients</span></div>
  <div class="it"><b><span class="n" data-to="500">500</span>+</b><span class="l">Students taught</span></div>
  <div class="it"><b><span class="n" data-to="5">5</span>+</b><span class="l">Years experience</span></div>
 </div>
</section>

<section class="work" id="work">
 <h2>My posts, made to be remembered.</h2>
 <div class="fan">
  <span class="bubble bl">Sohail GFX</span>
  <span class="bubble br">my personal posts</span>
  <button data-kind="Personal post" class="card p1" type="button" data-title="I hate how I design a logo" data-tag="Logo design" data-note="A personal post about the messy side of designing a logo." aria-label="Open post: I hate how I design a logo"><img src="images/work/work-1.jpg" alt="I hate how I design a logo"><span class="lbl">I hate how I design a logo</span></button>
  <button data-kind="Personal post" class="card p2" type="button" data-title="Inspiration is everywhere" data-tag="Social media" data-note="Nature-themed poster: look around, nature is your muse." aria-label="Open post: Inspiration is everywhere"><img src="images/work/work-2.jpg" alt="Inspiration is everywhere"><span class="lbl">Inspiration is everywhere</span></button>
  <button data-kind="Personal post" class="card p3" type="button" data-title="Use AI, don’t be AI" data-tag="Personal post" data-note="My take: use AI as a tool, never as a replacement for your own ideas." aria-label="Open post: Use AI, don’t be AI"><img src="images/work/work-3.jpg" alt="Use AI, don’t be AI"><span class="lbl">Use AI, don’t be AI</span></button>
  <button data-kind="Personal post" class="card p4" type="button" data-title="I built an AI-powered Adobe Stock tool" data-tag="AI tool" data-note="Announcement post for a tool that turns hours of work into minutes." aria-label="Open post: I built an AI-powered Adobe Stock tool"><img src="images/work/work-4.jpg" alt="I built an AI-powered Adobe Stock tool"><span class="lbl">I built an AI-powered Adobe Stock tool</span></button>
  <button data-kind="Personal post" class="card p5" type="button" data-title="Before the redesign" data-tag="Redesign" data-note="The old cover design and why it needed a clear focal point." aria-label="Open post: Before the redesign"><img src="images/work/work-5.jpg" alt="Before the redesign"><span class="lbl">Before the redesign</span></button>
  <button data-kind="Personal post" class="card p6" type="button" data-title="AI Design Booster" data-tag="Promo" data-note="Promo poster for a 3-day online live design and AI workshop." aria-label="Open post: AI Design Booster"><img src="images/work/work-6.jpg" alt="AI Design Booster"><span class="lbl">AI Design Booster</span></button>
  <button data-kind="Personal post" class="card p7" type="button" data-title="Turn views into clients" data-tag="LinkedIn" data-note="Profile makeover post: make your profile work harder for you." aria-label="Open post: Turn views into clients"><img src="images/work/work-7.jpg" alt="Turn views into clients"><span class="lbl">Turn views into clients</span></button>
 </div>
 <p class="hint">Click any post to open it.</p>
 <p>Posts I designed and published myself: logos, social media, AI ideas and profile makeovers.</p>
 <div class="cta"><a class="btn dark" href="#contact">Start a project</a><a class="btn soft" href="https://www.behance.net/sohailgfx" target="_blank" rel="noopener noreferrer">See all work ↗</a></div>
</section>

<section class="logos" id="logos">
 <div class="in">
  <h2>Sketch. Refine. Deliver.</h2>
  <p class="lead">Crests, emblems and brand logos, drawn by hand and finished as clean vectors you can print anywhere.</p>
  <div class="lbody">
   <div class="lt" role="tablist" aria-label="Logo type">
    <button type="button" role="tab" aria-selected="true" data-f="all">All logos <small>10</small></button>
    <button type="button" role="tab" aria-selected="false" data-f="color">Colour <small>4</small></button>
    <button type="button" role="tab" aria-selected="false" data-f="pen">Pen and ink <small>6</small></button>
   </div>
   <div>
    <div class="rail" id="rail">
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="The Fields" data-tag="Family crest" data-note="Black ink family crest with antlers, rose and bee, shown on paper." aria-label="Open logo: The Fields"><img src="images/logos/logo-1.jpg" width="512" height="341" alt="The Fields"><span>The Fields<i>Family crest</i></span></button>
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="McCrorie" data-tag="Rough to vector" data-note="From pencil sketch to a clean final vector crest." aria-label="Open logo: McCrorie"><img src="images/logos/logo-2.jpg" width="900" height="600" alt="McCrorie"><span>McCrorie<i>Rough to vector</i></span></button>
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="North Hills" data-tag="Crest" data-note="Hand-drawn crest with a deer, a bear and a throne chair." aria-label="Open logo: North Hills"><img src="images/logos/logo-3.jpg" width="900" height="600" alt="North Hills"><span>North Hills<i>Crest</i></span></button>
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="Rodrigo Oliveira" data-tag="Crest" data-note="Engraved-style crest with a tree, shown on a flask and as line art." aria-label="Open logo: Rodrigo Oliveira"><img src="images/logos/logo-4.jpg" width="680" height="383" alt="Rodrigo Oliveira"><span>Rodrigo Oliveira<i>Crest</i></span></button>
   <button class="lg" type="button" data-cat="color" data-kind="Logo" data-title="Redeemed and Standing" data-tag="Coat of arms" data-note="Full-colour coat of arms in purple and gold." aria-label="Open logo: Redeemed and Standing"><img src="images/logos/logo-5.jpg" width="680" height="453" alt="Redeemed and Standing"><span>Redeemed and Standing<i>Coat of arms</i></span></button>
   <button class="lg" type="button" data-cat="color" data-kind="Logo" data-title="Zahzu Highborn" data-tag="Brand identity" data-note="Logo, palette, typography and mockups for a candle brand." aria-label="Open logo: Zahzu Highborn"><img src="images/logos/logo-6.jpg" width="680" height="680" alt="Zahzu Highborn"><span>Zahzu Highborn<i>Brand identity</i></span></button>
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="Malka" data-tag="Pen illustration" data-note="Pen-drawn round emblem of a queen holding a bee sceptre." aria-label="Open logo: Malka"><img src="images/logos/logo-7.jpg" width="680" height="389" alt="Malka"><span>Malka<i>Pen illustration</i></span></button>
   <button class="lg" type="button" data-cat="pen" data-kind="Logo" data-title="Sainte-Agathe" data-tag="Restaurant logo" data-note="Engraving-style logo for a restaurant and pizzeria." aria-label="Open logo: Sainte-Agathe"><img src="images/logos/logo-8.jpg" width="680" height="680" alt="Sainte-Agathe"><span>Sainte-Agathe<i>Restaurant logo</i></span></button>
   <button class="lg" type="button" data-cat="color" data-kind="Logo" data-title="Domus Baccae" data-tag="Crest" data-note="Playful colour crest with a monkey and a panda." aria-label="Open logo: Domus Baccae"><img src="images/logos/logo-9.jpg" width="680" height="680" alt="Domus Baccae"><span>Domus Baccae<i>Crest</i></span></button>
   <button class="lg" type="button" data-cat="color" data-kind="Logo" data-title="Kingdom Dynasty" data-tag="Icon set" data-note="Six custom Discord icons in a barn theme." aria-label="Open logo: Kingdom Dynasty"><img src="images/logos/logo-10.jpg" width="680" height="510" alt="Kingdom Dynasty"><span>Kingdom Dynasty<i>Icon set</i></span></button>
    </div>
    <div class="arrows"><button type="button" id="rp" aria-label="Scroll left">‹</button><button type="button" id="rn" aria-label="Scroll right">›</button></div>
   </div>
  </div>
 </div>
</section>

<section class="services" id="services">
 <div class="sh">
  <div><h2>Design for every<br>part of your brand.</h2><p>10 graphic design services, from a single logo to a full brand identity.</p></div>
  <div class="sbtn"><a class="btn dark sm" href="#contact">Start a project</a><a class="btn light sm" href="https://www.fiverr.com/sohailgfx5t5" target="_blank" rel="noopener noreferrer">Hire me on Fiverr ↗</a></div>
 </div>
 <div class="sg" id="sg"><div class="sv"><em>01</em><i style="background:#e3f1d3">◈</i><div><b>Logo design</b><span>Memorable marks, drawn and finished as clean vectors.</span></div></div><div class="sv"><em>02</em><i style="background:#f9e1cf">▤</i><div><b>Branding guidelines</b><span>Colours, type and usage rules so your brand stays consistent.</span></div></div><div class="sv"><em>03</em><i style="background:#e2dcf7">✦</i><div><b>Brand identity</b><span>A complete visual identity from logo to business cards.</span></div></div><div class="sv"><em>04</em><i style="background:#d9ecf3">▣</i><div><b>Packaging design</b><span>Boxes, labels and wraps that look great on the shelf.</span></div></div><div class="sv"><em>05</em><i style="background:#f6dbe3">▥</i><div><b>Carousel design</b><span>Swipeable social carousels that keep people reading.</span></div></div><div class="sv"><em>06</em><i style="background:#f3eac4">▭</i><div><b>Poster design</b><span>Bold posters for print, events and social media.</span></div></div><div class="sv"><em>07</em><i style="background:#e3f1d3">♛</i><div><b>Family crests</b><span>Hand-drawn heraldic crests and coats of arms.</span></div></div><div class="sv"><em>08</em><i style="background:#f9e1cf">◐</i><div><b>Social media posts</b><span>Scroll-stopping posts and campaign graphics.</span></div></div><div class="sv"><em>09</em><i style="background:#e2dcf7">◉</i><div><b>Profile revamps</b><span>LinkedIn and social profile makeovers that win clients.</span></div></div><div class="sv"><em>10</em><i style="background:#d9ecf3">❖</i><div><b>Label design</b><span>Product labels ready for print.</span></div></div></div>
 <div class="vwrap"><button type="button" class="btn light sm" id="va" aria-expanded="false" aria-controls="sg">View all 10 services</button></div>
</section>

<!-- ============================================================= -->
<!-- PAYMENT & ORDER BOOKING CHECKOUT SECTION (Reference Image 2) -->
<!-- ============================================================= -->


<section class="about" id="about">
 <div class="in">
  <div>
   <h2>Hi, I’m Sohail. I turn ideas into brands people remember.</h2>
   <ul class="pts">
    <li><i>✎</i><div><b>Logos and crests</b><span>Hand-drawn concepts finished as clean vectors.</span></div></li>
    <li><i>▦</i><div><b>Social media design</b><span>Posts, carousels and profile makeovers that get noticed.</span></div></li>
    <li><i>✦</i><div><b>Teaching</b><span>I help students learn design and use AI tools in their work.</span></div></li>
   </ul>
  </div>
  <div>
   <p class="intro">Graphic designer working with founders, product sellers and creators, from first sketch to final files.</p>
   <div class="pic"><img alt="Sohail working at his desk" src="images/desk.jpg"><div class="st"><div><b>200+</b><span>Clients</span></div><div><b>500+</b><span>Students</span></div></div></div>
  </div>
 </div>
</section>

<section class="reviews" id="reviews">
 <h2>What our clients say</h2>
 <p class="rnote">Real 5-star reviews from my clients &amp; Fiverr profile.</p>
 <div class="rrail" id="rr"><?php foreach ($dynamic_reviews as $dr):
   $r_name = trim($dr['name'] ?? 'Client');
   $r_init = strtoupper(mb_substr($r_name, 0, 1));
   $r_rating = max(1, min(5, (int)($dr['rating'] ?? 5)));
   $r_stars = str_repeat('★', $r_rating) . str_repeat('☆', 5 - $r_rating);
   $r_loc = trim($dr['location'] ?? 'Verified Client');
   $r_comment = trim($dr['comment'] ?? '');
   $r_color = trim($dr['badge_color'] ?? '#5b6cf0');
   $is_long = mb_strlen($r_comment) > 190;
 ?><article class="rv"><span class="stars" aria-label="<?= $r_rating ?> out of 5 stars"><?= $r_stars ?></span><p<?= $is_long ? ' class="clamp"' : '' ?>><?= htmlspecialchars($r_comment) ?></p><?php if ($is_long): ?><button type="button" class="more" aria-expanded="false">Read more</button><?php endif; ?><div class="who"><u style="background:<?= htmlspecialchars($r_color) ?>"><?= htmlspecialchars($r_init) ?></u><span><b><?= htmlspecialchars($r_name) ?></b><small><?= htmlspecialchars($r_loc) ?></small></span></div></article><?php endforeach; ?><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p class="clamp">I contracted Sohail Gfx to create a heraldic-style logo for use on a ceramic pin. He took my initial art request and responded with comments, making it VERY clear that he understood the end use of the artwork and its stylistic needs. From start to finish, communication was excellent, and the final result was above and beyond the needs of the assignment. If I have any future projects like this, they will go straight to Sohail Gfx.</p><button type="button" class="more" aria-expanded="false">Read more</button><div class="who"><u style="background:#d99a3d">S</u><span><b>sabakon</b><small>United States · 1 month ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p class="clamp">Sohail went above any beyond working with me on my Family Crest. Constant communication and great attention to detail. I would highly recommend using Sohail for any of your graphic projects. He worked closely with me on revisions and making sure I got what I wanted, as well as offered great input. 10/10 would recommend.</p><button type="button" class="more" aria-expanded="false">Read more</button><div class="who"><u style="background:#b04a6a">B</u><span><b>bklaver22</b><small>United States · 2 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p class="clamp">My fiancé and I are having our black tie Gotham-inspired masquerade wedding in October and needed to have our AI-generated Wedding Crest vectorized appropriately for printing and branding purposes. I saw Sohail Gfx’s page and reviews and decided to take a chance, since he didn’t necessarily specialize in wedding crests/monograms. After he sent me a couple of sample videos: I was convinced he would be able to hand-create our wedding crest as close to the original as possible. He SURPASSED our expectations: his design looks IDENTICAL in my opinion. He agreed to a 24hr timeline and delivered early! He made sure we were happy above all. Highly recommended for your design needs!</p><button type="button" class="more" aria-expanded="false">Read more</button><div class="who"><u style="background:#4f8f6e">J</u><span><b>jsquaredwedding</b><small>United States · 5 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p>Great Job.</p><div class="who"><u style="background:#5b6cf0">M</u><span><b>manthonyp</b><small>United States · 5 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p class="clamp">Outstanding experience from start to finish. The crest and brand work delivered for Prestige Skincare exceeded expectations. Communication was clear, professional, and thoughtful throughout, and every revision was handled with care and precision. What really stood out was the attention to detail and understanding of production-ready design — from scalable vector work to print-safe files, colour consistency, and real-world mockups. The final result feels genuinely premium and cohesive. A smooth, collaborative process and a designer who clearly takes pride in their work. I would happily work with them again and highly recommend them to anyone looking for high-quality brand or logo design.</p><button type="button" class="more" aria-expanded="false">Read more</button><div class="who"><u style="background:#8a6bd1">J</u><span><b>jamfran</b><small>United Kingdom · 9 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p>I love dealing with him; he understands the customer and is very flexible.</p><div class="who"><u style="background:#c0623a">A</u><span><b>aliyaalk</b><small>Saudi Arabia · 9 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p class="clamp">Incredible, incredible work! Sohail was so attentive to my ideas and requests (and revisions), I was blown away. I really could not have envisioned it going so smoothly and the final product being so beautiful, and exactly how I’d imagined (but better!) He worked efficiently and created a gorgeous end product at lightning speed, including a couple of revisions. I can say from personal experience that Fiverr can be hit or miss, but Sohail is an absolute hit. I would be absolutely thrilled to work with him again, and I hope to! Thank you 🤩</p><button type="button" class="more" aria-expanded="false">Read more</button><div class="who"><u style="background:#3d8aa8">A</u><span><b>alyssaspiering</b><small>United States · 10 months ago</small></span></div></article><article class="rv"><span class="stars" aria-label="5 out of 5 stars">★★★★★</span><p>He is distinguished because he understands client requirements professionally and delivers creative, high-quality work.</p><div class="who"><u style="background:#7a8a3d">A</u><span><b>aliyaalk</b><small>Saudi Arabia · 10 months ago</small></span></div></article></div>
 <div class="rarrows"><button type="button" id="rrp" aria-label="Previous reviews">←</button><button type="button" id="rrn" aria-label="Next reviews">→</button></div>

 <div class="review-cta-bar">
  <button type="button" class="btn-write-review" id="openReviewFormBtn" aria-expanded="false" aria-controls="reviewFormBox">
   <span class="star-ico">★</span>
   <span>Write a Client Review</span>
  </button>
 </div>

 <div class="review-form-card" id="reviewFormBox">
  <div class="review-form-head">
   <div>
    <h3>Share Your Design Experience</h3>
    <p>Worked with Sohail GFX? Rate your experience and publish your feedback directly to our client reviews.</p>
   </div>
   <button type="button" class="review-close-btn" id="closeReviewFormBtn" aria-label="Close review form">✕</button>
  </div>
  <form id="clientReviewForm" novalidate>
   <input type="hidden" id="rev_rating" name="rating" value="5">
   <div>
    <label class="c-label">Your Star Rating *</label>
    <div class="star-picker" id="reviewStarPicker" role="radiogroup" aria-label="Star rating">
     <button type="button" class="star-btn active" data-val="1" aria-label="1 star">★</button>
     <button type="button" class="star-btn active" data-val="2" aria-label="2 stars">★</button>
     <button type="button" class="star-btn active" data-val="3" aria-label="3 stars">★</button>
     <button type="button" class="star-btn active" data-val="4" aria-label="4 stars">★</button>
     <button type="button" class="star-btn active" data-val="5" aria-label="5 stars">★</button>
    </div>
   </div>
   <div class="checkout-row-2">
    <div>
     <label class="c-label" for="rev_name">Your Name *</label>
     <input type="text" id="rev_name" name="name" class="c-input" placeholder="e.g. Ahmed Raza" required>
    </div>
    <div>
     <label class="c-label" for="rev_location">Country / Service (Optional)</label>
     <input type="text" id="rev_location" name="location" class="c-input" placeholder="e.g. Pakistan · Logo Design">
    </div>
   </div>
   <div>
    <label class="c-label" for="rev_comment">Your Review *</label>
    <textarea id="rev_comment" name="comment" class="c-textarea" rows="3" placeholder="Write about the design quality, communication, and final delivery..." required></textarea>
   </div>
   <button type="submit" class="review-submit-btn" id="reviewSubmitBtn">Publish Review ★</button>
   <div id="reviewStatusMsg" style="margin-top:10px;" role="status"></div>
  </form>
 </div>
</section>

<!-- ============================================================= -->
<!-- STREAMLINED CHECKOUT & ORDER BOOKING SECTION                  -->
<!-- ============================================================= -->
<section class="order-section" id="order" style="padding: clamp(28px, 4vw, 56px) clamp(16px, 4vw, 44px);">
  <div class="sh" style="text-align:center;max-width:760px;margin:0 auto 24px;">
    <div>
      <span class="badge-tag">Fast &amp; Secure Booking</span>
      <h2>Direct Order &amp; Project Booking</h2>
      <p style="margin:6px auto 0;max-width:560px;font-size:13.5px;color:#666;">
        Select your design service, set your custom budget, and submit your order details to start working together.
      </p>
    </div>
  </div>

  <div class="clean-checkout-container" id="order-form-anchor">
    <!-- LEFT CARD: Clean Modern Order Form -->
    <div class="checkout-card-main">
      <div>
        <div class="checkout-card-title">
          <span>Order Details</span>
          <span style="font-size:11.5px;font-weight:600;color:#16a34a;background:#dcfce7;padding:3px 10px;border-radius:999px;">● Quick Booking</span>
        </div>

        <form id="orderBookingForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="payment_mode" id="selectedPaymentMode" value="direct">

          <!-- 1. Customer Details -->
          <div class="checkout-group-heading" style="margin-top:0;">
            <span class="step-num">1</span> Your Details
          </div>
          <div class="checkout-row-2">
            <div>
              <label class="c-label" for="ord_name">Full Name *</label>
              <input type="text" id="ord_name" name="customer_name" class="c-input" placeholder="Your name" required>
            </div>
            <div>
              <label class="c-label" for="ord_email">Email Address *</label>
              <input type="email" id="ord_email" name="email" class="c-input" placeholder="you@example.com" required>
            </div>
          </div>
          <div class="checkout-row-2">
            <div>
              <label class="c-label" for="ord_whatsapp">WhatsApp Number *</label>
              <input type="text" id="ord_whatsapp" name="whatsapp" class="c-input" placeholder="+92 300 1234567" required>
            </div>
            <div>
              <label class="c-label" for="ord_service">Selected Design Service *</label>
              <select id="ord_service" name="service" class="c-select" onchange="syncServiceSelection(this)" required>
                <option value="Logo Design" data-price="Rs. 3,500" data-duration="2 – 3 Days" selected>Logo Design &amp; Vector Files</option>
                <option value="Social Media Post Design" data-price="Rs. 2,000" data-duration="1 – 2 Days">Social Media Posts &amp; Carousels</option>
                <option value="YouTube Thumbnail Design" data-price="Rs. 1,500" data-duration="24 Hours">YouTube Thumbnail Design</option>
                <option value="Banner Design" data-price="Rs. 2,500" data-duration="1 – 2 Days">Banner &amp; Rollup Design</option>
                <option value="Business Card Design" data-price="Rs. 2,000" data-duration="1 – 2 Days">Business Card &amp; Stationery</option>
                <option value="Branding Design" data-price="Rs. 8,000" data-duration="4 – 5 Days">Full Brand Identity &amp; Guidelines</option>
                <option value="Custom Graphic Design" data-price="Rs. 4,500" data-duration="2 – 3 Days">Custom Graphic Design / Other</option>
              </select>
            </div>
          </div>

          <!-- 2. Budget & Optional Reference -->
          <div class="checkout-group-heading">
            <span class="step-num">2</span> Budget &amp; Reference
          </div>
          <div class="checkout-row-2">
            <div>
              <label class="c-label" for="ord_amount">Your Budget / Custom Offer *</label>
              <input type="text" id="ord_amount" name="amount" class="c-input" value="Rs. 3,500" placeholder="e.g. Rs. 3,500 or $350" oninput="syncCustomAmount(this.value)" required>
            </div>
            <div>
              <label class="c-label" for="ord_trx">Reference / Note (Optional)</label>
              <input type="text" id="ord_trx" name="transaction_id" class="c-input" placeholder="e.g. Ref # or Payment TID (if any)">
            </div>
          </div>
          <div style="margin-bottom:10px;">
            <label class="c-label" for="ord_screenshot">Attach Reference / Receipt (Optional)</label>
            <input type="file" id="ord_screenshot" name="screenshot" accept="image/*,application/pdf" class="c-input" style="padding:6px 10px;font-size:12.5px;">
          </div>

          <!-- 3. Client Message & Notes -->
          <div style="margin-top:8px;">
            <label class="c-label" for="ord_desc">Project Description &amp; Client Message *</label>
            <textarea id="ord_desc" name="description" class="c-textarea" rows="3" placeholder="برانڈ کا نام، کلرز، سٹائل اور دیگر ضروری تفصیلات یہاں لکھیں..." required></textarea>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="order-submit-btn" id="orderSubmitBtn">
            Place Order &amp; Submit Request →
          </button>

          <div id="orderStatusMsg" style="margin-top:10px;" role="status"></div>
        </form>
      </div>
    </div>

    <!-- RIGHT CARD: Package Summary -->
    <div class="summary-card-dark">
      <div>
        <div class="summary-header">
          <h4 id="sumServiceName" style="margin:0;font:700 20px 'Outfit',sans-serif;color:#fff;">Logo Design</h4>
          <span style="font-size:12px;color:#999;">Professional Design Package</span>
        </div>

        <div class="summary-rows">
          <div class="summary-row">
            <span>Budget / Price</span>
            <strong id="sumPrice" class="val">Rs. 3,500</strong>
          </div>
          <div class="summary-row">
            <span>Turnaround Duration</span>
            <span id="sumDuration" class="val">2 – 3 Days</span>
          </div>
          <div class="summary-row">
            <span>Design Revisions</span>
            <span class="val" style="color:#86efac;">Unlimited Revisions</span>
          </div>
          <div class="summary-row">
            <span>File Formats</span>
            <span class="val">AI, SVG, PNG, PDF + Rights</span>
          </div>
          <div class="summary-row summary-total">
            <span style="font-size:15px;color:#fff;font-weight:700;">Total Estimate</span>
            <span id="sumTotal" class="val">Rs. 3,500</span>
          </div>
        </div>
      </div>

      <div class="summary-perks" style="margin-top:16px;">
        <div class="perk-item">
          <span>🛡️</span>
          <div>
            <strong>Direct Confirmation</strong>
            <p style="margin:1px 0 0;font-size:11.5px;">Payment details &amp; timeline confirmed directly after review.</p>
          </div>
        </div>
        <div class="perk-item">
          <span>💬</span>
          <div>
            <strong>Instant WhatsApp Connection</strong>
            <p style="margin:1px 0 0;font-size:11.5px;">One-click chat link generated automatically upon booking.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<footer class="foot" id="contact">
 <div class="top">
  <div><div class="brand">Sohail GFX.</div></div>
  <div><h4>Explore</h4><ul><li><a href="#work">Work</a></li><li><a href="#logos">Logos</a></li><li><a href="#services">Services</a></li></ul></div>
  <div><h4>More</h4><ul><li><a href="#about">About</a></li><li><a href="#reviews">Reviews</a></li></ul></div>
  <div><h4>Join my community</h4>
   <form class="sub" id="sf" data-endpoint="api/subscribe.php" novalidate><input type="email" id="em" placeholder="Enter your email" aria-label="Email address" required><button type="submit">Subscribe</button></form>
   <p class="msg" id="sm" role="status"></p></div>
 </div>
 <div class="bot"><span>© 2026 Sohail GFX. All rights reserved.</span>
  <div class="soc"><a href="https://www.instagram.com/sohailgfx/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">Ig</a><a href="https://www.linkedin.com/in/msohailkhan/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a><a href="https://www.facebook.com/msohailgfx" target="_blank" rel="noopener noreferrer" aria-label="Facebook">f</a><a href="https://www.fiverr.com/sohailgfx5t5" target="_blank" rel="noopener noreferrer" aria-label="Fiverr">Fi</a></div></div>
</footer>

<div class="lb" id="lb" role="dialog" aria-modal="true" aria-label="Post preview" hidden>
 <button class="x" type="button" aria-label="Close preview">✕</button>
 <button class="prev" type="button" aria-label="Previous post">‹</button>
 <figure>
  <img id="lbImg" alt="">
  <figcaption><strong id="lbT"></strong><span id="lbN"></span><em id="lbC"></em></figcaption>
 </figure>
 <button class="next" type="button" aria-label="Next post">›</button>
</div>

<!-- MOBILE QUICK ACTIONS HUB POPUP (Triggered by Center Logos Tab) -->
<div class="mob-hub-popup" id="mobHubPopup" role="dialog" aria-modal="true" aria-label="Quick Navigation Hub" aria-hidden="true">
  <div class="mob-hub-header">
    <div class="mob-hub-title-wrap">
      <span class="mob-hub-badge">✦ QUICK ACCESS</span>
      <h4 class="mob-hub-heading">Explore Portfolio</h4>
    </div>
    <button type="button" class="mob-hub-close-btn" id="closeMobHubBtn" aria-label="Close menu">✕</button>
  </div>

  <div class="mob-hub-list">
    <!-- Option 1: Logos Portfolio -->
    <a href="#logos" class="mob-hub-link" data-hub-target="logos">
      <div class="mob-hub-icon-wrap icon-logos">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 3l8 3v6c0 4.5-3.4 7.6-8 9-4.6-1.4-8-4.5-8-9V6l8-3z"/>
          <path d="M12 8v6M9 11h6"/>
        </svg>
      </div>
      <div class="mob-hub-info">
        <div class="mob-hub-item-title">Logos &amp; Crests</div>
        <div class="mob-hub-item-desc">Handcrafted emblems, monograms &amp; vector marks</div>
      </div>
      <span class="mob-hub-chevron">→</span>
    </a>

    <!-- Option 2: Client Reviews -->
    <a href="#reviews" class="mob-hub-link" data-hub-target="reviews">
      <div class="mob-hub-icon-wrap icon-reviews">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </svg>
      </div>
      <div class="mob-hub-info">
        <div class="mob-hub-item-title">Client Reviews <span class="tag-star">★ 5.0</span></div>
        <div class="mob-hub-item-desc">Real testimonials &amp; ratings from 200+ happy clients</div>
      </div>
      <span class="mob-hub-chevron">→</span>
    </a>

    <!-- Option 3: Direct Order & Pay Submission -->
    <a href="#order" class="mob-hub-link mob-hub-highlight" data-hub-target="order">
      <div class="mob-hub-icon-wrap icon-order">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="5" width="20" height="14" rx="2"/>
          <line x1="2" y1="10" x2="22" y2="10"/>
        </svg>
      </div>
      <div class="mob-hub-info">
        <div class="mob-hub-item-title">Order &amp; Payment Submission</div>
        <div class="mob-hub-item-desc">Fast checkout, custom budget &amp; instant verification</div>
      </div>
      <span class="mob-hub-pill-btn">Book Now</span>
    </a>
  </div>

  <div class="mob-hub-pointer" aria-hidden="true"></div>
</div>
<div class="mob-hub-backdrop" id="mobHubBackdrop" aria-hidden="true"></div>

<nav class="tabs" aria-label="Main"><ul><li><a href="#home" data-s="home" class="on" aria-current="page"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg></span><span>Home</span></a></li><li><a href="#work" data-s="work"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="8" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/><rect x="13" y="13" width="8" height="8" rx="2"/></svg></span><span>Work</span></a></li><li><a href="#logos" data-s="logos"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 7.6-8 9-4.6-1.4-8-4.5-8-9V6l8-3z"/><path d="M12 8v6M9 11h6"/></svg></span><span>Logos</span></a></li><li><a href="#services" data-s="services"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></svg></span><span>Services</span></a></li><li><a href="#contact" data-s="contact"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="M3.5 7.5l8.5 6 8.5-6"/></svg></span><span>Contact</span></a></li></ul></nav>

<!-- HIRE ME / START PROJECT MODAL -->
<div class="c-modal" id="contactModal" role="dialog" aria-modal="true" aria-labelledby="cmTitle" aria-hidden="true">
  <div class="c-modal-card">
    <button type="button" class="c-modal-close" id="closeContactModal" aria-label="Close modal">✕</button>
    <div class="c-modal-header">
      <h3 id="cmTitle">Let’s build your brand.</h3>
      <p>Tell me about your project, timeline, and vision. I usually reply within a few hours.</p>
    </div>
    <form class="c-form" id="projectContactForm" novalidate>
      <div class="row">
        <div class="c-group">
          <label for="c_name">Full Name *</label>
          <input type="text" id="c_name" name="name" class="c-input" placeholder="e.g. Alex Rivera" required autocomplete="name">
        </div>
        <div class="c-group">
          <label for="c_email">Client Email Address *</label>
          <input type="email" id="c_email" name="email" class="c-input" placeholder="alex@company.com" required autocomplete="email">
        </div>
      </div>
      <div class="row">
        <div class="c-group">
          <label for="c_phone">Phone Number (Optional)</label>
          <input type="tel" id="c_phone" name="phone" class="c-input" placeholder="e.g. +92 300 1234567" autocomplete="tel">
        </div>
        <div class="c-group">
          <label for="c_service">Service Needed *</label>
          <select id="c_service" name="service" class="c-select" required>
            <option value="Logo Design" selected>Logo Design &amp; Crest</option>
            <option value="Branding Design">Full Brand Identity</option>
            <option value="Social Media Posts">Social Media Posts &amp; Banners</option>
            <option value="YouTube Thumbnail">YouTube Thumbnail Design</option>
            <option value="Banner Design">Banner &amp; Rollup Design</option>
            <option value="Business Card">Business Card &amp; Stationery</option>
            <option value="Web &amp; UI Design">Website &amp; UI Design</option>
            <option value="Custom Graphic Design">Other Custom Design</option>
          </select>
        </div>
      </div>
      <div class="row">
        <div class="c-group">
          <label for="c_budget">Estimated Budget</label>
          <select id="c_budget" name="budget" class="c-select">
            <option value="Rs. 3,500 / $25">Rs. 3,500 / $25</option>
            <option value="$50 – $150">$50 – $150</option>
            <option value="$150 – $350" selected>$150 – $350</option>
            <option value="$350 – $700">$350 – $700</option>
            <option value="$700+">$700+</option>
          </select>
        </div>
        <div class="c-group">
          <label for="c_requirements">Additional Requirements (Optional)</label>
          <input type="text" id="c_requirements" name="additional_requirements" class="c-input" placeholder="e.g. 24h delivery, vector files, commercial rights">
        </div>
      </div>
      <div class="c-group">
        <label for="c_message">Project Description *</label>
        <textarea id="c_message" name="message" class="c-textarea" placeholder="Describe what you want to achieve, your business, ideas or references..." required></textarea>
      </div>
      <button type="submit" class="c-submit-btn" id="cSubmitBtn">Send Project Inquiry →</button>
      <div class="c-status" id="cStatus" role="status"></div>
    </form>
  </div>
</div>

<!-- ORDER SUBMISSION SUCCESS & WHATSAPP CONFIRMATION MODAL -->
<div class="order-success-modal" id="orderSuccessModal" role="dialog" aria-modal="true" aria-label="Order Confirmation">
  <div class="order-success-card">
    <div class="success-icon">✓</div>
    <h3 style="margin:0;font:700 26px 'Outfit',sans-serif;color:#111;">Order Booked Successfully!</h3>
    <p style="margin:8px 0 0;font-size:14px;color:#666;">Your design order details and payment screenshot have been safely received.</p>
    
    <div>
      <span style="font-size:12px;color:var(--mute);display:block;margin-top:14px;">Your Order Tracking ID:</span>
      <span class="order-id-badge" id="successOrderNum">ORD-XXXX-GFX</span>
      <div style="font-size:13px;font-weight:600;color:#856404;background:#fff3cd;display:inline-block;padding:4px 12px;border-radius:999px;">
        ● Status: Payment Under Review
      </div>
    </div>

    <!-- WhatsApp Confirmation Button -->
    <a href="#" target="_blank" rel="noopener noreferrer" class="wa-confirm-btn" id="waConfirmBtn">
      <span>💬 Send Payment Confirmation on WhatsApp</span>
    </a>

    <!-- Important Notice Box -->
    <div class="wa-notice-box">
      <strong>⚠️ Important Note:</strong> WhatsApp web links cannot automatically attach your locally uploaded screenshot. When WhatsApp opens, please tap the attachment (paperclip) icon and send your payment screenshot to fast-track verification.
    </div>

    <button type="button" class="btn light sm" id="closeSuccessModalBtn" style="margin-top:18px;width:100%;">Close &amp; Continue</button>
  </div>
</div>

<!-- TRACK ORDER STATUS MODAL -->
<div class="track-modal" id="trackOrderModal" role="dialog" aria-modal="true" aria-label="Track Order Status">
  <div class="track-card">
    <button type="button" class="c-modal-close" id="closeTrackModalBtn" aria-label="Close modal">✕</button>
    <h3>Track Your Design Order</h3>
    <p style="margin:0;font-size:13px;color:var(--mute);">Enter your Order Tracking ID (e.g. ORD-XXXX-GFX) or Email address to see real-time progress.</p>

    <form id="trackOrderForm">
      <div class="track-input-group">
        <input type="text" id="trackOrderInput" placeholder="Enter Order ID or Email" required>
        <button type="submit">Track →</button>
      </div>
    </form>
    <div id="trackStatusMsg" style="display:none;font-size:13px;margin-bottom:12px;"></div>

    <div class="track-result-box" id="trackResultBox">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;border-bottom:1px solid #e8e6e0;padding-bottom:10px;">
        <strong id="trNum" style="font-family:monospace;font-size:15px;"></strong>
        <span class="status-pill" id="trStatusPill"></span>
      </div>
      <div style="display:grid;gap:6px;font-size:13px;">
        <div><span style="color:#777;">Client Name:</span> <strong id="trClient"></strong></div>
        <div><span style="color:#777;">Service:</span> <strong id="trService"></strong></div>
        <div><span style="color:#777;">Amount:</span> <strong id="trAmount"></strong></div>
        <div><span style="color:#777;">Order Date:</span> <span id="trDate" style="color:#555;"></span></div>
        <div id="trNotesRow" style="margin-top:8px;padding-top:8px;border-top:1px dashed #e2e0d8;display:none;">
          <span style="color:#777;">Designer Update:</span> <span id="trNotes" style="font-weight:600;color:#2f7a5b;"></span>
        </div>
      </div>
    </div>
  </div>
</div>

  <script src="js/main.js?v=20261217_rev" defer></script>
  <script src="js/contact.js?v=20261217_email" defer></script>
  <script src="js/order.js?v=20261217_rev" defer></script>
</body>
</html>
