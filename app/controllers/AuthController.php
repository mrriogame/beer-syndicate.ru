<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class AuthController extends Controller
{
    /* ===== ВХОД / ВЫХОД ===== */

    public function loginForm(): void
    {
        $this->view('auth/login', ['title' => 'Вход']);
    }

    public function loginPost(): void
    {
        $this->verifyCsrf();
        
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->view('auth/login', [
                'title' => 'Вход',
                'error' => 'Введите email и пароль.'
            ]);
            return;
        }

        $db = DB::getConnection();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->view('auth/login', [
                'title' => 'Вход',
                'error' => 'Неверный email или пароль.'
            ]);
            return;
        }

        // Проверяем пароль - поддерживаем оба формата (SHA-256 и bcrypt)
        $passwordValid = false;
        
        // Сначала проверяем SHA-256 (старый формат)
        if (hash_equals($user['password_hash'], hash('sha256', $password))) {
            $passwordValid = true;
        }
        // Затем проверяем bcrypt (новый формат, начинается с $2y$)
        elseif (str_starts_with($user['password_hash'], '$2y$') && password_verify($password, $user['password_hash'])) {
            $passwordValid = true;
        }
        
        if (!$passwordValid) {
            $this->view('auth/login', [
                'title' => 'Вход',
                'error' => 'Неверный email или пароль.'
            ]);
            return;
        }

        if ($user['status'] !== 'active') {
            $this->view('auth/login', [
                'title' => 'Вход',
                'error' => 'Учётная запись не активна.'
            ]);
            return;
        }

        $_SESSION['user'] = [
            'id'          => (int)$user['id'],
            'email'       => $user['email'],
            'nickname'    => $user['nickname'],
            'role'        => $user['role'],
            'avatar_path' => $user['avatar_path'] ?? null,
            'beer_liters' => (float)($user['beer_liters'] ?? 0),
            'gold'        => (int)($user['gold'] ?? 0),
        ];

        // Регенерируем CSRF-токен после входа
        \App\Core\Csrf::regenerate();

        $this->redirect('profile');
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        $this->redirect('/');
    }

    /* ===== РЕГИСТРАЦИЯ / ЗАЯВКА ===== */

    public function registerForm(): void
    {
        $this->view('auth/register', ['title' => 'Регистрация']);
    }

    public function registerPost(): void
    {
        $this->verifyCsrf();
        
        $email       = trim($_POST['email'] ?? '');
        $password    = $_POST['password'] ?? '';
        $password2   = $_POST['password_confirm'] ?? '';
        $ingameNick  = trim($_POST['ingame_nick'] ?? '');
        $telegram    = trim($_POST['telegram'] ?? '');
        $discord     = trim($_POST['discord'] ?? '');

        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Укажите корректный email.';
        }
        if ($ingameNick === '') {
            $errors[] = 'Укажите ник в игре.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Пароль должен быть не короче 6 символов.';
        }
        if ($password !== $password2) {
            $errors[] = 'Пароли не совпадают.';
        }

        $db = DB::getConnection();

        // Проверка email в users
        $stmt = $db->prepare('SELECT COUNT(*) FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Пользователь с таким email уже зарегистрирован.';
        }

        // Проверка email в заявках
        $stmt = $db->prepare('SELECT COUNT(*) FROM registration_requests WHERE email = :email AND status = "pending"');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetchColumn() > 0) {
            $errors[] = 'Заявка с таким email уже находится на рассмотрении.';
        }

        if ($errors) {
            $this->view('auth/register', [
                'title'  => 'Регистрация',
                'errors' => $errors,
                'old'    => [
                    'email'       => $email,
                    'ingame_nick' => $ingameNick,
                    'telegram'    => $telegram,
                    'discord'     => $discord,
                ],
            ]);
            return;
        }

        // Используем SHA-256 для хеширования (сохраняем совместимость)
        $passwordHash = hash('sha256', $password);

        // Вставляем заявку
        $stmt = $db->prepare('
            INSERT INTO registration_requests 
            (email, password_hash, nickname, ingame_nick, telegram, discord)
            VALUES (:email, :password_hash, :nickname, :ingame_nick, :telegram, :discord)
        ');

        $stmt->execute([
            'email'         => $email,
            'password_hash' => $passwordHash,
            'nickname'      => $ingameNick,
            'ingame_nick'   => $ingameNick,
            'telegram'      => $telegram ?: null,
            'discord'       => $discord ?: null,
        ]);

        $this->view('auth/register_success', [
            'title' => 'Заявка отправлена',
            'email' => $email,
        ]);
    }
}
