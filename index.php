<?php
$url = 'http://lab.vntu.org/api-server/lab8.php?user=student&pass=p@ssw0rd';

$response = file_get_contents($url);

if ($response === false) {
    die('Не вдалося отримати дані з API.');
}

$decoded = json_decode($response, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die('Помилка декодування JSON: ' . json_last_error_msg());
}

// Збираємо записи про людей в один масив
$people = [];

if (is_array($decoded)) {
    // Якщо масив одразу містить записи (асоціативні масиви)
    if (array_is_list($decoded) && !empty($decoded) && is_array($decoded[0])) {
        $people = $decoded;
    } else {
        // Якщо записи вкладені всередині ключів (наприклад, users, data, items тощо)
        foreach ($decoded as $value) {
            if (is_array($value)) {
                if (array_is_list($value)) {
                    foreach ($value as $item) {
                        if (is_array($item)) {
                            $people[] = $item;
                        }
                    }
                } else {
                    $people[] = $value;
                }
            }
        }
    }
}

// Збираємо всі назви колонок для заголовка таблиці
$columns = [];
foreach ($people as $person) {
    foreach ($person as $key => $val) {
        if (!in_array($key, $columns, true)) {
            $columns[] = $key;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №8</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; max-width: 900px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #efefef; }
    </style>
</head>
<body>
    <h2>Дані з REST API</h2>

    <?php if (empty($people)): ?>
        <p>Записів не знайдено. Відповідь сервера:</p>
        <pre><?= htmlspecialchars($response, ENT_QUOTES, 'UTF-8') ?></pre>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= htmlspecialchars((string)$col, ENT_QUOTES, 'UTF-8') ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($people as $person): ?>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <?php
                            $cell = $person[$col] ?? '';
                            if (is_array($cell)) {
                                $cell = json_encode($cell, JSON_UNESCAPED_UNICODE);
                            }
                            ?>
                            <td><?= htmlspecialchars((string)$cell, ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>