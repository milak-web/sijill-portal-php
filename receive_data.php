<?php
require __DIR__ . '/includes/app.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$record = null;
if ($id && $id > 0) {
    $statement = db()->prepare('SELECT id, username, tel, email, created_at FROM stel WHERE id = ? AND user_id = ?');
    $statement->execute([$id, $_SESSION['user_id']]);
    $record = $statement->fetch();
    if (!$record) { http_response_code(404); }
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$statement = db()->prepare('SELECT COUNT(*) FROM stel WHERE user_id = ?');
$statement->execute([$_SESSION['user_id']]);
$total = (int) $statement->fetchColumn();
$pages = max(1, (int) ceil($total / 20));
$page = min($page, $pages);
$offset = ($page - 1) * 20;
$statement = db()->prepare('SELECT id, username, tel, email, created_at FROM stel WHERE user_id = ? ORDER BY id DESC LIMIT 20 OFFSET ' . $offset);
$statement->execute([$_SESSION['user_id']]);
$records = $statement->fetchAll();
$justSaved = $record && ($_SESSION['saved_id'] ?? null) === (int) $record['id'];
unset($_SESSION['saved_id']);
page_start('البيانات المستلمة', 'records');
?>
<div class="page-heading"><div><span class="eyebrow">دفترك المحفوظ / 02</span><h1>أرشيف البيانات</h1><p class="muted">سجلاتك مرتّبة من الأحدث إلى الأقدم.</p></div><a class="button" href="index.php">＋ إضافة سجل جديد</a></div>
<?php if ($record): ?>
<section class="receipt"><div class="receipt-heading"><span class="receipt-check" aria-hidden="true"><?= $justSaved ? '✓' : '▤' ?></span><div><span class="eyebrow"><?= $justSaved ? 'تم الحفظ بنجاح' : 'تفاصيل السجل' ?></span><h2><?= $justSaved ? 'تم استلام بياناتك' : 'السجل رقم ' . e($record['id']) ?></h2></div></div><dl class="receipt-grid"><div><dt>الاسم</dt><dd><?= e($record['username']) ?></dd></div><div><dt>رقم الهاتف</dt><dd><bdi><?= e($record['tel']) ?></bdi></dd></div><div><dt>البريد الإلكتروني</dt><dd><bdi><?= e($record['email']) ?></bdi></dd></div></dl></section>
<?php elseif ($id): ?><div class="alert error" role="alert">السجل غير موجود أو غير متاح لهذا الحساب.</div><?php endif; ?>
<section class="archive"><div class="archive-heading"><h2>السجلات المحفوظة <span class="count"><?= $total ?> سجل</span></h2><span>عرض البطاقات <span aria-hidden="true">▦</span></span></div>
<?php if (!$records): ?><div class="empty-state"><span class="empty-icon" aria-hidden="true">▤</span><h2>لا توجد بيانات بعد</h2><p class="muted">دفترك ينتظر أول سجل. أضف بياناتك لتظهر هنا.</p><a class="button" href="index.php">إرسال أول سجل</a></div>
<?php else: ?><div class="record-grid">
<?php foreach ($records as $row): ?><article class="record-card"><div class="record-card-top"><span class="record-id">سجل / <?= e($row['id']) ?></span><span class="record-symbol" aria-hidden="true">▤</span></div><h3><?= e($row['username']) ?></h3><dl><div><dt>الهاتف</dt><dd><bdi><?= e($row['tel']) ?></bdi></dd></div><div><dt>البريد الإلكتروني</dt><dd><bdi><?= e($row['email']) ?></bdi></dd></div></dl><div class="record-card-bottom"><time><?= e($row['created_at']) ?></time><a href="receive_data.php?id=<?= e($row['id']) ?>" aria-label="عرض السجل رقم <?= e($row['id']) ?>">عرض ←</a></div></article><?php endforeach; ?>
</div><nav class="pagination" aria-label="صفحات الأرشيف"><span>صفحة <?= $page ?> من <?= $pages ?></span><div><?php if ($page > 1): ?><a href="receive_data.php?page=<?= $page - 1 ?>">السابق</a><?php endif; ?> <?php if ($page < $pages): ?><a href="receive_data.php?page=<?= $page + 1 ?>">التالي</a><?php endif; ?></div></nav><?php endif; ?></section>
<?php page_end(); ?>
