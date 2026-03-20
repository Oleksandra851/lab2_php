<?php
// 1. Дивимось, яку сторінку просить користувач 
// Якщо параметра немає, за замовчуванням відкриваємо 'main'
$action = isset($_GET['action']) ? $_GET['action'] : 'main';

// 2. Формуємо шлях до файлу контенту
$view_file = "views/" . $action . ".php";

// 3. Перевіряємо (ОДИН блок if), чи існує такий файл у папці views
// Якщо хтось ввів неправильну адресу, показуємо головну сторінку
if (!file_exists($view_file)) {
    $view_file = "views/main.php";
}

// 4. "Збираємо" сторінку
include 'layout/header.php'; 

echo '<div class="wrapper">';
include 'layout/left_menu.php'; 

// Підключаємо саму сторінку 
include $view_file;

echo '</div>';

include 'layout/footer.php'; 
?>