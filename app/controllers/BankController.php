<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class BankController extends Controller
{
    /**
     * Страница банка гильдии
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        // Получаем настройки
        $rate = $this->getSetting('exchange_rate', 10);
        $goldBalance = $this->getSetting('guild_bank_gold', 0);
        $beerBalance = (int)($goldBalance * $rate);
        
        $user = $this->currentUser();
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        
        // Получаем активный займ пользователя (если есть)
        $activeLoan = null;
        $pendingLoan = null;
        if ($user) {
            $stmt = $db->prepare("SELECT * FROM loans WHERE user_id = ? AND status = 'approved' LIMIT 1");
            $stmt->execute([$user['id']]);
            $activeLoan = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            $stmt = $db->prepare("SELECT * FROM loans WHERE user_id = ? AND status = 'pending' LIMIT 1");
            $stmt->execute([$user['id']]);
            $pendingLoan = $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        
        View::render('bank/index', [
            'title' => 'Банк гильдии',
            'goldBalance' => (float)$goldBalance,
            'beerBalance' => $beerBalance,
            'rate' => (int)$rate,
            'isAdmin' => $isAdmin,
            'activeLoan' => $activeLoan,
            'pendingLoan' => $pendingLoan,
        ]);
    }
    
    /**
     * Запрос займа
     */
    public function requestLoan(): void
    {
        $this->verifyCsrf();
        $user = $this->currentUser();
        if (!$user) {
            $_SESSION['flash_error'] = 'Необходимо авторизоваться';
            header('Location: /bank');
            exit;
        }
        
        $db = DB::getConnection();
        
        // Проверяем, нет ли уже активного или pending займа
        $stmt = $db->prepare("SELECT id FROM loans WHERE user_id = ? AND status IN ('pending', 'approved')");
        $stmt->execute([$user['id']]);
        if ($stmt->fetch()) {
            $_SESSION['flash_error'] = 'У вас уже есть активный займ или заявка на рассмотрении';
            header('Location: /bank');
            exit;
        }
        
        $amount = (int)($_POST['amount'] ?? 0);
        $returnDate = $_POST['return_date'] ?? '';
        $reason = trim($_POST['reason'] ?? '');
        
        // Валидация
        if ($amount < 100) {
            $_SESSION['flash_error'] = 'Минимальная сумма займа: 100 голды';
            header('Location: /bank');
            exit;
        }
        
        $goldBalance = (int)$this->getSetting('guild_bank_gold', 0);
        if ($amount > $goldBalance) {
            $_SESSION['flash_error'] = 'Нельзя запросить больше, чем есть в казне (' . number_format($goldBalance) . ' голды)';
            header('Location: /bank');
            exit;
        }
        
        if (empty($returnDate) || strtotime($returnDate) <= time()) {
            $_SESSION['flash_error'] = 'Укажите корректную дату возврата (в будущем)';
            header('Location: /bank');
            exit;
        }
        
        if (strlen($reason) < 10) {
            $_SESSION['flash_error'] = 'Опишите причину займа (минимум 10 символов)';
            header('Location: /bank');
            exit;
        }
        
        // Создаём заявку
        $stmt = $db->prepare("INSERT INTO loans (user_id, amount, reason, return_date, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$user['id'], $amount, $reason, $returnDate]);
        
        $_SESSION['flash_success'] = 'Заявка на займ отправлена! Ожидайте решения администрации.';
        header('Location: /bank');
        exit;
    }
    
    /**
     * Отмена заявки на займ (пользователем)
     */
    public function cancelLoan(): void
    {
        $this->verifyCsrf();
        $user = $this->currentUser();
        if (!$user) {
            header('Location: /bank');
            exit;
        }
        
        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM loans WHERE user_id = ? AND status = 'pending'");
        $stmt->execute([$user['id']]);
        
        $_SESSION['flash_success'] = 'Заявка отменена';
        header('Location: /bank');
        exit;
    }
    
    /**
     * Обновить баланс банка (только админ)
     */
    public function updateBalance(): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $goldBalance = (float)($_POST['gold_balance'] ?? 0);
        
        $db = DB::getConnection();
        $stmt = $db->prepare('
            INSERT INTO guild_settings (setting_key, setting_value) 
            VALUES ("guild_bank_gold", :val)
            ON DUPLICATE KEY UPDATE setting_value = :val
        ');
        $stmt->execute(['val' => $goldBalance]);
        
        $_SESSION['flash_success'] = 'Баланс банка обновлён';
        header('Location: /bank');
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
