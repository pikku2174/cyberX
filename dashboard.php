<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
session_start();

$passwordConfigured = cyberx_admin_password() !== '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($passwordConfigured && hash_equals(cyberx_admin_password(), (string)$_POST['password'])) {
        $_SESSION['cyberx_admin'] = true;
    } else {
        $error = $passwordConfigured ? 'Incorrect password.' : 'Admin password is not configured. Set CYBERX_ADMIN_PASSWORD first.';
    }
}
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: dashboard.php');
    exit;
}
$loggedIn = $passwordConfigured && ($_SESSION['cyberx_admin'] ?? false) === true;
$visits = $loggedIn ? array_reverse(cyberx_load_visits()) : [];
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>CyberX Admin</title><style>
body{font:15px system-ui;background:#0b1020;color:#edf3ff;margin:30px}main{max-width:1000px;margin:auto}
input,button{padding:11px;border-radius:8px;border:1px solid #405070}button{background:#6ee7b7;font-weight:bold}
table{border-collapse:collapse;width:100%;margin-top:20px;background:#151f35}th,td{padding:10px;border:1px solid #30405e;text-align:left;overflow-wrap:anywhere}
a{color:#6ee7b7}.muted{color:#b8c5dc}
</style></head><body><main>
<h1>CyberX Visitor Dashboard</h1>
<?php if (!$loggedIn): ?>
<p class="muted">Sign in with the admin password configured on the Kali machine.</p>
<?php if ($error !== ''): ?><p><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="password" name="password" placeholder="Admin password" required><button type="submit">Sign in</button></form>
<?php if (!$passwordConfigured): ?><p>Set the environment variable <code>CYBERX_ADMIN_PASSWORD</code> before opening this dashboard.</p><?php endif; ?>
<?php else: ?>
<p><?= count($visits) ?> recorded visit(s). <a href="?logout=1">Log out</a></p>
<table><thead><tr><th>UTC time</th><th>IP address</th><th>Browser user-agent</th></tr></thead><tbody>
<?php foreach ($visits as $v): ?><tr><td><?= e((string)($v['visited_at_utc'] ?? '')) ?></td><td><?= e((string)($v['ip'] ?? '')) ?></td><td><?= e((string)($v['user_agent'] ?? '')) ?></td></tr><?php endforeach; ?>
</tbody></table>
<?php endif; ?>
<p><a href="index.php">Back to visitor page</a></p>
</main></body></html>
