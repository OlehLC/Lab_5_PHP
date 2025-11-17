<?php
include 'db.php';

if (isset($_POST['element_id']) && isset($_POST['content'])) {
    $elementId = $_POST['element_id'];
    $content = $_POST['content'];

    // Перевірка, чи існують вже дані для цього елемента
    $stmt = $pdo->prepare("SELECT * FROM editable_data WHERE element_id = :element_id");
    $stmt->bindParam(':element_id', $elementId);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Оновлення існуючих даних
        $stmt = $pdo->prepare("UPDATE editable_data SET content = :content WHERE element_id = :element_id");
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':element_id', $elementId);
        $stmt->execute();
    } else {
        // Додавання нових даних
        $stmt = $pdo->prepare("INSERT INTO editable_data (element_id, content) VALUES (:element_id, :content)");
        $stmt->bindParam(':element_id', $elementId);
        $stmt->bindParam(':content', $content);
        $stmt->execute();
    }
}
?>

