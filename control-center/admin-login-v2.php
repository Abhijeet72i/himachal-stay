<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/bootstrap.php';

$pdo = hs_db();
$adminCount = (int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    hs_check_csrf();
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'setup' && $adminCount === 0) {
        $name = trim((string)($_POST['name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
            $error = 'Enter a valid name, email, and a password of at least 10 characters.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO admins (name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['hs_admin_id'] = (int)$pdo->lastInsertId();
            header('Location: index.php');
            exit;
        }
    } elseif ($action === 'login' && $adminCount > 0) {
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE email=?');
        $stmt->execute([$email]);
        $found = $stmt->fetch();
        if ($found && password_verify((string)($_POST['password'] ?? ''), $found['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['hs_admin_id'] = (int)$found['id'];
            $pdo->prepare('UPDATE admins SET last_login_at=NOW() WHERE id=?')->execute([$found['id']]);
            header('Location: index.php');
            exit;
        }
        usleep(400000);
        $error = 'The email address or password is incorrect.';
    }
}

$isSetup = $adminCount === 0;
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?=$isSetup?'Create Admin':'Admin Login'?> | Himachal Stay</title><link rel="stylesheet" href="assets/admin.css"><link rel="stylesheet" href="/assets/css/account-security.css"><link rel=" stylesheet\ href=\/assets/css/admin-brevo-theme-v1.css?v=20260713-05\></head>
<body class="auth-page"><main class="auth-card"><div class="auth-brand"><img src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png" alt="Himachal Stay"><div><strong>Himachal Stay</strong><small>Private Control Center</small></div></div>
<h1><?=$isSetup?'Create your admin account':'Welcome back, Vikesh'?></h1><p><?=$isSetup?'Create a strong password for this private control center.':'Sign in to manage leads, bookings, payments, plans, and rentals.'?></p>
<?php if($error):?><div class="alert error"><?=hs_e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf" value="<?=hs_csrf()?>"><input type="hidden" name="action" value="<?=$isSetup?'setup':'login'?>"><?php if($isSetup):?><label>Your name<input name="name" value="Vikesh Verma" required></label><?php endif;?><label>Admin email<input type="email" name="email" value="info@himachalstay.in" autocomplete="username" required></label><label>Password<input type="password" name="password" minlength="10" autocomplete="<?=$isSetup?'new-password':'current-password'?>" required></label><button><?=$isSetup?'Create secure account':'Sign in'?></button></form>
<?php if(!$isSetup):?><a class="forgot-link" href="forgot-password.php">Forgot password?</a><?php endif;?><small class="private-note">Private administration area · Search engines blocked</small></main></body></html>
