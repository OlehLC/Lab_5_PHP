<?php
// log_batch.php

date_default_timezone_set('Europe/Kyiv');

// Отримуємо сирі дані, які надіслав fetch()
$json_data = file_get_contents('php://input');
// Декодуємо JSON в масив PHP
$logEntries = json_decode($json_data, true);

if (is_array($logEntries)) {
    $output = ""; // Готуємо рядок для запису у файл

    foreach ($logEntries as $entry) {
        // Перевіряємо, чи є всі ключі
        if (isset($entry['event_num'], $entry['client_time'], $entry['message'])) {

            $num = $entry['event_num'];
            $time = $entry['client_time']; // Це timestamp з JS (Date.now())
            $msg = $entry['message'];

            // Додаємо у файл. Використовуємо TAB (\t) для сумісності
            $output .= "$num\t$time\t$msg\n";
        }
    }

    // Записуємо ВЕСЬ лог ОДНИМ РАЗОМ, перезаписуючи старий файл
    file_put_contents('batch_log.txt', $output, LOCK_EX);

    echo json_encode(['status' => 'success', 'entries' => count($logEntries)]);
} else {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON data']);
}
?>
