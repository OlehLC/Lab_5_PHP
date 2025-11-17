<?php
include 'db.php';

// Логування запитів для перевірки, чи дані передаються
file_put_contents('debug.txt', print_r($_POST, true)); // Логування отриманих даних

header('Content-Type: application/json; charset=utf-8');

try {
    // Перевірка методу запиту
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405); // Метод не дозволено
        echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
        exit;
    }

    // Отримуємо значення з форми
    $main = isset($_POST['main_item']) ? trim($_POST['main_item']) : '';
    $subs = isset($_POST['sub_items']) ? trim($_POST['sub_items']) : '';
    $link = isset($_POST['link']) ? trim($_POST['link']) : '';

    // Перевірка обов'язкових полів
    if ($main === '') {
        http_response_code(400); // Погана заявка, якщо main_item порожнє
        echo json_encode(['ok' => false, 'error' => 'main_item is required']);
        exit;
    }

    // Перевірка наявності посилання (якщо воно не порожнє)
    if ($link === '') {
        http_response_code(400); // Погана заявка, якщо link порожнє
        echo json_encode(['ok' => false, 'error' => 'link is required']);
        exit;
    }

    // Підготовка запиту до бази даних
    $stmt = $pdo->prepare(
        "INSERT INTO dropdown_menu (main_item, sub_items, link)
        VALUES (:main_item, :sub_items, :link)"
    );

    // Виконання запиту
    $stmt->execute([
        ':main_item' => $main,
        ':sub_items' => $subs,
        ':link'      => $link
    ]);

    // Виведення ID нового запису
    echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);
} catch (Throwable $e) {
    // Якщо сталася помилка, виводимо її в JSON форматі
    http_response_code(500); // Внутрішня помилка сервера
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
