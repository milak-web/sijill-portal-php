<?php
require __DIR__ . '/includes/app.php';
if (isset($_SESSION['user_id'])) { redirect('index.php'); }
$errors = [];
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = post_text('username');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    if ($username === '' || $password === '' || strlen($password) > 72) {
        $errors[] = 'أدخل اسم المستخدم وكلمة المرور بشكل صحيح.';
    } else {
        $statement = db()->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
        $statement->execute([$username]);
        $user = $statement->fetch();
        // فحص كلمة المرور المشفّرة المخزّنة دون حفظ كلمة المرور الأصلية.
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];
            unset($_SESSION['csrf']);
            redirect('index.php');
        }
        $errors[] = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
    }
}
page_start('تسجيل الدخول');
?>
<section class="auth-layout">
    <div class="auth-caption"><span class="eyebrow">مساحتك تبدأ هنا</span><h1>كل سجل، له مكان.</h1><p>ادخل إلى دفترك وخلّ بياناتك مرتّبة.</p></div>
    <div class="auth-card"><div class="auth-card-banner"><span class="brand-mark" aria-hidden="true">س</span><div><span class="banner-kicker">مرحبًا بعودتك</span><h2>تسجيل الدخول</h2></div><span class="banner-index" aria-hidden="true">01 /</span></div><div class="auth-card-content">
        <p class="muted">استخدم اسم المستخدم وكلمة المرور لفتح مساحتك.</p>
        <?php if (isset($_GET['registered'])): ?><div class="alert success" role="status">تم إنشاء الحساب. يمكنك تسجيل الدخول الآن.</div><?php endif; ?>
        <?php show_errors($errors); ?>
        <form method="post" action="login.php" class="stack"><?php csrf_field(); ?>
            <div><label for="username">اسم المستخدم</label><input id="username" name="username" value="<?= e($username) ?>" maxlength="50" autocomplete="username" required></div>
            <div><label for="password">كلمة المرور</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
            <button type="submit">تسجيل الدخول <span aria-hidden="true">↗</span></button>
        </form><div class="auth-card-bottom"><span>أول زيارة لك؟</span><a href="register.php">إنشاء حساب جديد ←</a></div>
    </div></div>
    <p class="auth-footnote"><span class="status-dot" aria-hidden="true"></span>حساب مستقل · سجلات محفوظة · وصول سهل</p>
</section>
<?php page_end(); ?>
