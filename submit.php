<?php
require_once __DIR__ . '/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Дозволено лише надсилання форми методом POST.');
}
$name = clean_input('name');
$email = clean_input('email');
$questions = [
    'Питання 1. Частота використання ШІ' => clean_input('q1'),
    'Питання 2. Мета використання ШІ' => clean_input('q2'),
    'Питання 3. Корисність ШІ' => clean_input('q3'),
    'Питання 4. Перевірка інформації' => clean_input('q4'),
    'Питання 5. Власна думка' => clean_input('q5')
];
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Перевірте ім’я та правильність email.');
}
foreach ($questions as $answer) {
    if ($answer === '') {
        http_response_code(400);
        exit('Будь ласка, дайте відповідь на всі питання.');
    }
}
$submittedAt = new DateTimeImmutable('now', new DateTimeZone('Europe/Kyiv'));
$record = [
    'name' => $name, 'email' => $email, 'answers' => $questions,
    'submitted_at' => $submittedAt->format('Y-m-d H:i:s'), 'timezone' => 'Europe/Kyiv'
];
$directory = __DIR__ . '/survey';
if (!is_dir($directory) && !mkdir($directory, 0755, true)) {
    http_response_code(500);
    exit('Не вдалося створити папку для збереження відповідей.');
}
$filename = 'response_' . $submittedAt->format('Y-m-d_H-i-s_u') . '.json';
$path = $directory . DIRECTORY_SEPARATOR . $filename;
$json = json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($json === false || file_put_contents($path, $json . PHP_EOL, LOCK_EX) === false) {
    http_response_code(500);
    exit('Не вдалося зберегти відповідь. Перевірте права доступу до папки survey.');
}
?>
<!DOCTYPE html><html lang="uk"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Відповідь прийнято</title>
<link rel="stylesheet" href="style.css"></head><body><main class="container result">
<p class="eyebrow">Опитування завершено</p><h1>Дякуємо за участь, <?= e($name) ?>!</h1>
<p>Ваші відповіді успішно збережено.</p>
<p><strong>Дата та час заповнення:</strong> <?= e($submittedAt->format('d.m.Y H:i:s')) ?> (за київським часом)</p>
<a class="back" href="index.php">Повернутися до анкети</a></main></body></html>
