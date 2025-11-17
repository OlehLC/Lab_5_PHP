=<?php
$x = "Вітаємо на головній сторінці!";
$y = "Дякуємо, що завітали до нашого сайту!";

$texts = [
    "Це демо-текст для головної сторінки.",
    "Ви можете перейти у меню зліва, щоб побачити інші сторінки.",
    "Сайт створений засобами PHP, HTML та CSS."
];

$pages = ["index.php", "page2.php", "page3.php", "page4.php", "page5.php"];
$menu = ["Головна", "Сторінка 2", "Сторінка 3", "Сторінка 4", "Сторінка 5"];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Головна</title>
    <style>
        body { margin: 0; font-family: Arial; }
        .container {
            display: grid;
            grid-template-areas:
        "header header"
        "left main"
        "left bottom"
        "footer right";
            grid-template-columns: 1fr 3fr;
            grid-template-rows: auto 1fr auto auto;
            height: 100vh;
        }
        .block1 { grid-area: header; background: lightblue; padding: 10px; }
        .block2 { grid-area: left; background: peachpuff; padding: 10px; }
        .block3 { grid-area: main; background: white; padding: 10px; }
        .block4 { grid-area: right; background: peachpuff; padding: 10px; }
        .block5 { grid-area: bottom; background: honeydew; padding: 10px; }
        .block6 { grid-area: footer; background: lightblue; padding: 10px; }
        h3 { margin-top: 0; }
        .editable-element {
            cursor: pointer;
            color: black;
            text-decoration: none;
        }


        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 5px;
            width: 300px;
        }
        /* === ДОДАЙТЕ ЦІ СТИЛІ === */

        #work-area {
            width: calc(45vw + 10px);
            height: calc(85vh + 50px);

            /* Це шар ПОВЕРХ сторінки */
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2000;

            display: none;


            display: flex;
            flex-direction: column;

            background: #f0f0f0;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        #controls-area {
            height: 50px;
            padding: 10px;
            background: #ddd;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #event-message {
            margin-left: auto;
            font-family: monospace;
        }

        #anim-area {
            width: 45vw;
            height: 85vh;


            border: 5px solid red;
            margin-top: auto;
            box-sizing: border-box;
        }

        #animation-canvas {
            width: 100%;
            height: 100%;
            display: block;
        }
        /* === КІНЕЦЬ === */
    </style>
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
        <h4>Створення випадаючого меню</h4>
        <form id="menusForm">
            <label>Назва головного пункту:</label><br>
            <input type="text" id="main_item" name="main_item" required><br><br>

            <label>Підпункти (через кому):</label><br>
            <input type="text" id="sub_items" name="sub_items"><br><br>

            <label>Посилання (URL):</label><br>
            <input type="text" id="link" name="link" value=""><br><br>

            <a href="page2.php"><button type="submit">Зберегти пункт меню</button></a>
        </form>
        <!--        <div id="menuStatus" style="margin-top:10px; color:green;"></div>-->
        <?php foreach($texts as $t) echo "<p class='editable-element' id='block$t-content'>$t</p>"; ?>
    </div>
    <div class="block4">
        <h3>Блок 4</h3>

        <p>Тут буде таблиця зі зчитаними логами.</p>
        <div id="logs-container"></div>
    </div>
    <div class="block5">
        <h3>Блок 5</h3>
        <img src="Peleton.jpg" width="120" alt="Demo">

        <br><br>
        <button id="play-button">Play</button>
    </div>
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


<script>
    const staticData = {
        x: "<?php echo $x; ?>",
        y: "<?php echo $y; ?>",
        texts: <?php echo json_encode($texts); ?>,
        pages: <?php echo json_encode($pages); ?>,
        menu: <?php echo json_encode($menu); ?>
    };
</script>
<script src="lab5_animation.js" defer></script>

<div id="work-area">
    <div id="controls-area">
        <button id="close-button">Close</button>
        <button id="start-button">Start</button>
        <span id="event-message">Натисніть Start</span>
    </div>

    <div id="anim-area">
        <canvas id="animation-canvas"></canvas>
    </div>
</div>
</body>
</html>
