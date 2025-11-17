<?php
// Встановлюємо часовий пояс, щоб серверний час був коректним
// (Обов'язково порівняйте з локальним часом, як вимагає завдання 2.b)
date_default_timezone_set('Europe/Kyiv');

// Перевіряємо, чи прийшли дані
if (isset($_POST['event_num']) && isset($_POST['message'])) {

    $eventNum = $_POST['event_num'];
    $message = $_POST['message'];

    // Час клієнта (для можливого порівняння)
    $clientTime = $_POST['client_time'];

    // Фіксуємо серверний час у момент отримання
    // 'H:i:s.u' - Години:хвилини:секунди.мікросекунди
    $serverTime = date('Y-m-d H:i:s.u');

    // Формуємо рядок для логу
    // Використовуємо TAB (\t) як роздільник для легшого парсингу
    $logLine = "$serverTime\t$eventNum\t$message\t(Client time: $clientTime)\n";

    // Дописуємо в кінець файлу, не перезаписуючи його
    // LOCK_EX - блокує файл на час запису (запобігає конфліктам)
    file_put_contents('immediate_log.txt', $logLine, FILE_APPEND | LOCK_EX);

    // Відповідаємо "ОК", хоча JS все одно не чекає відповіді
    echo "OK";

} else {
    // Якщо скрипт викликали не так, як треба
    http_response_code(400); // Bad Request
    echo "Error: Missing data.";
}
?><?php
