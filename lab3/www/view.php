<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все данные</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 30px auto; padding: 0 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 14px; }
        th { background: #f5f5f5; }
    </style>
</head>
<body>
    <h2>📂 Все сохранённые данные:</h2>
    <a href="index.php">← На главную</a>
    <?php
    if(file_exists("data.txt") && filesize("data.txt") > 0){
        $lines = file("data.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if(!empty($lines)){
            echo "<table>";
            echo "<tr><th>Имя</th><th>Email</th><th>Возраст</th><th>Дата начала</th><th>Курс</th><th>Сертификат</th><th>Оплата</th></tr>";
            foreach($lines as $line){
                $fields = explode(";", $line);
                if(count($fields) >= 7){
                    echo "<tr>";
                    foreach($fields as $field){
                        echo "<td>" . htmlspecialchars($field) . "</td>";
                    }
                    echo "</tr>";
                }
            }
            echo "</table>";
        } else {
            echo "<p>Файл пуст.</p>";
        }
    } else {
        echo "<p>Данных пока нет. Заполните форму.</p>";
    }
    ?>
</body>
</html>