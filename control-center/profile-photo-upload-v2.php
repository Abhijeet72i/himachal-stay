<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$pdo = hs_db();
$admin = hs_require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin-profile.php');
    exit;
}

hs_check_csrf();

try {
    $name = trim((string)($_POST['name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $website = trim((string)($_POST['website'] ?? ''));
    $photoUrl = trim((string)($_POST['photo_url'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new RuntimeException('Enter a valid name and email.');
    }
    if ($website !== '' && !filter_var($website, FILTER_VALIDATE_URL)) {
        throw new RuntimeException('Enter a valid website URL.');
    }
    $isManagedUpload = str_starts_with($photoUrl, '/assets/uploads/admin/');
    if ($photoUrl !== '' && !$isManagedUpload && !filter_var($photoUrl, FILTER_VALIDATE_URL)) {
        throw new RuntimeException('Enter a valid photo URL.');
    }
    if ($photoUrl !== '' && !$isManagedUpload && !in_array(strtolower((string)parse_url($photoUrl, PHP_URL_SCHEME)), ['http', 'https'], true)) {
        throw new RuntimeException('The photo URL must start with http:// or https://.');
    }

    $upload = $_FILES['photo'] ?? null;
    if (is_array($upload) && (int)($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        if ((int)$upload['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('The image upload did not complete. Please try again.');
        }
        if ((int)$upload['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException('The profile image must be smaller than 2 MB.');
        }

        $temporaryPath = (string)$upload['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryPath);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime]) || @getimagesize($temporaryPath) === false) {
            throw new RuntimeException('Choose a valid JPG, PNG, or WebP image.');
        }

        $directory = dirname(__DIR__) . '/assets/uploads/admin';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException('The profile image directory is unavailable.');
        }
        $filename = sprintf('admin-%d-%s.%s', (int)$admin['id'], bin2hex(random_bytes(8)), $allowed[$mime]);
        if (!move_uploaded_file($temporaryPath, $directory . '/' . $filename)) {
            throw new RuntimeException('The server could not save the profile image.');
        }
        $photoUrl = '/assets/uploads/admin/' . $filename;
    }

    $pdo->prepare('UPDATE admins SET name = ?, email = ? WHERE id = ?')->execute([$name, $email, $admin['id']]);
    hs_set_setting('admin_website', $website);
    hs_set_setting('admin_photo_url', $photoUrl);
    $_SESSION['hs_profile_flash'] = 'Admin details and profile photo updated.';
    header('Location: admin-profile.php');
    exit;
} catch (Throwable $exception) {
    header('Location: admin-profile.php?profile_error=' . rawurlencode($exception->getMessage()));
    exit;
}
