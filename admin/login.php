<?php
declare(strict_types=1);
session_start();
if (!empty($_SESSION['raika_admin'])) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string)($_POST['csrf'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', $token)) {
        $error = 'درخواست نامعتبر است؛ صفحه را دوباره بارگذاری کنید.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $expectedUser = getenv('RAIKA_ADMIN_USER') ?: '';
        $hash = getenv('RAIKA_ADMIN_PASSWORD_HASH') ?: '';
        if ($expectedUser !== '' && $hash !== '' && hash_equals($expectedUser, $username) && password_verify($password, $hash)) {
            session_regenerate_id(true);
            $_SESSION['raika_admin'] = $username;
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
            header('Location: index.php'); exit;
        }
        $error = 'نام کاربری یا رمز عبور صحیح نیست.';
    }
}
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(32));
?><!doctype html><html lang="fa" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>ورود مدیریت رایکا</title>
<style>body{margin:0;background:#101116;color:#f5f5f5;font-family:Tahoma,Arial;display:grid;place-items:center;min-height:100vh}.box{width:min(90%,390px);background:#1b1b22;border:1px solid #38383f;border-radius:20px;padding:28px;box-sizing:border-box}h1{color:#f3f000;font-size:23px}label{display:block;margin:15px 0}input{width:100%;box-sizing:border-box;padding:13px;border-radius:9px;border:1px solid #444;background:#101116;color:white;margin-top:8px}button{width:100%;padding:13px;background:#f3f000;border:0;border-radius:9px;font-weight:bold;cursor:pointer}.error{color:#ff8585}</style>
<div class="box"><h1>رایکا | پنل مدیریت</h1><p>برای ورود، اطلاعات مدیر را وارد کنید.</p><?php if($error): ?><p class="error"><?=htmlspecialchars($error, ENT_QUOTES, 'UTF-8')?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8')?>"><label>نام کاربری<input name="username" autocomplete="username" required></label><label>رمز عبور<input type="password" name="password" autocomplete="current-password" required></label><button>ورود امن</button></form></div></html>