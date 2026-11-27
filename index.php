<?php
declare(strict_types=1);

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$mode = $_POST['mode'] ?? 'festival';
$festival = trim((string)($_POST['festival'] ?? ''));
$recipient = trim((string)($_POST['recipient'] ?? 'Friend'));
$videoId = trim((string)($_POST['video_id'] ?? ''));
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $mode === 'youtube') {
    // Accept a YouTube video ID, or extract it from common YouTube URLs.
    if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|live/))([A-Za-z0-9_-]{11})~', $videoId, $m)) {
        $videoId = $m[1];
    }
    if (!preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId)) {
        $error = 'Enter a valid 11-character YouTube video ID or video URL.';
    }
}

if ($recipient === '') {
    $recipient = 'Friend';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="CyberX: a local festival greeting creator and YouTube video viewer.">
<title>CyberX Toolkit</title>
<style>
:root{color-scheme:dark;--bg:#0b1020;--panel:#151d33;--line:#293653;--accent:#6ee7b7;--text:#edf3ff;--muted:#aab7d0}
*{box-sizing:border-box}body{margin:0;background:radial-gradient(circle at top,#1b2b4b,var(--bg) 55%);font:16px system-ui,sans-serif;color:var(--text);min-height:100vh}
main{max-width:900px;margin:48px auto;padding:24px}.brand{font-size:13px;letter-spacing:.2em;color:var(--accent);font-weight:700}
h1{font-size:clamp(2rem,6vw,3.4rem);margin:.3em 0}.intro{color:var(--muted);line-height:1.6}
.card{background:rgba(21,29,51,.94);border:1px solid var(--line);border-radius:18px;padding:24px;margin-top:22px;box-shadow:0 18px 50px #0005}
.tabs{display:flex;gap:10px;flex-wrap:wrap}.tabs button,button{border:0;border-radius:10px;padding:12px 17px;background:var(--accent);color:#07130f;font-weight:700;cursor:pointer}
.tabs button.secondary{background:#273653;color:var(--text)}
label{display:block;margin:17px 0 7px;color:var(--muted)}input{width:100%;padding:13px;border-radius:9px;border:1px solid var(--line);background:#0b1326;color:var(--text)}
.note{color:var(--muted);font-size:.9rem;line-height:1.5}.error{color:#ff9b9b}.greeting{padding:28px;text-align:center;border:1px dashed var(--accent);border-radius:14px;margin-top:20px;background:#0b1826}
iframe{width:100%;aspect-ratio:16/9;border:0;border-radius:12px;margin-top:18px}.footer{margin:28px 0;color:var(--muted);font-size:.85rem}
</style>
</head>
<body>
<main>
  <div class="brand">CYBERX / PERSONAL TOOLKIT</div>
  <h1>Simple tools. Clear consent.</h1>
  <p class="intro">Create a festival greeting or view a YouTube video. This demo runs locally and does not collect visitor IP addresses, location, webcam images, or other personal data.</p>

  <section class="card">
    <div class="tabs">
      <form method="get"><button name="view" value="festival" type="submit" class="<?= (($_GET['view'] ?? 'festival') !== 'youtube') ? '' : 'secondary' ?>">Festival greeting</button></form>
      <form method="get"><button name="view" value="youtube" type="submit" class="<?= (($_GET['view'] ?? '') === 'youtube') ? '' : 'secondary' ?>">YouTube viewer</button></form>
    </div>

    <?php $view = $_GET['view'] ?? ($mode === 'youtube' ? 'youtube' : 'festival'); ?>

    <?php if ($view === 'youtube'): ?>
      <h2>YouTube viewer</h2>
      <form method="post">
        <input type="hidden" name="mode" value="youtube">
        <label for="video_id">YouTube video ID or URL</label>
        <input id="video_id" name="video_id" placeholder="e.g. dQw4w9WgXcQ" value="<?= h($videoId) ?>" required>
        <button type="submit" style="margin-top:14px">Load video</button>
      </form>
      <?php if ($error !== ''): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
      <?php if ($videoId !== '' && $error === ''): ?>
        <iframe src="https://www.youtube-nocookie.com/embed/<?= h($videoId) ?>" title="YouTube video player" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
      <?php endif; ?>
      <p class="note">Use videos you have permission to view or share. Playback is provided by YouTube.</p>
    <?php else: ?>
      <h2>Create a festival greeting</h2>
      <form method="post">
        <input type="hidden" name="mode" value="festival">
        <label for="recipient">Recipient name</label>
        <input id="recipient" name="recipient" maxlength="60" value="<?= h($recipient) ?>" placeholder="Friend or family member">
        <label for="festival">Festival or occasion</label>
        <input id="festival" name="festival" maxlength="80" value="<?= h($festival) ?>" placeholder="e.g. Dashain, Diwali, Eid, Christmas" required>
        <button type="submit" style="margin-top:14px">Create greeting</button>
      </form>
      <?php if ($festival !== ''): ?>
        <div class="greeting">
          <div style="font-size:2.4rem">✨ 🎉 ✨</div>
          <h2>Happy <?= h($festival) ?>!</h2>
          <p>Wishing you, <?= h($recipient) ?>, happiness, good health and success.</p>
          <div style="font-size:2.4rem">🪔 🌸 🎊</div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>
  <p><a href="visitors.php" style="color:#6ee7b7">Visitor analytics demonstration</a> · <a href="dashboard.php" style="color:#6ee7b7">Admin dashboard</a></p>
  <p class="footer">CyberX is an independently written educational demo. No tracking, camera capture, geolocation collection, or public tunnel is included.</p>
</main>
</body>
</html>
