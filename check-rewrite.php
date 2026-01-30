<?php
echo "<h1>Проверка mod_rewrite</h1>";

if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p style='color: green; font-size: 20px;'>✅ mod_rewrite ВКЛЮЧЕН!</p>";
    } else {
        echo "<p style='color: red; font-size: 20px;'>❌ mod_rewrite ВЫКЛЮЧЕН!</p>";
        echo "<p>Доступные модули:</p><pre>";
        print_r($modules);
        echo "</pre>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ Функция apache_get_modules() недоступна</p>";
    echo "<p>Это нормально на некоторых хостингах (FastCGI/PHP-FPM)</p>";
}

echo "<h2>Информация о сервере:</h2>";
echo "<pre>";
echo "PHP Version: " . phpversion() . "\n";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "\n";
echo "PHP SAPI: " . php_sapi_name() . "\n";
echo "</pre>";

echo "<h2>Проверка .htaccess:</h2>";
if (file_exists(__DIR__ . '/.htaccess')) {
    echo "<p style='color: green;'>✅ Файл .htaccess существует</p>";
    echo "<p>Содержимое первых строк:</p>";
    echo "<pre>" . htmlspecialchars(file_get_contents(__DIR__ . '/.htaccess', false, null, 0, 200)) . "...</pre>";
} else {
    echo "<p style='color: red;'>❌ Файл .htaccess НЕ НАЙДЕН!</p>";
}

echo "<h2>Проверка index.php:</h2>";
if (file_exists(__DIR__ . '/index.php')) {
    echo "<p style='color: green;'>✅ Файл index.php существует</p>";
} else {
    echo "<p style='color: red;'>❌ Файл index.php НЕ НАЙДЕН!</p>";
}
?>
