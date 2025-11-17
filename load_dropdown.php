<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM dropdown_menu");
$menus = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($menus as $m) {
    echo "<div class='dropdown'>";
    echo "<button class='dropbtn'>{$m['main_item']}</button>";
    echo "<div class='dropdown-content'>";
    $subs = explode(',', $m['sub_items']);
    foreach ($subs as $s) {
        $s = trim($s);
        echo "<a href='{$m['link']}'>$s</a>";
    }
    echo "</div></div>";
}
?>

