document.addEventListener('DOMContentLoaded', () => {

    // === 1. ЗНАХОДЖЕННЯ ЕЛЕМЕНТІВ ===
    const playButton = document.getElementById('play-button');
    const closeButton = document.getElementById('close-button');
    const startButton = document.getElementById('start-button');

    const workArea = document.getElementById('work-area');
    const controlsArea = document.getElementById('controls-area');
    const animArea = document.getElementById('anim-area');
    const canvas = document.getElementById('animation-canvas');
    const ctx = canvas.getContext('2d');

    const messageDisplay = document.getElementById('event-message');
    const logsContainer = document.getElementById('logs-container');

    // === 2. НАЛАШТУВАННЯ АНІМАЦІЇ ===
    const SQUARE_SIZE = 15;
    const SPEED = 3;

    let animationId = null;
    let isRunning = false;
    let reloadButton = null;
    // Об'єкти квадратів
    let square1, square2;

    // Налаштування Canvas
    canvas.width = animArea.clientWidth;
    canvas.height = animArea.clientHeight;
    const midPointY = canvas.height / 2;

    // === 3. ТЕКСТУРИ ТА ФОН ===
    const texture1 = new Image();
    const texture2 = new Image();
    texture1.src = 'texture1.png';
    texture2.src = 'texture2.png';
    let pattern1, pattern2;
    let imagesLoaded = 0;

    function drawBackground() {
        if (!pattern1) pattern1 = ctx.createPattern(texture1, 'repeat');
        if (!pattern2) pattern2 = ctx.createPattern(texture2, 'repeat');

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Верхня половина
        ctx.fillStyle = pattern1;
        ctx.fillRect(0, 0, canvas.width, midPointY);

        // Нижня половина
        ctx.fillStyle = pattern2;
        ctx.fillRect(0, midPointY, canvas.width, canvas.height / 2);
    }

    function onImagesLoaded() {
        imagesLoaded++;
        if (imagesLoaded === 2) {
            drawBackground();
            initSquares(); // Ініціалізуємо квадрати ПІСЛЯ завантаження фону
            drawSquares(); // Малюємо їх у початковій позиції
        }
    }
    texture1.onload = onImagesLoaded;
    texture2.onload = onImagesLoaded;


    // === 4. ЛОГІКА ЛОГУВАННЯ ===
    let eventCounter = 0;
    let localLog = []; // Масив для акумуляції (Метод 2)

    // Завантажуємо попередні логи, якщо вони є
    if (localStorage.getItem('practicum_log')) {
        localLog = JSON.parse(localStorage.getItem('practicum_log'));
        eventCounter = localLog.length; // Відновлюємо лічильник
    }

    function logEvent(message) {
        eventCounter++;
        const clientTimestamp = Date.now();
        messageDisplay.textContent = `[${eventCounter}] ${message}`;

        // --- Метод 1: Негайна відправка ---
        const formData = new FormData();
        formData.append('event_num', eventCounter);
        formData.append('client_time', clientTimestamp);
        formData.append('message', message);

        fetch('log_immediate.php', { method: 'POST', body: formData })
            .catch(err => console.error("Immediate log failed:", err));

        // --- Метод 2: Акумуляція в LocalStorage ---
        const logEntry = {
            event_num: eventCounter,
            client_time: clientTimestamp,
            message: message
        };
        localLog.push(logEntry);

        try {
            localStorage.setItem('practicum_log', JSON.stringify(localLog));
        } catch (e) {
            console.error("LocalStorage write error:", e);
            // Зупиняємо анімацію, якщо LocalStorage переповнено
            stopAnimation("LocalStorage full");
        }
    }


    // === 5. ЛОГІКА АНІМАЦІЇ ТА ГРИ ===

    // Створює або скидає квадрати на початкові позиції
    function initSquares() {
        // Випадкова горизонтальна позиція
        const randX = () => Math.random() * (canvas.width - SQUARE_SIZE);
        // Випадковий кут (в радіанах)
        const randAngle = () => Math.random() * Math.PI * 2;

        function createSquare(color, y) {
            const angle = randAngle();
            return {
                x: randX(),
                y: y,
                size: SQUARE_SIZE,
                color: color,
                vx: Math.cos(angle) * SPEED, // Швидкість по X
                vy: Math.sin(angle) * SPEED  // Швидкість по Y
            };
        }

        // a) Зелений біля верхньої стінки
        square1 = createSquare('green', SQUARE_SIZE); // трохи відступивши
        // b) Оранжевий біля нижньої
        square2 = createSquare('orange', canvas.height - SQUARE_SIZE * 2);
    }

    // Малює квадрати на їхніх поточних позиціях
    function drawSquares() {
        ctx.fillStyle = square1.color;
        ctx.fillRect(square1.x, square1.y, square1.size, square1.size);

        ctx.fillStyle = square2.color;
        ctx.fillRect(square2.x, square2.y, square2.size, square2.size);
    }

    // Головний цикл анімації
    function updateAnimation() {
        if (!isRunning) return; // Зупиняємо цикл, якщо стан змінився

        // 1. Очищення та перемальовка фону
        drawBackground();

        // 2. Оновлення позицій
        square1.x += square1.vx;
        square1.y += square1.vy;
        square2.x += square2.vx;
        square2.y += square2.vy;

        logEvent("Step"); // Логуємо КОЖЕН крок/кадр

        // 3. Перевірка зіткнень зі стінками
        checkWallCollision(square1, "Square 1");
        checkWallCollision(square2, "Square 2");

        // 4. Перевірка зіткнення між квадратами
        if (checkSquareCollision()) {
            logEvent("Squares collided");
            // Міняємо напрямки на протилежні (найпростіша фізика)
            [square1.vx, square2.vx] = [square2.vx, square1.vx];
            [square1.vy, square2.vy] = [square2.vy, square1.vy];
        }

        // 5. Перемальовка квадратів
        drawSquares();

        // 6. Перевірка умови зупинки
        const sq1Top = square1.y < midPointY;
        const sq2Top = square2.y < midPointY;

        if ((sq1Top && sq2Top) || (!sq1Top && !sq2Top)) {
            const region = sq1Top ? "top" : "bottom";
            logEvent(`Stop condition met: Both squares in ${region} half`);
            stopAnimation("Game Over");
            showReloadButton();
        } else {
            // 7. Продовження циклу
            animationId = requestAnimationFrame(updateAnimation);
        }
    }

    // Допоміжна функція: зіткнення зі стінами
    function checkWallCollision(sq, name) {
        // Горизонтальні стіни
        if (sq.x <= 0) {
            sq.x = 0; // Запобігаємо "залипанню"
            sq.vx *= -1;
            logEvent(`${name} hit left wall`);
        } else if (sq.x + sq.size >= canvas.width) {
            sq.x = canvas.width - sq.size;
            sq.vx *= -1;
            logEvent(`${name} hit right wall`);
        }

        // Вертикальні стіни
        if (sq.y <= 0) {
            sq.y = 0;
            sq.vy *= -1;
            logEvent(`${name} hit top wall`);
        } else if (sq.y + sq.size >= canvas.height) {
            sq.y = canvas.height - sq.size;
            sq.vy *= -1;
            logEvent(`${name} hit bottom wall`);
        }
    }

    // Допоміжна функція: зіткнення квадратів (AABB)
    function checkSquareCollision() {
        return (
            square1.x < square2.x + square2.size &&
            square1.x + square1.size > square2.x &&
            square1.y < square2.y + square2.size &&
            square1.y + square1.size > square2.y
        );
    }

    // === 6. КЕРУВАННЯ СТАНОМ ГРИ ТА КНОПКАМИ ===

    function startAnimation() {
        if (isRunning) return;
        isRunning = true;
        startButton.disabled = true;

        // Сховати кнопку Reload, якщо вона є
        if (reloadButton) {
            reloadButton.remove();
            reloadButton = null;
        }

        logEvent("Start button pressed");
        animationId = requestAnimationFrame(updateAnimation);
    }

    function stopAnimation(reason) {
        isRunning = false;
        if (animationId) {
            cancelAnimationFrame(animationId);
            animationId = null;
        }
        console.log(`Animation stopped: ${reason}`);
    }

    function showReloadButton() {
        stopAnimation("Reload shown");
        startButton.style.display = 'none'; // Ховаємо Start

        if (!reloadButton) {
            reloadButton = document.createElement('button');
            reloadButton.id = 'reload-button';
            reloadButton.textContent = 'Reload';
            reloadButton.addEventListener('click', reloadGame);

            // Вставляємо "Reload" після кнопки "Close"
            controlsArea.insertBefore(reloadButton, startButton);
        }
        reloadButton.style.display = 'inline-block';
    }

    function reloadGame() {
        logEvent("Reload button pressed");

        // Сховати Reload і показати Start
        reloadButton.style.display = 'none';
        startButton.style.display = 'inline-block';
        startButton.disabled = false; // Робимо "Start" знову активною

        // Скидаємо квадрати і перемальовуємо
        initSquares();
        drawBackground();
        drawSquares();
    }

    // Прив'язуємо обробники до "Reload" поза її створенням
    // Використовуємо делегування подій (або просто додамо при створенні)
    // Я обрав простіший шлях: додав addEventListener при створенні кнопки

    // === 7. ГОЛОВНІ ОБРОБНИКИ КНОПОК (Play, Close, Start) ===

    playButton.addEventListener('click', () => {
        workArea.style.display = 'flex';
        // При відкритті очищуємо контейнер логів
        logsContainer.innerHTML = "<p>Тут буде таблиця зі зчитаними логами.</p>";
        // Очищуємо логи при старті нової сесії
        localLog = [];
        eventCounter = 0;
        localStorage.removeItem('practicum_log');
        logEvent("Play button pressed (Logs Cleared)");
    });

    closeButton.addEventListener('click', () => {
        logEvent("Close button pressed");
        stopAnimation("Window closed");
        workArea.style.display = 'none';

        // Скидаємо гру, коли вікно закрите
        startButton.disabled = false;
        if (reloadButton) reloadButton.style.display = 'none';
        startButton.style.display = 'inline-block';

        // Запускаємо процес збереження та показу логів
        sendBatchLogAndShowResults();
    });

    startButton.addEventListener('click', startAnimation);


    // === 8. ЛОГІКА ДЛЯ КНОПКИ "CLOSE" (Збереження та Показ) ===

    async function sendBatchLogAndShowResults() {
        logsContainer.innerHTML = "<p>Відправка акумульованих логів...</p>";

        // 1. Відправляємо акумульовані логи (Метод 2)
        try {
            const response = await fetch('log_batch.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: localStorage.getItem('practicum_log') // Відправляємо весь JSON рядок
            });
            if (!response.ok) throw new Error('Batch log failed');

            logsContainer.innerHTML = "<p>Завантаження логів для порівняння...</p>";

            // 2. Отримуємо ОБИДВА лога з сервера
            const logDataResponse = await fetch('get_logs.php');
            if (!logDataResponse.ok) throw new Error('Failed to fetch logs');

            const data = await logDataResponse.json();

            // 3. Відображаємо результати в Блоці 4
            displayLogs(data.immediate, data.batch);

            // 4. Очищуємо LocalStorage
            localStorage.removeItem('practicum_log');
            localLog = [];
            eventCounter = 0;

        } catch (error) {
            console.error("Error during close operation:", error);
            logsContainer.innerHTML = `<p style="color: red;">Помилка: ${error.message}</p>`;
        }
    }

    function displayLogs(immediateLogs, batchLogs) {
        let tableHTML = `
            <table border="1" style="width: 100%; border-collapse: collapse; font-size: 12px;">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Метод 1 (Негайний) - Серверний час</th>
                        <th>Метод 2 (Акумульований) - Локальний час</th>
                        <th>Повідомлення</th>
                    </tr>
                </thead>
                <tbody>
        `;

        // Використовуємо `batchLogs` як основу, оскільки він гарантовано з клієнта
        for (let i = 0; i < batchLogs.length; i++) {
            const batchEntry = batchLogs[i];
            // Шукаємо відповідний запис у `immediateLogs` за номером події
            const immediateEntry = immediateLogs.find(log => log.event_num === batchEntry.event_num);

            const num = batchEntry.event_num;
            const msg = batchEntry.message;

            // Конвертуємо timestamp (ms) в читaбельний формат
            const batchTime = new Date(batchEntry.client_time).toISOString();

            // Серверний час вже у форматі строки
            const immediateTime = immediateEntry ? immediateEntry.server_time : 'Н/Д';

            tableHTML += `
                <tr>
                    <td>${num}</td>
                    <td>${immediateTime}</td>
                    <td>${batchTime} (raw: ${batchEntry.client_time})</td>
                    <td>${msg}</td>
                </tr>
            `;
        }

        tableHTML += `</tbody></table>`;
        logsContainer.innerHTML = tableHTML;
    }
});