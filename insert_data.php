<?php
require __DIR__ . '/includes/app.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('index.php'); }
check_csrf();
// استقبال الحقول من واجهة الإرسال باستخدام POST، كما في مثال المحاضرة.
$name = post_text('username');
$tel = post_text('tel');
$email = post_text('email');
$errors = [];
if ($name === '' || text_length($name) > 100 || !preg_match('//u', $name)) { $errors[] = 'أدخل اسمًا صحيحًا لا يتجاوز 100 حرف.'; }
if (!preg_match('/\A\+?[0-9 ()-]{7,25}\z/', $tel) || strlen(preg_replace('/\D/', '', $tel)) < 7) {
    $errors[] = 'أدخل رقم هاتف صحيحًا من 7 إلى 25 خانة، باستخدام الأرقام 0–9.';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'أدخل بريدًا إلكترونيًا صحيحًا.'; }
if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['old_input'] = ['username' => $name, 'tel' => $tel, 'email' => $email];
    redirect('index.php');
}
try {
    // الاستعلام المجهّز يفصل القيم المدخلة عن نص SQL.
    $statement = db()->prepare('INSERT INTO stel (user_id, username, tel, email) VALUES (?, ?, ?, ?)');
    $statement->execute([$_SESSION['user_id'], $name, $tel, $email]);
    $id = db()->lastInsertId();
    $_SESSION['saved_id'] = (int) $id;
    // إعادة التوجيه تمنع تكرار الإرسال عند تحديث صفحة الاستقبال.
    redirect('receive_data.php?id=' . $id);
} catch (PDOException $error) {
    error_log($error->getMessage());
    $_SESSION['form_errors'] = ['تعذّر حفظ البيانات. أعد المحاولة.'];
    $_SESSION['old_input'] = ['username' => $name, 'tel' => $tel, 'email' => $email];
    redirect('index.php');
}
