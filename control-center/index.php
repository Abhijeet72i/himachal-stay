<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$pdo = hs_db();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'setup' && $adminCount === 0) {
    hs_check_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Enter a valid name, email, and a password of at least 10 characters.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO admins (name, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['hs_admin_id'] = (int)$pdo->lastInsertId();
        header('Location: index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login' && $adminCount > 0) {
    hs_check_csrf();
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ?');
    $stmt->execute([strtolower(trim((string)($_POST['email'] ?? '')))]);
    $found = $stmt->fetch();
    if ($found && password_verify((string)($_POST['password'] ?? ''), $found['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['hs_admin_id'] = (int)$found['id'];
        $pdo->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = ?')->execute([$found['id']]);
        header('Location: index.php');
        exit;
    }
    usleep(400000);
    $error = 'The email address or password is incorrect.';
}

if (($_GET['action'] ?? '') === 'logout') {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit;
}

if ($adminCount === 0 || !hs_admin()) {
    $isSetup = $adminCount === 0;
    ?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $isSetup ? 'Create Admin' : 'Admin Login' ?> | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/admin-brevo-theme-v1.css?v=20260719-fix1"></head>
<body class="auth-page"><main class="auth-card">
    <div class="auth-brand"><span>HS</span><div><strong>Himachal Stay</strong><small>Private Control Center</small></div></div>
    <h1><?= $isSetup ? 'Create your admin account' : 'Welcome back, Vikesh' ?></h1>
    <p><?= $isSetup ? 'This is a one-time local setup. Choose a strong password you will remember.' : 'Sign in to manage leads, bookings, plans, and rentals.' ?></p>
    <?php if ($error): ?><div class="alert error"><?= hs_e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= hs_csrf() ?>">
        <input type="hidden" name="action" value="<?= $isSetup ? 'setup' : 'login' ?>">
        <?php if ($isSetup): ?><label>Your name<input name="name" value="Vikesh Verma" required></label><?php endif; ?>
        <label>Admin email<input type="email" name="email" value="Info@himachalstay.in" autocomplete="username" required></label>
        <label>Password<input type="password" name="password" minlength="10" autocomplete="<?= $isSetup ? 'new-password' : 'current-password' ?>" required></label>
        <button type="submit"><?= $isSetup ? 'Create secure account' : 'Sign in' ?></button>
    </form>
    <small class="private-note">Not linked from the public website &middot; Search engines blocked</small>
</main></body></html>
    <?php
    exit;
}

$admin = hs_require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'lead_update') {
            $stmt = $pdo->prepare('UPDATE leads SET status=?, assigned_to=?, notes=? WHERE id=?');
            $stmt->execute([$_POST['status'], trim((string)$_POST['assigned_to']), trim((string)$_POST['notes']), (int)$_POST['id']]);
        } elseif ($action === 'booking_save') {
            $id = (int)($_POST['id'] ?? 0);
            $values = [
                trim((string)$_POST['customer_name']), trim((string)$_POST['email']), trim((string)$_POST['phone']),
                trim((string)$_POST['booking_type']), trim((string)$_POST['destination']), $_POST['start_date'] ?: null,
                $_POST['end_date'] ?: null, max(1, (int)$_POST['guests']), $_POST['amount'] !== '' ? (float)$_POST['amount'] : null,
                $_POST['payment_status'], $_POST['status'], trim((string)$_POST['notes']),
            ];
            if ($id) {
                $stmt = $pdo->prepare('UPDATE bookings SET customer_name=?,email=?,phone=?,booking_type=?,destination=?,start_date=?,end_date=?,guests=?,amount=?,payment_status=?,status=?,notes=? WHERE id=?');
                $stmt->execute([...$values, $id]);
            } else {
                $reference = 'HSB-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
                $stmt = $pdo->prepare('INSERT INTO bookings (reference,customer_name,email,phone,booking_type,destination,start_date,end_date,guests,amount,payment_status,status,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$reference, ...$values]);
            }
        } elseif ($action === 'plan_save') {
            $stmt = $pdo->prepare('INSERT INTO tour_plans (title,customer_name,destination,start_date,end_date,travelers,budget,itinerary,status) VALUES (?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                trim((string)$_POST['title']), trim((string)$_POST['customer_name']), trim((string)$_POST['destination']),
                $_POST['start_date'] ?: null, $_POST['end_date'] ?: null, max(1, (int)$_POST['travelers']),
                $_POST['budget'] !== '' ? (float)$_POST['budget'] : null, trim((string)$_POST['itinerary']), $_POST['status'],
            ]);
        } elseif ($action === 'plan_status') {
            $pdo->prepare('UPDATE tour_plans SET status=? WHERE id=?')->execute([$_POST['status'], (int)$_POST['id']]);
        } elseif ($action === 'item_save') {
            $id = (int)($_POST['id'] ?? 0);
            $values = [trim((string)$_POST['name']), $_POST['price'] !== '' ? (float)$_POST['price'] : null, isset($_POST['price_on_demand']) ? 1 : 0, max(0, (int)$_POST['quantity']), isset($_POST['active']) ? 1 : 0, trim((string)$_POST['notes'])];
            if ($id) {
                $pdo->prepare('UPDATE rental_items SET name=?,price_per_day=?,price_on_demand=?,quantity=?,active=?,notes=? WHERE id=?')->execute([...$values, $id]);
            } else {
                $pdo->prepare('INSERT INTO rental_items (name,price_per_day,price_on_demand,quantity,active,notes) VALUES (?,?,?,?,?,?)')->execute($values);
            }
        } elseif ($action === 'rental_save') {
            $reference = 'HSR-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $stmt = $pdo->prepare('INSERT INTO rentals (reference,customer_name,email,phone,item_id,quantity,start_date,end_date,amount,status,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
            $stmt->execute([
                $reference, trim((string)$_POST['customer_name']), trim((string)$_POST['email']), trim((string)$_POST['phone']),
                (int)$_POST['item_id'], max(1, (int)$_POST['quantity']), $_POST['start_date'] ?: null, $_POST['end_date'] ?: null,
                $_POST['amount'] !== '' ? (float)$_POST['amount'] : null, $_POST['status'], trim((string)$_POST['notes']),
            ]);
        } elseif ($action === 'rental_status') {
            $pdo->prepare('UPDATE rentals SET status=? WHERE id=?')->execute([$_POST['status'], (int)$_POST['id']]);
        } elseif ($action === 'settings_save') {
            hs_set_setting('notification_emails', trim((string)$_POST['notification_emails']));
            hs_set_setting('email_from', trim((string)$_POST['email_from']));
            hs_set_setting('email_enabled', isset($_POST['email_enabled']) ? '1' : '0');
            hs_set_setting('hubspot_enabled', isset($_POST['hubspot_enabled']) ? '1' : '0');
            if (trim((string)$_POST['hubspot_token']) !== '') {
                hs_set_setting('hubspot_token', trim((string)$_POST['hubspot_token']), true);
            }
            hs_set_setting('google_sheets_enabled', isset($_POST['google_sheets_enabled']) ? '1' : '0');
            if (trim((string)$_POST['google_sheets_webhook']) !== '') {
                hs_set_setting('google_sheets_webhook', trim((string)$_POST['google_sheets_webhook']), true);
            }
        } elseif ($action === 'retry_queue') {
            $ids = $pdo->query("SELECT id FROM integration_queue WHERE status != 'sent' ORDER BY id DESC LIMIT 50")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($ids as $id) {
                hs_process_queue_item((int)$id);
            }
        }
        $_SESSION['hs_flash'] = 'Changes saved successfully.';
    } catch (Throwable $e) {
        $_SESSION['hs_flash_error'] = $e->getMessage();
    }
    header('Location: index.php?page=' . rawurlencode((string)($_POST['return_page'] ?? 'dashboard')));
    exit;
}

$page = (string)($_GET['page'] ?? 'dashboard');
$allowedPages = ['dashboard','leads','bookings','planner','rentals','integrations'];
if (!in_array($page, $allowedPages, true)) {
    $page = 'dashboard';
}
$flash = $_SESSION['hs_flash'] ?? '';
$flashError = $_SESSION['hs_flash_error'] ?? '';
unset($_SESSION['hs_flash'], $_SESSION['hs_flash_error']);

$stats = [
    'new_leads' => (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status='new'")->fetchColumn(),
    'active_bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status IN ('pending','confirmed','in_progress')")->fetchColumn(),
    'open_rentals' => (int)$pdo->query("SELECT COUNT(*) FROM rentals WHERE status IN ('enquiry','reserved','collected')")->fetchColumn(),
    'plans' => (int)$pdo->query("SELECT COUNT(*) FROM tour_plans WHERE status IN ('draft','sent','approved')")->fetchColumn(),
];
$rentalItems = $pdo->query('SELECT * FROM rental_items ORDER BY active DESC, name')->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive"><title><?= hs_e(ucfirst($page)) ?> | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/admin-brevo-theme-v1.css?v=20260719-fix1"></head>
<body class="admin-page">
<aside class="sidebar">
    <a class="admin-logo" href="index.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
    <nav>
        <?php foreach (['dashboard'=>'Overview','leads'=>'Leads','bookings'=>'Bookings','planner'=>'Tour Planner','rentals'=>'Rentals','integrations'=>'Integrations'] as $key=>$label): ?>
            <a class="<?= $page === $key ? 'active' : '' ?>" href="?page=<?= $key ?>"><?= hs_e($label) ?></a>
        <?php endforeach; ?>
    <a href="gallery.php">Gallery</a><a class="sub-link" href="image-manager.php">Image Manager</a>
        <a href="conversations.php">Conversations</a>
    </nav>
    <div class="sidebar-user"><strong><?= hs_e($admin['name']) ?></strong><small><?= hs_e($admin['email']) ?></small><a href="?action=logout">Sign out</a></div>
</aside>
<main class="admin-main">
    <header class="admin-header"><button class="menu-toggle" type="button">Menu</button><div><h1><?= hs_e(['dashboard'=>'Good day, Vikesh','leads'=>'Lead inbox','bookings'=>'Booking management','planner'=>'Tour planner','rentals'=>'Rental desk','integrations'=>'Connections'][$page]) ?></h1><p><?= date('l, d F Y') ?></p></div><a class="site-link" href="../" target="_blank">View website &nearr;</a></header>
    <?php if ($flash): ?><div class="alert success"><?= hs_e($flash) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert error"><?= hs_e($flashError) ?></div><?php endif; ?>

<?php if ($page === 'dashboard'):
    $recent = $pdo->query('SELECT * FROM leads ORDER BY id DESC LIMIT 7')->fetchAll();
    $queueFailed = (int)$pdo->query("SELECT COUNT(*) FROM integration_queue WHERE status='failed'")->fetchColumn(); ?>
    <section class="stat-grid">
        <article><small>New leads</small><strong><?= $stats['new_leads'] ?></strong><a href="?page=leads">Open inbox &rarr;</a></article>
        <article><small>Active bookings</small><strong><?= $stats['active_bookings'] ?></strong><a href="?page=bookings">Manage &rarr;</a></article>
        <article><small>Open rentals</small><strong><?= $stats['open_rentals'] ?></strong><a href="?page=rentals">Manage &rarr;</a></article>
        <article><small>Tour plans</small><strong><?= $stats['plans'] ?></strong><a href="?page=planner">Plan trips &rarr;</a></article>
    </section>
    <?php if ($queueFailed): ?><div class="notice"><strong><?= $queueFailed ?> integration deliveries need attention.</strong> Local email, HubSpot, or Sheets may not be configured. <a href="?page=integrations">Review connections</a>.</div><?php endif; ?>
    <section class="panel"><div class="panel-head"><div><h2>Latest enquiries</h2><p>All public form activity lands here.</p></div><a href="?page=leads">View all</a></div>
    <?php render_leads_table($recent); ?></section>

<?php elseif ($page === 'leads'):
    $status = (string)($_GET['status'] ?? '');
    $query = trim((string)($_GET['q'] ?? ''));
    $sql = 'SELECT * FROM leads WHERE 1'; $params = [];
    if (in_array($status, ['new','contacted','qualified','converted','closed'], true)) { $sql .= ' AND status=?'; $params[]=$status; }
    if ($query !== '') { $sql .= ' AND (name LIKE ? OR email LIKE ? OR phone LIKE ? OR destination LIKE ?)'; $like="%$query%"; array_push($params,$like,$like,$like,$like); }
    $sql .= ' ORDER BY id DESC LIMIT 200'; $stmt=$pdo->prepare($sql); $stmt->execute($params); $leads=$stmt->fetchAll(); ?>
    <section class="panel">
        <form class="filters" method="get"><input type="hidden" name="page" value="leads"><input name="q" value="<?= hs_e($query) ?>" placeholder="Search name, email, phone..."><select name="status"><option value="">All statuses</option><?php foreach(['new','contacted','qualified','converted','closed'] as $s): ?><option <?= $status===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select><button>Filter</button></form>
        <?php render_leads_table($leads, true); ?>
    </section>

<?php elseif ($page === 'bookings'):
    $bookings=$pdo->query('SELECT * FROM bookings ORDER BY id DESC LIMIT 200')->fetchAll(); ?>
    <section class="split-grid"><div class="panel"><div class="panel-head"><div><h2>Bookings</h2><p>Confirmed and provisional travel.</p></div></div>
    <div class="table-wrap"><table><thead><tr><th>Reference</th><th>Customer</th><th>Trip</th><th>Dates</th><th>Status</th></tr></thead><tbody><?php foreach($bookings as $b): ?><tr><td><strong><?= hs_e($b['reference']) ?></strong></td><td><?= hs_e($b['customer_name']) ?><small><?= hs_e($b['phone']) ?></small></td><td><?= hs_e($b['booking_type']) ?><small><?= hs_e($b['destination']) ?></small></td><td><?= hs_e($b['start_date']) ?><small><?= hs_e($b['end_date']) ?></small></td><td><span class="badge <?= hs_e($b['status']) ?>"><?= hs_e($b['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
    <div class="panel form-panel"><h2>Add booking</h2><?php render_booking_form(); ?></div></section>

<?php elseif ($page === 'planner'):
    $plans=$pdo->query('SELECT * FROM tour_plans ORDER BY id DESC LIMIT 100')->fetchAll(); ?>
    <section class="split-grid"><div class="panel"><div class="panel-head"><div><h2>Itineraries</h2><p>Draft, send, approve, and book.</p></div></div>
    <?php foreach($plans as $p): ?><article class="plan-card"><div><span class="badge <?= hs_e($p['status']) ?>"><?= hs_e($p['status']) ?></span><h3><?= hs_e($p['title']) ?></h3><p><?= hs_e($p['customer_name']) ?> &middot; <?= hs_e($p['destination']) ?> &middot; <?= (int)$p['travelers'] ?> traveller(s)</p></div><form method="post"><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="plan_status"><input type="hidden" name="return_page" value="planner"><input type="hidden" name="id" value="<?= $p['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach(['draft','sent','approved','booked','archived'] as $s): ?><option <?= $p['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></form></article><?php endforeach; ?>
    </div><div class="panel form-panel"><h2>Create tour plan</h2><?php render_plan_form(); ?></div></section>

<?php elseif ($page === 'rentals'):
    $rentals=$pdo->query('SELECT r.*,i.name item_name FROM rentals r JOIN rental_items i ON i.id=r.item_id ORDER BY r.id DESC LIMIT 150')->fetchAll(); ?>
    <section class="stat-grid inventory-grid"><?php foreach($rentalItems as $item): ?><article><small><?= hs_e($item['name']) ?></small><strong><?= (int)$item['quantity'] ?></strong><span><?= $item['price_on_demand'] ? 'Price on demand' : '&#8377;'.number_format((float)$item['price_per_day']).'/day' ?></span></article><?php endforeach; ?></section>
    <section class="split-grid"><div class="panel"><div class="panel-head"><div><h2>Rental orders</h2><p>Reserve, collect, and return equipment.</p></div></div>
    <?php foreach($rentals as $r): ?><article class="plan-card"><div><span class="badge <?= hs_e($r['status']) ?>"><?= hs_e($r['status']) ?></span><h3><?= hs_e($r['reference']) ?> &middot; <?= hs_e($r['item_name']) ?></h3><p><?= hs_e($r['customer_name']) ?> &middot; <?= hs_e($r['phone']) ?> &middot; Qty <?= (int)$r['quantity'] ?></p></div><form method="post"><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="rental_status"><input type="hidden" name="return_page" value="rentals"><input type="hidden" name="id" value="<?= $r['id'] ?>"><select name="status" onchange="this.form.submit()"><?php foreach(['enquiry','reserved','collected','returned','cancelled'] as $s): ?><option <?= $r['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select></form></article><?php endforeach; ?>
    </div><div><div class="panel form-panel"><h2>Add rental</h2><?php render_rental_form($rentalItems); ?></div><div class="panel form-panel"><h2>Add inventory item</h2><?php render_item_form(); ?></div></div></section>

<?php elseif ($page === 'integrations'):
    $queue=$pdo->query('SELECT q.*,l.name FROM integration_queue q LEFT JOIN leads l ON l.id=q.lead_id ORDER BY q.id DESC LIMIT 100')->fetchAll(); ?>
    <section class="split-grid"><div class="panel form-panel"><h2>Integration settings</h2><p>Secrets are never displayed after saving.</p>
        <form method="post"><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="settings_save"><input type="hidden" name="return_page" value="integrations">
        <label>Notification emails<input name="notification_emails" value="<?= hs_e(hs_setting('notification_emails')) ?>"></label>
        <label>From email<input type="email" name="email_from" value="<?= hs_e(hs_setting('email_from')) ?>"></label>
        <label class="check"><input type="checkbox" name="email_enabled" <?= hs_setting('email_enabled')==='1'?'checked':'' ?>> Enable PHP email delivery</label>
        <hr><label class="check"><input type="checkbox" name="hubspot_enabled" <?= hs_setting('hubspot_enabled')==='1'?'checked':'' ?>> Enable HubSpot</label>
        <label>HubSpot Private App token<input type="password" name="hubspot_token" placeholder="<?= hs_setting('hubspot_token') ? 'Saved - enter only to replace' : 'pat-...' ?>" autocomplete="off"></label>
        <hr><label class="check"><input type="checkbox" name="google_sheets_enabled" <?= hs_setting('google_sheets_enabled')==='1'?'checked':'' ?>> Enable Google Sheets</label>
        <label>Apps Script webhook URL<input type="password" name="google_sheets_webhook" placeholder="<?= hs_setting('google_sheets_webhook') ? 'Saved - enter only to replace' : 'https://script.google.com/...' ?>" autocomplete="off"></label>
        <button>Save integrations</button></form>
    </div><div class="panel"><div class="panel-head"><div><h2>Delivery log</h2><p>Failed items can be retried after configuration.</p></div><form method="post"><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="retry_queue"><input type="hidden" name="return_page" value="integrations"><button>Retry pending</button></form></div>
    <div class="table-wrap"><table><thead><tr><th>Lead</th><th>Channel</th><th>Status</th><th>Attempts</th></tr></thead><tbody><?php foreach($queue as $q): ?><tr><td>#<?= $q['lead_id'] ?> <?= hs_e($q['name']) ?></td><td><?= hs_e($q['channel']) ?></td><td><span class="badge <?= hs_e($q['status']) ?>"><?= hs_e($q['status']) ?></span><?php if($q['last_error']): ?><small title="<?= hs_e($q['last_error']) ?>"><?= hs_e(mb_strimwidth($q['last_error'],0,50,'...')) ?></small><?php endif; ?></td><td><?= (int)$q['attempts'] ?></td></tr><?php endforeach; ?></tbody></table></div></div></section>
<?php endif; ?>
</main>
<script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script>
</body></html>
<?php

function render_leads_table(array $leads, bool $editable = false): void { ?>
<div class="table-wrap"><table><thead><tr><th>Lead</th><th>Contact</th><th>Interest</th><th>Source</th><th>Status</th></tr></thead><tbody>
<?php if (!$leads): ?><tr><td colspan="5" class="empty">No leads yet. Submit the public contact form to test the pipeline.</td></tr><?php endif; ?>
<?php foreach($leads as $lead): ?><tr><td><strong><?= hs_e($lead['name']) ?></strong><small><?= hs_e($lead['created_at']) ?></small></td><td><?= hs_e($lead['phone']) ?><small><?= hs_e($lead['email']) ?></small></td><td><?= hs_e($lead['service']) ?><small><?= hs_e($lead['destination']) ?></small></td><td><?= hs_e($lead['source']) ?></td><td><?php if($editable): ?><details class="lead-editor"><summary><span class="badge <?= hs_e($lead['status']) ?>"><?= hs_e($lead['status']) ?></span></summary><form method="post"><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="lead_update"><input type="hidden" name="return_page" value="leads"><input type="hidden" name="id" value="<?= $lead['id'] ?>"><select name="status"><?php foreach(['new','contacted','qualified','converted','closed'] as $s): ?><option <?= $lead['status']===$s?'selected':'' ?>><?= $s ?></option><?php endforeach; ?></select><input name="assigned_to" value="<?= hs_e($lead['assigned_to']) ?>" placeholder="Assigned to"><textarea name="notes" placeholder="Private notes"><?= hs_e($lead['notes']) ?></textarea><p><?= nl2br(hs_e($lead['message'])) ?></p><button>Save lead</button></form></details><?php else: ?><span class="badge <?= hs_e($lead['status']) ?>"><?= hs_e($lead['status']) ?></span><?php endif; ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php }

function form_hidden(string $action, string $page): void { ?><input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="<?= $action ?>"><input type="hidden" name="return_page" value="<?= $page ?>"><?php }
function render_booking_form(): void { ?><form method="post"><?php form_hidden('booking_save','bookings'); ?><input type="hidden" name="id" value=""><label>Customer name<input name="customer_name" required></label><div class="form-row"><label>Email<input type="email" name="email"></label><label>Phone<input name="phone" required></label></div><div class="form-row"><label>Booking type<select name="booking_type"><option>Tour</option><option>Hotel</option><option>Taxi</option><option>Experience</option></select></label><label>Destination<input name="destination"></label></div><div class="form-row"><label>Start date<input type="date" name="start_date"></label><label>End date<input type="date" name="end_date"></label></div><div class="form-row"><label>Guests<input type="number" name="guests" min="1" value="1"></label><label>Amount &#8377;<input type="number" name="amount" min="0" step=".01"></label></div><div class="form-row"><label>Payment<select name="payment_status"><option>unpaid</option><option>partial</option><option>paid</option><option>refunded</option></select></label><label>Status<select name="status"><option>pending</option><option>confirmed</option><option>in_progress</option><option>completed</option><option>cancelled</option></select></label></div><label>Notes<textarea name="notes"></textarea></label><button>Save booking</button></form><?php }
function render_plan_form(): void { ?><form method="post"><?php form_hidden('plan_save','planner'); ?><label>Plan title<input name="title" placeholder="5-night Shimla & Manali" required></label><div class="form-row"><label>Customer<input name="customer_name"></label><label>Destination<input name="destination"></label></div><div class="form-row"><label>Start<input type="date" name="start_date"></label><label>End<input type="date" name="end_date"></label></div><div class="form-row"><label>Travellers<input type="number" min="1" name="travelers" value="1"></label><label>Budget &#8377;<input type="number" min="0" name="budget"></label></div><label>Day-by-day itinerary<textarea name="itinerary" rows="8" placeholder="Day 1: Arrival..."></textarea></label><label>Status<select name="status"><option>draft</option><option>sent</option><option>approved</option><option>booked</option></select></label><button>Create plan</button></form><?php }
function render_rental_form(array $items): void { ?><form method="post"><?php form_hidden('rental_save','rentals'); ?><label>Customer<input name="customer_name" required></label><div class="form-row"><label>Email<input type="email" name="email"></label><label>Phone<input name="phone" required></label></div><div class="form-row"><label>Item<select name="item_id"><?php foreach($items as $i): ?><option value="<?= $i['id'] ?>"><?= hs_e($i['name']) ?></option><?php endforeach; ?></select></label><label>Quantity<input type="number" name="quantity" min="1" value="1"></label></div><div class="form-row"><label>From<input type="date" name="start_date"></label><label>To<input type="date" name="end_date"></label></div><div class="form-row"><label>Amount &#8377;<input type="number" name="amount" min="0"></label><label>Status<select name="status"><option>enquiry</option><option>reserved</option><option>collected</option><option>returned</option></select></label></div><label>Notes<textarea name="notes"></textarea></label><button>Save rental</button></form><?php }
function render_item_form(): void { ?><form method="post"><?php form_hidden('item_save','rentals'); ?><input type="hidden" name="id" value=""><label>Item name<input name="name" required></label><div class="form-row"><label>Price/day &#8377;<input type="number" name="price" min="0"></label><label>Available quantity<input type="number" name="quantity" min="0" value="0"></label></div><label class="check"><input type="checkbox" name="price_on_demand" checked> Price on demand</label><label class="check"><input type="checkbox" name="active" checked> Active</label><label>Notes<textarea name="notes"></textarea></label><button>Add inventory item</button></form><?php }

