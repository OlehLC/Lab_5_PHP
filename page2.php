<?php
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
            .navbar {
                background-color: #4CAF50;
                display: flex;
                gap: 12px;
                /* overflow: hidden;  <- видалити */
                overflow: visible;     /* додати */
            }

            .dropdown { position: relative; }

            .dropbtn {
                background-color: #4CAF50;
                color: #fff;
                padding: 14px;
                border: none;
                cursor: pointer;
            }

            .dropdown-content {
                display: none;
                position: absolute;
                top: 100%;               /* Щоб випасти під кнопкою */
                left: 0;
                background-color: #f9f9f9;
                min-width: 200px;
                box-shadow: 0 8px 16px rgba(0,0,0,.2);
                z-index: 1000;           /* поверх усього */
            }

            .dropdown-content a {
                color: #111;
                padding: 10px 14px;
                display: block;
                text-decoration: none;
            }

            .dropdown-content a:hover { background: #f1f1f1; }
            .dropdown:hover .dropdown-content { display: block; }
            .dropdown:hover .dropbtn { background: #3e8e41; }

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
            <h2>Горизонтальне меню з випадаючими пунктами</h2>
            <div id="menuContainer" class="navbar"></div>

            <script>
                function loadMenu() {
                    const xhr = new XMLHttpRequest();
                    xhr.open("GET", "load_dropdown.php", true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4 && xhr.status === 200) {
                            document.getElementById("menuContainer").innerHTML = xhr.responseText;
                        }
                    };
                    xhr.send();
                }

                // Автоматичне оновлення кожні 5 секунд
                setInterval(loadMenu, 5000);
                loadMenu();
            </script>
        </div>
        <div class="block4">
            <h3>Блок 4</h3>
            <p id="block4-content" class="editable-element">Список:</p>
            <ol class='editable-element' id='block7-content'><li>Пункт 1</li><li>Пункт 2</li><li>Пункт 3</li></ol>
        </div>
        <div class="block5">
            <h3>Блок 5</h3>
            <img src="Peleton.jpg" width="120" alt="Demo">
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
    <script src="app.js" defer></script>


    </body>
    </html>
<?php
