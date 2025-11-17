<?php
$x = "Сторінка 4";
$y = "Низ сторінки 4";

$texts = [
        "Тут можемо вставити картинку з клікабельною картою.",
        "Натисни на виділену область, щоб перейти на сайт КПІ."
];

$pages = ["index.php", "page2.php", "page3.php", "page4.php", "page5.php"];
$menu = ["Головна", "Сторінка 2", "Сторінка 3", "Сторінка 4", "Сторінка 5"];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Сторінка 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="block1"><h3>Блок 1</h3><p id="block1-content" class="editable-element"><?php echo $x; ?></p></div>
    <div class="block2">
        <h3>Меню</h3>
        <ul>
            <?php foreach($pages as $i => $p): ?>
                <li><a href="<?php echo $p; ?>"><?php echo $menu[$i]; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="block3">
        <h3>Блок 3</h3>
        <?php foreach($texts as $t) echo "<p class='editable-element' id='block$t-content'>$t</p>"; ?>
        <img src="Peleton.jpg" width="200" alt="Demo" usemap="#kpi-map">
        <map name="kpi-map">
            <area shape="rect" coords="0,0,100,100" href="https://kpi.ua" alt="KPI">
        </map>
    </div>
    <div class="block4"><h3>Блок 4</h3><p id="block4-content" class="editable-element">Додатковий вміст</p></div>
    <div class="block5"><h3>Блок 5</h3><p id="block4-content" class="editable-element">Місце для іншої картинки</p></div>
    <div class="block6"><h3>Блок 6</h3><p id="block6-content" class="editable-element"><?php echo $y; ?></p></div>
</div>

<div id="myModal" class="modal">
    <div class="modal-content">
        <h4>Редагувати текст</h4>
        <textarea id="modal-input" placeholder="Введіть новий текст" rows="4" cols="30"></textarea><br><br>
        <button onclick="saveModalData()">Зберегти</button>
        <button onclick="closeModal()">Закрити</button>
    </div>
</div>
<div id="performance" style="position:fixed; bottom:0; right:0; background:rgba(0,0,0,0.7); color:white; padding:10px; font-size:14px; z-index:1000;">
    Завантаження сторінки
</div>
<script src="app.js"></script>
</body>
</html>
