<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Dropdown меню</title>
    <style>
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
</body>
</html>
