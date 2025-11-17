<?php
include 'db.php';

if (isset($_GET['element_id'])) {
    $elementId = $_GET['element_id'];

    $stmt = $pdo->prepare("SELECT content FROM editable_data WHERE element_id = :element_id");
    $stmt->bindParam(':element_id', $elementId);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo $row['content']; // Повертаємо збережений текст
    }
}
?>
