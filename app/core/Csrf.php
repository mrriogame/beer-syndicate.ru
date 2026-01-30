<?php
namespace App\Core;

/**
 * CSRF-защита для форм.
 * 
 * Использование:
 * 1. В форме: <?= \App\Core\Csrf::field() ?>
 * 2. В контроллере: \App\Core\Csrf::verify() — вернёт false если токен невалидный
 */
class Csrf
{
    private const TOKEN_NAME = 'csrf_token';
    private const TOKEN_LENGTH = 32;

    /**
     * Генерирует или возвращает существующий CSRF-токен
     */
    public static function token(): string
    {
        if (empty($_SESSION[self::TOKEN_NAME])) {
            $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(self::TOKEN_LENGTH));
        }
        return $_SESSION[self::TOKEN_NAME];
    }

    /**
     * Возвращает hidden-поле для вставки в форму
     */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::TOKEN_NAME . '" value="' . self::token() . '">';
    }

    /**
     * Проверяет CSRF-токен из POST-запроса
     * 
     * @return bool true если токен валидный
     */
    public static function verify(): bool
    {
        $sessionToken = $_SESSION[self::TOKEN_NAME] ?? '';
        $postToken = $_POST[self::TOKEN_NAME] ?? '';

        if ($sessionToken === '' || $postToken === '') {
            return false;
        }

        return hash_equals($sessionToken, $postToken);
    }

    /**
     * Проверяет токен и завершает выполнение если невалидный
     */
    public static function verifyOrDie(): void
    {
        if (!self::verify()) {
            http_response_code(403);
            die('Ошибка безопасности: недействительный токен. Попробуйте обновить страницу.');
        }
    }

    /**
     * Регенерирует токен (рекомендуется после логина)
     */
    public static function regenerate(): string
    {
        $_SESSION[self::TOKEN_NAME] = bin2hex(random_bytes(self::TOKEN_LENGTH));
        return $_SESSION[self::TOKEN_NAME];
    }
}
