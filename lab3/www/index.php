<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная - Лабораторная 3</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 20px; }
        .error { color: #d32f2f; background: #fdecea; padding: 12px; border-radius: 6px; margin-bottom: 15px; }
        .session-box { background: #e8f5e9; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
        .cookie-box { background: #e3f2fd; padding: 15px; border-radius: 6px; margin-bottom: 15px; }
        ul { margin: 5px 0; padding-left: 20px; }
    </style>
</head>
<body>
    <h1>Лабораторная работа №3</h1>
    <a href="form.html">Заполнить форму</a> | 
    <a href="view.php">Посмотреть все данные</a>

    <?php if(isset($_SESSION['errors'])): ?>
        <div class="error">
            <h3>⚠️ Ошибки:</h3>
            <ul>
                <?php foreach($_SESSION['errors'] as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['reg_data'])): ?>
        <div class="session-box">
            <h3>📦 Данные из сессии (последняя заявка):</h3>
            <ul>
                <?php foreach($_SESSION['reg_data'] as $key => $val): ?>
                    <li><strong><?= ucfirst($key) ?>:</strong> <?= $val ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Штрафное задание -->
    <?php if(isset($_COOKIE['reg_name']) || isset($_COOKIE['reg_age'])): ?>
        <div class="cookie-box">
            <h3> Данные из cookies:</h3>
            <ul>
                <li><strong>Имя:</strong> <?= htmlspecialchars($_COOKIE['reg_name'] ?? '-') ?></li>
                <li><strong>Email:</strong> <?= htmlspecialchars($_COOKIE['reg_email'] ?? '-') ?></li>
                <li><strong>Возраст:</strong> <?= htmlspecialchars($_COOKIE['reg_age'] ?? '-') ?></li>
                <li><strong>Курс:</strong> <?= htmlspecialchars($_COOKIE['reg_course'] ?? '-') ?></li>
            </ul>
        </div>
    <?php endif; ?>
</body>
</html>