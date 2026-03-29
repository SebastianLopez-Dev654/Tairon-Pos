<?php
session_start();

$usersPath = __DIR__ . '/../storage/app/mock/users.json';
$users = file_exists($usersPath) ? (json_decode(file_get_contents($usersPath), true) ?: []) : [];
$error = null;

if (isset($_SESSION['tairon_user'])) {
    header('Location: app.php?module=dashboard');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    foreach ($users as $user) {
        if (($user['username'] ?? '') === $username && ($user['password'] ?? '') === $password && ($user['status'] ?? '') === 'active') {
            $_SESSION['tairon_user'] = $user;
            header('Location: app.php?module=dashboard');
            exit;
        }
    }

    $error = 'Credenciales inválidas.';
}
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Tairon POS</title>
<style>
body{margin:0;font-family:Inter,Arial,sans-serif;background:radial-gradient(circle at top,#1e293b 0,#0f172a 40%,#020617 100%);color:#e2e8f0;min-height:100vh;display:flex;align-items:center;justify-content:center}.card{width:100%;max-width:420px;background:rgba(15,23,42,.92);border:1px solid rgba(148,163,184,.18);border-radius:24px;padding:32px;box-shadow:0 30px 80px rgba(0,0,0,.45)}h1{margin:0 0 8px;font-size:32px}.sub{color:#94a3b8;margin-bottom:24px}.input{width:100%;padding:14px 16px;border-radius:14px;border:1px solid #334155;background:#0b1220;color:#fff;margin-bottom:14px;box-sizing:border-box}.btn{width:100%;padding:14px;border:0;border-radius:14px;background:linear-gradient(135deg,#22c55e,#0ea5e9);color:#031525;font-weight:800;cursor:pointer}.error{background:#7f1d1d;border:1px solid #ef4444;color:#fecaca;padding:12px;border-radius:12px;margin-bottom:16px}.hint{margin-top:18px;color:#94a3b8;font-size:13px;line-height:1.5}.pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#13253f;color:#7dd3fc;font-size:12px;font-weight:700;margin-bottom:16px}
</style>
</head>
<body>
  <div class="card">
    <div class="pill">Tairon POS · local mock</div>
    <h1>Bienvenido</h1>
    <div class="sub">Inicia sesión para probar el sistema localmente.</div>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <form method="post">
      <input class="input" name="username" placeholder="Usuario" required>
      <input class="input" type="password" name="password" placeholder="Contraseña" required>
      <button class="btn">Entrar</button>
    </form>
    <div class="hint">
      Usuario demo: <strong>admin</strong> / <strong>admin123</strong><br>
      Usuario caja: <strong>caja</strong> / <strong>caja123</strong>
    </div>
  </div>
</body>
</html>
