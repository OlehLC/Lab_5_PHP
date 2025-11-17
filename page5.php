<?php
$x = "Сторінка 5";
$y = "Низ сторінки 5";

$texts = [
        "Заключна сторінка демонструє роботу всього сайту.",
        "Меню доступне зліва.",
        "Можна додати додаткові абзаци чи списки."
];

$pages = ["index.php", "page2.php", "page3.php", "page4.php", "page5.php"];
$menu = ["Головна", "Сторінка 2", "Сторінка 3", "Сторінка 4", "Сторінка 5"];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Сторінка 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "template.php"; ?>
<script src="app.js"></script>
</body>
</html>
