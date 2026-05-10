<?php
session_start();
require_once '../config.php';

if (isset($_SESSION['admin_logged_in'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $db   = db();
        $stmt = $db->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if ($row && password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username']  = $row['username'];
            $_SESSION['admin_id']        = $row['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login — Sohaib Forex</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--dark:#0d0d0d;--d2:#111;--d3:#1a1a1a;--gold:#D4AF37;--gold-l:#F0C060;--white:#fff;--gray:#888;--light:#ccc}
*{margin:0;padding:0;box-sizing:border-box}
body{background:var(--dark);color:var(--white);font-family:'Inter',sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;position:relative;overflow:hidden}
.bg-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(212,175,55,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(212,175,55,.03) 1px,transparent 1px);background-size:50px 50px}
.bg-glow{position:absolute;width:600px;height:600px;background:radial-gradient(circle,rgba(212,175,55,.06) 0%,transparent 70%);top:50%;left:50%;transform:translate(-50%,-50%)}
.login-wrap{position:relative;z-index:1;width:100%;max-width:440px;padding:20px}
.login-logo{text-align:center;margin-bottom:36px}
.login-logo a{font-family:'Orbitron',sans-serif;font-size:1.8rem;font-weight:900;color:var(--white);text-decoration:none;letter-spacing:2px}
.login-logo a span{color:var(--gold)}
.login-logo p{color:var(--gray);font-size:.85rem;margin-top:6px}
.login-card{background:var(--d2);border:1px solid rgba(212,175,55,.25);border-radius:20px;padding:40px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.login-card::before{content:'';display:block;height:2px;background:linear-gradient(90deg,transparent,var(--gold),transparent);margin:-40px -40px 40px;border-radius:20px 20px 0 0}
.login-title{font-family:'Orbitron',sans-serif;font-size:1.2rem;font-weight:700;margin-bottom:6px}
.login-sub{color:var(--gray);font-size:.85rem;margin-bottom:28px}
.form-group{margin-bottom:20px}
.form-group label{display:block;font-size:.85rem;color:var(--light);font-weight:600;margin-bottom:8px}
.input-wrap{position:relative}
.input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray);font-size:.9rem}
.input-wrap input{width:100%;background:var(--d3);border:1px solid rgba(212,175,55,.2);border-radius:10px;padding:13px 14px 13px 42px;color:var(--white);font-size:.95rem;font-family:inherit;outline:none;transition:.3s}
.input-wrap input:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,175,55,.1)}
.toggle-pass{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--gray);cursor:pointer;padding:0;font-size:.9rem;transition:.3s}
.toggle-pass:hover{color:var(--gold)}
.btn-login{width:100%;padding:14px;background:linear-gradient(135deg,var(--gold),var(--gold-l));color:#000;font-weight:700;border:none;border-radius:10px;font-size:1rem;cursor:pointer;transition:.3s;font-family:inherit;display:flex;align-items:center;justify-content:center;gap:10px;margin-top:8px}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(212,175,55,.4)}
.alert{padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:.88rem;display:flex;align-items:center;gap:10px}
.alert-err{background:rgba(244,67,54,.1);border:1px solid rgba(244,67,54,.3);color:#ef5350}
.back-link{text-align:center;margin-top:20px;font-size:.85rem;color:var(--gray)}
.back-link a{color:var(--gold);transition:.3s}.back-link a:hover{color:var(--gold-l)}
</style>
</head>
<body>
<div class="bg-grid"></div>
<div class="bg-glow"></div>
<div class="login-wrap">
  <div class="login-logo">
    <a href="../index.php">SOHAIB<span>FOREX</span></a>
    <p>Admin Control Panel</p>
  </div>
  <div class="login-card">
    <div class="login-title">Welcome Back</div>
    <div class="login-sub">Sign in to manage your products and content</div>
    <?php if($error): ?>
      <div class="alert alert-err"><i class="fas fa-exclamation-circle"></i><?= e($error) ?></div>
    <?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <div class="input-wrap">
          <i class="fas fa-user"></i>
          <input type="text" name="username" placeholder="Enter your username" value="<?= e($_POST['username']??'') ?>" required autocomplete="username">
        </div>
      </div>
      <div class="form-group">
        <label>Password</label>
        <div class="input-wrap">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="passInput" placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="toggle-pass" id="togglePass"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Sign In</button>
    </form>
  </div>
  <div class="back-link"><a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Website</a></div>
</div>
<script>
const togglePass=document.getElementById('togglePass');
const passInput=document.getElementById('passInput');
togglePass.addEventListener('click',()=>{
  const show=passInput.type==='password';
  passInput.type=show?'text':'password';
  togglePass.innerHTML=show?'<i class="fas fa-eye-slash"></i>':'<i class="fas fa-eye"></i>';
});
</script>
</body>
</html>
