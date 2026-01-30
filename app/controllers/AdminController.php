<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class AdminController extends Controller
{
    /**
     * Панель администратора: список заявок + статистика
     */
    public function index(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();

        // Заявки на регистрацию (безопасно)
        try {
            $stmt = $db->query('SELECT * FROM registration_requests WHERE status = "pending" ORDER BY created_at ASC');
            $requests = $stmt->fetchAll();
        } catch (\Throwable $e) {
            $requests = [];
        }

        // Статистика для дашборда (безопасно, если таблицы нет)
        $stats = [];
        $stats['pending_requests'] = count($requests);
        
        try {
            $stmt = $db->query('SELECT COUNT(*) FROM users WHERE status = "active"');
            $stats['total_users'] = (int)$stmt->fetchColumn();
        } catch (\Throwable $e) {
            $stats['total_users'] = 0;
        }
        
        try {
            $stmt = $db->query('SELECT COUNT(*) FROM achievements');
            $stats['total_achievements'] = (int)$stmt->fetchColumn();
        } catch (\Throwable $e) {
            $stats['total_achievements'] = 0;
        }
        
        try {
            $stmt = $db->query('SELECT COUNT(*) FROM shop_items WHERE status = "active"');
            $stats['shop_items'] = (int)$stmt->fetchColumn();
        } catch (\Throwable $e) {
            $stats['shop_items'] = 0;
        }

        View::render('admin/index', [
            'title'    => 'Админка',
            'requests' => $requests,
            'stats'    => $stats,
        ]);
    }

    /**
     * Страница управления пользователями
     */
    public function users(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();

        $stmt = $db->query('SELECT * FROM users ORDER BY created_at ASC');
        $users = $stmt->fetchAll();

        View::render('admin/users', [
            'title' => 'Админка — пользователи',
            'users' => $users,
        ]);
    }

    /**
     * Обработка одобрения заявки
     */
    public function approveRegistration(): void
    {
        $this->requireAdmin();
        $admin = $this->currentUser();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('admin');
        }

        $db = DB::getConnection();
        $db->beginTransaction();

        try {
            // Получаем заявку
            $stmt = $db->prepare('SELECT * FROM registration_requests WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $request = $stmt->fetch();

            if (!$request) {
                $db->rollBack();
                $this->redirect('admin');
            }

            // ВАЖНО: Используем пароль из заявки!
            // Пользователь уже ввёл пароль при регистрации, он сохранён в password_hash
            // Не генерируем новый пароль, а используем тот, что пользователь указал
            
            $stmt = $db->prepare(
                'INSERT INTO users (email, password_hash, nickname, ingame_nick, telegram, discord, guild_role, role, status, created_at)
                 VALUES (:email, :password_hash, :nickname, :ingame_nick, :telegram, :discord, :guild_role, :role, :status, NOW())'
            );

            $stmt->execute([
                'email'         => $request['email'],
                'password_hash' => $request['password_hash'], // Используем хеш из заявки!
                'nickname'      => $request['nickname'],
                'ingame_nick'   => $request['ingame_nick'],
                'telegram'      => $request['telegram'],
                'discord'       => $request['discord'],
                'guild_role'    => 'Подпивас',
                'role'          => 'user',
                'status'        => 'active',
            ]);

            // Удаляем заявку
            $stmt = $db->prepare('DELETE FROM registration_requests WHERE id = :id');
            $stmt->execute(['id' => $id]);

            $db->commit();

            // Отправляем письмо с уведомлением об одобрении
            $this->sendMail(
                $request['email'],
                'Ваша заявка одобрена',
                "Ваша заявка на регистрацию на сайте гильдии «Пивной Синдикат» одобрена.\n\n" .
                "Логин: {$request['email']}\n" .
                "Пароль: тот, который вы указали при регистрации.\n\n" .
                "Добро пожаловать в гильдию!"
            );

            $_SESSION['success'] = 'Заявка одобрена, пользователь создан и уведомлён по email.';
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['error'] = 'Ошибка при одобрении заявки: ' . $e->getMessage();
        }

        $this->redirect('admin');
    }

    /**
     * Отклонение заявки
     */
    public function rejectRegistration(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($id <= 0) {
            $this->redirect('admin');
        }

        $db = DB::getConnection();

        // Получаем заявку
        $stmt = $db->prepare('SELECT * FROM registration_requests WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $request = $stmt->fetch();

        if ($request) {
            // При желании здесь можно отправить письмо с причиной отказа
            // $this->sendMail(...);

            $stmt = $db->prepare('DELETE FROM registration_requests WHERE id = :id');
            $stmt->execute(['id' => $id]);

            $_SESSION['success'] = 'Заявка отклонена и удалена.';
        }

        $this->redirect('admin');
    }

    /**
     * Обновление ролей / статуса пользователя
     */
    public function updateUser(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('admin/users');
        }

        $guildRole = $_POST['guild_role'] ?? 'Подпивас';
        $siteRole  = $_POST['role'] ?? 'user';

        $db = DB::getConnection();

        $stmt = $db->prepare(
            'UPDATE users SET guild_role = :guild_role, role = :role WHERE id = :id'
        );
        $stmt->execute([
            'guild_role' => $guildRole,
            'role'       => $siteRole,
            'id'         => $id,
        ]);

        $_SESSION['success'] = 'Данные пользователя обновлены.';
        $this->redirect('admin/users');
    }

    /**
     * Удаление пользователя
     */
    public function deleteUser(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('admin/users');
        }

        $db = DB::getConnection();
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $_SESSION['success'] = 'Пользователь удалён.';
        $this->redirect('admin/users');
    }

    /**
     * Страница настройки валюты (литры) — для начисления игрокам
     */
    public function currency(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();
        $stmt = $db->query('SELECT id, email, nickname, ingame_nick, beer_liters FROM users ORDER BY created_at ASC');
        $users = $stmt->fetchAll();

        View::render('admin/currency', [
            'title' => 'Админка — валюта (литры)',
            'users' => $users,
        ]);
    }

    /**
     * Начисление/списание литров конкретному пользователю
     */
    public function updateCurrency(): void
    {
        $this->requireAdmin();

        $id      = (int)($_POST['id'] ?? 0);
        $delta   = (float)($_POST['delta'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');

        if ($id <= 0 || $delta == 0.0) {
            $this->redirect('admin/currency');
        }

        $db = DB::getConnection();

        $stmt = $db->prepare('UPDATE users SET beer_liters = beer_liters + :delta WHERE id = :id');
        $stmt->execute([
            'delta' => $delta,
            'id'    => $id,
        ]);

        // Здесь можно добавить запись в историю начислений/списаний, если потребуется.

        $_SESSION['success'] = 'Валюта пользователя обновлена.';
        $this->redirect('admin/currency');
    }

    /**
     * Вспомогательный метод отправки писем
     * 
     * ВАЖНО: Для работы почты нужно настроить SMTP на хостинге.
     * Сейчас используется стандартная функция mail().
     */
    private function sendMail(string $to, string $subject, string $message): void
    {
        $headers = [
            'From: noreply@beer-syndicate.ru',
            'Reply-To: noreply@beer-syndicate.ru',
            'Content-Type: text/plain; charset=UTF-8',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        // Пытаемся отправить письмо
        $result = @mail($to, $subject, $message, implode("\r\n", $headers));
        
        if (!$result) {
            // Если не удалось отправить, записываем в лог
            error_log("Failed to send email to: {$to}, subject: {$subject}");
        }
    }

    /**
     * История операций гильдейского магазина (все игроки)
     */
    public function shopHistory(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();

        $sql = '
            SELECT
                d.id,
                d.quantity,
                d.total_price,
                d.created_at,
                i.name           AS item_name,
                (CASE
                    WHEN d.quantity > 0
                        THEN d.total_price / d.quantity
                    ELSE NULL
                 END) AS unit_price,
                buyer.nickname   AS buyer_nick,
                seller.nickname  AS seller_nick
            FROM guild_shop_deals d
            LEFT JOIN guild_shop_items i ON d.item_id = i.id
            LEFT JOIN users buyer  ON d.buyer_id  = buyer.id
            LEFT JOIN users seller ON d.seller_id = seller.id
            ORDER BY d.created_at DESC
        ';

        $stmt  = $db->query($sql);
        $deals = $stmt->fetchAll();

        View::render('admin/shop_history', [
            'title' => 'История магазина (все игроки)',
            'deals' => $deals,
        ]);
    }

    /**
     * Каталог предметов — привязка названия к картинке
     */
    public function itemCatalog(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();
        $stmt = $db->query('SELECT * FROM item_catalog ORDER BY name ASC');
        $items = $stmt->fetchAll();

        View::render('admin/item_catalog', [
            'title' => 'Каталог предметов',
            'items' => $items,
        ]);
    }

    /**
     * Добавление новой записи в каталог предметов
     */
    public function itemCatalogAdd(): void
    {
        $this->requireAdmin();

        $name = trim($_POST['name'] ?? '');

        if ($name === '') {
            $this->redirect('admin/item-catalog');
        }

        $db = DB::getConnection();

        // Картинка — опциональна
        $imagePath = null;
        if (!empty($_FILES['image']['name'] ?? '')) {
            $imagePath = $this->handleItemImageUpload();
        }

        $stmt = $db->prepare(
            'INSERT INTO item_catalog (name, image_path)
             VALUES (:name, :image_path)'
        );
        $stmt->execute([
            'name'       => $name,
            'image_path' => $imagePath,
        ]);

        $_SESSION['success'] = 'Предмет добавлен в каталог.';
        $this->redirect('admin/item-catalog');
    }

    /**
     * Обновление записи каталога
     */
    public function itemCatalogUpdate(): void
    {
        $this->requireAdmin();

        $id   = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || $name === '') {
            $this->redirect('admin/item-catalog');
        }

        $db = DB::getConnection();

        $imagePath = null;
        if (!empty($_FILES['image']['name'] ?? '')) {
            $imagePath = $this->handleItemImageUpload();
        }

        if ($imagePath !== null) {
            $stmt = $db->prepare(
                'UPDATE item_catalog
                 SET name = :name, image_path = :image_path
                 WHERE id = :id'
            );
            $stmt->execute([
                'id'         => $id,
                'name'       => $name,
                'image_path' => $imagePath,
            ]);
        } else {
            $stmt = $db->prepare(
                'UPDATE item_catalog
                 SET name = :name
                 WHERE id = :id'
            );
            $stmt->execute([
                'id'   => $id,
                'name' => $name,
            ]);
        }

        $_SESSION['success'] = 'Запись каталога обновлена.';
        $this->redirect('admin/item-catalog');
    }

    /**
     * Удаление записи каталога
     */
    public function itemCatalogDelete(): void
    {
        $this->requireAdmin();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('admin/item-catalog');
        }

        $db = DB::getConnection();

        $stmt = $db->prepare('DELETE FROM item_catalog WHERE id = :id');
        $stmt->execute(['id' => $id]);

        $_SESSION['success'] = 'Запись каталога удалена.';
        $this->redirect('admin/item-catalog');
    }

    /**
     * Загрузка картинки предмета каталога
     */
    private function handleItemImageUpload(): string
    {
        if (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Ошибка загрузки картинки предмета.';
            header('Location: /admin/item-catalog');
            exit;
        }

        $file    = $_FILES['image'];
        $ext     = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed, true)) {
            $_SESSION['flash_error'] = 'Недопустимый формат картинки (разрешены: jpg, png, gif, webp).';
            header('Location: /admin/item-catalog');
            exit;
        }

        // Папка с картинками магазина
        $dir = BASE_PATH . '/images/shop';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'item_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $path     = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            $_SESSION['flash_error'] = 'Не удалось сохранить картинку предмета.';
            header('Location: /admin/item-catalog');
            exit;
        }

        // В БД храним относительный путь
        return '/images/shop/' . $filename;
    }

    // ==========================================================
    // Обменник — управление заявками
    // ==========================================================

    /**
     * Страница управления обменником
     */
    public function exchange(): void
    {
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        // Текущий курс
        $rate = $this->getSetting('exchange_rate', 10);
        
        // Ожидающие заявки
        $stmt = $db->query('
            SELECT er.*, u.nickname, u.email 
            FROM exchange_requests er
            JOIN users u ON er.user_id = u.id
            WHERE er.status = "pending"
            ORDER BY er.created_at ASC
        ');
        $pendingRequests = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // История (все заявки, последние 50)
        $stmt = $db->query('
            SELECT er.*, u.nickname, u.email 
            FROM exchange_requests er
            JOIN users u ON er.user_id = u.id
            ORDER BY er.created_at DESC
            LIMIT 50
        ');
        $history = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('admin/exchange', [
            'title' => 'Управление обменником',
            'rate' => (int)$rate,
            'pendingRequests' => $pendingRequests,
            'history' => $history,
        ]);
    }

    /**
     * Обновить курс обмена
     */
    public function updateExchangeRate(): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $rate = max(1, (int)($_POST['rate'] ?? 10));
        
        $db = DB::getConnection();
        $stmt = $db->prepare('
            INSERT INTO guild_settings (setting_key, setting_value) 
            VALUES ("exchange_rate", :val)
            ON DUPLICATE KEY UPDATE setting_value = :val
        ');
        $stmt->execute(['val' => $rate]);
        
        $_SESSION['flash_success'] = 'Курс обмена обновлён: ' . $rate . ' л = 1 голда';
        header('Location: /admin/exchange');
        exit;
    }

    /**
     * Одобрить заявку на обмен
     */
    public function approveExchange(): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $requestId = (int)($_POST['request_id'] ?? 0);
        if (!$requestId) {
            header('Location: /admin/exchange');
            exit;
        }
        
        $db = DB::getConnection();
        
        // Получаем заявку
        $stmt = $db->prepare('SELECT * FROM exchange_requests WHERE id = :id AND status = "pending"');
        $stmt->execute(['id' => $requestId]);
        $request = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$request) {
            $_SESSION['flash_error'] = 'Заявка не найдена';
            header('Location: /admin/exchange');
            exit;
        }
        
        $db->beginTransaction();
        try {
            // Если gold_to_beer — начисляем пиво
            if ($request['direction'] === 'gold_to_beer') {
                $stmt = $db->prepare('UPDATE users SET beer_liters = beer_liters + :amount WHERE id = :id');
                $stmt->execute(['amount' => $request['beer_amount'], 'id' => $request['user_id']]);
            }
            
            // Обновляем статус заявки
            $stmt = $db->prepare('UPDATE exchange_requests SET status = "approved", processed_at = NOW() WHERE id = :id');
            $stmt->execute(['id' => $requestId]);
            
            // Добавляем в историю
            $stmt = $db->prepare('
                INSERT INTO exchange_history (user_id, direction, beer_amount, gold_amount, rate_used)
                VALUES (:uid, :dir, :beer, :gold, :rate)
            ');
            $stmt->execute([
                'uid' => $request['user_id'],
                'dir' => $request['direction'],
                'beer' => $request['beer_amount'],
                'gold' => $request['gold_amount'],
                'rate' => $request['rate_at_request'],
            ]);
            
            $db->commit();
            $_SESSION['flash_success'] = 'Заявка одобрена';
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['flash_error'] = 'Ошибка при обработке заявки';
        }
        
        header('Location: /admin/exchange');
        exit;
    }

    /**
     * Отклонить заявку на обмен
     */
    public function rejectExchange(): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $requestId = (int)($_POST['request_id'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        
        if (!$requestId) {
            header('Location: /admin/exchange');
            exit;
        }
        
        $db = DB::getConnection();
        
        // Получаем заявку
        $stmt = $db->prepare('SELECT * FROM exchange_requests WHERE id = :id AND status = "pending"');
        $stmt->execute(['id' => $requestId]);
        $request = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$request) {
            $_SESSION['flash_error'] = 'Заявка не найдена';
            header('Location: /admin/exchange');
            exit;
        }
        
        $db->beginTransaction();
        try {
            // Если beer_to_gold — возвращаем пиво
            if ($request['direction'] === 'beer_to_gold') {
                $stmt = $db->prepare('UPDATE users SET beer_liters = beer_liters + :amount WHERE id = :id');
                $stmt->execute(['amount' => $request['beer_amount'], 'id' => $request['user_id']]);
            }
            
            // Обновляем статус заявки
            $stmt = $db->prepare('UPDATE exchange_requests SET status = "rejected", admin_comment = :comment, processed_at = NOW() WHERE id = :id');
            $stmt->execute(['id' => $requestId, 'comment' => $comment ?: null]);
            
            $db->commit();
            $_SESSION['flash_success'] = 'Заявка отклонена, пиво возвращено';
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['flash_error'] = 'Ошибка при обработке заявки';
        }
        
        header('Location: /admin/exchange');
        exit;
    }

    /**
     * Получить настройку
     */
    private function getSetting(string $key, $default = null)
    {
        $db = DB::getConnection();
        try {
            $stmt = $db->prepare('SELECT setting_value FROM guild_settings WHERE setting_key = :key');
            $stmt->execute(['key' => $key]);
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            return $result ? $result['setting_value'] : $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
