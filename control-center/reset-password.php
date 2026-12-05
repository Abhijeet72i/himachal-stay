<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$hash = hash('sha256', $token);
$stmt = hs_db()->prepare('SELECT r.*,a.email FROM admin_password_resets r JOIN admins a ON a.id=r.admin_id WHERE r.token_hash=? AND r.used_at IS NULL AND r.expires_at>NOW()');
$stmt->execute([$hash]);
$reset = $token !== '' ? $stmt->fetch() : null;
$error = '';
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $reset) {
    hs_check_csrf();
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (strlen($password) < 10) $error = 'Use at least 10 characters.';
    elseif ($password !== $confirm) $error = 'The passwords do not match.';
    else {
        $pdo = hs_db();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$reset['admin_id']]);
        $pdo->prepare('UPDATE admin_password_resets SET used_at=NOW() WHERE id=?')->execute([$reset['id']]);
        $pdo->commit();
        $success = true;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Reset Password | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/account-security.css"><link rel=" stylesheet\ href=\/assets/css/admin-brevo-theme-v1.css?v=20260713-05\></head><body class="auth-page"><main class="auth-card"><div class="auth-brand"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><div><strong>Himachal Stay</strong><small>Secure password reset</small></div></div><h1>Set a new password</h1><?php if($success):?><div class="alert success">Password updated successfully.</div><a class="forgot-link" href="index.php">Sign in now</a><?php elseif(!$reset):?><div class="alert error">This reset link is invalid or has expired.</div><a class="forgot-link" href="forgot-password.php">Request another link</a><?php else:?><?php if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="token" value="<?=hs_e($token)?>"><label>New password<input type="password" name="password" minlength="10" autocomplete="new-password" required></label><label>Confirm password<input type="password" name="confirm_password" minlength="10" autocomplete="new-password" required></label><button>Update password</button></form><?php endif;?></main></body></html>
