<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class AdminLoansController extends Controller
{
    public function __construct()
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user || ($user['role'] ?? '') !== 'admin') {
            header('Location: /');
            exit;
        }
    }
    
    /**
     * Главная страница управления займами
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        // Pending заявки
        $stmt = $db->query("
            SELECT l.*, u.nickname, u.ingame_nick 
            FROM loans l 
            JOIN users u ON l.user_id = u.id 
            WHERE l.status = 'pending' 
            ORDER BY l.created_at ASC
        ");
        $pendingLoans = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Активные займы
        $stmt = $db->query("
            SELECT l.*, u.nickname, u.ingame_nick 
            FROM loans l 
            JOIN users u ON l.user_id = u.id 
            WHERE l.status = 'approved' 
            ORDER BY l.return_date ASC
        ");
        $activeLoans = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Статистика
        $stmt = $db->query("SELECT SUM(amount) as total FROM loans WHERE status = 'approved'");
        $totalLoaned = $stmt->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
        
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM loans WHERE status = 'approved'");
        $activeCount = $stmt->fetch(\PDO::FETCH_ASSOC)['cnt'] ?? 0;
        
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM loans WHERE status = 'approved' AND return_date < CURDATE()");
        $overdueCount = $stmt->fetch(\PDO::FETCH_ASSOC)['cnt'] ?? 0;
        
        // История (последние 20)
        $stmt = $db->query("SELECT * FROM loans_history ORDER BY returned_at DESC LIMIT 20");
        $history = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('admin/loans', [
            'title' => 'Управление займами',
            'pendingLoans' => $pendingLoans,
            'activeLoans' => $activeLoans,
            'totalLoaned' => (int)$totalLoaned,
            'activeCount' => (int)$activeCount,
            'overdueCount' => (int)$overdueCount,
            'history' => $history,
        ]);
    }
    
    /**
     * Одобрить займ
     */
    public function approve(): void
    {
        $this->verifyCsrf();
        
        $loanId = (int)($_POST['loan_id'] ?? 0);
        $adminComment = trim($_POST['admin_comment'] ?? '');
        
        $db = DB::getConnection();
        $admin = $_SESSION['user'];
        
        // Получаем займ
        $stmt = $db->prepare("SELECT l.*, u.nickname FROM loans l JOIN users u ON l.user_id = u.id WHERE l.id = ? AND l.status = 'pending'");
        $stmt->execute([$loanId]);
        $loan = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$loan) {
            $_SESSION['flash_error'] = 'Заявка не найдена';
            header('Location: /admin/loans');
            exit;
        }
        
        // Проверяем баланс казны
        $stmt = $db->query("SELECT setting_value FROM guild_settings WHERE setting_key = 'guild_bank_gold'");
        $bankBalance = (int)($stmt->fetchColumn() ?: 0);
        
        if ($loan['amount'] > $bankBalance) {
            $_SESSION['flash_error'] = 'В казне недостаточно средств';
            header('Location: /admin/loans');
            exit;
        }
        
        // Одобряем
        $stmt = $db->prepare("UPDATE loans SET status = 'approved', approved_at = NOW(), approved_by = ?, admin_comment = ? WHERE id = ?");
        $stmt->execute([$admin['id'], $adminComment, $loanId]);
        
        // Уменьшаем баланс казны
        $newBalance = $bankBalance - $loan['amount'];
        $stmt = $db->prepare("UPDATE guild_settings SET setting_value = ? WHERE setting_key = 'guild_bank_gold'");
        $stmt->execute([$newBalance]);
        
        $_SESSION['flash_success'] = 'Займ одобрен. Средства списаны из казны.';
        header('Location: /admin/loans');
        exit;
    }
    
    /**
     * Отклонить займ
     */
    public function reject(): void
    {
        $this->verifyCsrf();
        
        $loanId = (int)($_POST['loan_id'] ?? 0);
        $adminComment = trim($_POST['admin_comment'] ?? '');
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("UPDATE loans SET status = 'rejected', admin_comment = ? WHERE id = ? AND status = 'pending'");
        $stmt->execute([$adminComment, $loanId]);
        
        $_SESSION['flash_success'] = 'Заявка отклонена';
        header('Location: /admin/loans');
        exit;
    }
    
    /**
     * Отметить возврат долга
     */
    public function markReturned(): void
    {
        $this->verifyCsrf();
        
        $loanId = (int)($_POST['loan_id'] ?? 0);
        
        $db = DB::getConnection();
        $admin = $_SESSION['user'];
        
        // Получаем займ
        $stmt = $db->prepare("
            SELECT l.*, u.nickname, a.nickname as admin_nickname 
            FROM loans l 
            JOIN users u ON l.user_id = u.id 
            LEFT JOIN users a ON l.approved_by = a.id
            WHERE l.id = ? AND l.status = 'approved'
        ");
        $stmt->execute([$loanId]);
        $loan = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$loan) {
            $_SESSION['flash_error'] = 'Займ не найден';
            header('Location: /admin/loans');
            exit;
        }
        
        // Записываем в историю
        $stmt = $db->prepare("
            INSERT INTO loans_history 
            (loan_id, user_id, user_nickname, amount, reason, return_date, actual_return_date, approved_by_nickname, created_at, returned_at)
            VALUES (?, ?, ?, ?, ?, ?, CURDATE(), ?, ?, NOW())
        ");
        $stmt->execute([
            $loan['id'],
            $loan['user_id'],
            $loan['nickname'],
            $loan['amount'],
            $loan['reason'],
            $loan['return_date'],
            $loan['admin_nickname'],
            $loan['created_at'],
        ]);
        
        // Обновляем статус
        $stmt = $db->prepare("UPDATE loans SET status = 'returned', returned_at = NOW() WHERE id = ?");
        $stmt->execute([$loanId]);
        
        // Возвращаем в казну
        $stmt = $db->query("SELECT setting_value FROM guild_settings WHERE setting_key = 'guild_bank_gold'");
        $bankBalance = (int)($stmt->fetchColumn() ?: 0);
        $newBalance = $bankBalance + $loan['amount'];
        
        $stmt = $db->prepare("UPDATE guild_settings SET setting_value = ? WHERE setting_key = 'guild_bank_gold'");
        $stmt->execute([$newBalance]);
        
        $_SESSION['flash_success'] = 'Долг отмечен как возвращённый. Средства зачислены в казну.';
        header('Location: /admin/loans');
        exit;
    }
}
