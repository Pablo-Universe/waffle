<?php
require_once __DIR__ . '/functions.php';
$pageTitle = 'Опитування: штучний інтелект у навчанні';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title><link rel="stylesheet" href="style.css">
</head>
<body><main class="container">
<header><p class="eyebrow">Лабораторна робота №6</p><h1><?= e($pageTitle) ?></h1>
<p class="intro">Поділіться досвідом використання інструментів штучного інтелекту під час навчання.</p></header>
<form action="submit.php" method="POST">
<label for="name">Ім’я респондента</label><input id="name" name="name" type="text" maxlength="100" required>
<label for="email">Email респондента</label><input id="email" name="email" type="email" maxlength="150" required>
<fieldset><legend>1. Як часто ви використовуєте інструменти штучного інтелекту?</legend>
<label class="option"><input type="radio" name="q1" value="Щодня" required> Щодня</label>
<label class="option"><input type="radio" name="q1" value="Кілька разів на тиждень"> Кілька разів на тиждень</label>
<label class="option"><input type="radio" name="q1" value="Рідко"> Рідко</label>
<label class="option"><input type="radio" name="q1" value="Не використовую"> Не використовую</label></fieldset>
<fieldset><legend>2. Для чого найчастіше використовуєте ШІ?</legend>
<label class="option"><input type="radio" name="q2" value="Пояснення навчального матеріалу" required> Пояснення навчального матеріалу</label>
<label class="option"><input type="radio" name="q2" value="Написання та перевірка коду"> Написання та перевірка коду</label>
<label class="option"><input type="radio" name="q2" value="Підготовка текстів і презентацій"> Підготовка текстів і презентацій</label>
<label class="option"><input type="radio" name="q2" value="Інше"> Інше</label></fieldset>
<fieldset><legend>3. Наскільки корисним є ШІ для вашого навчання?</legend>
<label class="option"><input type="radio" name="q3" value="Дуже корисний" required> Дуже корисний</label>
<label class="option"><input type="radio" name="q3" value="Скоріше корисний"> Скоріше корисний</label>
<label class="option"><input type="radio" name="q3" value="Майже не допомагає"> Майже не допомагає</label>
<label class="option"><input type="radio" name="q3" value="Не можу оцінити"> Не можу оцінити</label></fieldset>
<fieldset><legend>4. Чи перевіряєте ви інформацію, яку надає ШІ?</legend>
<label class="option"><input type="radio" name="q4" value="Завжди" required> Завжди</label>
<label class="option"><input type="radio" name="q4" value="Іноді"> Іноді</label>
<label class="option"><input type="radio" name="q4" value="Майже ніколи"> Майже ніколи</label></fieldset>
<label for="q5">5. Яку головну перевагу або недолік ШІ в навчанні ви можете назвати?</label>
<textarea id="q5" name="q5" rows="4" maxlength="1000" required></textarea>
<button type="submit">Надіслати відповіді</button></form>
<footer>Дані анкети зберігаються у форматі JSON у папці survey.</footer>
</main></body></html>
