<?php
require __DIR__ . '/includes/app.php';
require_login();
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old_input']);
$statement = db()->prepare('SELECT COUNT(*) FROM stel WHERE user_id = ?');
$statement->execute([$_SESSION['user_id']]);
$recordCount = (int) $statement->fetchColumn();
page_start('إرسال البيانات', 'send');
?>
<div class="page-heading"><div><span class="eyebrow">إضافة جديدة / 01</span><h1>إرسال البيانات</h1><p class="muted">ثلاث خانات، وسجل جديد في دفترك.</p></div><div class="summary-chip"><strong><?= $recordCount ?></strong><span>سجل في أرشيفك</span></div></div>
<section class="entry-board"><div class="board-heading"><div><span class="sheet-label">نموذج إدخال البيانات</span><h2>اكتب التفاصيل هنا.</h2></div><span class="required-label">* جميع الحقول مطلوبة</span></div>
<?php show_errors($errors); ?>
<form action="insert_data.php" method="post" class="entry-form"><?php csrf_field(); ?>
    <div class="field-row"><span class="field-number" aria-hidden="true">01</span><div class="field-copy"><label for="username">الاسم</label><small>اسم صاحب البيانات</small></div><div class="field-control"><input id="username" name="username" value="<?= e($old['username'] ?? '') ?>" maxlength="100" autocomplete="name" placeholder="مثال: محمد أحمد" required></div></div>
    <div class="field-row"><span class="field-number" aria-hidden="true">02</span><div class="field-copy"><label for="tel">رقم الهاتف</label><small>مع رمز الدولة أو بدونه</small></div><div class="field-control"><input id="tel" name="tel" type="tel" dir="ltr" value="<?= e($old['tel'] ?? '') ?>" maxlength="25" autocomplete="tel" placeholder="+218 91 123 4567" required></div></div>
    <div class="field-row"><span class="field-number" aria-hidden="true">03</span><div class="field-copy"><label for="email">البريد الإلكتروني</label><small>عنوان البريد للتواصل</small></div><div class="field-control"><input id="email" name="email" type="email" dir="ltr" value="<?= e($old['email'] ?? '') ?>" maxlength="254" autocomplete="email" placeholder="hello@example.com" required></div></div>
    <div class="entry-actions"><p><span class="status-dot" aria-hidden="true"></span>سيُحفظ السجل في حسابك بعد الإرسال.</p><button type="submit">إرسال وحفظ البيانات <span aria-hidden="true">↗</span></button></div>
</form></section>
<div class="after-form"><div><span class="after-icon" aria-hidden="true">▤</span><div><h2>تبحث عن سجل سابق؟</h2><p>كل ما أرسلته موجود في أرشيفك.</p></div></div><a href="receive_data.php">فتح أرشيف البيانات ←</a></div>
<?php page_end(); ?>
