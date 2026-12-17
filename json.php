<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

// Шлях до responses.txt із 6-ї лабораторної (за потреби скоригуй під розташування папки lab8)
$candidates = [
    __DIR__ . '/../responses.txt',
    __DIR__ . '/../../responses.txt',
    'C:/xampp/htdocs/сайт вт/responses.txt',
];
$candidates = [
    __DIR__ . '/responses.txt',
    __DIR__ . '/../responses.txt',
    __DIR__ . '/../../responses.txt',
    'C:/xampp/htdocs/сайт вт/responses.txt',
];
$responsesFile = null;
foreach ($candidates as $path) {
    if (is_file($path)) {
        $responsesFile = $path;
        break;
    }
}

$surveys = [];

if ($responsesFile !== null) {
    $lines = file($responsesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

    foreach ($lines as $line) {
        $submittedAt = '';
        if (preg_match('/^\[([^\]]+)\]\s*(.+)$/u', $line, $m)) {
            $submittedAt = trim($m[1]);
            $rest = $m[2];
        } else {
            $rest = $line;
        }

        $parts = explode('|', $rest);
        $fields = [];

        foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
                continue;
            }
            $colonPos = mb_strpos($part, ':');
            if ($colonPos !== false) {
                $key = trim(mb_substr($part, 0, $colonPos));
                $val = trim(mb_substr($part, $colonPos + 1));
                $fields[$key] = $val;
            }
        }

        $surveys[] = [
            'submitted_at' => $submittedAt,
            'name'         => $fields["Ім'я"] ?? ($fields["Ім’я"] ?? ''),
            'email'        => $fields['Email'] ?? '',
            'answers'      => [
                'Персонаж'   => $fields['Персонаж'] ?? '',
                'Нові серії' => $fields['Нові серії'] ?? '',
                'Момент'     => $fields['Момент'] ?? '',
            ],
        ];
    }
}

echo json_encode($surveys, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);