<?php
declare(strict_types=1);
require __DIR__ . '/_init.php';
require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'أرسلي النموذج باستخدام POST.'], 405);
}

$input = readJsonInput();
if ($input === []) {
    $input = $_POST;
}

$name = trim((string)($input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$subject = trim((string)($input['subject'] ?? ''));
$message = trim((string)($input['message'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) > 100) {
    $errors['name'] = 'الاسم مطلوب ويجب ألا يتجاوز 100 حرف.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
    $errors['email'] = 'أدخلي بريداً إلكترونياً صحيحاً.';
}
if ($subject === '' || mb_strlen($subject) > 200) {
    $errors['subject'] = 'الموضوع مطلوب ويجب ألا يتجاوز 200 حرف.';
}
if ($message === '' || mb_strlen($message) > 5000) {
    $errors['message'] = 'الرسالة مطلوبة ويجب ألا تتجاوز 5000 حرف.';
}
if ($errors) {
    jsonResponse(['error' => 'تحققي من الحقول المدخلة.', 'fields' => $errors], 422);
}

$stmt = $pdo->prepare(
    'INSERT INTO contact_messages (name, email, subject, message)
     VALUES (:name, :email, :subject, :message)'
);
$stmt->execute([
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
]);

jsonResponse(['message' => 'تم استلام رسالتك بنجاح.'], 201);
