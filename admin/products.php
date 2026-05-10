<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: index.php'); exit; }
require_once '../config.php';

$db = db();
$search = trim($_GET['search'] ?? '');
$cat    = trim($_GET['cat'] ?? '');

$where = '1';
$params = [];
$types  = '';

if ($search) {
    $where .= " AND name LIKE ?";
    $params[] = '%'.$search.'%';
    $types   .= 's';
}
if ($cat) {
    $where .= " AND category = ?";
    $params[] = $cat;
    $types   .= 's';
}

$sql  = "SELECT * FROM products WHERE $where ORDER BY sort_order ASC, created_at DESC";
$stmt = $db->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$cats = $db->query("SELECT DISTINCT category FROM products ORDER BY category")->fetch_all(MYSQLI_ASSOC);

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products — Sohaib Forex Admin</title>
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
.nav-item{display:flex;align-items:center;gap:12px;padding:11px 20px;color:var(--gray);font-size:.88rem;font-weight:600;transition:.3s;cursor:pointer;margin:2px 8px;border-radius:8px}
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
.btn-gold{padding:9px 18px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border-radius:8px;font-size:.83rem;transition:.3s;display:inline-flex;align-items:center;gap:7px;border:none;cursor:pointer;font-family:inherit}
.btn-gold:hover{box-shadow:0 6px 20px rgba(212,175,55,.4);transform:translateY(-1px)}
.content{padding:32px;flex:1}
.filter-row{display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-bottom:24px}
.search-wrap{position:relative;flex:1;min-width:200px}
.search-wrap i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--gray);font-size:.85rem}
.search-wrap input{width:100%;background:var(--d2);border:1px solid rgba(212,175,55,.2);border-radius:8px;padding:10px 12px 10px 36px;color:var(--white);font-size:.88rem;outline:none;transition:.3s;font-family:inherit}
.search-wrap input:focus{border-color:var(--gold)}
.filter-select{background:var(--d2);border:1px solid rgba(212,175,55,.2);border-radius:8px;padding:10px 16px;color:var(--white);font-size:.88rem;outline:none;transition:.3s;font-family:inherit;cursor:pointer}
.filter-select:focus{border-color:var(--gold)}
.card{background:var(--d2);border:1px solid rgba(212,175,55,.15);border-radius:14px;overflow:hidden}
.card-header{padding:20px 24px;border-bottom:1px solid rgba(212,175,55,.1);display:flex;align-items:center;justify-content:space-between}
.card-title{font-size:1rem;font-weight:700;display:flex;align-items:center;gap:10px}.card-title i{color:var(--gold)}
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
thead th{padding:12px 20px;text-align:left;font-size:.78rem;color:var(--gray);font-weight:700;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid rgba(212,175,55,.1)}
tbody tr{border-bottom:1px solid rgba(255,255,255,.04);transition:.2s}
tbody tr:hover{background:rgba(212,175,55,.04)}
tbody tr:last-child{border-bottom:none}
td{padding:14px 20px;font-size:.88rem;vertical-align:middle}
.prod-thumb{width:44px;height:44px;border-radius:8px;object-fit:cover}
.prod-thumb-ph{width:44px;height:44px;border-radius:8px;background:var(--d3);display:inline-flex;align-items:center;justify-content:center;color:rgba(212,175,55,.4);font-size:1.1rem;flex-shrink:0}
.badge{padding:3px 10px;border-radius:50px;font-size:.72rem;font-weight:700;display:inline-block}
.badge-active{background:rgba(76,175,80,.15);color:#4caf50;border:1px solid rgba(76,175,80,.3)}
.badge-inactive{background:rgba(244,67,54,.1);color:#ef5350;border:1px solid rgba(244,67,54,.3)}
.badge-feat{background:rgba(212,175,55,.1);color:var(--gold);border:1px solid rgba(212,175,55,.3)}
.action-btns{display:flex;gap:6px}
.btn-edit{padding:6px 14px;background:rgba(33,150,243,.1);border:1px solid rgba(33,150,243,.3);color:#2196f3;border-radius:6px;font-size:.8rem;cursor:pointer;transition:.3s;display:inline-flex;align-items:center;gap:6px;font-weight:600}
.btn-edit:hover{background:rgba(33,150,243,.2)}
.btn-del{padding:6px 12px;background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350;border-radius:6px;font-size:.8rem;cursor:pointer;transition:.3s;display:inline-flex;align-items:center;gap:6px;font-weight:600}
.btn-del:hover{background:rgba(244,67,54,.2)}
.empty-row td{text-align:center;padding:60px;color:var(--gray)}
.alert{padding:12px 18px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px;font-size:.9rem}
.alert-ok{background:rgba(76,175,80,.1);border:1px solid rgba(76,175,80,.3);color:#4caf50}
.alert-err{background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350}
.prod-name-cell{display:flex;align-items:center;gap:12px}
@media(max-width:900px){.sidebar{transform:translateX(-100%);transition:.3s}.sidebar.open{transform:translateX(0)}.main{margin-left:0}}
</style>
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo"><span>SOHAIB<em>FOREX</em></span><p>Admin Panel</p></div>
  <nav class="sidebar-nav">
    <div class="nav-section">Main</div>
    <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
    <a href="products.php" class="nav-item active"><i class="fas fa-robot"></i> Products</a>
    <a href="add-product.php" class="nav-item"><i class="fas fa-plus-circle"></i> Add Product</a>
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
    <div class="topbar-title">All <span>Products</span></div>
    <a href="add-product.php" class="btn-gold"><i class="fas fa-plus"></i> Add Product</a>
  </div>
  <div class="content">
    <?php if($msg==='added'): ?><div class="alert alert-ok"><i class="fas fa-check-circle"></i> Product added successfully!</div><?php endif; ?>
    <?php if($msg==='updated'): ?><div class="alert alert-ok"><i class="fas fa-check-circle"></i> Product updated successfully!</div><?php endif; ?>
    <?php if($msg==='deleted'): ?><div class="alert alert-ok"><i class="fas fa-check-circle"></i> Product deleted successfully!</div><?php endif; ?>

    <form method="GET" class="filter-row">
      <div class="search-wrap"><i class="fas fa-search"></i><input type="text" name="search" placeholder="Search products..." value="<?= e($search) ?>"></div>
      <select name="cat" class="filter-select" onchange="this.form.submit()">
        <option value="">All Categories</option>
        <?php foreach($cats as $c): ?><option value="<?= e($c['category']) ?>" <?= $cat===$c['category']?'selected':'' ?>><?= e($c['category']) ?></option><?php endforeach; ?>
      </select>
      <button type="submit" class="btn-gold"><i class="fas fa-search"></i> Search</button>
      <?php if($search||$cat): ?><a href="products.php" style="color:var(--gray);font-size:.85rem;align-self:center"><i class="fas fa-times"></i> Clear</a><?php endif; ?>
    </form>

    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-robot"></i> Products (<?= count($products) ?>)</div>
        <a href="add-product.php" class="btn-gold"><i class="fas fa-plus"></i> Add New</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Product</th><th>Category</th><th>Price</th><th>Status</th><th>Sort</th><th>Created</th><th>Actions</th></tr></thead>
          <tbody>
            <?php if(empty($products)): ?>
              <tr class="empty-row"><td colspan="7"><i class="fas fa-robot" style="display:block;font-size:2.5rem;opacity:.2;margin-bottom:12px"></i>No products found. <a href="add-product.php" style="color:var(--gold)">Add your first product</a></td></tr>
            <?php else: foreach($products as $p):
              $img = imgSrc($p['image'], true);
            ?>
              <tr>
                <td><div class="prod-name-cell">
                  <?php if($img): ?><img src="<?= e($img) ?>" class="prod-thumb" alt=""><?php else: ?><div class="prod-thumb-ph"><i class="fas fa-robot"></i></div><?php endif; ?>
                  <span style="font-weight:600"><?= e($p['name']) ?></span>
                </div></td>
                <td><span style="color:var(--gold);font-size:.82rem"><?= e($p['category']) ?></span></td>
                <td><?= $p['price']>0 ? '<strong>$'.number_format($p['price'],2).'</strong>' : '<span style="color:var(--gray);font-size:.8rem">'.e($p['price_label']).'</span>' ?></td>
                <td>
                  <span class="badge <?= $p['is_active']?'badge-active':'badge-inactive' ?>"><?= $p['is_active']?'Active':'Inactive' ?></span>
                  <?php if($p['is_featured']): ?><br><span class="badge badge-feat" style="margin-top:4px">⭐ Featured</span><?php endif; ?>
                </td>
                <td style="color:var(--gray)"><?= $p['sort_order'] ?></td>
                <td style="color:var(--gray);font-size:.8rem"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                <td><div class="action-btns">
                  <a href="edit-product.php?id=<?= $p['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                  <button class="btn-del" onclick="confirmDelete(<?= $p['id'] ?>,'<?= e(addslashes($p['name'])) ?>')"><i class="fas fa-trash"></i></button>
                </div></td>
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
  <input type="hidden" name="return" value="products">
</form>
<script>
function confirmDelete(id, name){
  if(confirm(`Delete "${name}"?\nThis cannot be undone.`)){
    document.getElementById('deleteId').value=id;
    document.getElementById('deleteForm').submit();
  }
}
</script>
</body>
</html>
