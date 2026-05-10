<?php
require_once 'config.php';

// Fetch featured products
$db = db();
$products = [];
$totalProducts = 0;
if ($db) {
    $pRes = $db->query("SELECT * FROM products WHERE is_active=1 ORDER BY is_featured DESC, sort_order ASC, created_at DESC LIMIT 3");
    $products = $pRes ? $pRes->fetch_all(MYSQLI_ASSOC) : [];
    $r = $db->query("SELECT COUNT(*) c FROM products WHERE is_active=1");
    $totalProducts = $r ? ($r->fetch_assoc()['c'] ?? 0) : 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sohaib Forex — Professional Forex Trading Solutions</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--black:#000;--dark:#0d0d0d;--d2:#111;--d3:#1a1a1a;--d4:#222;--gold:#D4AF37;--gold-l:#F0C060;--gold-d:#9A7B1C;--white:#fff;--gray:#888;--light:#ccc}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{background:var(--dark);color:var(--white);font-family:'Inter',sans-serif;overflow-x:hidden}
a{text-decoration:none;color:inherit}

/* ── Navbar ── */
.navbar{position:fixed;top:0;width:100%;z-index:1000;background:rgba(0,0,0,.92);border-bottom:1px solid rgba(212,175,55,.2);backdrop-filter:blur(10px);transition:.3s}
.navbar.scrolled{background:#000;border-bottom-color:var(--gold)}
.nav-inner{max-width:1200px;margin:auto;padding:0 24px;height:70px;display:flex;align-items:center;justify-content:space-between}
.logo{font-family:'Orbitron',sans-serif;font-size:1.4rem;font-weight:900;letter-spacing:2px}
.logo span{color:var(--gold)}
.nav-links{list-style:none;display:flex;gap:8px;align-items:center}
.nav-links a{padding:8px 16px;border-radius:4px;font-size:.9rem;font-weight:600;letter-spacing:.5px;transition:.3s;position:relative}
.nav-links a::after{content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:0;height:2px;background:var(--gold);transition:.3s}
.nav-links a:hover,.nav-links a.active{color:var(--gold)}
.nav-links a:hover::after,.nav-links a.active::after{width:60%}
.nav-cta{padding:8px 20px!important;background:var(--gold)!important;color:#000!important;border-radius:6px!important;font-weight:700!important}
.nav-cta:hover{background:var(--gold-l)!important;color:#000!important}
.nav-cta::after{display:none!important}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px}
.hamburger span{width:24px;height:2px;background:var(--gold);transition:.3s;display:block}
.hamburger.open span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}

/* ── Hero ── */
.hero{min-height:100vh;display:flex;align-items:center;position:relative;overflow:hidden;background:radial-gradient(ellipse at 20% 50%,rgba(212,175,55,.08) 0%,transparent 60%),radial-gradient(ellipse at 80% 20%,rgba(212,175,55,.05) 0%,transparent 50%),var(--dark)}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(212,175,55,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(212,175,55,.04) 1px,transparent 1px);background-size:60px 60px;animation:gridMove 20s linear infinite}
@keyframes gridMove{0%{transform:translate(0,0)}100%{transform:translate(60px,60px)}}
.hero-content{position:relative;z-index:1;max-width:1200px;margin:auto;padding:0 24px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center}
.hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(212,175,55,.1);border:1px solid rgba(212,175,55,.3);padding:6px 16px;border-radius:50px;font-size:.8rem;color:var(--gold);letter-spacing:1px;margin-bottom:20px}
.hero-badge::before{content:'';width:8px;height:8px;background:var(--gold);border-radius:50%;animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
.hero-title{font-family:'Orbitron',sans-serif;font-size:clamp(2rem,4vw,3.5rem);font-weight:900;line-height:1.1;margin-bottom:16px}
.hero-title .line2{color:var(--gold);display:block;background:linear-gradient(90deg,var(--gold),var(--gold-l));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.hero-sub{font-size:1.05rem;color:var(--light);line-height:1.7;margin-bottom:36px;max-width:480px}
.hero-btns{display:flex;gap:16px;flex-wrap:wrap}
.btn-gold{padding:14px 32px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border-radius:8px;font-size:.95rem;transition:.3s;display:inline-flex;align-items:center;gap:8px;border:none;cursor:pointer}
.btn-gold:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(212,175,55,.4)}
.btn-outline{padding:14px 32px;border:2px solid var(--gold);color:var(--gold);font-weight:700;border-radius:8px;font-size:.95rem;transition:.3s;display:inline-flex;align-items:center;gap:8px}
.btn-outline:hover{background:rgba(212,175,55,.1);transform:translateY(-2px)}
.hero-visual{position:relative;display:flex;justify-content:center}
.chart-card{background:var(--d2);border:1px solid rgba(212,175,55,.3);border-radius:16px;padding:24px;width:100%;max-width:400px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.chart-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.pair{font-family:'Orbitron',sans-serif;font-size:1.1rem;font-weight:700;color:var(--gold)}
.badge-live{background:rgba(76,175,80,.2);color:#4caf50;padding:4px 10px;border-radius:50px;font-size:.75rem;font-weight:600;border:1px solid rgba(76,175,80,.4)}
.chart-bars{display:flex;align-items:flex-end;gap:6px;height:100px;margin-bottom:20px}
.bar{flex:1;border-radius:3px 3px 0 0;animation:barGrow .8s ease both}
@keyframes barGrow{from{height:0%}}
.bar.up{background:linear-gradient(to top,#4caf50,#81c784)}
.bar.dn{background:linear-gradient(to top,#f44336,#e57373)}
.chart-stats{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.cstat{background:var(--d3);padding:12px;border-radius:8px;text-align:center}
.cstat .val{font-family:'Orbitron',sans-serif;font-size:1rem;color:var(--gold);font-weight:700}
.cstat .lbl{font-size:.75rem;color:var(--gray);margin-top:2px}

/* ── Stats Bar ── */
.stats-bar{background:var(--d2);border-top:1px solid rgba(212,175,55,.15);border-bottom:1px solid rgba(212,175,55,.15)}
.stats-inner{max-width:1200px;margin:auto;padding:32px 24px;display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.stat-item{text-align:center}
.stat-num{font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:900;color:var(--gold);margin-bottom:4px}
.stat-lbl{font-size:.85rem;color:var(--gray);letter-spacing:.5px}

/* ── Section Base ── */
.section{padding:90px 24px}
.section-inner{max-width:1200px;margin:auto}
.sec-tag{display:inline-block;color:var(--gold);font-size:.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:12px}
.sec-title{font-family:'Orbitron',sans-serif;font-size:clamp(1.6rem,3vw,2.2rem);font-weight:900;margin-bottom:16px}
.sec-title span{color:var(--gold)}
.sec-sub{color:var(--light);font-size:1rem;line-height:1.7;max-width:560px}

/* ── Features ── */
.features{background:var(--dark)}
.features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:24px;margin-top:52px}
.feat-card{background:var(--d2);border:1px solid rgba(212,175,55,.15);border-radius:14px;padding:32px 28px;transition:.3s;position:relative;overflow:hidden}
.feat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent);opacity:0;transition:.3s}
.feat-card:hover{border-color:rgba(212,175,55,.5);transform:translateY(-4px);box-shadow:0 12px 40px rgba(212,175,55,.1)}
.feat-card:hover::before{opacity:1}
.feat-icon{width:56px;height:56px;background:rgba(212,175,55,.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--gold);margin-bottom:20px}
.feat-title{font-size:1.05rem;font-weight:700;margin-bottom:10px}
.feat-text{color:var(--gray);font-size:.9rem;line-height:1.6}

/* ── Products ── */
.products-sec{background:var(--d3)}
.products-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:28px;margin-top:52px}
.prod-card{background:var(--d2);border:1px solid rgba(212,175,55,.2);border-radius:16px;overflow:hidden;transition:.3s;display:flex;flex-direction:column}
.prod-card:hover{border-color:var(--gold);transform:translateY(-4px);box-shadow:0 16px 50px rgba(212,175,55,.15)}
.prod-img{height:200px;background:linear-gradient(135deg,var(--d3),var(--d4));position:relative;overflow:hidden}
.prod-img img{width:100%;height:100%;object-fit:cover}
.prod-img-placeholder{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;color:var(--gray)}
.prod-img-placeholder i{font-size:2.5rem;color:rgba(212,175,55,.3)}
.prod-badge{position:absolute;top:12px;left:12px;background:var(--gold);color:#000;padding:4px 12px;border-radius:50px;font-size:.75rem;font-weight:700}
.prod-body{padding:24px;flex:1;display:flex;flex-direction:column}
.prod-cat{font-size:.75rem;color:var(--gold);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px}
.prod-name{font-size:1.15rem;font-weight:700;margin-bottom:10px}
.prod-desc{color:var(--gray);font-size:.88rem;line-height:1.6;flex:1;margin-bottom:16px}
.prod-price{font-family:'Orbitron',sans-serif;font-size:1.1rem;color:var(--gold);font-weight:700;margin-bottom:16px}
.prod-footer{display:flex;gap:10px;margin-top:auto}
.prod-footer .btn-gold{flex:1;justify-content:center;font-size:.88rem;padding:11px 16px}
.prod-footer .btn-outline{padding:11px 16px;font-size:.88rem}
.no-products{text-align:center;color:var(--gray);padding:60px 20px}
.no-products i{font-size:3rem;color:rgba(212,175,55,.2);margin-bottom:16px;display:block}
.view-all-wrap{text-align:center;margin-top:44px}

/* ── CTA ── */
.cta-section{background:linear-gradient(135deg,rgba(212,175,55,.08),rgba(212,175,55,.03));border-top:1px solid rgba(212,175,55,.15);border-bottom:1px solid rgba(212,175,55,.15)}
.cta-inner{max-width:1200px;margin:auto;padding:80px 24px;text-align:center}
.cta-inner .sec-title{margin-bottom:16px}
.cta-inner .sec-sub{margin:0 auto 36px;max-width:600px;text-align:center}
.cta-btns{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}

/* ── Footer ── */
footer{background:#000;border-top:1px solid rgba(212,175,55,.2);padding:60px 24px 24px}
.footer-inner{max-width:1200px;margin:auto}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px}
.footer-brand .logo{font-size:1.3rem;margin-bottom:16px;display:block}
.footer-brand p{color:var(--gray);font-size:.88rem;line-height:1.7;margin-bottom:20px}
.social-links{display:flex;gap:12px}
.social-links a{width:38px;height:38px;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.3s}
.social-links a:hover{background:var(--gold);color:#000;border-color:var(--gold)}
.footer-col h4{color:var(--white);font-size:.95rem;font-weight:700;margin-bottom:20px;padding-bottom:8px;border-bottom:1px solid rgba(212,175,55,.2)}
.footer-col ul{list-style:none}
.footer-col ul li{margin-bottom:10px}
.footer-col ul li a{color:var(--gray);font-size:.88rem;transition:.3s}
.footer-col ul li a:hover{color:var(--gold);padding-left:4px}
.footer-contact-item{display:flex;gap:10px;align-items:center;margin-bottom:12px;color:var(--gray);font-size:.88rem}
.footer-contact-item i{color:var(--gold);width:16px}
.footer-bottom{border-top:1px solid rgba(212,175,55,.1);padding-top:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:gap;gap:12px}
.footer-bottom p{color:var(--gray);font-size:.8rem}
.footer-disclaimer{color:rgba(136,136,136,.6);font-size:.75rem;text-align:center;margin-top:8px}

/* ── Responsive ── */
@media(max-width:1024px){.footer-grid{grid-template-columns:1fr 1fr}}
@media(max-width:768px){
  .hamburger{display:flex}
  .nav-links{position:fixed;top:70px;left:0;right:0;background:#000;flex-direction:column;padding:24px;gap:4px;transform:translateY(-110%);transition:.3s;border-bottom:1px solid rgba(212,175,55,.2)}
  .nav-links.open{transform:translateY(0)}
  .nav-links a{padding:14px 16px;border-radius:8px;display:block}
  .hero-content{grid-template-columns:1fr;text-align:center;padding-top:80px}
  .hero-sub{margin:0 auto 36px}
  .hero-btns{justify-content:center}
  .hero-visual{display:none}
  .stats-inner{grid-template-columns:repeat(2,1fr)}
  .footer-grid{grid-template-columns:1fr}
  .footer-bottom{flex-direction:column;text-align:center}
}
@media(max-width:480px){.stats-inner{grid-template-columns:1fr 1fr}.hero-btns{flex-direction:column;align-items:center}}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="logo">SOHAIB<span>FOREX</span></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php" class="active">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="ea-products.php">EA Products</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="<?= WA_URL ?>" target="_blank" class="nav-cta"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
    </ul>
    <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
  </div>
</nav>

<!-- Hero -->
<section class="hero">
  <div class="hero-grid"></div>
  <div class="hero-content">
    <div>
      <div class="hero-badge"><i class="fas fa-circle"></i> LIVE TRADING ACTIVE</div>
      <h1 class="hero-title">
        Trade Smarter.<br>
        <span class="line2">Profit Bigger.</span>
      </h1>
      <p class="hero-sub">Professional forex trading solutions, expert advisors, and automated trading systems designed to maximize your market performance.</p>
      <div class="hero-btns">
        <a href="ea-products.php" class="btn-gold"><i class="fas fa-robot"></i> Explore EA Products</a>
        <a href="contact.php" class="btn-outline"><i class="fas fa-headset"></i> Get Support</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="chart-card">
        <div class="chart-header">
          <span class="pair">XAU/USD</span>
          <span class="badge-live">LIVE</span>
        </div>
        <div class="chart-bars">
          <?php
          $bars=[55,70,45,80,60,90,50,75,85,65,95,70,80,60,88];
          foreach($bars as $i=>$h):
            $up = $i%3!==1;
          ?>
          <div class="bar <?= $up?'up':'dn' ?>" style="height:<?= $h ?>%;animation-delay:<?= $i*.05 ?>s"></div>
          <?php endforeach; ?>
        </div>
        <div class="chart-stats">
          <div class="cstat"><div class="val">+12.4%</div><div class="lbl">Monthly Gain</div></div>
          <div class="cstat"><div class="val">98%</div><div class="lbl">Win Rate</div></div>
          <div class="cstat"><div class="val">0.8%</div><div class="lbl">Max Drawdown</div></div>
          <div class="cstat"><div class="val">24/7</div><div class="lbl">Auto Trading</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<div class="stats-bar">
  <div class="stats-inner">
    <div class="stat-item">
      <div class="stat-num" data-target="500">0</div>
      <div class="stat-lbl">Happy Traders</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="98">0</div>
      <div class="stat-lbl">Win Rate %</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="<?= $totalProducts ?: 10 ?>">0</div>
      <div class="stat-lbl">Expert Advisors</div>
    </div>
    <div class="stat-item">
      <div class="stat-num" data-target="5">0</div>
      <div class="stat-lbl">Years Experience</div>
    </div>
  </div>
</div>

<!-- Features -->
<section class="section features">
  <div class="section-inner">
    <div>
      <span class="sec-tag">Why Choose Us</span>
      <h2 class="sec-title">Trading <span>Excellence</span> Delivered</h2>
      <p class="sec-sub">We combine cutting-edge technology with deep market expertise to give you a trading edge.</p>
    </div>
    <div class="features-grid">
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-robot"></i></div>
        <div class="feat-title">Automated EA Robots</div>
        <div class="feat-text">Fully automated expert advisors that trade 24/7 with zero emotion, executing precise strategies based on market conditions.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-chart-line"></i></div>
        <div class="feat-title">Proven Track Record</div>
        <div class="feat-text">Years of live trading data demonstrating consistent profitability across multiple currency pairs and market conditions.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-shield-alt"></i></div>
        <div class="feat-title">Risk Management</div>
        <div class="feat-text">Built-in smart risk management protects your capital with dynamic lot sizing, stop-loss, and drawdown controls.</div>
      </div>
      <div class="feat-card">
        <div class="feat-icon"><i class="fas fa-headset"></i></div>
        <div class="feat-title">24/7 Expert Support</div>
        <div class="feat-text">Direct WhatsApp support from our expert team. Get help with setup, optimization, and any trading questions anytime.</div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="section products-sec">
  <div class="section-inner">
    <div>
      <span class="sec-tag">Our Products</span>
      <h2 class="sec-title">Top <span>EA Products</span></h2>
      <p class="sec-sub">Battle-tested expert advisors engineered for consistent profitability in the forex market.</p>
    </div>
    <div class="products-grid">
      <?php if(empty($products)): ?>
        <div class="no-products" style="grid-column:1/-1">
          <i class="fas fa-robot"></i>
          <p>Products coming soon. Check back later!</p>
        </div>
      <?php else: foreach($products as $p): ?>
        <div class="prod-card">
          <div class="prod-img">
            <?php if(!empty($p['image'])): ?>
              <img src="<?= e(imgSrc($p['image'])) ?>" alt="<?= e($p['name']) ?>">
            <?php else: ?>
              <div class="prod-img-placeholder"><i class="fas fa-robot"></i><span><?= e($p['category']) ?></span></div>
            <?php endif; ?>
            <?php if($p['is_featured']): ?><div class="prod-badge">⭐ Featured</div><?php endif; ?>
          </div>
          <div class="prod-body">
            <div class="prod-cat"><?= e($p['category']) ?></div>
            <div class="prod-name"><?= e($p['name']) ?></div>
            <div class="prod-desc"><?= e($p['short_desc'] ?: substr(strip_tags($p['description']),0,120).'...') ?></div>
            <div class="prod-price"><?= $p['price']>0 ? '$'.number_format($p['price'],2) : e($p['price_label']) ?></div>
            <div class="prod-footer">
              <a href="<?= e(waLink($p['name'])) ?>" target="_blank" class="btn-gold"><i class="fab fa-whatsapp"></i> Buy Now</a>
              <a href="ea-products.php" class="btn-outline"><i class="fas fa-info"></i></a>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
    <div class="view-all-wrap">
      <a href="ea-products.php" class="btn-outline" style="font-size:.9rem">View All Products <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta-section">
  <div class="cta-inner">
    <span class="sec-tag">Get Started Today</span>
    <h2 class="sec-title">Ready to <span>Automate</span> Your Trading?</h2>
    <p class="sec-sub">Join hundreds of traders already profiting with our expert advisor systems. Contact us now for a free consultation.</p>
    <div class="cta-btns">
      <a href="<?= WA_URL ?>?text=<?= rawurlencode('Hi, I want to learn about Sohaib Forex EA products.') ?>" target="_blank" class="btn-gold"><i class="fab fa-whatsapp"></i> Chat on WhatsApp</a>
      <a href="ea-products.php" class="btn-outline"><i class="fas fa-robot"></i> Browse Products</a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="logo" style="font-family:'Orbitron',sans-serif;font-size:1.2rem;font-weight:900;color:#fff">SOHAIB<span style="color:var(--gold)">FOREX</span></span>
        <p>Professional forex trading solutions. Expert advisors, trading signals, and automated systems for serious traders worldwide.</p>
        <div class="social-links">
          <a href="<?= WA_URL ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
          <a href="tel:<?= PHONE ?>"><i class="fas fa-phone"></i></a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="ea-products.php">EA Products</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="services.php">EA Robots</a></li>
          <li><a href="services.php">Forex Signals</a></li>
          <li><a href="services.php">Copy Trading</a></li>
          <li><a href="services.php">VPS Setup</a></li>
          <li><a href="services.php">Training</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <div class="footer-contact-item"><i class="fab fa-whatsapp"></i><a href="<?= WA_URL ?>" target="_blank" style="color:var(--gray)"><?= PHONE ?></a></div>
        <div class="footer-contact-item"><i class="fas fa-phone"></i><a href="tel:<?= PHONE ?>" style="color:var(--gray)"><?= PHONE ?></a></div>
        <div class="footer-contact-item"><i class="fas fa-clock"></i><span>24/7 Support</span></div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© <?= date('Y') ?> Sohaib Forex. All rights reserved.</p>
      <p><a href="admin/index.php" style="color:rgba(136,136,136,.4);font-size:.75rem">Admin</a></p>
    </div>
    <p class="footer-disclaimer">⚠ Trading forex involves significant risk of loss. Past performance is not indicative of future results. Trade responsibly.</p>
  </div>
</footer>

<script>
// Navbar scroll
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',scrollY>50));

// Hamburger
const ham=document.getElementById('hamburger'),nav=document.getElementById('navLinks');
ham.addEventListener('click',()=>{ham.classList.toggle('open');nav.classList.toggle('open')});

// Counter animation
const counters=document.querySelectorAll('[data-target]');
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{
    if(e.isIntersecting){
      const el=e.target,target=+el.dataset.target,dur=1800;
      let start=null;
      const step=ts=>{
        if(!start)start=ts;
        const p=Math.min((ts-start)/dur,1);
        el.textContent=Math.floor(p*target)+(p<1?'':el.dataset.target>=100?'+':'');
        if(p<1)requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
      obs.unobserve(el);
    }
  });
},{threshold:.5});
counters.forEach(c=>obs.observe(c));
</script>
</body>
</html>
