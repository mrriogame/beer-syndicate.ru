<?php
namespace App\Core;

class View
{
    public static function render(string $template, array $data = [])
    {
        extract($data);

        $file = BASE_PATH . '/app/views/' . $template . '.php';
        $layout = BASE_PATH . '/app/views/layout.php';

        ob_start();
        require $file;
        $content = ob_get_clean();

        require $layout;
    }
}
