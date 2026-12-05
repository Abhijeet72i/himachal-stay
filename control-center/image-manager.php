<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$root = dirname(__DIR__);
$pdo = hs_db();
$admin = hs_require_admin();
$notice = '';
$error = '';

const HS_IMAGE_EXTENSIONS = ['jpg','jpeg','png','webp','gif','svg','avif','bmp','ico'];

function hs_im_setting(string $key, array $default = []): array {
    $decoded = json_decode(hs_setting($key, json_encode($default)), true);
    return is_array($decoded) ? $decoded : $default;
}
function hs_im_save_setting(string $key, array $value): void {
    hs_set_setting($key, json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}
function hs_im_is_wp_image(string $path): bool {
    $p = strtolower(str_replace('\\', '/', $path));
    return str_contains($p, 'wp-content/uploads') || str_contains($p, '/wordpress/uploads') || str_contains($p, '/wp-json/') || str_contains($p, 'wp-admin') || str_contains($p, 'wp-includes');
}
function hs_im_is_image_ref(string $value): bool {
    $clean = strtolower(parse_url($value, PHP_URL_PATH) ?: $value);
    $ext = pathinfo($clean, PATHINFO_EXTENSION);
    return in_array($ext, HS_IMAGE_EXTENSIONS, true);
}
function hs_im_normalize_ref(string $ref): string {
    $ref = trim($ref);
    $ref = html_entity_decode($ref, ENT_QUOTES, 'UTF-8');
    return preg_replace('/[?#].*$/', '', $ref) ?? $ref;
}
function hs_im_local_path(string $ref, string $sourceFile, string $root): ?string {
    $clean = hs_im_normalize_ref($ref);
    if (preg_match('#^https?://#i', $clean) || str_starts_with($clean, 'data:')) { return null; }
    $candidate = str_starts_with($clean, '/') ? $root . str_replace('/', DIRECTORY_SEPARATOR, $clean) : dirname($sourceFile) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
    $real = realpath($candidate);
    if ($real && str_starts_with(strtolower($real), strtolower($root))) { return $real; }
    $rootCandidate = $root . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $clean), DIRECTORY_SEPARATOR);
    $real = realpath($rootCandidate);
    return ($real && str_starts_with(strtolower($real), strtolower($root))) ? $real : null;
}
function hs_im_public_path(?string $localPath, string $root, string $fallback): string {
    if (!$localPath) { return $fallback; }
    $path = str_replace('\\', '/', substr($localPath, strlen($root)));
    return '/' . ltrim($path, '/');
}
function hs_im_should_skip_dir(string $path): bool {
    $p = strtolower(str_replace('\\', '/', $path));
    foreach (['/.git','/node_modules','/vendor','/.agents','/.codex','/wp-admin','/wp-includes','/wp-content/uploads','/backup','/.edge-dump','/tests'] as $skip) {
        if (str_contains($p, $skip)) { return true; }
    }
    return false;
}
function hs_im_page_name(string $file): string {
    $base = strtolower(basename($file));
    $map = ['index.php'=>'Home','home.php'=>'Home','about.php'=>'About','contact.php'=>'Contact','tour-details.php'=>'Tour details','tour-category.php'=>'Tour listing','hotel.php'=>'Hotels','hotel-details.php'=>'Hotel details','taxi.php'=>'Taxi','blog.php'=>'Blog','blog-details.php'=>'Blog details','destination-details.php'=>'Destination details','custom-himachal-itinerary.php'=>'Custom itinerary'];
    if (isset($map[$base])) { return $map[$base]; }
    $dir = basename(dirname($file));
    return ucwords(str_replace(['-','_'], ' ', $dir === '.' ? pathinfo($base, PATHINFO_FILENAME) : $dir));
}
function hs_im_component_name(string $content, int $offset, string $file): string {
    $before = substr($content, max(0, $offset - 500), 500);
    if (preg_match_all('/(?:class|id)=["\']([^"\']+)["\']/', $before, $m) && !empty($m[1])) {
        $last = end($m[1]);
        $token = preg_split('/\s+/', trim((string)$last))[0] ?? '';
        if ($token !== '') { return ucwords(str_replace(['-','_'], ' ', $token)); }
    }
    if (preg_match_all('/<h[1-4][^>]*>(.*?)<\/h[1-4]>/is', $before, $h) && !empty($h[1])) {
        return trim(strip_tags((string)end($h[1]))) ?: 'Template image';
    }
    return pathinfo($file, PATHINFO_FILENAME) . ' template';
}
function hs_im_find_alt(string $content, string $ref): string {
    $quoted = preg_quote($ref, '/');
    if (preg_match('/<img\b(?=[^>]*(?:src|data-src)=["\'][^"\']*' . $quoted . '[^"\']*["\'])([^>]*)>/i', $content, $m)) {
        if (preg_match('/\balt=["\']([^"\']*)["\']/i', $m[0], $alt)) { return html_entity_decode($alt[1], ENT_QUOTES, 'UTF-8'); }
    }
    return '';
}
function hs_im_files(string $root): array {
    $files = [];
    $it = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), function($current) {
        if ($current->isDir()) { return !hs_im_should_skip_dir($current->getPathname()); }
        return true;
    }));
    foreach ($it as $file) {
        if (!$file->isFile()) { continue; }
        $ext = strtolower($file->getExtension());
        if (in_array($ext, ['php','html','htm','css','js','json','vue','jsx','tsx','ts'], true) && $file->getSize() < 2_500_000) { $files[] = $file->getPathname(); }
    }
    return $files;
}
function hs_im_scan(string $root): array {
    $items = [];
    $alts = hs_im_setting('image_manager_alt_overrides');
    $patterns = [
        '/(?:src|data-src|href|poster)\s*=\s*["\']([^"\']+\.(?:jpe?g|png|webp|gif|svg|avif|bmp|ico)(?:[?#][^"\']*)?)["\']/i',
        '/url\(\s*["\']?([^\)"\']+\.(?:jpe?g|png|webp|gif|svg|avif|bmp|ico)(?:[?#][^\)"\']*)?)["\']?\s*\)/i',
        '/["\']([^"\']+\.(?:jpe?g|png|webp|gif|svg|avif|bmp|ico)(?:[?#][^"\']*)?)["\']/i',
    ];
    foreach (hs_im_files($root) as $file) {
        $content = file_get_contents($file);
        if ($content === false) { continue; }
        foreach ($patterns as $pattern) {
            if (!preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) { continue; }
            foreach ($matches[1] as $match) {
                $ref = hs_im_normalize_ref((string)$match[0]);
                if ($ref === '' || str_starts_with($ref, 'data:') || hs_im_is_wp_image($ref) || !hs_im_is_image_ref($ref)) { continue; }
                $local = hs_im_local_path($ref, $file, $root);
                if ($local && hs_im_is_wp_image($local)) { continue; }
                $line = substr_count(substr($content, 0, (int)$match[1]), "\n") + 1;
                $pathKey = $local ? hs_im_public_path($local, $root, $ref) : $ref;
                $key = md5($pathKey . '|' . $file . '|' . $line);
                $dim = ['width'=>'','height'=>''];
                if ($local && is_file($local)) {
                    $size = @getimagesize($local);
                    if ($size) { $dim = ['width'=>(string)$size[0], 'height'=>(string)$size[1]]; }
                }
                $items[$key] = [
                    'id' => $key,
                    'page' => hs_im_page_name($file),
                    'component' => hs_im_component_name($content, (int)$match[1], $file),
                    'preview' => $pathKey,
                    'ref' => $ref,
                    'file' => str_replace('\\', '/', substr($file, strlen($root) + 1)),
                    'line' => $line,
                    'local' => $local ?: '',
                    'path' => $pathKey,
                    'alt' => $alts[$pathKey] ?? hs_im_find_alt($content, $ref),
                    'width' => $dim['width'],
                    'height' => $dim['height'],
                    'type' => strtoupper(pathinfo(parse_url($pathKey, PHP_URL_PATH) ?: $pathKey, PATHINFO_EXTENSION)),
                ];
            }
        }
    }
    uasort($items, fn($a,$b) => [$a['page'],$a['component'],$a['path']] <=> [$b['page'],$b['component'],$b['path']]);
    return array_values($items);
}
function hs_im_update_references(string $root, string $oldRef, string $newRef): int {
    if ($oldRef === $newRef) { return 0; }
    $count = 0;
    foreach (hs_im_files($root) as $file) {
        $content = file_get_contents($file);
        if ($content === false || !str_contains($content, $oldRef)) { continue; }
        $new = str_replace($oldRef, $newRef, $content, $replaced);
        if ($replaced > 0) { file_put_contents($file, $new); $count += $replaced; }
    }
    return $count;
}
function hs_im_update_alt(string $root, string $ref, string $alt): int {
    $count = 0;
    $safeAlt = hs_e($alt);
    foreach (hs_im_files($root) as $file) {
        $content = file_get_contents($file);
        if ($content === false || !str_contains($content, $ref)) { continue; }
        $quoted = preg_quote($ref, '/');
        $new = preg_replace_callback('/<img\b(?=[^>]*(?:src|data-src)=["\'][^"\']*' . $quoted . '[^"\']*["\'])([^>]*)>/i', function($m) use ($safeAlt) {
            if (preg_match('/\balt=["\'][^"\']*["\']/i', $m[0])) { return preg_replace('/\balt=["\'][^"\']*["\']/i', 'alt="' . $safeAlt . '"', $m[0]); }
            return rtrim(substr($m[0], 0, -1)) . ' alt="' . $safeAlt . '">';
        }, $content, -1, $replaced);
        if ($new !== null && $replaced > 0) { file_put_contents($file, $new); $count += $replaced; }
    }
    return $count;
}
function hs_im_validate_upload(array $file): void {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) { throw new RuntimeException('Please choose a valid image file.'); }
    $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, HS_IMAGE_EXTENSIONS, true)) { throw new RuntimeException('Unsupported image type. Use JPG, PNG, WebP, GIF, SVG, AVIF, BMP, or ICO.'); }
    if ((int)$file['size'] > 8 * 1024 * 1024) { throw new RuntimeException('Image is too large. Maximum size is 8 MB.'); }
}
function hs_im_save_uploaded(array $file, string $target): void {
    hs_im_validate_upload($file);
    $dir = dirname($target);
    if (!is_dir($dir)) { mkdir($dir, 0775, true); }
    if (!move_uploaded_file((string)$file['tmp_name'], $target)) { throw new RuntimeException('Could not save uploaded image.'); }
}
function hs_im_slug_name(string $name): string {
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION)) ?: 'jpg';
    $base = strtolower(preg_replace('/[^a-z0-9]+/i', '-', pathinfo($name, PATHINFO_FILENAME)) ?: 'image');
    return trim($base, '-') . '-' . date('YmdHis') . '.' . $ext;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    try {
        $action = (string)($_POST['action'] ?? '');
        $ref = hs_im_normalize_ref((string)($_POST['ref'] ?? ''));
        if ($ref === '' || hs_im_is_wp_image($ref)) { throw new RuntimeException('Invalid or WordPress-managed image selected.'); }
        $sourceFile = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, (string)($_POST['source_file'] ?? ''));
        $local = hs_im_local_path($ref, is_file($sourceFile) ? $sourceFile : __FILE__, $root);
        if ($action === 'save_alt') {
            $alt = trim((string)($_POST['alt'] ?? ''));
            $overrides = hs_im_setting('image_manager_alt_overrides');
            $pathKey = hs_im_public_path($local, $root, $ref);
            $overrides[$pathKey] = $alt;
            hs_im_save_setting('image_manager_alt_overrides', $overrides);
            $updated = hs_im_update_alt($root, $ref, $alt);
            $notice = 'Alt text saved. Updated ' . $updated . ' template reference(s).';
        } elseif ($action === 'replace_upload' || $action === 'upload_new') {
            if (empty($_FILES['image_file'])) { throw new RuntimeException('Please choose an image to upload.'); }
            if ($action === 'replace_upload' && $local && is_file($local) && is_writable($local)) {
                hs_im_save_uploaded($_FILES['image_file'], $local);
                $notice = 'Image replaced using the same filename/path.';
            } else {
                $filename = hs_im_slug_name((string)$_FILES['image_file']['name']);
                $target = $root . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'managed-images' . DIRECTORY_SEPARATOR . $filename;
                hs_im_save_uploaded($_FILES['image_file'], $target);
                $newRef = '/uploads/managed-images/' . $filename;
                $updated = hs_im_update_references($root, $ref, $newRef);
                $notice = 'New image uploaded and ' . $updated . ' reference(s) updated.';
            }
        } elseif ($action === 'upload_url') {
            $url = trim((string)($_POST['image_url'] ?? ''));
            if (!preg_match('#^https?://#i', $url) || hs_im_is_wp_image($url) || !hs_im_is_image_ref($url)) { throw new RuntimeException('Enter a valid non-WordPress image URL.'); }
            $data = @file_get_contents($url);
            if ($data === false || strlen($data) > 8 * 1024 * 1024) { throw new RuntimeException('Could not fetch the image URL or file is too large.'); }
            $filename = hs_im_slug_name(parse_url($url, PHP_URL_PATH) ?: 'remote-image.jpg');
            $dir = $root . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'managed-images';
            if (!is_dir($dir)) { mkdir($dir, 0775, true); }
            file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $data);
            $newRef = '/uploads/managed-images/' . $filename;
            $updated = hs_im_update_references($root, $ref, $newRef);
            $notice = 'URL image imported and ' . $updated . ' reference(s) updated.';
        } elseif ($action === 'delete') {
            if ($local && is_file($local) && is_writable($local) && !hs_im_is_wp_image($local)) { @unlink($local); }
            $updated = hs_im_update_references($root, $ref, '');
            $notice = 'Image deleted/cleared from ' . $updated . ' reference(s).';
        }
    } catch (Throwable $e) { $error = $e->getMessage(); }
}

$items = hs_im_scan($root);
$q = strtolower(trim((string)($_GET['q'] ?? '')));
$pageFilter = trim((string)($_GET['page_filter'] ?? ''));
$typeFilter = strtoupper(trim((string)($_GET['type'] ?? '')));
$pages = array_values(array_unique(array_map(fn($i) => $i['page'], $items))); sort($pages);
$types = array_values(array_unique(array_filter(array_map(fn($i) => $i['type'], $items)))); sort($types);
$filtered = array_values(array_filter($items, function($i) use ($q,$pageFilter,$typeFilter) {
    if ($q !== '' && !str_contains(strtolower($i['path'] . ' ' . $i['file'] . ' ' . $i['component'] . ' ' . $i['page']), $q)) { return false; }
    if ($pageFilter !== '' && $i['page'] !== $pageFilter) { return false; }
    if ($typeFilter !== '' && $i['type'] !== $typeFilter) { return false; }
    return true;
}));
$grouped = [];
foreach ($filtered as $item) { $grouped[$item['page']][] = $item; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow,noarchive"><title>Image Manager | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><?php $hsReceiptAssets=false; require __DIR__ . '/../app/admin-assets-output-v7.php'; ?><link rel="stylesheet" href="/assets/css/admin-brevo-theme-v1.css?v=20260720-image-manager"><style>.im-summary{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px}.im-summary span{padding:8px 12px;border:1px solid #dfe5e1;border-radius:999px;background:#fff;font-weight:800}.im-filters{display:grid;grid-template-columns:1fr 190px 150px auto;gap:10px;margin:0 0 18px}.im-filters input,.im-filters select{border:1px solid #d8dfda;border-radius:12px;padding:11px 12px;background:#fff}.im-page{margin-bottom:26px}.im-page h2{margin:0 0 12px}.im-grid{display:grid;gap:13px}.im-card{display:grid;grid-template-columns:150px minmax(0,1fr);gap:16px;padding:14px;border:1px solid #e0e5e1;border-radius:16px;background:#fff}.im-preview{width:150px;height:105px;object-fit:cover;border-radius:12px;background:#f2f4f2;border:1px solid #e0e5e1}.im-meta{display:grid;gap:6px}.im-meta code{display:block;white-space:normal;word-break:break-all;padding:5px 8px;border-radius:8px;background:#f6f7f6}.im-tags{display:flex;gap:8px;flex-wrap:wrap}.im-tags span{font-size:12px;border-radius:999px;padding:4px 8px;background:#eff6f2;color:#176149;font-weight:800}.im-actions{display:grid;grid-template-columns:repeat(5,minmax(120px,1fr));gap:8px;margin-top:8px}.im-actions form{display:grid;gap:6px}.im-actions input[type=text],.im-actions input[type=url],.im-actions input[type=file]{width:100%;font-size:12px;border:1px solid #d8dfda;border-radius:9px;padding:8px}.im-actions button{border:0;border-radius:10px;padding:9px 10px;background:#111;color:#fff;font-weight:850;cursor:pointer}.im-actions .secondary{background:#00966c}.im-actions .danger{background:#ffe3e3;color:#9a2424}.im-empty{padding:30px;border:1px dashed #ccd7d0;border-radius:16px;background:#fff}.sidebar nav .sub-link{padding-left:28px;font-size:13px}.sidebar nav .sub-link.active{background:#d7ffc7}@media(max-width:1100px){.im-actions{grid-template-columns:1fr 1fr}.im-filters{grid-template-columns:1fr 1fr}}@media(max-width:720px){.im-card{grid-template-columns:1fr}.im-preview{width:100%;height:180px}.im-actions,.im-filters{grid-template-columns:1fr}}</style></head><body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="unified-dashboard.php"><span>HS</span><div><strong>Himachal Stay</strong><small>Control Center</small></div></a><nav><a href="unified-dashboard.php">Overview</a><a href="index.php?page=leads">Leads</a><span class="nav-label">Orders</span><a href="orders.php">Tour Bookings</a><a href="hotel-orders.php">Hotel Bookings</a><a href="taxi-orders.php">Taxi Bookings</a><a href="rental-orders.php">Rental Accessories</a><span class="nav-label">Management</span><a href="index.php?page=planner">Tour Planner</a><a href="gallery.php">Gallery</a><a class="sub-link active" href="image-manager.php">Image Manager</a><a href="conversations.php">Conversations</a><a href="index.php?page=integrations">Integrations</a></nav><div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="index.php?action=logout">Sign out</a></div></aside><main class="admin-main"><header class="admin-header"><button class="menu-toggle" type="button">&#9776;</button><div><h1>Image Manager</h1><p>Manage hardcoded/static website images. WordPress media library images are ignored.</p></div><a class="site-link" href="../" target="_blank">View website &nearr;</a></header><?php if($notice):?><div class="alert success"><?=hs_e($notice)?></div><?php endif;?><?php if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><section class="panel"><div class="panel-head"><div><h2>Static image scanner</h2><p>Dynamic scan: new hardcoded images appear here automatically.</p></div></div><div class="im-summary"><span><?=count($items)?> static image use<?=count($items)===1?'':'s'?></span><span><?=count($pages)?> page group<?=count($pages)===1?'':'s'?></span><span><?=count($filtered)?> shown</span></div><form class="im-filters" method="get"><input name="q" value="<?=hs_e($_GET['q']??'')?>" placeholder="Search filename, page, section..."><select name="page_filter"><option value="">All pages</option><?php foreach($pages as $page):?><option value="<?=hs_e($page)?>" <?=$pageFilter===$page?'selected':''?>><?=hs_e($page)?></option><?php endforeach;?></select><select name="type"><option value="">All types</option><?php foreach($types as $type):?><option value="<?=hs_e($type)?>" <?=$typeFilter===$type?'selected':''?>><?=hs_e($type)?></option><?php endforeach;?></select><button>Filter</button></form><?php if(!$grouped):?><div class="im-empty">No matching static images found.</div><?php endif;?><?php foreach($grouped as $page => $pageItems):?><section class="im-page"><h2><?=hs_e($page)?></h2><div class="im-grid"><?php foreach($pageItems as $item):?><article class="im-card"><img class="im-preview" src="<?=hs_e($item['preview'])?>" alt="<?=hs_e($item['alt'])?>" loading="lazy" onerror="this.style.objectFit='contain';this.alt='Preview unavailable';"><div class="im-meta"><div class="im-tags"><span><?=hs_e($item['component'])?></span><span><?=hs_e($item['type'])?></span><?php if($item['width']):?><span><?=hs_e($item['width'])?> × <?=hs_e($item['height'])?></span><?php endif;?></div><strong><?=hs_e(basename(parse_url($item['path'], PHP_URL_PATH) ?: $item['path']))?></strong><small>Location: <?=hs_e($item['file'])?>:<?=hs_e((string)$item['line'])?></small><code><?=hs_e($item['path'])?></code><small>Alt: <?=hs_e($item['alt'] ?: 'No alt text found')?></small><div class="im-actions"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="replace_upload"><input type="hidden" name="ref" value="<?=hs_e($item['ref'])?>"><input type="hidden" name="source_file" value="<?=hs_e($item['file'])?>"><input type="file" name="image_file" accept="image/*" required><button>Replace Image</button></form><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="upload_new"><input type="hidden" name="ref" value="<?=hs_e($item['ref'])?>"><input type="hidden" name="source_file" value="<?=hs_e($item['file'])?>"><input type="file" name="image_file" accept="image/*" required><button class="secondary">Upload New</button></form><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="upload_url"><input type="hidden" name="ref" value="<?=hs_e($item['ref'])?>"><input type="hidden" name="source_file" value="<?=hs_e($item['file'])?>"><input type="url" name="image_url" placeholder="https://image-url" required><button class="secondary">Upload by URL</button></form><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="save_alt"><input type="hidden" name="ref" value="<?=hs_e($item['ref'])?>"><input type="hidden" name="source_file" value="<?=hs_e($item['file'])?>"><input type="text" name="alt" value="<?=hs_e($item['alt'])?>" placeholder="Alt text"><button>Edit Alt / Save</button></form><form method="post" onsubmit="return confirm('Delete this image and clear matching hardcoded references?')"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="ref" value="<?=hs_e($item['ref'])?>"><input type="hidden" name="source_file" value="<?=hs_e($item['file'])?>"><button class="danger">Delete Image</button></form></div></div></article><?php endforeach;?></div></section><?php endforeach;?></section></main><script>document.querySelector('.menu-toggle')?.addEventListener('click',()=>document.body.classList.toggle('nav-open'));</script></body></html>
