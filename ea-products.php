<?php
require_once 'config.php';

$db = db();
$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['cat'] ?? '');
$products = [];
$cats     = [];

if ($db) {
    $where = "WHERE is_active = 1";
    $params = [];
    $types  = '';

    if ($search) {
        $where .= " AND (name LIKE ? OR short_desc LIKE ? OR description LIKE ?)";
        $s = '%' . $search . '%';
        array_push($params, $s, $s, $s);
        $types .= 'sss';
    }
    if ($category) {
        $where .= " AND category = ?";
        $params[] = $category;
        $types   .= 's';
    }

    $sql  = "SELECT * FROM products $where ORDER BY is_featured DESC, sort_order ASC, created_at DESC";
    $stmt = $db->prepare($sql);
    if ($params) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $cRes = $db->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category");
    $cats = $cRes ? $cRes->fetch_all(MYSQLI_ASSOC) : [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EA Products — Sohaib Forex</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--black:#000;--dark:#0d0d0d;--d2:#111;--d3:#1a1a1a;--d4:#222;--gold:#D4AF37;--gold-l:#F0C060;--gold-d:#9A7B1C;--white:#fff;--gray:#888;--light:#ccc}
*{margin:0;padding:0;box-sizing:border-box}html{scroll-behavior:smooth}
body{background:var(--dark);color:var(--white);font-family:'Inter',sans-serif;overflow-x:hidden}a{text-decoration:none;color:inherit}
.navbar{position:fixed;top:0;width:100%;z-index:1000;background:rgba(0,0,0,.92);border-bottom:1px solid rgba(212,175,55,.2);backdrop-filter:blur(10px)}
.navbar.scrolled{background:#000;border-bottom-color:var(--gold)}
.nav-inner{max-width:1200px;margin:auto;padding:0 24px;height:70px;display:flex;align-items:center;justify-content:space-between}
.logo{font-family:'Orbitron',sans-serif;font-size:1.4rem;font-weight:900;letter-spacing:2px}.logo span{color:var(--gold)}
.nav-links{list-style:none;display:flex;gap:8px;align-items:center}
.nav-links a{padding:8px 16px;border-radius:4px;font-size:.9rem;font-weight:600;transition:.3s;position:relative}
.nav-links a::after{content:'';position:absolute;bottom:0;left:50%;transform:translateX(-50%);width:0;height:2px;background:var(--gold);transition:.3s}
.nav-links a:hover,.nav-links a.active{color:var(--gold)}.nav-links a:hover::after,.nav-links a.active::after{width:60%}
.nav-cta{padding:8px 20px!important;background:var(--gold)!important;color:#000!important;border-radius:6px!important;font-weight:700!important}
.nav-cta:hover{background:var(--gold-l)!important}.nav-cta::after{display:none!important}
.hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px}
.hamburger span{width:24px;height:2px;background:var(--gold);transition:.3s;display:block}
.hamburger.open span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.hamburger.open span:nth-child(2){opacity:0}
.hamburger.open span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}

.page-hero{padding:140px 24px 60px;background:radial-gradient(ellipse at center,rgba(212,175,55,.07) 0%,transparent 70%),var(--dark);text-align:center;border-bottom:1px solid rgba(212,175,55,.1)}
.page-hero .tag{display:inline-block;color:var(--gold);font-size:.8rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;margin-bottom:12px}
.page-hero h1{font-family:'Orbitron',sans-serif;font-size:clamp(2rem,4vw,3rem);font-weight:900;margin-bottom:16px}.page-hero h1 span{color:var(--gold)}
.page-hero p{color:var(--light);font-size:1.05rem;max-width:600px;margin:0 auto 32px;line-height:1.7}

/* Search & Filter */
.filter-bar{background:var(--d2);border-bottom:1px solid rgba(212,175,55,.1);padding:20px 24px;position:sticky;top:70px;z-index:100}
.filter-inner{max-width:1200px;margin:auto;display:flex;gap:16px;align-items:center;flex-wrap:wrap}
.search-wrap{position:relative;flex:1;min-width:200px}
.search-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray);font-size:.9rem}
.search-wrap input{width:100%;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:8px;padding:10px 14px 10px 40px;color:var(--white);font-size:.9rem;outline:none;transition:.3s}
.search-wrap input:focus{border-color:var(--gold)}
.cat-filters{display:flex;gap:8px;flex-wrap:wrap}
.cat-btn{padding:8px 16px;border-radius:6px;font-size:.82rem;font-weight:600;cursor:pointer;border:1px solid rgba(212,175,55,.2);background:transparent;color:var(--gray);transition:.3s}
.cat-btn:hover,.cat-btn.active{background:var(--gold);color:#000;border-color:var(--gold)}
.result-count{color:var(--gray);font-size:.85rem;white-space:nowrap}

/* Products Grid */
.products-section{padding:60px 24px}
.products-inner{max-width:1200px;margin:auto}
.products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:28px}
.prod-card{background:var(--d2);border:1px solid rgba(212,175,55,.2);border-radius:16px;overflow:hidden;transition:.3s;display:flex;flex-direction:column}
.prod-card:hover{border-color:var(--gold);transform:translateY(-5px);box-shadow:0 20px 60px rgba(212,175,55,.15)}
.prod-img{height:220px;background:linear-gradient(135deg,var(--d3),var(--d4));position:relative;overflow:hidden}
.prod-img img{width:100%;height:100%;object-fit:cover;transition:.4s}
.prod-card:hover .prod-img img{transform:scale(1.05)}
.prod-img-placeholder{width:100%;height:100%;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;background:linear-gradient(135deg,#111,#1a1a1a)}
.prod-img-placeholder i{font-size:3rem;color:rgba(212,175,55,.25)}
.prod-img-placeholder span{color:rgba(212,175,55,.4);font-size:.8rem;letter-spacing:1px;text-transform:uppercase}
.prod-badge{position:absolute;top:12px;left:12px;padding:4px 12px;border-radius:50px;font-size:.72rem;font-weight:700}
.prod-badge.featured{background:var(--gold);color:#000}
.prod-badge.new{background:rgba(76,175,80,.9);color:#fff}
.prod-body{padding:24px;flex:1;display:flex;flex-direction:column}
.prod-cat{font-size:.72rem;color:var(--gold);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px}
.prod-name{font-size:1.15rem;font-weight:700;margin-bottom:10px;line-height:1.3}
.prod-desc{color:var(--gray);font-size:.88rem;line-height:1.6;flex:1;margin-bottom:16px}
.prod-features{margin-bottom:16px}
.prod-features ul{list-style:none}
.prod-features li{display:flex;align-items:center;gap:8px;color:var(--light);font-size:.82rem;margin-bottom:6px}
.prod-features li i{color:var(--gold);font-size:.7rem}
.prod-divider{border:none;border-top:1px solid rgba(212,175,55,.1);margin-bottom:16px}
.prod-price{font-family:'Orbitron',sans-serif;font-size:1.15rem;color:var(--gold);font-weight:700;margin-bottom:16px}
.prod-actions{display:flex;gap:10px;margin-top:auto}
.btn-gold{padding:12px 20px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border-radius:8px;font-size:.88rem;transition:.3s;display:inline-flex;align-items:center;gap:8px;flex:1;justify-content:center}
.btn-gold:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(212,175,55,.4)}
.btn-outline{padding:12px 16px;border:2px solid var(--gold);color:var(--gold);font-weight:700;border-radius:8px;font-size:.88rem;transition:.3s;display:inline-flex;align-items:center;gap:8px}
.btn-outline:hover{background:rgba(212,175,55,.1)}

/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:2000;align-items:center;justify-content:center;padding:20px}
.modal-overlay.show{display:flex}
.modal{background:var(--d2);border:1px solid rgba(212,175,55,.3);border-radius:20px;max-width:680px;width:100%;max-height:90vh;overflow-y:auto;position:relative}
.modal-close{position:absolute;top:16px;right:16px;width:36px;height:36px;background:var(--d3);border:none;border-radius:50%;color:var(--white);font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.3s}
.modal-close:hover{background:var(--gold);color:#000}
.modal-img{height:260px;overflow:hidden;border-radius:20px 20px 0 0}
.modal-img img{width:100%;height:100%;object-fit:cover}
.modal-img-ph{height:260px;background:linear-gradient(135deg,var(--d3),var(--d4));display:flex;align-items:center;justify-content:center;border-radius:20px 20px 0 0}
.modal-img-ph i{font-size:4rem;color:rgba(212,175,55,.2)}
.modal-body{padding:32px}
.modal-cat{font-size:.75rem;color:var(--gold);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px}
.modal-name{font-size:1.4rem;font-weight:700;margin-bottom:12px}
.modal-desc{color:var(--light);font-size:.92rem;line-height:1.7;margin-bottom:20px}
.modal-feats h4{font-size:.9rem;color:var(--gold);margin-bottom:12px;text-transform:uppercase;letter-spacing:.5px}
.modal-feats ul{list-style:none;margin-bottom:24px}
.modal-feats li{display:flex;align-items:flex-start;gap:10px;color:var(--light);font-size:.88rem;margin-bottom:8px}
.modal-feats li i{color:var(--gold);font-size:.75rem;margin-top:3px;flex-shrink:0}
.modal-price{font-family:'Orbitron',sans-serif;font-size:1.3rem;color:var(--gold);font-weight:700;margin-bottom:20px}
.modal-actions{display:flex;gap:12px;flex-wrap:wrap}

/* Empty state */
.empty-state{text-align:center;padding:80px 20px;grid-column:1/-1}
.empty-state i{font-size:4rem;color:rgba(212,175,55,.15);display:block;margin-bottom:20px}
.empty-state h3{font-size:1.2rem;margin-bottom:8px;color:var(--light)}
.empty-state p{color:var(--gray);font-size:.9rem}

footer{background:#000;border-top:1px solid rgba(212,175,55,.2);padding:60px 24px 24px}
.footer-inner{max-width:1200px;margin:auto}
.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:48px}
.footer-brand p{color:var(--gray);font-size:.88rem;line-height:1.7;margin:16px 0 20px}
.social-links{display:flex;gap:12px}
.social-links a{width:38px;height:38px;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gray);transition:.3s}
.social-links a:hover{background:var(--gold);color:#000}
.footer-col h4{color:var(--white);font-size:.95rem;font-weight:700;margin-bottom:20px;padding-bottom:8px;border-bottom:1px solid rgba(212,175,55,.2)}
.footer-col ul{list-style:none}.footer-col ul li{margin-bottom:10px}
.footer-col ul li a{color:var(--gray);font-size:.88rem;transition:.3s}.footer-col ul li a:hover{color:var(--gold)}
.footer-contact-item{display:flex;gap:10px;align-items:center;margin-bottom:12px;color:var(--gray);font-size:.88rem}
.footer-contact-item i{color:var(--gold);width:16px}
.footer-bottom{border-top:1px solid rgba(212,175,55,.1);padding-top:24px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px}
.footer-bottom p{color:var(--gray);font-size:.8rem}
.footer-disclaimer{color:rgba(136,136,136,.6);font-size:.75rem;text-align:center;margin-top:8px}

@media(max-width:768px){
  .hamburger{display:flex}
  .nav-links{position:fixed;top:70px;left:0;right:0;background:#000;flex-direction:column;padding:24px;gap:4px;transform:translateY(-110%);transition:.3s;border-bottom:1px solid rgba(212,175,55,.2)}
  .nav-links.open{transform:translateY(0)}.nav-links a{padding:14px 16px;border-radius:8px;display:block}
  .products-grid{grid-template-columns:1fr}
  .filter-bar{padding:16px 20px}
  .footer-grid{grid-template-columns:1fr}
  .footer-bottom{flex-direction:column;text-align:center}
  .modal-actions{flex-direction:column}
  .btn-gold{flex:none;width:100%}
}
</style>
</head>
<body>
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="logo">SOHAIB<span>FOREX</span></a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="ea-products.php" class="active">EA Products</a></li>
      <li><a href="contact.php">Contact</a></li>
      <li><a href="<?= WA_URL ?>" target="_blank" class="nav-cta"><i class="fab fa-whatsapp"></i> WhatsApp</a></li>
    </ul>
    <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
  </div>
</nav>

<div class="page-hero">
  <span class="tag">Trading Tools</span>
  <h1>EA <span>Products</span></h1>
  <p>Professional forex expert advisors engineered for consistent profitability. Battle-tested, optimized, and ready to trade for you 24/7.</p>
</div>

<!-- Filter Bar -->
<div class="filter-bar">
  <div class="filter-inner">
    <div class="search-wrap">
      <i class="fas fa-search"></i>
      <input type="text" id="searchInput" placeholder="Search products..." value="<?= e($search) ?>">
    </div>
    <div class="cat-filters">
      <button class="cat-btn <?= !$category?'active':'' ?>" data-cat="">All</button>
      <?php foreach($cats as $c): ?>
        <button class="cat-btn <?= $category===$c['category']?'active':'' ?>" data-cat="<?= e($c['category']) ?>"><?= e($c['category']) ?></button>
      <?php endforeach; ?>
    </div>
    <span class="result-count"><?= count($products) ?> product<?= count($products)!=1?'s':'' ?></span>
  </div>
</div>

<!-- Products -->
<div class="products-section">
  <div class="products-inner">
    <div class="products-grid" id="productsGrid">
      <?php if(empty($products)): ?>
        <div class="empty-state">
          <i class="fas fa-robot"></i>
          <h3><?= $search || $category ? 'No products match your search' : 'Products Coming Soon' ?></h3>
          <p><?= $search || $category ? 'Try different keywords or remove filters.' : 'Our expert advisors are being prepared. Check back soon or contact us on WhatsApp.' ?></p>
          <?php if($search || $category): ?>
            <a href="ea-products.php" style="display:inline-block;margin-top:16px;color:var(--gold);font-size:.9rem"><i class="fas fa-times"></i> Clear filters</a>
          <?php endif; ?>
        </div>
      <?php else: foreach($products as $p): ?>
        <?php
          $features = array_filter(array_map('trim', explode("\n", $p['features'] ?? '')));
          $imgSrc   = imgSrc($p['image']);
        ?>
        <div class="prod-card" data-name="<?= e(strtolower($p['name'])) ?>" data-cat="<?= e($p['category']) ?>">
          <div class="prod-img">
            <?php if($imgSrc): ?>
              <img src="<?= e($imgSrc) ?>" alt="<?= e($p['name']) ?>">
            <?php else: ?>
              <div class="prod-img-placeholder"><i class="fas fa-robot"></i><span><?= e($p['category']) ?></span></div>
            <?php endif; ?>
            <?php if($p['is_featured']): ?><div class="prod-badge featured"><i class="fas fa-star"></i> Featured</div><?php endif; ?>
          </div>
          <div class="prod-body">
            <div class="prod-cat"><?= e($p['category']) ?></div>
            <div class="prod-name"><?= e($p['name']) ?></div>
            <div class="prod-desc"><?= e($p['short_desc'] ?: mb_substr(strip_tags($p['description']),0,130).'...') ?></div>
            <?php if($features): ?>
              <div class="prod-features">
                <ul>
                  <?php foreach(array_slice($features,0,4) as $f): ?>
                    <li><i class="fas fa-check-circle"></i><?= e($f) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
            <hr class="prod-divider">
            <div class="prod-price"><?= $p['price']>0 ? '$'.number_format($p['price'],2) : e($p['price_label']) ?></div>
            <div class="prod-actions">
              <a href="<?= e(waLink($p['name'])) ?>" target="_blank" class="btn-gold"><i class="fab fa-whatsapp"></i> Buy Now</a>
              <button class="btn-outline" onclick='openModal(<?= json_encode($p) ?>,"<?= e($imgSrc) ?>")'><i class="fas fa-eye"></i></button>
            </div>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</div>

<!-- Product Detail Modal -->
<div class="modal-overlay" id="modalOverlay">
  <div class="modal" id="modalBox">
    <button class="modal-close" id="modalClose"><i class="fas fa-times"></i></button>
    <div id="modalImg"></div>
    <div class="modal-body">
      <div class="modal-cat" id="mCat"></div>
      <div class="modal-name" id="mName"></div>
      <div class="modal-desc" id="mDesc"></div>
      <div class="modal-feats" id="mFeats"></div>
      <div class="modal-price" id="mPrice"></div>
      <div class="modal-actions" id="mActions"></div>
    </div>
  </div>
</div>

<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="index.php" class="logo" style="font-family:'Orbitron',sans-serif;font-size:1.2rem;font-weight:900;display:block;margin-bottom:0">SOHAIB<span style="color:var(--gold)">FOREX</span></a>
        <p>Professional forex trading solutions for serious traders worldwide.</p>
        <div class="social-links"><a href="<?= WA_URL ?>" target="_blank"><i class="fab fa-whatsapp"></i></a><a href="tel:<?= PHONE ?>"><i class="fas fa-phone"></i></a></div>
      </div>
      <div class="footer-col"><h4>Quick Links</h4><ul><li><a href="index.php">Home</a></li><li><a href="about.php">About</a></li><li><a href="services.php">Services</a></li><li><a href="ea-products.php">EA Products</a></li><li><a href="contact.php">Contact</a></li></ul></div>
      <div class="footer-col"><h4>Services</h4><ul><li><a href="services.php">EA Robots</a></li><li><a href="services.php">Forex Signals</a></li><li><a href="services.php">Copy Trading</a></li><li><a href="services.php">VPS Setup</a></li></ul></div>
      <div class="footer-col"><h4>Contact</h4>
        <div class="footer-contact-item"><i class="fab fa-whatsapp"></i><a href="<?= WA_URL ?>" target="_blank" style="color:var(--gray)"><?= PHONE ?></a></div>
        <div class="footer-contact-item"><i class="fas fa-clock"></i><span>24/7 Support</span></div>
      </div>
    </div>
    <div class="footer-bottom"><p>© <?= date('Y') ?> Sohaib Forex. All rights reserved.</p><a href="admin/index.php" style="color:rgba(136,136,136,.4);font-size:.75rem">Admin</a></div>
    <p class="footer-disclaimer">⚠ Trading forex involves significant risk. Past performance is not indicative of future results.</p>
  </div>
</footer>

<script>
window.addEventListener('scroll',()=>document.getElementById('navbar').classList.toggle('scrolled',scrollY>50));
const ham=document.getElementById('hamburger'),nav=document.getElementById('navLinks');
ham.addEventListener('click',()=>{ham.classList.toggle('open');nav.classList.toggle('open')});

// Filter
const searchInput=document.getElementById('searchInput');
searchInput.addEventListener('input',filterProducts);
document.querySelectorAll('.cat-btn').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.querySelectorAll('.cat-btn').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    filterProducts();
  });
});

function filterProducts(){
  const q=searchInput.value.toLowerCase();
  const cat=document.querySelector('.cat-btn.active').dataset.cat;
  let count=0;
  document.querySelectorAll('.prod-card').forEach(card=>{
    const name=card.dataset.name||'';
    const cardCat=card.dataset.cat||'';
    const show=(!q||name.includes(q))&&(!cat||cardCat===cat);
    card.style.display=show?'flex':'none';
    if(show)count++;
  });
  document.querySelector('.result-count').textContent=count+' product'+(count!==1?'s':'');
}

// Modal
function openModal(p, imgSrc){
  const o=document.getElementById('modalOverlay');
  document.getElementById('mCat').textContent=p.category;
  document.getElementById('mName').textContent=p.name;
  document.getElementById('mDesc').innerHTML=p.description ? p.description.replace(/\n/g,'<br>') : (p.short_desc||'');
  document.getElementById('mPrice').textContent=p.price>0 ? '$'+parseFloat(p.price).toFixed(2) : (p.price_label||'Contact for Price');

  const imgEl=document.getElementById('modalImg');
  imgEl.innerHTML=imgSrc ? `<div class="modal-img"><img src="${imgSrc}" alt="${p.name}"></div>` : `<div class="modal-img-ph"><i class="fas fa-robot"></i></div>`;

  const feats=p.features ? p.features.split('\n').filter(f=>f.trim()) : [];
  const featsEl=document.getElementById('mFeats');
  if(feats.length){
    featsEl.innerHTML='<h4><i class="fas fa-list-check"></i> Features</h4><ul>'+feats.map(f=>`<li><i class="fas fa-check-circle"></i>${f.trim()}</li>`).join('')+'</ul>';
  } else {featsEl.innerHTML='';}

  const waMsg=encodeURIComponent(`Hi, I'm interested in your EA product: ${p.name}`);
  document.getElementById('mActions').innerHTML=`
    <a href="https://wa.me/<?= WA_NUM ?>?text=${waMsg}" target="_blank" class="btn-gold" style="flex:1;justify-content:center"><i class="fab fa-whatsapp"></i> Buy Now</a>
    <a href="<?= WA_URL ?>?text=${encodeURIComponent('Hi, I want to know more about '+p.name)}" target="_blank" class="btn-outline"><i class="fas fa-info-circle"></i> Enquire</a>
  `;
  o.classList.add('show');
  document.body.style.overflow='hidden';
}

document.getElementById('modalClose').addEventListener('click',closeModal);
document.getElementById('modalOverlay').addEventListener('click',e=>{if(e.target===e.currentTarget)closeModal();});
function closeModal(){document.getElementById('modalOverlay').classList.remove('show');document.body.style.overflow='';}
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeModal();});
</script>
</body>
</html>
