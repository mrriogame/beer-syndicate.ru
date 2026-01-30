<?php
namespace App\Core;

use App\Config;

class Controller
{
    protected function view(string $template, array $data = []): void
    {
        View::render($template, $data);
    }

    protected function redirect(string $path): void
    {
        $url = Config::baseUrl() . ltrim($path, '/');
        header('Location: ' . $url);
        exit;
    }

    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Требует авторизацию и возвращает данные пользователя.
     * Если пользователь не авторизован - редирект на логин.
     * 
     * @return array Данные текущего пользователя
     */
    protected function requireLogin(): array
    {
        $user = $this->currentUser();
        if (!$user) {
            $this->redirect('login');
        }
        return $user;
    }

    protected function requireAdmin(): void
    {
        $user = $this->currentUser();
        if (!$user || ($user['role'] ?? null) !== 'admin') {
            http_response_code(403);
            echo 'Доступ запрещён';
            exit;
        }
    }

    /**
     * Проверяет CSRF-токен. Если невалидный — завершает выполнение.
     */
    protected function verifyCsrf(): void
    {
        Csrf::verifyOrDie();
    }
}
