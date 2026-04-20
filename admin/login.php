<?php
session_start();
require __DIR__ . '/../lib/db.php';
$config = require __DIR__ . '/../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === $config['app']['admin_user'] && $p === $config['app']['admin_pass']) {
        $_SESSION['admin'] = true;
        redirect('dashboard.php');
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title>
<style>body{font-family:Arial;background:#020617;color:#fff;display:grid;place-items:center;height:100vh;margin:0}.card{background:#1e293b;padding:20px;border-radius:8px;min-width:280px}input,button{width:100%;padding:10px;margin-top:8px}button{background:#22c55e;border:0}</style>
</head><body><form class="card" method="post"><h3>Admin Login</h3><?php if($error):?><p><?=h($error)?></p><?php endif;?><input name="username" placeholder="username" required><input type="password" name="password" placeholder="password" required><button>Login</button></form></body></html>
