<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
$admin = hs_require_admin();
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $stmt = hs_db()->prepare('SELECT password_hash FROM admins WHERE id=?');
    $stmt->execute([$admin['id']]);
    $hash = (string)$stmt->fetchColumn();
    $current = (string)($_POST['current_password'] ?? '');
    $password = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (!password_verify($current, $hash)) $error = 'Current password is incorrect.';
    elseif (strlen($password) < 10) $error = 'Use at least 10 characters for the new password.';
    elseif ($password !== $confirm) $error = 'The new passwords do not match.';
    else {
        hs_db()->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$admin['id']]);
        $success = 'Password changed successfully.';
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Change Password | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/admin-clean-ui.css"><link rel="stylesheet" href="/assets/css/account-security.css"></head><body class="admin-page"><aside class="sidebar"><a class="admin-logo" href="index.php"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><div><strong>Himachal Stay</strong><small>Control Center</small></div></a><nav><a href="index.php">Overview</a><a href="admin-profile.php">Admin Details</a><a class="active" href="change-password.php">Change Password</a></nav><div class="sidebar-user"><strong><?=hs_e($admin['name'])?></strong><small><?=hs_e($admin['email'])?></small><a href="logout.php">Sign out</a></div></aside><main class="admin-main"><header class="admin-header"><div><h1>Change password</h1><p>Update the password for your private control center.</p></div></header><?php if($success):?><div class="alert success"><?=hs_e($success)?></div><?php endif;if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><section class="panel password-panel"><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label><label>New password<input type="password" name="new_password" minlength="10" autocomplete="new-password" required></label><label>Confirm new password<input type="password" name="confirm_password" minlength="10" autocomplete="new-password" required></label><button>Change password</button></form></section></main></body></html>
