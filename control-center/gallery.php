<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';
$admin = hs_require_admin();
$pdo = hs_db();

function hs_gallery_items(): array {
    $items = json_decode(hs_setting('website_gallery_images', '[]'), true);
    return is_array($items) ? array_values(array_filter($items, 'is_array')) : [];
}
function hs_gallery_save_items(array $items): void {
    hs_set_setting('website_gallery_images', json_encode(array_values($items), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
function hs_gallery_slug(string $value): string {
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9_\-]+/', '-', $value) ?: 'image';
    return trim($value, '-_') ?: 'image';
}

$slots = [
    'site_logo' => 'Website logo',
    'footer_logo' => 'Footer logo',
    'homepage_hero' => 'Homepage hero background',
    'homepage_offer_1' => 'Homepage offer image 1',
    'homepage_offer_2' => 'Homepage offer image 2',
    'homepage_offer_3' => 'Homepage offer image 3',
    'quote_banner' => 'Homepage quote/banner background',
    'tour_offer_banner' => 'Tour page offer banner',
    'blog_hero' => 'Blog hero background',
    'hotel_hero' => 'Hotel hero background',
    'taxi_hero' => 'Taxi hero background',
];
$notice = '';
$error = '';
$items = hs_gallery_items();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    hs_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'delete') {
            $id = (string)($_POST['id'] ?? '');
            $items = array_values(array_filter($items, static fn($item) => (string)($item['id'] ?? '') !== $id));
            hs_gallery_save_items($items);
            $notice = 'Image slot removed.';
        } elseif ($action === 'save') {
            $id = trim((string)($_POST['id'] ?? ''));
            $slot = hs_gallery_slug((string)($_POST['slot'] ?? ''));
            $title = trim((string)($_POST['title'] ?? ''));
            $alt = trim((string)($_POST['alt'] ?? ''));
            $url = trim((string)($_POST['image_url'] ?? ''));
            if (!empty($_FILES['image_file']['name']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $tmp = (string)$_FILES['image_file']['tmp_name'];
                $mime = function_exists('mime_content_type') ? (string)mime_content_type($tmp) : '';
                $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/svg+xml' => 'svg'];
                if (!isset($allowed[$mime])) {
                    throw new RuntimeException('Please upload JPG, PNG, WEBP, GIF, or SVG image only.');
                }
                $dir = dirname(__DIR__) . '/uploads/gallery';
                if (!is_dir($dir)) { mkdir($dir, 0775, true); }
                $filename = 'hs-' . $slot . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(3)) . '.' . $allowed[$mime];
                $target = $dir . '/' . $filename;
                if (!move_uploaded_file($tmp, $target)) {
                    throw new RuntimeException('Could not save uploaded image. Check folder permissions for uploads/gallery.');
                }
                $url = '/uploads/gallery/' . $filename;
            }
            if ($slot === '' || $url === '') {
                throw new RuntimeException('Choose a slot and upload an image or paste an image URL.');
            }
            $record = [
                'id' => $id !== '' ? $id : ('gal_' . bin2hex(random_bytes(6))),
                'slot' => $slot,
                'title' => $title !== '' ? $title : ($slots[$slot] ?? $slot),
                'alt' => $alt,
                'url' => $url,
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $replaced = false;
            foreach ($items as $idx => $item) {
                if ((string)($item['id'] ?? '') === $record['id'] || (string)($item['slot'] ?? '') === $slot) {
                    $items[$idx] = $record;
                    $replaced = true;
                    break;
                }
            }
            if (!$replaced) { $items[] = $record; }
            hs_gallery_save_items($items);
            $notice = 'Gallery image saved. It is available on the website now.';
        }
        $items = hs_gallery_items();
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive"><title>Gallery | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><?php $hsReceiptAssets=false; require __DIR__ . '/../app/admin-assets-output-v7.php'; ?><style>.gallery-grid{display:grid;grid-template-columns:minmax(320px,.72fr) minmax(0,1fr);gap:18px}.gallery-form{display:grid;gap:13px}.gallery-form label{display:grid;gap:7px;font-weight:800;font-size:13px}.gallery-form input,.gallery-form select{width:100%;border:1px solid #d8dfda;border-radius:12px;padding:12px 13px;background:#fff}.gallery-list{display:grid;gap:12px}.gallery-card{display:grid;grid-template-columns:130px 1fr auto;gap:14px;align-items:center;padding:13px;border:1px solid #e1e7e3;border-radius:16px;background:#fff}.gallery-card img{width:130px;height:86px;object-fit:cover;border-radius:12px;background:#eef3ef}.gallery-card code{display:inline-block;margin-top:4px;padding:3px 7px;border-radius:8px;background:#f2f4f2;color:#176149}.gallery-actions{display:flex;gap:8px;flex-wrap:wrap}.gallery-actions button,.gallery-actions a{border:0;border-radius:999px;background:#111;color:#fff;padding:9px 12px;text-decoration:none;font-weight:800;font-size:12px}.gallery-actions .danger{background:#ffe2e2;color:#9a2424}.slot-help{background:#eff9f0;border:1px solid #d7ead9;border-radius:14px;padding:14px;color:#53615a}.slot-help code{background:#fff;border:1px solid #d8e2da;border-radius:7px;padding:2px 6px}@media(max-width:900px){.gallery-grid{grid-template-columns:1fr}.gallery-card{grid-template-columns:1fr}.gallery-card img{width:100%;height:170px}}</style></head><body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a><nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><span class="nav-label">Orders</span><a href="orders.php">Tour Bookings</a><a href="hotel-orders.php">Hotel Bookings</a><a href="taxi-orders.php">Taxi Bookings</a><a href="rental-orders.php">Rental Accessories</a><span class="nav-label">Management</span><a href="index.php?page=planner">Tour Planner</a><a class="active" href="gallery.php">Gallery</a><a class="sub-link" href="image-manager.php">Image Manager</a><a href="conversations.php">Conversations</a><a href="index.php?page=integrations">Integrations</a></nav><div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside><main class="admin-main"><header class="admin-header"><div><h1>Website gallery</h1><p>Upload and replace images used across the public website.</p></div><a class="site-link" href="../" target="_blank">View website &nearr;</a></header><?php if($notice):?><div class="alert success"><?=hs_e($notice)?></div><?php endif;?><?php if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><section class="gallery-grid"><div class="panel"><div class="panel-head"><div><h2>Add / replace image</h2><p>One slot can have one active image. Saving the same slot replaces it.</p></div></div><form class="gallery-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="save"><label>Image slot<select name="slot" required><?php foreach($slots as $key=>$label):?><option value="<?=hs_e($key)?>"><?=hs_e($label)?> &mdash; <?=hs_e($key)?></option><?php endforeach;?><option value="custom_section">Custom section</option></select></label><label>Title<input name="title" placeholder="Example: Homepage hero"></label><label>Alt text<input name="alt" placeholder="Describe this image for SEO/accessibility"></label><label>Upload image<input type="file" name="image_file" accept="image/*"></label><label>Or image URL<input name="image_url" placeholder="https://... or /uploads/gallery/file.webp"></label><button type="submit">Save gallery image</button></form><div class="slot-help"><strong>How it applies:</strong><br>Images update automatically where the website has matching slots. For any new page image, add <code>data-gallery-key="slot_name"</code> to an image or background container.</div></div><div class="panel"><div class="panel-head"><div><h2>Active website images</h2><p><?=count($items)?> image slot<?=count($items)===1?'':'s'?> saved.</p></div></div><div class="gallery-list"><?php if(!$items):?><p class="empty">No custom gallery images yet.</p><?php endif;?><?php foreach($items as $item):?><article class="gallery-card"><img src="<?=hs_e((string)($item['url']??''))?>" alt="<?=hs_e((string)($item['alt']??''))?>"><div><strong><?=hs_e((string)($item['title']??$item['slot']??'Image'))?></strong><small><?=hs_e((string)($item['url']??''))?></small><br><code><?=hs_e((string)($item['slot']??''))?></code><small>Updated <?=hs_e((string)($item['updated_at']??''))?></small></div><div class="gallery-actions"><a href="<?=hs_e((string)($item['url']??''))?>" target="_blank">Open</a><form method="post" onsubmit="return confirm('Remove this gallery image slot?')"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=hs_e((string)($item['id']??''))?>"><button class="danger" type="submit">Remove</button></form></div></article><?php endforeach;?></div></div></section></main></body></html>
