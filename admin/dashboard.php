<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
require_once '../config.php';

$db = db();
$totalProducts = $db->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
$activeProducts = $db->query("SELECT COUNT(*) c FROM products WHERE is_active=1")->fetch_assoc()['c'];
$featuredProducts = $db->query("SELECT COUNT(*) c FROM products WHERE is_featured=1")->fetch_assoc()['c'];
$recent = $db->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Sohaib Forex Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--dark:#0d0d0d;--d2:#111;--d3:#1a1a1a;--d4:#222;--gold:#D4AF37;--gold-l:#F0C060;--white:#fff;--gray:#888;--light:#ccc;--sidebar:260px}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--dark);color:var(--white);font-family:'Inter',sans-serif;display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}

/* Sidebar */
.sidebar{width:var(--sidebar);background:#000;border-right:1px solid rgba(212,175,55,.15);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100}
.sidebar-logo{padding:24px 20px;border-bottom:1px solid rgba(212,175,55,.1)}
.sidebar-logo span{font-family:'Orbitron',sans-serif;font-size:1.1rem;font-weight:900;color:var(--white)}
.sidebar-logo span em{color:var(--gold);font-style:normal}
.sidebar-logo p{color:var(--gray);font-size:.75rem;margin-top:4px}
.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto}
.nav-section{padding:16px 20px 8px;font-size:.7rem;color:rgba(136,136,136,.5);letter-spacing:1.5px;text-transform:uppercase;font-weight:700}
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 20px;color:var(--gray);font-size:.88rem;font-weight:600;transition:.3s;cursor:pointer;margin:2px 8px;border-radius:8px}
.nav-item:hover,.nav-item.active{color:var(--white);background:rgba(212,175,55,.1)}
.nav-item.active{color:var(--gold);border-left:3px solid var(--gold);padding-left:17px;margin-left:8px}
.nav-item i{width:18px;text-align:center}
.sidebar-footer{padding:16px 20px;border-top:1px solid rgba(212,175,55,.1)}
.sidebar-user{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.user-avatar{width:36px;height:36px;background:rgba(212,175,55,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:.9rem}
.user-name{font-size:.88rem;font-weight:600}
.user-role{font-size:.75rem;color:var(--gray)}
.logout-btn{width:100%;padding:10px;background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350;border-radius:8px;font-size:.85rem;cursor:pointer;font-family:inherit;font-weight:600;transition:.3s;display:flex;align-items:center;justify-content:center;gap:8px}
.logout-btn:hover{background:rgba(244,67,54,.2)}

/* Main Content */
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;min-height:100vh}
.topbar{background:#000;border-bottom:1px solid rgba(212,175,55,.1);padding:0 32px;height:64px;display:flex;align-items:center;justify-content:space-between}
.topbar-title{font-size:1.1rem;font-weight:700}
.topbar-title span{color:var(--gold)}
.topbar-right{display:flex;align-items:center;gap:16px}
.view-site{display:flex;align-items:center;gap:8px;padding:8px 16px;background:rgba(212,175,55,.1);border:1px solid rgba(212,175,55,.2);border-radius:8px;color:var(--gold);font-size:.85rem;font-weight:600;transition:.3s}
.view-site:hover{background:rgba(212,175,55,.2)}
.content{padding:32px;flex:1}

/* Stats Cards */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:32px}
.stat-card{background:var(--d2);border:1px solid rgba(212,175,55,.15);border-radius:14px;padding:24px;display:flex;align-items:center;gap:20px;transition:.3s}
.stat-card:hover{border-color:rgba(212,175,55,.4);box-shadow:0 8px 30px rgba(212,175,55,.08)}
.stat-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
.stat-icon.gold{background:rgba(212,175,55,.1);color:var(--gold)}
.stat-icon.green{background:rgba(76,175,80,.1);color:#4caf50}
.stat-icon.blue{background:rgba(33,150,243,.1);color:#2196f3}
.stat-num{font-family:'Orbitron',sans-serif;font-size:2rem;font-weight:900;color:var(--gold)}
.stat-lbl{color:var(--gray);font-size:.85rem;margin-top:2px}

/* Card */
.card{background:var(--d2);border:1px solid rgba(212,175,55,.15);border-radius:14px;overflow:hidden;margin-bottom:24px}
.card-header{padding:20px 24px;border-bottom:1px solid rgba(212,175,55,.1);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:1rem;font-weight:700;display:flex;align-items:center;gap:10px}
.card-title i{color:var(--gold)}
.btn-gold{padding:9px 18px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border-radius:8px;font-size:.83rem;transition:.3s;display:inline-flex;align-items:center;gap:7px;border:none;cursor:pointer;font-family:inherit}
.btn-gold:hover{box-shadow:0 6px 20px rgba(212,175,55,.4);transform:translateY(-1px)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead th{padding:12px 20px;text-align:left;font-size:.78rem;color:var(--gray);font-weight:700;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid rgba(212,175,55,.1)}
tbody tr{border-bottom:1px solid rgba(255,255,255,.04);transition:.2s}
tbody tr:hover{background:rgba(212,175,55,.04)}
tbody tr:last-child{border-bottom:none}
td{padding:14px 20px;font-size:.88rem}
.prod-thumb{width:44px;height:44px;border-radius:8px;object-fit:cover;background:var(--d3);display:inline-flex;align-items:center;justify-content:center;color:rgba(212,175,55,.4);font-size:1.1rem}
.prod-thumb img{width:44px;height:44px;border-radius:8px;object-fit:cover}
.badge{padding:3px 10px;border-radius:50px;font-size:.72rem;font-weight:700;display:inline-block}
.badge-active{background:rgba(76,175,80,.15);color:#4caf50;border:1px solid rgba(76,175,80,.3)}
.badge-inactive{background:rgba(244,67,54,.1);color:#ef5350;border:1px solid rgba(244,67,54,.3)}
.badge-feat{background:rgba(212,175,55,.1);color:var(--gold);border:1px solid rgba(212,175,55,.3)}
.action-btns{display:flex;gap:6px}
.btn-edit{padding:6px 14px;background:rgba(33,150,243,.1);border:1px solid rgba(33,150,243,.3);color:#2196f3;border-radius:6px;font-size:.8rem;cursor:pointer;transition:.3s;display:inline-flex;align-items:center;gap:6px;text-decoration:none;font-weight:600}
.btn-edit:hover{background:rgba(33,150,243,.2)}
.btn-del{padding:6px 14px;background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350;border-radius:6px;font-size:.8rem;cursor:pointer;transition:.3s;display:inline-flex;align-items:center;gap:6px;font-weight:600}
.btn-del:hover{background:rgba(244,67,54,.2)}

/* Quick Actions */
.quick-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;padding:24px}
.quick-action{background:var(--d3);border:1px solid rgba(212,175,55,.1);border-radius:12px;padding:20px;text-align:center;cursor:pointer;transition:.3s;display:block}
.quick-action:hover{border-color:rgba(212,175,55,.4);transform:translateY(-2px)}
.quick-action i{font-size:1.5rem;color:var(--gold);margin-bottom:10px;display:block}
.quick-action span{font-size:.88rem;font-weight:600;color:var(--light)}

@media(max-width:900px){
  .sidebar{transform:translateX(-100%);transition:.3s}.sidebar.open{transform:translateX(0)}
  .main{margin-left:0}.stats-row{grid-template-columns:1fr 1fr}
}
@media(max-width:600px){.stats-row{grid-template-columns:1fr}}
</style>
</head>
<body>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <span>SOHAIB<em>FOREX</em></span>
    <p>Admin Panel</p>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="nav-item active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="products.php" class="nav-item"><i class="fas fa-robot"></i> Products</a>
    <a href="add-product.php" class="nav-item"><i class="fas fa-plus-circle"></i> Add Product</a>
    <div class="nav-section">Website</div>
    <a href="../index.php" target="_blank" class="nav-item"><i class="fas fa-globe"></i> View Website</a>
    <a href="../ea-products.php" target="_blank" class="nav-item"><i class="fas fa-store"></i> Products Page</a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar"><i class="fas fa-user-shield"></i></div>
      <div><div class="user-name"><?= e($_SESSION['admin_username']) ?></div><div class="user-role">Administrator</div></div>
    </div>
    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sign Out</a>
  </div>
</aside>

<!-- Main -->
<div class="main">
  <div class="topbar">
    <div class="topbar-title">Dashboard <span>Overview</span></div>
    <div class="topbar-right">
      <a href="../index.php" target="_blank" class="view-site"><i class="fas fa-external-link-alt"></i> View Site</a>
    </div>
  </div>
  <div class="content">
    <!-- Stats -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-robot"></i></div>
        <div><div class="stat-num"><?= $totalProducts ?></div><div class="stat-lbl">Total Products</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-num"><?= $activeProducts ?></div><div class="stat-lbl">Active Products</div></div>
      </div>
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-star"></i></div>
        <div><div class="stat-num"><?= $featuredProducts ?></div><div class="stat-lbl">Featured Products</div></div>
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
      <div class="card-header"><div class="card-title"><i class="fas fa-bolt"></i> Quick Actions</div></div>
      <div class="quick-grid">
        <a href="add-product.php" class="quick-action"><i class="fas fa-plus-circle"></i><span>Add New Product</span></a>
        <a href="products.php" class="quick-action"><i class="fas fa-list"></i><span>Manage Products</span></a>
        <a href="../ea-products.php" target="_blank" class="quick-action"><i class="fas fa-eye"></i><span>View Products Page</span></a>
        <a href="../index.php" target="_blank" class="quick-action"><i class="fas fa-globe"></i><span>View Homepage</span></a>
      </div>
    </div>

    <!-- Recent Products -->
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-clock"></i> Recent Products</div>
        <a href="products.php" class="btn-gold"><i class="fas fa-list"></i> View All</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
          <tbody>
            <?php if(empty($recent)): ?>
              <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray)"><i class="fas fa-robot" style="display:block;font-size:2rem;margin-bottom:10px;opacity:.2"></i>No products yet. <a href="add-product.php" style="color:var(--gold)">Add your first product</a></td></tr>
            <?php else: foreach($recent as $p):
              $img = imgSrc($p['image'], true);
            ?>
              <tr>
                <td style="display:flex;align-items:center;gap:12px">
                  <?php if($img): ?><img src="<?= e($img) ?>" class="prod-thumb"><?php else: ?><div class="prod-thumb"><i class="fas fa-robot"></i></div><?php endif; ?>
                  <span style="font-weight:600"><?= e($p['name']) ?></span>
                </td>
                <td><?= e($p['category']) ?></td>
                <td><?= $p['price']>0 ? '$'.number_format($p['price'],2) : '<span style="color:var(--gray);font-size:.82rem">'.e($p['price_label']).'</span>' ?></td>
                <td>
                  <span class="badge <?= $p['is_active']?'badge-active':'badge-inactive' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span>
                  <?php if($p['is_featured']): ?><span class="badge badge-feat" style="margin-left:4px">⭐ Featured</span><?php endif; ?>
                </td>
                <td style="color:var(--gray)"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                <td>
                  <div class="action-btns">
                    <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                    <button class="btn-del" onclick="confirmDelete(<?= $p['id'] ?>,'<?= e(addslashes($p['name'])) ?>')"><i class="fas fa-trash"></i></button>
                  </div>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<form id="deleteForm" method="POST" action="delete-product.php" style="display:none">
  <input type="hidden" name="id" id="deleteId">
</form>

<script>
function confirmDelete(id, name) {
  if (confirm(`Delete "${name}"?\nThis action cannot be undone.`)) {
    document.getElementById('deleteId').value = id;
    document.getElementById('deleteForm').submit();
  }
}
</script>
</body>
</html>
