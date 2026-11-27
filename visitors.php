<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['privacy_ack'] ?? '') !== 'yes') {
        $message = 'Please acknowledge the privacy notice.';
    } else {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!filter_var($ip, FILTER_VALIDATE_IP)) $ip = 'unknown';
        $visit = [
            'ip' => $ip,
            'user_agent' => substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 500),
            'visited_at_utc' => gmdate('c'),
            'notice_acknowledged' => true
        ];
        $message = cyberx_save_visit($visit)
            ? 'Your visit information was recorded for this demonstration.'
            : 'Could not save the record. Check logs folder permissions.';
    }
}
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>CyberX Visitor Analytics</title>
<style>body{font:16px system-ui;background:#0b1020;color:#edf3ff;margin:0;min-height:100vh;display:grid;place-items:center}main{max-width:700px;margin:24px;padding:28px;background:#151f35;border:1px solid #30405e;border-radius:16px}h1{color:#6ee7b7}p{line-height:1.6;color:#c5d0e5}.notice{background:#202d47;padding:16px;border-radius:10px}button{padding:12px 18px;border:0;border-radius:8px;background:#6ee7b7;font-weight:bold}a{color:#6ee7b7}.msg{color:#ffd479}</style></head><body><main>
<h1>CyberX Visitor Analytics Demo</h1>
<p>This educational page can record your public IP address, browser user-agent string, and visit time if you choose to continue.</p>
<div class="notice"><strong>Privacy notice</strong><p>No camera, microphone, GPS, contacts, or files are accessed. IP-based location is not collected. Do not submit sensitive information.</p>
<form method="post"><label><input type="checkbox" name="privacy_ack" value="yes" required> I have read the notice and agree to record these basic visit details.</label><p><button type="submit">Agree and record this visit</button></p></form></div>
<?php if ($message !== ''): ?><p class="msg"><?= e($message) ?></p><?php endif; ?>
<p><a href="index.php">Back to CyberX tools</a> · <a href="dashboard.php">Admin dashboard</a></p>
</main></body></html>
