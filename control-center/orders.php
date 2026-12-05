<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$pdo = hs_db();
$admin = hs_require_admin();

$workflowStatuses = [
    'pending' => 'Pending',
    'wait_for_approval' => 'Wait for Approval',
    'approved' => 'Approved',
    'confirmed' => 'Confirmed',
    'departed' => 'Departed',
    'in_progress' => 'In Progress',
    'completed' => 'Completed',
    'rejected' => 'Rejected',
    'cancel' => 'Cancel',
];
$paymentStatuses = [
    'unpaid' => 'Unpaid',
    'receipt_submitted' => 'Receipt Submitted',
    'online_paid' => 'Online Paid',
    'deposit_paid' => 'Deposit Paid',
    'partial' => 'Partially Paid',
    'paid' => 'Paid',
    'refunded' => 'Refunded',
];
$serviceTypes = ['Tour', 'Hotel', 'Taxi', 'Rental accessories', 'Experience', 'Website enquiry', 'Custom itinerary'];
$destinationOptions = [
    'Shimla', 'Manali', 'Dharamshala', 'McLeod Ganj', 'Kinnaur', 'Chitkul', 'Sangla', 'Kalpa',
    'Spiti Valley', 'Kaza', 'Lahaul & Spiti', 'Tirthan Valley', 'Kasol', 'Dalhousie', 'Khajjiar',
    'Chamba', 'Kufri', 'Narkanda', 'Chail', 'Mashobra', 'Solan', 'Kasauli', 'Bir Billing',
    'Himachal Pradesh'
];
$orderTitleOptions = [
    'Shimla Manali Tour Package', 'Manali Tour Package', 'Complete Himachal Tour', 'Himachal Honeymoon Package',
    'Spiti Valley Tour Package', 'Shimla Local Sightseeing', 'Manali Local Sightseeing', 'Dharamshala Local Sightseeing',
    'Chitkul Weekend Trip', 'Kinnaur Valley Tour - 6 Nights / 7 Days', 'Shimla - Hotels', 'Manali - Hotels',
    'Taxi booking', 'Rental accessories booking', 'Custom Himachal itinerary', 'Website chat conversation'
];
$paymentMethods = ['To be confirmed', 'UPI', 'Card', 'Bank transfer', 'Cash', 'Payment link', 'UPI / Card / Bank'];


function hs_booking_reference_prefix(string $type): string
{
    $type = strtolower($type);
    if (strpos($type, 'hotel') !== false) { return 'Hotelbooking#'; }
    if (strpos($type, 'taxi') !== false || strpos($type, 'cab') !== false) { return 'Cabbooking#'; }
    return 'Tourbooking#';
}

function hs_next_booking_reference(PDO $pdo, string $type): string
{
    $prefix = hs_booking_reference_prefix($type);
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE reference LIKE ?');
    $stmt->execute([$prefix . '%']);
    return $prefix . ((int)$stmt->fetchColumn() + 1);
}

function hs_booking_display_reference(array $order): string
{
    $reference = (string)($order['reference'] ?? '');
    if (preg_match('/^(Hotelbooking|Tourbooking|Cabbooking)#\d+$/i', $reference)) { return $reference; }
    return hs_booking_reference_prefix((string)($order['booking_type'] ?? 'Tour')) . (int)($order['id'] ?? 0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    try {
        if ($action === 'order_action' && $id > 0) {
            $next = (string)($_POST['next_status'] ?? '');
            if ($next === 'delete') {
                $pdo->prepare('UPDATE bookings SET deleted_at=NOW() WHERE id=?')->execute([$id]);
            } elseif (array_key_exists($next, $workflowStatuses)) {
                $extra = $next === 'approved' ? ', approved_at=NOW()' : ($next === 'departed' ? ', departed_at=NOW()' : '');
                $pdo->prepare("UPDATE bookings SET status=? $extra WHERE id=? AND deleted_at IS NULL")->execute([$next, $id]);
            }
        } elseif ($action === 'order_save') {
            $values = [
                trim((string)$_POST['customer_name']),
                trim((string)$_POST['email']) ?: null,
                trim((string)$_POST['phone']),
                trim((string)$_POST['order_title']),
                trim((string)$_POST['booking_type']),
                trim((string)$_POST['destination']) ?: null,
                $_POST['booking_date'] ?: null,
                $_POST['start_date'] ?: null,
                $_POST['end_date'] ?: null,
                max(1, (int)$_POST['guests']),
                $_POST['amount'] !== '' ? (float)$_POST['amount'] : null,
                $_POST['payment_status'],
                trim((string)$_POST['payment_method']) ?: null,
                trim((string)$_POST['payment_reference']) ?: null,
                $_POST['status'],
                trim((string)$_POST['customer_note']) ?: null,
                trim((string)$_POST['notes']) ?: null,
            ];
            if ($id > 0) {
                $sql = 'UPDATE bookings SET customer_name=?,email=?,phone=?,order_title=?,booking_type=?,destination=?,
                    booking_date=?,start_date=?,end_date=?,guests=?,amount=?,payment_status=?,payment_method=?,
                    payment_reference=?,status=?,customer_note=?,notes=? WHERE id=? AND deleted_at IS NULL';
                $pdo->prepare($sql)->execute([...$values, $id]);
            } else {
                $reference = hs_next_booking_reference($pdo, (string)($values[4] ?? 'Tour'));
                $sql = 'INSERT INTO bookings (
                    reference,customer_name,email,phone,order_title,booking_type,destination,booking_date,start_date,
                    end_date,guests,amount,payment_status,payment_method,payment_reference,status,customer_note,notes
                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                $pdo->prepare($sql)->execute([$reference, ...$values]);
            }
        }
        $_SESSION['hs_flash'] = 'Booking order updated successfully.';
    } catch (Throwable $e) {
        $_SESSION['hs_flash_error'] = $e->getMessage();
    }
    $returnQuery = trim((string)($_POST['return_query'] ?? ''));
    $target = 'orders.php';
    if (strpos($returnQuery, 'section=hotel') !== false) { $target = 'hotel-orders.php'; }
    elseif (strpos($returnQuery, 'section=taxi') !== false) { $target = 'taxi-orders.php'; }
    header('Location: ' . $target . ($returnQuery ? '?' . $returnQuery : ''));
    exit;
}

$tab = (string)($_GET['tab'] ?? 'all');
$search = trim((string)($_GET['q'] ?? ''));
$service = trim((string)($_GET['service'] ?? ''));
$section = trim((string)($_GET['section'] ?? ''));
$payment = trim((string)($_GET['payment'] ?? ''));
$dateFrom = trim((string)($_GET['date_from'] ?? ''));
$dateTo = trim((string)($_GET['date_to'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'newest');

$tabs = [
    'all' => ['All', '', ''],
    'pending' => ['Pending', 'status', 'pending'],
    'approved' => ['Approved', 'status', 'approved'],
    'receipt_submitted' => ['Receipt Submitted', 'payment_status', 'receipt_submitted'],
    'online_paid' => ['Online Paid', 'payment_status', 'online_paid'],
    'deposit_paid' => ['Deposit Paid', 'payment_status', 'deposit_paid'],
    'departed' => ['Departed', 'status', 'departed'],
    'rejected' => ['Rejected', 'status', 'rejected'],
    'cancel' => ['Cancel', 'status', 'cancel'],
    'wait_for_approval' => ['Wait for Approval', 'status', 'wait_for_approval'],
];
if (!isset($tabs[$tab])) {
    $tab = 'all';
}

$where = ['deleted_at IS NULL'];
$params = [];
if ($tabs[$tab][1]) {
    $where[] = $tabs[$tab][1] . '=?';
    $params[] = $tabs[$tab][2];
}
if ($search !== '') {
    $where[] = '(reference LIKE ? OR customer_name LIKE ? OR email LIKE ? OR phone LIKE ? OR order_title LIKE ? OR destination LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like, $like, $like);
}
if ($section === 'hotel') {
    $where[] = "LOWER(booking_type) LIKE '%hotel%'";
} elseif ($section === 'taxi') {
    $where[] = "(LOWER(booking_type) LIKE '%taxi%' OR LOWER(booking_type) LIKE '%cab%')";
} elseif ($section === 'tour') {
    $where[] = "(LOWER(booking_type) LIKE '%tour%' OR LOWER(booking_type) LIKE '%custom%')";
} elseif ($service !== '') {
    $where[] = 'booking_type=?';
    $params[] = $service;
}
if ($payment !== '' && isset($paymentStatuses[$payment])) {
    $where[] = 'payment_status=?';
    $params[] = $payment;
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
    $where[] = 'booking_date>=?';
    $params[] = $dateFrom;
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
    $where[] = 'booking_date<=?';
    $params[] = $dateTo;
}
$orderBy = match ($sort) {
    'oldest' => 'created_at ASC',
    'amount_high' => 'amount DESC, created_at DESC',
    'travel_soon' => 'COALESCE(start_date, booking_date) ASC',
    default => 'created_at DESC',
};
$stmt = $pdo->prepare('SELECT * FROM bookings WHERE ' . implode(' AND ', $where) . " ORDER BY $orderBy LIMIT 500");
$stmt->execute($params);
$orders = $stmt->fetchAll();

$counts = ['all' => (int)$pdo->query('SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL')->fetchColumn()];
foreach ($tabs as $key => $definition) {
    if ($key === 'all') continue;
    $field = $definition[1];
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE deleted_at IS NULL AND $field=?");
    $countStmt->execute([$definition[2]]);
    $counts[$key] = (int)$countStmt->fetchColumn();
}
$services = $pdo->query("SELECT DISTINCT booking_type FROM bookings WHERE deleted_at IS NULL AND booking_type<>'' ORDER BY booking_type")->fetchAll(PDO::FETCH_COLUMN);
$editOrder = null;
$viewId = (int)($_GET['view'] ?? ($_GET['edit'] ?? 0));
if ($viewId) {
    $viewStmt = $pdo->prepare('SELECT b.*,l.source,l.details_json FROM bookings b LEFT JOIN leads l ON l.id=b.lead_id WHERE b.id=? AND b.deleted_at IS NULL');
    $viewStmt->execute([$viewId]);
    $editOrder = $viewStmt->fetch() ?: null;
}
$returnParams = $_GET;
unset($returnParams['view'], $returnParams['edit'], $returnParams['page']);
$returnQuery = http_build_query($returnParams);
$flash = $_SESSION['hs_flash'] ?? '';
$flashError = $_SESSION['hs_flash_error'] ?? '';
unset($_SESSION['hs_flash'], $_SESSION['hs_flash_error']);
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow,noarchive">
<title>Transaction Orders | Himachal Stay</title>
<link rel="stylesheet" href="assets/admin.css">
<link rel="stylesheet" href="assets/orders.css">
</head><body class="admin-page">
<aside class="sidebar">
    <a class="admin-logo" href="index.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a>
    <nav>
        <a href="index.php">Overview</a><a href="?page=leads">Leads</a><a class="active" href="?page=bookings">Bookings</a>
        <a href="?page=planner">Tour Planner</a><a href="?page=rentals">Rentals</a><a href="?page=integrations">Integrations</a>
    </nav>
    <div class="sidebar-user"><strong><?= hs_e($admin['name']) ?></strong><small><?= hs_e($admin['email']) ?></small><a href="?action=logout">Sign out</a></div>
</aside>
<main class="admin-main orders-main">
    <header class="admin-header"><button class="menu-toggle" type="button">&#9776;</button><div><h1>Booking management</h1><p>Review, approve, collect payment, and manage departures.</p></div><button class="new-order-button" type="button" data-open-order>+ Add booking</button></header>
    <?php if ($flash): ?><div class="alert success"><?= hs_e($flash) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert error"><?= hs_e($flashError) ?></div><?php endif; ?>

    <nav class="order-tabs" aria-label="Booking status filters">
        <?php foreach ($tabs as $key => $definition):
            $tabParams = array_merge($_GET, ['page'=>'bookings','tab'=>$key]); unset($tabParams['view'],$tabParams['edit']); ?>
            <a class="<?= $tab === $key ? 'active' : '' ?>" href="?<?= hs_e(http_build_query($tabParams)) ?>"><?= hs_e($definition[0]) ?><span><?= $counts[$key] ?? 0 ?></span></a>
        <?php endforeach; ?>
    </nav>

    <section class="order-panel">
        <div class="order-panel-title"><span>&#10003;</span><div><strong>Transaction Orders</strong><small><?= count($orders) ?> matching booking<?= count($orders) === 1 ? '' : 's' ?></small></div></div>
        <form class="order-filters" method="get">
            <input type="hidden" name="page" value="bookings"><input type="hidden" name="tab" value="<?= hs_e($tab) ?>"><?php if($section !== ''): ?><input type="hidden" name="section" value="<?= hs_e($section) ?>"><?php endif; ?>
            <label class="order-search"><span>&#128269;</span><input name="q" value="<?= hs_e($search) ?>" placeholder="Order, customer, phone, destination..."></label>
            <select name="service"><option value="">All services</option><?php foreach ($services as $item): ?><option value="<?= hs_e($item) ?>" <?= $service===$item?'selected':'' ?>><?= hs_e($item) ?></option><?php endforeach; ?></select>
            <select name="payment"><option value="">All payments</option><?php foreach ($paymentStatuses as $key=>$label): ?><option value="<?= $key ?>" <?= $payment===$key?'selected':'' ?>><?= hs_e($label) ?></option><?php endforeach; ?></select>
            <input type="date" name="date_from" value="<?= hs_e($dateFrom) ?>" title="Booking date from">
            <input type="date" name="date_to" value="<?= hs_e($dateTo) ?>" title="Booking date to">
            <select name="sort"><option value="newest">Newest first</option><option value="oldest" <?= $sort==='oldest'?'selected':'' ?>>Oldest first</option><option value="amount_high" <?= $sort==='amount_high'?'selected':'' ?>>Highest total</option><option value="travel_soon" <?= $sort==='travel_soon'?'selected':'' ?>>Travel date</option></select>
            <button>Apply filters</button><a href="?<?= hs_e(http_build_query(array_filter(['page'=>'bookings','tab'=>$tab,'section'=>$section]))) ?>">Reset</a>
        </form>

        <div class="order-table-wrap"><table class="order-table">
            <thead><tr><th>Order</th><th>Contact Detail</th><th>Customer's Note</th><th>Booking Date</th><th>Total</th><th>Payment Status</th><th>Order Status</th><th>Action</th></tr></thead>
            <tbody>
            <?php if (!$orders): ?><tr><td class="empty" colspan="8">No bookings match these filters.</td></tr><?php endif; ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong class="order-number"><?= hs_e(hs_booking_display_reference($order)) ?> <small>&middot; <?= date('M d, Y', strtotime($order['created_at'])) ?></small></strong><a class="order-name" href="?view=<?= $order['id'] ?>&<?= hs_e($returnQuery) ?>"><?= hs_e($order['order_title'] ?: (($order['destination'] ?: 'Himachal') . ' ' . $order['booking_type'])) ?></a><small><?= hs_e($order['reference']) ?></small></td>
                    <td><strong><?= hs_e($order['customer_name']) ?></strong><span><?= hs_e($order['phone']) ?></span><?php if($order['email']): ?><a href="mailto:<?= hs_e($order['email']) ?>"><?= hs_e($order['email']) ?></a><?php endif; ?></td>
                    <td class="customer-note"><?= nl2br(hs_e($order['customer_note'] ?: '-')) ?></td>
                    <td><?= $order['booking_date'] ? date('M d, Y', strtotime($order['booking_date'])) : '-' ?><small><?= $order['start_date'] ? 'Travel: '.date('M d', strtotime($order['start_date'])) : '' ?></small></td>
                    <td><strong class="amount"><?= $order['amount'] !== null ? '&#8377;'.number_format((float)$order['amount'], 2) : 'On request' ?></strong></td>
                    <td><span class="order-state payment <?= hs_e($order['payment_status']) ?>"><?= hs_e($paymentStatuses[$order['payment_status']] ?? $order['payment_status']) ?></span><?php if($order['payment_reference']): ?><small><?= hs_e($order['payment_reference']) ?></small><?php endif; ?></td>
                    <td><span class="order-state status <?= hs_e($order['status']) ?>"><?= hs_e($workflowStatuses[$order['status']] ?? $order['status']) ?></span></td>
                    <td><div class="order-actions">
                        <a href="?view=<?= $order['id'] ?>&<?= hs_e($returnQuery) ?>" title="View and edit" aria-label="View and edit">&#9673;</a>
                        <?php order_action_button($order['id'],'approved','&#10003;','Approve',$returnQuery); ?>
                        <?php order_action_button($order['id'],'rejected','&times;','Reject',$returnQuery); ?>
                        <?php order_action_button($order['id'],'departed','&#10140;','Mark departed',$returnQuery); ?>
                        <?php order_action_button($order['id'],'delete','&#128465;','Delete',$returnQuery,true); ?>
                    </div></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
</main>

<div class="order-drawer <?= $editOrder ? 'open' : '' ?>" id="orderDrawer">
    <a class="drawer-backdrop" href="?<?= hs_e($returnQuery) ?>" aria-label="Close"></a>
    <section>
        <header><div><small><?= $editOrder ? hs_e($editOrder['reference']) : 'New transaction' ?></small><h2><?= $editOrder ? 'Booking details' : 'Add booking' ?></h2></div><a href="?<?= hs_e($returnQuery) ?>">&times;</a></header>
        <form method="post" class="order-form">
            <input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="order_save">
            <input type="hidden" name="id" value="<?= (int)($editOrder['id'] ?? 0) ?>"><input type="hidden" name="return_query" value="<?= hs_e($returnQuery) ?>">
            <?php $currentTitle = (string)($editOrder['order_title'] ?? ''); ?>
            <label>Order / tour name<select name="order_title" required>
                <option value="">Select package / booking type</option>
                <?php foreach($orderTitleOptions as $item): ?><option value="<?= hs_e($item) ?>" <?= $currentTitle===$item?'selected':'' ?>><?= hs_e($item) ?></option><?php endforeach; ?>
                <?php if($currentTitle !== '' && !in_array($currentTitle, $orderTitleOptions, true)): ?><option value="<?= hs_e($currentTitle) ?>" selected><?= hs_e($currentTitle) ?></option><?php endif; ?>
            </select></label>
            <div class="form-row"><label>Customer name<input name="customer_name" value="<?= hs_e($editOrder['customer_name'] ?? '') ?>" required></label><label>Phone<input name="phone" value="<?= hs_e($editOrder['phone'] ?? '') ?>" required></label></div>
            <?php $currentService = (string)($editOrder['booking_type'] ?? 'Tour'); ?>
            <div class="form-row"><label>Email<input type="email" name="email" value="<?= hs_e($editOrder['email'] ?? '') ?>"></label><label>Service<select name="booking_type" required>
                <?php foreach($serviceTypes as $item): ?><option value="<?= hs_e($item) ?>" <?= $currentService===$item?'selected':'' ?>><?= hs_e($item) ?></option><?php endforeach; ?>
                <?php if($currentService !== '' && !in_array($currentService, $serviceTypes, true)): ?><option value="<?= hs_e($currentService) ?>" selected><?= hs_e($currentService) ?></option><?php endif; ?>
            </select></label></div>
            <?php $currentDestination = (string)($editOrder['destination'] ?? ''); ?>
            <label>Destination<select name="destination">
                <option value="">Select destination</option>
                <?php foreach($destinationOptions as $item): ?><option value="<?= hs_e($item) ?>" <?= $currentDestination===$item?'selected':'' ?>><?= hs_e($item) ?></option><?php endforeach; ?>
                <?php if($currentDestination !== '' && !in_array($currentDestination, $destinationOptions, true)): ?><option value="<?= hs_e($currentDestination) ?>" selected><?= hs_e($currentDestination) ?></option><?php endif; ?>
            </select></label>
            <div class="form-row three"><label>Booking date<input type="date" name="booking_date" value="<?= hs_e($editOrder['booking_date'] ?? date('Y-m-d')) ?>"></label><label>Travel from<input type="date" name="start_date" value="<?= hs_e($editOrder['start_date'] ?? '') ?>"></label><label>Travel to<input type="date" name="end_date" value="<?= hs_e($editOrder['end_date'] ?? '') ?>"></label></div>
            <div class="form-row"><label>Guests<input type="number" name="guests" min="1" value="<?= (int)($editOrder['guests'] ?? 1) ?>"></label><label>Total &#8377;<input type="number" name="amount" min="0" step=".01" value="<?= hs_e($editOrder['amount'] ?? '') ?>"></label></div>
            <div class="form-row"><label>Payment status<select name="payment_status"><?php foreach($paymentStatuses as $key=>$label): ?><option value="<?= $key ?>" <?= ($editOrder['payment_status'] ?? 'unpaid')===$key?'selected':'' ?>><?= hs_e($label) ?></option><?php endforeach; ?></select></label><label>Order status<select name="status"><?php foreach($workflowStatuses as $key=>$label): ?><option value="<?= $key ?>" <?= ($editOrder['status'] ?? 'wait_for_approval')===$key?'selected':'' ?>><?= hs_e($label) ?></option><?php endforeach; ?></select></label></div>
            <?php $currentPaymentMethod = (string)($editOrder['payment_method'] ?? ''); ?>
            <div class="form-row"><label>Payment method<select name="payment_method">
                <option value="">Select payment method</option>
                <?php foreach($paymentMethods as $item): ?><option value="<?= hs_e($item) ?>" <?= $currentPaymentMethod===$item?'selected':'' ?>><?= hs_e($item) ?></option><?php endforeach; ?>
                <?php if($currentPaymentMethod !== '' && !in_array($currentPaymentMethod, $paymentMethods, true)): ?><option value="<?= hs_e($currentPaymentMethod) ?>" selected><?= hs_e($currentPaymentMethod) ?></option><?php endif; ?>
            </select></label><label>Payment / receipt reference<input name="payment_reference" value="<?= hs_e($editOrder['payment_reference'] ?? '') ?>"></label></div>            <label>Customer's note<textarea name="customer_note" rows="4"><?= hs_e($editOrder['customer_note'] ?? '') ?></textarea></label>
            <label>Private admin note<textarea name="notes" rows="4"><?= hs_e($editOrder['notes'] ?? '') ?></textarea></label>
            <?php if($editOrder && $editOrder['source']): ?><div class="source-box"><strong>Lead source</strong><span><?= hs_e($editOrder['source']) ?></span></div><?php endif; ?>
            <button type="submit"><?= $editOrder ? 'Save booking changes' : 'Create booking order' ?></button>
        </form>
    </section>
</div>
<script>
document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));
document.querySelector('[data-open-order]')?.addEventListener('click',()=>document.querySelector('#orderDrawer').classList.add('open'));
</script>
</body></html>
<?php
function order_action_button(int $id, string $next, string $icon, string $title, string $returnQuery, bool $confirm = false): void { ?>
<form method="post" <?= $confirm ? 'onsubmit="return confirm(\'Delete this booking from the active list?\')"' : '' ?>>
    <input type="hidden" name="csrf" value="<?= hs_csrf() ?>"><input type="hidden" name="action" value="order_action">
    <input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="next_status" value="<?= hs_e($next) ?>">
    <input type="hidden" name="return_query" value="<?= hs_e($returnQuery) ?>">
    <button class="<?= $next === 'delete' ? 'danger' : '' ?>" title="<?= hs_e($title) ?>" aria-label="<?= hs_e($title) ?>"><?= $icon ?></button>
</form>
<?php }


