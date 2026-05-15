<?php
session_start();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$age = trim($_POST['age'] ?? '');
$start_date = $_POST['start_date'] ?? '';
$course = $_POST['course'] ?? '';
$certificate = isset($_POST['certificate']) ? 'Нужен' : 'Не нужен';
$payment = $_POST['payment'] ?? '';

// Валидация
$errors = [];
if (empty($name)) $errors[] = "Имя не может быть пустым";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Некорректный email";
if (empty($age) || !is_numeric($age) || $age < 10) $errors[] = "Укажите корректный возраст";

if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header("Location: index.php");
    exit();
}

// Сохранение в сессию
$_SESSION['reg_data'] = [
    'name' => htmlspecialchars($name),
    'email' => htmlspecialchars($email),
    'age' => htmlspecialchars($age),
    'start_date' => $start_date,
    'course' => $course,
    'certificate' => $certificate,
    'payment' => $payment
];

$line = implode(";", [$name, $email, $age, $start_date, $course, $certificate, $payment]) . "\n";
file_put_contents("data.txt", $line, FILE_APPEND);

// Штрафное задание
setcookie("reg_name", $name, time() + 3600, "/");
setcookie("reg_email", $email, time() + 3600, "/");
setcookie("reg_age", $age, time() + 3600, "/");
setcookie("reg_course", $course, time() + 3600, "/");

header("Location: index.php");
exit();