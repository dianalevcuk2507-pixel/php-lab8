<?php
// Визначаємо протокол (http чи https), хост (наприклад localhost) і поточну папку скрипта (наприклад /Lab8)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$folder = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/Lab8/preview.php'), '/\\');

// Формуємо повну адресу до скрипта json.php у тій самій папці
$jsonUrl = $scheme . '://' . $host . $folder . '/json.php';

// Пробуємо отримати JSON через file_get_contents()
$jsonText = file_get_contents($jsonUrl);

// Якщо file_get_contents() не спрацював і доступний cURL — використовуємо curl_exec() як запасний варіант
if ($jsonText === false && function_exists('curl_init')) {
    $ch = curl_init($jsonUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $jsonText = curl_exec($ch);
    curl_close($ch);
}

// Перетворюємо JSON-рядок у масив PHP (другий параметр true повертає масиви, а не об'єкти)
$surveys = is_string($jsonText) ? json_decode($jsonText, true) : [];
if (!is_array($surveys)) {
    $surveys = [];
}

// Збираємо унікальні назви питань/ключів з усіх анкет, щоб зробити з них колонки таблиці
$questionKeys = [];
foreach ($surveys as $survey) {
    if (!empty($survey['answers']) && is_array($survey['answers'])) {
        foreach (array_keys($survey['answers']) as $k) {
            if (!in_array($k, $questionKeys, true)) {
                $questionKeys[] = $k;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Бонусне завдання — preview.php</title>
    <style>
        /* Базові стилі сторінки та таблиці */
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; max-width: 1000px; }
        th, td { border: 1px solid #999; padding: 8px 12px; text-align: left; }
        th { background-color: #efefef; }
    </style>
</head>
<body>
    <h2>Відповіді анкет (з json.php)</h2>

    <!-- Якщо масив анкет порожній — виводимо підказку -->
    <?php if (empty($surveys)): ?>
        <p>Записів поки немає. Перевір шлях до файлів 6-ї лабораторної у <code>json.php</code>.</p>
    <?php else: ?>
        <!-- Будуємо HTML-таблицю з отриманих даних -->
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Ім'я</th>
                    <th>Пошта</th>
                    <!-- Динамічні колонки для кожної відповіді/питання -->
                    <?php foreach ($questionKeys as $qKey): ?>
                        <th><?= htmlspecialchars((string)$qKey, ENT_QUOTES, 'UTF-8') ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <!-- Перебираємо кожну анкету та виводимо її в окремий рядок <tr> -->
                <?php foreach ($surveys as $index => $survey): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars((string)($survey['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string)($survey['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        <?php foreach ($questionKeys as $qKey): ?>
                            <?php
                            // Беремо відповідь на поточне питання; якщо це масив — переводимо у JSON-рядок
                            $val = $survey['answers'][$qKey] ?? '';
                            if (is_array($val)) {
                                $val = json_encode($val, JSON_UNESCAPED_UNICODE);
                            }
                            ?>
                            <!-- htmlspecialchars захищає вивід від биття верстки та спецсимволів -->
                            <td><?= htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>