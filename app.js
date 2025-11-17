// =========================
// ГЛОБАЛЬНІ ЗМІННІ
// =========================
let currentElementId = ''; // Поточний редагований елемент
const perfDiv = document.getElementById('performance'); // Блок для відображення часу

// =========================
// МОДАЛЬНЕ ВІКНО
// =========================
function openModal(elementId) {
    const content = document.getElementById(elementId).innerText;
    document.getElementById("modal-input").value = content;
    currentElementId = elementId;
    document.getElementById("myModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("myModal").style.display = "none";
}

function saveModalData() {
    const newText = document.getElementById("modal-input").value;
    document.getElementById(currentElementId).innerText = newText;

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "save_data.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            perfDiv.innerHTML += `<br>Дані для "${currentElementId}" збережено`;
        }
    };
    xhr.send("element_id=" + encodeURIComponent(currentElementId) +
        "&content=" + encodeURIComponent(newText));

    closeModal();
}

// =========================
// ОСНОВНЕ ЗАВАНТАЖЕННЯ
// =========================

    const startTime = performance.now();
    const elements = document.querySelectorAll('.editable-element');

    elements.forEach(element => {
        const elementId = element.id;
        const xhrStartTime = performance.now();

        const xhr = new XMLHttpRequest();
        xhr.open("GET", "load_data.php?element_id=" + encodeURIComponent(elementId), true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4 && xhr.status === 200) {
                if (xhr.responseText) {
                    element.innerText = xhr.responseText;
                } else if (staticData[elementId]) {
                    element.innerText = staticData[elementId];
                }

                const xhrEndTime = performance.now();
                const xhrExecutionTime = ((xhrEndTime - xhrStartTime) / 1000).toFixed(3);
                perfDiv.innerHTML += `<br>Час AJAX для "${elementId}": ${xhrExecutionTime} сек.`;
            }
        };
        xhr.send();

        const endTime = performance.now();
        const totalLoadTime = ((endTime - startTime) / 1000).toFixed(3);
        perfDiv.innerHTML = `Загальний час завантаження сторінки: ${totalLoadTime} сек.`;

        element.addEventListener('click', () => openModal(elementId));
    });

    // =========================
    // ДОДАВАННЯ НОВОГО МЕНЮ
    // =========================
const menusForm = document.getElementById('menusForm');
if (!menusForm) {
    console.error('Форма не знайдена!');
}

menusForm.addEventListener('submit', function (e) {
    // e.preventDefault();
    console.log('Форма була відправлена!');  // Логування

    const mainItem = document.getElementById('main_item').value.trim();
    const subItems = document.getElementById('sub_items').value.trim();
    const link = document.getElementById('link').value.trim();
    const statusBox = document.getElementById('menuStatus');

    console.log("Форма відправляється з даними: ", { mainItem, subItems, link });  // Логування

    // Перевірка на пустий головний пункт меню
    if (!mainItem) {
        statusBox.style.color = 'red';
        statusBox.textContent = 'Введіть назву головного пункту меню!';
        return;
    }

    // Відправка даних на сервер
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "save_dropdown.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4) {
            try {
                const res = JSON.parse(xhr.responseText || '{}');
                if (xhr.status === 200 && res.ok) {
                    statusBox.style.color = 'green';
                    statusBox.textContent = `Пункт меню збережено (ID: ${res.id})`;

                    // Очищення форми після успішного збереження
                    menusForm.reset();
                } else {
                    statusBox.style.color = 'red';
                    statusBox.textContent = "Помилка: " + (res.error || ('HTTP ' + xhr.status));
                }
            } catch (err) {
                statusBox.style.color = 'red';
                statusBox.textContent = "Невірний формат відповіді сервера";
            }
        }
    };

    // Надсилання даних на сервер
    xhr.send(
        'main_item=' + encodeURIComponent(mainItem) +
        '&sub_items=' + encodeURIComponent(subItems) +
        '&link=' + encodeURIComponent(link)
    );
});

