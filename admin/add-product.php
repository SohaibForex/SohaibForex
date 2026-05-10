<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
require_once '../config.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name'] ?? '');
    $short_desc = trim($_POST['short_desc'] ?? '');
    $desc       = trim($_POST['description'] ?? '');
    $price      = floatval($_POST['price'] ?? 0);
    $price_lbl  = trim($_POST['price_label'] ?? 'Contact for Price');
    $category   = trim($_POST['category'] ?? '');
    $features   = trim($_POST['features'] ?? '');
    $is_feat    = isset($_POST['is_featured']) ? 1 : 0;
    $is_active  = isset($_POST['is_active']) ? 1 : 0;
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $image_url  = trim($_POST['image_url'] ?? '');

    if (!$name)     $errors[] = 'Product name is required.';
    if (!$category) $errors[] = 'Category is required.';

    // Handle file upload
    $image = $image_url;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Invalid image format. Use: jpg, jpeg, png, gif, webp';
        } elseif ($_FILES['image']['size'] > 3 * 1024 * 1024) {
            $errors[] = 'Image too large. Max 3MB.';
        } else {
            $uploadDir = '../uploads/products/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $filename = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $filename)) {
                $image = $filename;
            } else {
                $errors[] = 'Failed to upload image.';
            }
        }
    }

    if (empty($errors)) {
        $db   = db();
        $stmt = $db->prepare("INSERT INTO products (name, short_desc, description, price, price_label, image, category, features, is_featured, is_active, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssdssssiis', $name, $short_desc, $desc, $price, $price_lbl, $image, $category, $features, $is_feat, $is_active, $sort_order);
        if ($stmt->execute()) {
            header('Location: products.php?msg=added');
            exit;
        } else {
            $errors[] = 'Database error. Please try again.';
        }
    }
}

$categories = ['EA Robot','Forex Signals','Copy Trading','Trading Tool','Training','Other'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product — Sohaib Forex Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--dark:#0d0d0d;--d2:#111;--d3:#1a1a1a;--d4:#222;--gold:#D4AF37;--gold-l:#F0C060;--white:#fff;--gray:#888;--light:#ccc;--sidebar:260px}
*{margin:0;padding:0;box-sizing:border-box}body{background:var(--dark);color:var(--white);font-family:'Inter',sans-serif;display:flex;min-height:100vh}a{text-decoration:none;color:inherit}
.sidebar{width:var(--sidebar);background:#000;border-right:1px solid rgba(212,175,55,.15);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100}
.sidebar-logo{padding:24px 20px;border-bottom:1px solid rgba(212,175,55,.1)}
.sidebar-logo span{font-family:'Orbitron',sans-serif;font-size:1.1rem;font-weight:900;color:var(--white)}
.sidebar-logo span em{color:var(--gold);font-style:normal}
.sidebar-logo p{color:var(--gray);font-size:.75rem;margin-top:4px}
.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto}
.nav-section{padding:16px 20px 8px;font-size:.7rem;color:rgba(136,136,136,.5);letter-spacing:1.5px;text-transform:uppercase;font-weight:700}
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 20px;color:var(--gray);font-size:.88rem;font-weight:600;transition:.3s;margin:2px 8px;border-radius:8px}
.nav-item:hover,.nav-item.active{color:var(--white);background:rgba(212,175,55,.1)}
.nav-item.active{color:var(--gold);border-left:3px solid var(--gold);padding-left:17px}
.nav-item i{width:18px;text-align:center}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(212,175,55,.1)}
.sidebar-user{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.user-avatar{width:36px;height:36px;background:rgba(212,175,55,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:.9rem}
.user-name{font-size:.88rem;font-weight:600}.user-role{font-size:.75rem;color:var(--gray)}
.logout-btn{width:100%;padding:10px;background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350;border-radius:8px;font-size:.85rem;cursor:pointer;font-family:inherit;font-weight:600;transition:.3s;display:flex;align-items:center;justify-content:center;gap:8px}
.logout-btn:hover{background:rgba(244,67,54,.2)}
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:#000;border-bottom:1px solid rgba(212,175,55,.1);padding:0 32px;height:64px;display:flex;align-items:center;justify-content:space-between}
.topbar-title{font-size:1.1rem;font-weight:700}.topbar-title span{color:var(--gold)}
.topbar-right{display:flex;gap:12px;align-items:center}
.btn-back{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:8px;font-size:.85rem;font-weight:600;color:var(--light);transition:.3s}
.btn-back:hover{border-color:var(--gold);color:var(--gold)}
.btn-gold{padding:9px 18px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border-radius:8px;font-size:.83rem;transition:.3s;display:inline-flex;align-items:center;gap:7px;border:none;cursor:pointer;font-family:inherit}
.btn-gold:hover{box-shadow:0 6px 20px rgba(212,175,55,.4);transform:translateY(-1px)}
.content{padding:32px;flex:1}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.form-full{grid-column:1/-1}
.card{background:var(--d2);border:1px solid rgba(212,175,55,.15);border-radius:14px;padding:28px;margin-bottom:24px}
.card-title{font-size:1rem;font-weight:700;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid rgba(212,175,55,.1);display:flex;align-items:center;gap:10px;color:var(--gold)}
.form-group{margin-bottom:0}
.form-group label{display:block;font-size:.83rem;color:var(--light);font-weight:600;margin-bottom:8px}
.form-group label .req{color:#ef5350}
.form-group input,.form-group select,.form-group textarea{width:100%;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:10px;padding:12px 14px;color:var(--white);font-size:.9rem;font-family:inherit;outline:none;transition:.3s}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,175,55,.08)}
.form-group select option{background:var(--d3)}
.form-group textarea{resize:vertical;min-height:120px}
.form-hint{font-size:.75rem;color:var(--gray);margin-top:6px}
.toggle-row{display:flex;gap:24px;flex-wrap:wrap}
.toggle-item{display:flex;align-items:center;gap:12px;cursor:pointer;padding:14px 20px;background:var(--d3);border:1px solid rgba(212,175,55,.15);border-radius:10px;transition:.3s;flex:1}
.toggle-item:hover{border-color:rgba(212,175,55,.4)}
.toggle-item input{width:18px;height:18px;accent-color:var(--gold);cursor:pointer}
.toggle-label{font-size:.9rem;font-weight:600}
.toggle-sub{font-size:.78rem;color:var(--gray);margin-top:2px}
.img-preview{margin-top:12px;border-radius:10px;overflow:hidden;border:1px solid rgba(212,175,55,.2);display:none}
.img-preview img{width:100%;max-height:200px;object-fit:cover;display:block}
.or-divider{text-align:center;color:var(--gray);font-size:.82rem;margin:12px 0;position:relative}
.or-divider::before,.or-divider::after{content:'';position:absolute;top:50%;width:42%;height:1px;background:rgba(212,175,55,.15)}
.or-divider::before{left:0}.or-divider::after{right:0}
.alert{padding:14px 18px;border-radius:8px;margin-bottom:20px;font-size:.9rem}
.alert-err{background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350}
.alert ul{margin-left:16px;margin-top:4px}
.save-row{display:flex;gap:12px;align-items:center;justify-content:flex-end;padding-top:8px}
.btn-outline{padding:11px 24px;border:2px solid var(--gold);color:var(--gold);font-weight:700;border-radius:8px;font-size:.88rem;transition:.3s;display:inline-flex;align-items:center;gap:8px;background:transparent;cursor:pointer;font-family:inherit}
.btn-outline:hover{background:rgba(212,175,55,.1)}
@media(max-width:900px){.sidebar{transform:translateX(-100%);transition:.3s}.main{margin-left:0}}
@media(max-width:680px){.form-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo"><span>SOHAIB<em>FOREX</em></span><p>Admin Panel</p></div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
    <a href="products.php" class="nav-item"><i class="fas fa-robot"></i> Products</a>
    <a href="add-product.php" class="nav-item active"><i class="fas fa-plus-circle"></i> Add Product</a>
    <div class="nav-section">Website</div>
    <a href="../index.php" target="_blank" class="nav-item"><i class="fas fa-globe"></i> View Website</a>
    <a href="../ea-products.php" target="_blank" class="nav-item"><i class="fas fa-store"></i> Products Page</a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user"><div class="user-avatar"><i class="fas fa-user-shield"></i></div><div><div class="user-name"><?= e($_SESSION['admin_username']) ?></div><div class="user-role">Administrator</div></div></div>
    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
  </div>
</aside>
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Add <span>New Product</span></div>
    <div class="topbar-right">
      <a href="products.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
  </div>
  <div class="content">
    <?php if(!empty($errors)): ?>
      <div class="alert alert-err"><i class="fas fa-exclamation-circle"></i> <strong>Please fix the following:</strong><ul><?php foreach($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <!-- Basic Info -->
      <div class="card">
        <div class="card-title"><i class="fas fa-info-circle"></i> Basic Information</div>
        <div class="form-grid">
          <div class="form-full form-group">
            <label>Product Name <span class="req">*</span></label>
            <input type="text" name="name" placeholder="e.g. Gold Scalper Pro EA" value="<?= e($_POST['name']??'') ?>" required>
          </div>
          <div class="form-group">
            <label>Category <span class="req">*</span></label>
            <select name="category" required>
              <option value="">Select category...</option>
              <?php foreach($categories as $c): ?>
                <option value="<?= e($c) ?>" <?= ($_POST['category']??'')===$c?'selected':'' ?>><?= e($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Short Description</label>
            <input type="text" name="short_desc" placeholder="One-line summary for product cards" value="<?= e($_POST['short_desc']??'') ?>" maxlength="200">
            <div class="form-hint">Max 200 characters. Shown on product cards.</div>
          </div>
          <div class="form-full form-group">
            <label>Full Description</label>
            <textarea name="description" placeholder="Detailed product description..."><?= e($_POST['description']??'') ?></textarea>
          </div>
          <div class="form-full form-group">
            <label>Features <span style="color:var(--gray);font-weight:400">(one per line)</span></label>
            <textarea name="features" placeholder="Works on MT4 and MT5&#10;24/7 automated trading&#10;Built-in risk management&#10;Lifetime updates included" style="min-height:140px"><?= e($_POST['features']??'') ?></textarea>
            <div class="form-hint">Each line becomes a bullet point on the product page.</div>
          </div>
        </div>
      </div>

      <!-- Pricing -->
      <div class="card">
        <div class="card-title"><i class="fas fa-tag"></i> Pricing</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Price (USD) <span style="color:var(--gray);font-weight:400">— leave 0 to show label instead</span></label>
            <input type="number" name="price" placeholder="0.00" min="0" step="0.01" value="<?= e($_POST['price']??'0') ?>">
          </div>
          <div class="form-group">
            <label>Price Label <span style="color:var(--gray);font-weight:400">— shown when price is 0</span></label>
            <input type="text" name="price_label" placeholder="Contact for Price" value="<?= e($_POST['price_label']??'Contact for Price') ?>">
          </div>
          <div class="form-group">
            <label>Sort Order</label>
            <input type="number" name="sort_order" placeholder="0" min="0" value="<?= e($_POST['sort_order']??'0') ?>">
            <div class="form-hint">Lower number = shown first. 0 means default order.</div>
          </div>
        </div>
      </div>

      <!-- Image -->
      <div class="card">
        <div class="card-title"><i class="fas fa-image"></i> Product Image</div>
        <div class="form-grid">
          <div class="form-group">
            <label>Upload Image</label>
            <input type="file" name="image" accept="image/*" id="imgFile" onchange="previewImg(this)">
            <div class="form-hint">Max 3MB. JPG, PNG, GIF, WebP</div>
            <div class="img-preview" id="imgPreview"><img id="previewEl" src="" alt="Preview"></div>
          </div>
          <div>
            <div class="or-divider">OR</div>
            <div class="form-group">
              <label>Image URL</label>
              <input type="text" name="image_url" placeholder="https://example.com/image.jpg" value="<?= e($_POST['image_url']??'') ?>" id="imgUrl" onchange="previewUrl(this)">
              <div class="form-hint">Use a direct image URL if not uploading a file.</div>
              <div class="img-preview" id="urlPreview" style="margin-top:12px"><img id="urlPreviewEl" src="" alt="Preview"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Settings -->
      <div class="card">
        <div class="card-title"><i class="fas fa-cog"></i> Settings</div>
        <div class="toggle-row">
          <label class="toggle-item">
            <input type="checkbox" name="is_active" <?= !isset($_POST['is_active'])||$_POST['is_active']?'checked':'' ?>>
            <div><div class="toggle-label">Active</div><div class="toggle-sub">Visible to website visitors</div></div>
          </label>
          <label class="toggle-item">
            <input type="checkbox" name="is_featured" <?= !empty($_POST['is_featured'])?'checked':'' ?>>
            <div><div class="toggle-label">Featured</div><div class="toggle-sub">Show on homepage & mark as featured</div></div>
          </label>
        </div>
      </div>

      <div class="save-row">
        <a href="products.php" class="btn-outline"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn-gold" style="padding:12px 32px;font-size:.95rem"><i class="fas fa-save"></i> Save Product</button>
      </div>
    </form>
  </div>
</div>
<script>
function previewImg(input){
  const p=document.getElementById('imgPreview'),el=document.getElementById('previewEl');
  if(input.files&&input.files[0]){
    const r=new FileReader();
    r.onload=e=>{el.src=e.target.result;p.style.display='block'};
    r.readAsDataURL(input.files[0]);
  }
}
function previewUrl(input){
  const p=document.getElementById('urlPreview'),el=document.getElementById('urlPreviewEl');
  if(input.value){el.src=input.value;p.style.display='block';el.onerror=()=>p.style.display='none';}
  else p.style.display='none';
}
</script>
</body>
</html>
