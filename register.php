<?php
require __DIR__ . '/includes/app.php';
if (isset($_SESSION['user_id'])) { redirect('index.php'); }
$errors = [];
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = post_text('username');
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmation = isset($_POST['confirmation']) && is_string($_POST['confirmation']) ? $_POST['confirmation'] : '';
    if (!preg_match('/\A[\p{L}\p{N}_]{3,50}\z/u', $username)) {
        $errors[] = 'اسم المستخدم: من 3 إلى 50 حرفًا أو رقمًا أو شرطة سفلية، دون مسافات.';
    }
    if (text_length($password) < 8 || strlen($password) > 72) {
        $errors[] = 'كلمة المرور لا تقل عن 8 أحرف ولا تتجاوز 72 بايت (الحرف العربي قد يشغل أكثر من بايت).';
    }
    if ($password !== $confirmation) { $errors[] = 'تأكيد كلمة المرور غير مطابق.'; }
    if (!$errors) {
        try {
            $statement = db()->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
            $statement->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            redirect('login.php?registered=1');
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'اسم المستخدم مستخدم بالفعل. اختر اسمًا آخر.';
            } else {
                error_log($error->getMessage());
                $errors[] = 'تعذّر إنشاء الحساب. حاول مجددًا.';
            }
        }
    }
}
page_start('إنشاء حساب');
?>
<section class="auth-layout register-layout"><div class="auth-caption"><span class="eyebrow">صفحة جديدة</span><h1>ابدأ دفترك الخاص.</h1><p>أنشئ حسابًا لتضيف سجلاتك وتعود إليها لاحقًا.</p></div><div class="auth-card"><div class="auth-card-banner"><span class="brand-mark" aria-hidden="true">س</span><div><span class="banner-kicker">أهلًا بك في سِجلّ</span><h2>إنشاء حساب جديد</h2></div><span class="banner-index" aria-hidden="true">＋</span></div><div class="auth-card-content">
<?php show_errors($errors); ?>
<form method="post" action="register.php" class="stack"><?php csrf_field(); ?>
    <div><label for="username">اسم المستخدم</label><input id="username" name="username" value="<?= e($username) ?>" minlength="3" maxlength="50" autocomplete="username" required><small>حروف أو أرقام أو _، دون مسافات.</small></div>
    <div><label for="password">كلمة المرور</label><input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required><small>8 أحرف على الأقل.</small></div>
    <div><label for="confirmation">تأكيد كلمة المرور</label><input id="confirmation" name="confirmation" type="password" minlength="8" autocomplete="new-password" required></div>
    <button type="submit">إنشاء الحساب <span aria-hidden="true">↗</span></button>
</form><div class="auth-card-bottom"><span>عندك حساب بالفعل؟</span><a href="login.php">تسجيل الدخول ←</a></div></div></div></section>
<?php page_end(); ?>
