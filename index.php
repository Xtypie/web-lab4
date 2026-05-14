<?php
session_start();
require_once 'ApiClient.php';
require_once 'UserInfo.php';

$apiUrl = 'https://api.github.com/topics';
$cacheFile = 'api_cache.json';
$cacheTtl = 300; // 5 минут

// Штрафное задание
if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheTtl)) {
    $cached = json_decode(file_get_contents($cacheFile), true);
    $_SESSION['api_data'] = $cached;
} else {
    $api = new ApiClient();
    $apiData = $api->request($apiUrl);
    
    if (!isset($apiData['error'])) {
        file_put_contents($cacheFile, json_encode($apiData, JSON_UNESCAPED_UNICODE));
    }
    $_SESSION['api_data'] = $apiData;
}

$userInfo = UserInfo::getInfo();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №4</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 20px; color: #333; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 8px; margin-bottom: 20px; background: #fafafa; }
        h2 { margin-top: 0; }
        .error { color: #d32f2f; background: #fdecea; padding: 10px; border-radius: 4px; }
        .success { color: #2e7d32; background: #e8f5e9; padding: 10px; border-radius: 4px; }
        pre { background: #f4f4f4; padding: 15px; border-radius: 4px; overflow-x: auto; }
        button { padding: 10px 16px; cursor: pointer; background: #1976d2; color: #fff; border: none; border-radius: 4px; }
        button:disabled { background: #b0bec5; cursor: not-allowed; }
        input { padding: 8px; margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Интеграция внешнего API и работа с данными</h1>

    <div class="card">
        <h2>Форма регистрации на курс</h2>
        <form action="save.php" method="POST">
            <input type="text" name="name" placeholder="Ваше имя" required>
            <input type="email" name="email" placeholder="Email" required>
            <button type="submit">Отправить</button>
        </form>
        <?php if (isset($_COOKIE['last_submission'])): ?>
            <p class="success" style="margin-top: 10px;">✅ Последняя отправка формы: <?= htmlspecialchars($_COOKIE['last_submission']) ?></p>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Информация о пользователе</h2>
        <?php foreach ($userInfo as $key => $val): ?>
            <p><strong><?= htmlspecialchars($key) ?>:</strong> <?= htmlspecialchars($val) ?></p>
        <?php endforeach; ?>
    </div>

    <div class="card">
        <h2>Темы IT курсов (GitHub API)</h2>
        <button id="refreshBtn"> Обновить данные</button>
        <div id="apiOutput" style="margin-top: 15px;">
            <?php if (isset($_SESSION['api_data'])): ?>
                <?php if (isset($_SESSION['api_data']['error'])): ?>
                    <div class="error">⚠️ Ошибка при запросе к API: <?= htmlspecialchars($_SESSION['api_data']['error']) ?></div>
                <?php else: ?>
                    <pre><?= htmlspecialchars(json_encode($_SESSION['api_data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('refreshBtn').addEventListener('click', async () => {
            const btn = document.getElementById('refreshBtn');
            const output = document.getElementById('apiOutput');
            
            btn.disabled = true;
            btn.textContent = ' Загрузка...';

            try {
                const response = await fetch('api_fetch.php?nocache=' + Date.now());
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                
                const data = await response.json();

                if (data.error) {
                    output.innerHTML = `<div class="error"> Ошибка API: ${data.error}</div>`;
                } else {
                    output.innerHTML = `<pre>${JSON.stringify(data, null, 2)}</pre>`;
                }
            } catch (err) {
                output.innerHTML = `<div class="error"> Ошибка сети или сервера: ${err.message}</div>`;
            } finally {
                btn.disabled = false;
                btn.textContent = ' Обновить данные';
            }
        });
    </script>
</body>
</html>