<?php
$x = "Сторінка 3";
$y = "Низ сторінки 3";

$texts = [
        "На цій сторінці можна показати список у форматі UL.",
        "Або вставити кілька абзаців тексту."
];

$pages = ["index.php", "page2.php", "page3.php", "page4.php", "page5.php"];
$menu = ["Головна", "Сторінка 2", "Сторінка 3", "Сторінка 4", "Сторінка 5"];

?>
<!DOCTYPE html>
<html lang="uk">
<link rel="stylesheet" href="style.css">
<head>
    <meta charset="UTF-8">
    <title>Сторінка 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "template.php"; ?>
<script src="app.js"></script>
</body>
</html>
