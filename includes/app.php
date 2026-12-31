<?php
declare(strict_types=1);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
// جلسة مستقلة حتى يمكن تشغيل المشروعين على الجهاز نفسه.
session_name('SIJILLSESSID');
session_start();
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path, true, 303);
    exit;
}

function db(): PDO
{
    static $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $config = require __DIR__ . '/../config.php';
    try {
        $pdo = new PDO(
            'mysql:host=' . $config['host'] . ';port=' . $config['port'] . ';dbname=' . $config['database'] . ';charset=utf8mb4',
            $config['username'], $config['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
        return $pdo;
    } catch (PDOException $error) {
        error_log('Database connection failed: ' . $error->getMessage());
        http_response_code(503);
        page_start('تعذّر الاتصال');
        echo '<section class="card narrow"><h1>تعذّر الاتصال بقاعدة البيانات</h1><p>شغّل MySQL، واستورد ملف database.sql، ثم راجع الإعدادات في config.php حسب دليل التشغيل.</p><a class="button" href="login.php">المحاولة مجددًا</a></section>';
        page_end();
        exit;
    }
}

function require_login(): void
{
    if (!isset($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function csrf_field(): void
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    echo '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function check_csrf(): void
{
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token) || $token === '') {
        http_response_code(403);
        page_start('انتهت صلاحية النموذج');
        echo '<section class="card narrow"><h1>انتهت صلاحية النموذج</h1><p>ارجع إلى الصفحة وافتح النموذج مجددًا ثم أعد المحاولة.</p><a href="index.php">العودة للرئيسية</a></section>';
        page_end();
        exit;
    }
}

function post_text(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function text_length(string $text): int
{
    return preg_match_all('/./us', $text) ?: 0;
}

function page_start(string $title, string $active = ''): void
{
    ?>
    <!doctype html>
    <html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($title) ?> | سِجلّ</title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body class="<?= isset($_SESSION['user_id']) ? 'dashboard-body' : 'auth-body' ?>">
    <?php if (isset($_SESSION['user_id'])): ?>
        <aside class="sidebar">
            <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">س</span><span>سِجلّ<small>دفترك الرقمي</small></span></a>
            <span class="sidebar-label">القائمة الرئيسية</span>
            <nav aria-label="القائمة الرئيسية">
                <a <?= $active === 'send' ? 'aria-current="page"' : '' ?> href="index.php"><span class="nav-symbol" aria-hidden="true">＋</span>إضافة سجل<span class="nav-number">01</span></a>
                <a <?= $active === 'records' ? 'aria-current="page"' : '' ?> href="receive_data.php"><span class="nav-symbol" aria-hidden="true">▤</span>أرشيف البيانات<span class="nav-number">02</span></a>
            </nav>
            <div class="sidebar-note"><span class="status-dot" aria-hidden="true"></span>مساحتك الخاصة<p>أضف بياناتك واحتفظ بها للرجوع إليها في أي وقت.</p></div>
            <div class="account-panel"><span class="avatar" aria-hidden="true">●</span><div><small>الحساب الحالي</small><strong><?= e($_SESSION['username']) ?></strong></div></div>
            <form action="logout.php" method="post" class="logout-form"><?php csrf_field(); ?><button class="logout" type="submit">تسجيل الخروج <span aria-hidden="true">↗</span></button></form>
        </aside>
        <div class="app-shell"><header class="topbar"><span>مساحة الطالب <span class="crumb-divider">/</span> <?= e($title) ?></span><span class="topbar-tag">سِجلّ · إدارة البيانات</span></header>
    <?php else: ?>
        <header class="auth-topbar"><a href="login.php" class="auth-wordmark">سِجلّ<span>SIJILL</span></a><span>دفتر بياناتك الرقمي</span></header>
        <div class="app-shell">
    <?php endif; ?>
    <main class="container">
    <?php
}

function page_end(): void
{
    echo '</main><footer>سِجلّ <span> / </span> مساحة صغيرة لبياناتك</footer></div></body></html>';
}

function show_errors(array $errors): void
{
    if ($errors) {
        echo '<div class="alert error" role="alert"><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
    }
}
