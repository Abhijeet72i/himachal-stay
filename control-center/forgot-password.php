<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/payment-workflow.php';
require_once __DIR__ . '/../app/smtp-mailer.php';

$sent = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid admin email address.';
    } else {
        $stmt = hs_db()->prepare('SELECT id,name,email FROM admins WHERE email=?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();
        if ($admin) {
            $token = bin2hex(random_bytes(32));
            $hash = hash('sha256', $token);
            hs_db()->prepare('DELETE FROM admin_password_resets WHERE admin_id=? OR expires_at<NOW()')->execute([$admin['id']]);
            hs_db()->prepare('INSERT INTO admin_password_resets (admin_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(NOW(),INTERVAL 30 MINUTE))')->execute([$admin['id'],$hash]);
            $url = hs_public_base_url() . '/control-center/reset-password.php?token=' . rawurlencode($token);
            $html = '<div style="font-family:Arial;max-width:620px;margin:auto"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" width="190" alt="Himachal Stay"><h2>Reset your admin password</h2><p>Hello ' . hs_e($admin['name']) . ',</p><p>This link expires in 30 minutes.</p><p><a href="' . hs_e($url) . '" style="display:inline-block;padding:12px 18px;background:#1d6b48;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold">Reset password</a></p><p>If you did not request this, ignore the email.</p></div>';
            try {
                hs_smtp_send($admin['email'], 'Reset your Himachal Stay admin password', $html, hs_setting('email_from', 'info@himachalstay.in'));
            } catch (Throwable $exception) {
                $error = 'The reset link was created, but email delivery failed. Check SMTP settings.';
            }
        }
        if ($error === '') $sent = true;
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Forgot Password | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/account-security.css"><link rel=" stylesheet\ href=\/assets/css/admin-brevo-theme-v1.css?v=20260713-05\></head><body class="auth-page"><main class="auth-card"><div class="auth-brand"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><div><strong>Himachal Stay</strong><small>Password recovery</small></div></div><h1>Forgot password</h1><p>Enter the admin email. A secure link valid for 30 minutes will be sent if the account exists.</p><?php if($sent):?><div class="alert success">If this email belongs to an admin, the reset link has been sent.</div><?php elseif($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?><form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><label>Admin email<input type="email" name="email" value="info@himachalstay.in" required></label><button>Send reset link</button></form><a class="forgot-link" href="index.php">Back to sign in</a></main></body></html>
