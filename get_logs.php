<?php
// get_logs.php

header('Content-Type: application/json');

$immediateLogFile = 'immediate_log.txt';
$batchLogFile = 'batch_log.txt';

$response = [
    'immediate' => [],
    'batch' => []
];

// === 1. Читаємо негайний лог (Метод 1) ===
if (file_exists($immediateLogFile)) {
    $lines = file($immediateLogFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Формат: $serverTime\t$eventNum\t$message\t(Client time: $clientTime)
        // Розбиваємо по TAB
        $parts = explode("\t", $line);
        if (count($parts) >= 3) {
            $response['immediate'][] = [
                'server_time' => $parts[0],
                'event_num' => (int)$parts[1],
                'message' => $parts[2]
                // $parts[3] (час клієнта) нам тут не потрібен для таблиці
            ];
        }
    }
}

// === 2. Читаємо акумульований лог (Метод 2) ===
if (file_exists($batchLogFile)) {
    $lines = file($batchLogFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Формат: $num\t$time\t$msg
        $parts = explode("\t", $line);
        if (count($parts) >= 3) {
            $response['batch'][] = [
                'event_num' => (int)$parts[0],
                'client_time' => (int)$parts[1], // Зберігаємо як timestamp
                'message' => $parts[2]
            ];
        }
    }
}

// Відправляємо JSON-відповідь
echo json_encode($response);
?>
