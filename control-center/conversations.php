<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$admin = hs_admin();
if (!$admin) {
    header('Location: index.php');
    exit;
}
$pdo = hs_db();
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    hs_check_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = (string)($_POST['action'] ?? 'reply');
    $reply = trim((string)($_POST['reply'] ?? ''));
    if ($id > 0 && $action === 'end_chat') {
        $stmt = $pdo->prepare("UPDATE leads SET status = ?, notes = CONCAT(COALESCE(notes,''), ?) WHERE id = ?");
        $stmt->execute(['closed', "\n\nChat ended by admin (" . date('Y-m-d H:i') . ")", $id]);
    } elseif ($id > 0 && $reply !== '') {
        $stmt = $pdo->prepare("UPDATE leads SET status = ?, notes = CONCAT(COALESCE(notes,''), ?, ?) WHERE id = ?");
        $stmt->execute(['contacted', "\n\nAdmin reply / follow-up (" . date('Y-m-d H:i') . "): ", mb_substr($reply, 0, 3000), $id]);
    }
    header('Location: conversations.php?id=' . $id);
    exit;
}
$conversations = $pdo->query("SELECT * FROM leads WHERE source='website-chatbot' OR service LIKE '%chat%' ORDER BY id DESC LIMIT 100")->fetchAll();
$selectedId = isset($_GET['id']) ? (int)$_GET['id'] : (int)($conversations[0]['id'] ?? 0);
$selected = null;
if ($selectedId) {
    $stmt = $pdo->prepare('SELECT * FROM leads WHERE id = ?');
    $stmt->execute([$selectedId]);
    $selected = $stmt->fetch() ?: null;
}
function hs_initials(string $name): string {
    $name = trim($name);
    if ($name === '') return 'V';
    return mb_strtoupper(mb_substr($name, 0, 1));
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Conversations Ãƒâ€šÃ‚Â· Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-page">
<aside class="sidebar">
  <a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
  <nav>
    <a href="unified-dashboard.php">Home</a>
    <a href="index.php?page=leads">CRM</a>
    <a href="orders.php">Tour bookings</a>
    <a href="hotel-orders.php">Hotel bookings</a>
    <a href="taxi-orders.php">Taxi bookings</a>
    <a href="rental-orders.php">Rental bookings</a>
    <a class="active" href="conversations.php">Conversations</a>
    <a href="earnings.php">Analytics</a>
    <a href="index.php?page=integrations">Integrations</a>
  </nav>
  <div class="sidebar-user"><strong><?= hs_e($admin['name']) ?></strong><small><?= hs_e($admin['email']) ?></small><a href="index.php?action=logout">Sign out</a></div>
</aside>
<main class="admin-main">
  <header class="admin-header"><div><h1>Conversations</h1><p>Website chatbot messages in one Brevo-style inbox.</p></div><a class="site-link" href="../" target="_blank">View website ÃƒÂ¢Ã¢â‚¬Â Ã¢â‚¬â€</a></header>
  <section class="brevo-conversation-shell">
    <aside class="brevo-conversation-list">
      <div class="brevo-conversation-status"><span class="brevo-dot"></span> Online <span style="margin-left:auto;color:#111;font-weight:600"><?= count($conversations) ?> conversation<?= count($conversations) === 1 ? '' : 's' ?></span></div>
      <?php if (!$conversations): ?>
        <p class="empty">No chatbot conversations yet.</p>
      <?php endif; ?>
      <?php foreach ($conversations as $item): ?>
        <a class="brevo-chat-item <?= (int)$item['id'] === $selectedId ? 'active' : '' ?>" href="?id=<?= (int)$item['id'] ?>">
          <strong><?= hs_e($item['name'] ?: 'Website visitor') ?></strong>
          <small><?= hs_e(mb_strimwidth((string)($item['message'] ?: $item['service']), 0, 70, 'ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦')) ?></small>
          <small><?= hs_e((string)$item['created_at']) ?></small>
        </a>
      <?php endforeach; ?>
    </aside>
    <section class="brevo-chat-panel">
      <?php if ($selected): ?>
        <div class="brevo-chat-head"><span class="brevo-dot"></span><strong><?= hs_e($selected['name'] ?: 'Website visitor') ?></strong><span class="badge <?= hs_e($selected['status']) ?>"><?= hs_e($selected['status']) ?></span></div>
        <div class="brevo-chat-body">
          <article class="brevo-message"><div class="brevo-avatar"><?= hs_e(hs_initials((string)$selected['name'])) ?></div><div class="brevo-bubble"><strong><?= hs_e($selected['name'] ?: 'Visitor') ?> <small><?= hs_e((string)$selected['created_at']) ?></small></strong><p><?= nl2br(hs_e((string)$selected['message'])) ?></p></div></article>
          <?php if (!empty($selected['notes'])): ?>
            <article class="brevo-message"><div class="brevo-avatar">HS</div><div class="brevo-bubble"><strong>Conversation timeline / replies</strong><p><?= nl2br(hs_e((string)$selected['notes'])) ?></p></div></article>
          <?php endif; ?>
        </div>
        <form class="brevo-reply-box" method="post">
          <input type="hidden" name="csrf" value="<?= hs_csrf() ?>">
          <input type="hidden" name="id" value="<?= (int)$selected['id'] ?>">
          <textarea name="reply" placeholder="Type your reply. It will appear in the customer website chatbot."></textarea>
          <button type="submit">Send reply</button>
          <div style="clear:both"></div>
        </form>
      <?php else: ?>
        <div class="brevo-chat-body" style="display:grid;place-items:center"><div style="text-align:center"><div class="brevo-contact-avatar">B</div><h2>YouÃƒÂ¢Ã¢â€šÂ¬Ã¢â€žÂ¢re all caught up!</h2><p>No chatbot conversations yet.</p></div></div>
      <?php endif; ?>
    </section>
    <aside class="brevo-contact-panel">
      <?php if ($selected): ?>
        <div class="brevo-contact-avatar"><?= hs_e(hs_initials((string)$selected['name'])) ?></div>
        <h2><?= hs_e($selected['name'] ?: 'Website visitor') ?></h2>
        <div class="brevo-field"><small>Email</small><?= $selected['email'] ? '<a href="mailto:' . hs_e($selected['email']) . '">' . hs_e($selected['email']) . '</a>' : '<span>--</span>' ?></div>
        <div class="brevo-field"><small>Phone</small><?= $selected['phone'] ? '<a href="https://wa.me/' . hs_e(preg_replace('/\D+/', '', (string)$selected['phone'])) . '" target="_blank">' . hs_e($selected['phone']) . '</a>' : '<span>--</span>' ?></div>
        <div class="brevo-field"><small>Interest</small><span><?= hs_e($selected['service'] ?: 'Website chat') ?></span></div>
        <div class="brevo-field"><small>Page</small><span><?php $details=json_decode((string)($selected['details_json'] ?? ''), true); echo hs_e((string)($details['page'] ?? '')); ?></span></div>
      <?php endif; ?>
    </aside>
  </section>
</main>
</body>
</html>
