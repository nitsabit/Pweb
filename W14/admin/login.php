<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $s = mysqli_prepare($db, "SELECT id,username,password_hash,role FROM admin_users WHERE username=? LIMIT 1");
    mysqli_stmt_bind_param($s, "s", $u);
    mysqli_stmt_execute($s);
    $a = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if ($a && password_verify($p, $a['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$a['id'];
        $_SESSION['admin_username'] = $a['username'];
        $_SESSION['admin_role'] = $a['role'] ?: 'Admin';
        header('Location: index.php'); exit;
    }
    $err = 'Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | Admin PPDB</title><style>*{box-sizing:border-box}body{margin:0;display:grid;place-items:center;min-height:100vh;background:#101b31;font-family:Inter,system-ui,sans-serif}.login-wrap{width:min(420px,calc(100% - 32px));background:#fff;border-radius:18px;padding:34px;box-shadow:0 20px 70px #0004}.brand{display:flex;gap:12px;align-items:center;margin-bottom:26px}.mark{width:40px;height:40px;border-radius:12px;background:#d8ad65;display:grid;place-items:center;font-weight:900;color:#14213a}.login-wrap h1{font-size:23px;margin:0 0 8px;color:#17243b}.login-wrap p{color:#7d899b;margin:0 0 20px}.login-wrap label{display:block;font-weight:700;margin:15px 0 7px}.login-wrap input{width:100%;padding:13px;border:1px solid #dfe5ed;border-radius:8px;font:inherit}.login-wrap button{width:100%;margin-top:22px;padding:13px;background:#172943;color:white;border:0;border-radius:8px;font-weight:700}.err{background:#fff0f0;color:#a13b3b;padding:11px;border-radius:8px}</style></head><body><main class="login-wrap"><div class="brand"><span class="mark">SN</span><b>SMK NUSANTARA<br><small>PPDB STAFF PANEL</small></b></div><h1>Masuk ke Dashboard</h1><p>Gunakan akun yang diberikan administrator.</p><?php if($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username</label><input name="username" autocomplete="username" required><label>Password</label><input type="password" name="password" autocomplete="current-password" required><button>Masuk</button></form></main></body></html>
