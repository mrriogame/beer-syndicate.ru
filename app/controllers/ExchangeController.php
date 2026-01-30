<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class ExchangeController extends Controller
{
    /**
     * Страница обменника
     */
    public function index(): void
    {
        $this->requireLogin();
        
        $db = DB::getConnection();
        $user = $this->currentUser();
        
        // Получаем курс обмена
        $rate = $this->getExchangeRate();
        
        // Получаем баланс пива пользователя
        $stmt = $db->prepare('SELECT beer_liters FROM users WHERE id = :id');
        $stmt->execute(['id' => $user['id']]);
        $userData = $stmt->fetch(\PDO::FETCH_ASSOC);
        $beerBalance = (int)($userData['beer_liters'] ?? 0);
        
        // Получаем заявки пользователя
        $stmt = $db->prepare('
            SELECT * FROM exchange_requests 
            WHERE user_id = :uid 
            ORDER BY created_at DESC 
            LIMIT 20
        ');
        $stmt->execute(['uid' => $user['id']]);
        $myRequests = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('exchange/index', [
            'title' => 'Обменник',
            'rate' => $rate,
            'beerBalance' => $beerBalance,
            'myRequests' => $myRequests,
        ]);
    }
    
    /**
     * Создание заявки на обмен пива на голду
     */
    public function beerToGold(): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $beerAmount = (int)($_POST['beer_amount'] ?? 0);
        
        if ($beerAmount < 10) {
            $_SESSION['flash_error'] = 'Минимум для обмена — 10 литров пива';
            header('Location: /exchange');
            exit;
        }
        
        $db = DB::getConnection();
        $user = $this->currentUser();
        $rate = $this->getExchangeRate();
        
        // Проверяем баланс
        $stmt = $db->prepare('SELECT beer_liters FROM users WHERE id = :id');
        $stmt->execute(['id' => $user['id']]);
        $userData = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ((int)$userData['beer_liters'] < $beerAmount) {
            $_SESSION['flash_error'] = 'Недостаточно литров пива';
            header('Location: /exchange');
            exit;
        }
        
        $goldAmount = $beerAmount / $rate;
        
        $db->beginTransaction();
        try {
            // Списываем пиво сразу
            $stmt = $db->prepare('UPDATE users SET beer_liters = beer_liters - :amount WHERE id = :id');
            $stmt->execute(['amount' => $beerAmount, 'id' => $user['id']]);
            
            // Создаём заявку
            $stmt = $db->prepare('
                INSERT INTO exchange_requests (user_id, direction, beer_amount, gold_amount, rate_at_request)
                VALUES (:uid, "beer_to_gold", :beer, :gold, :rate)
            ');
            $stmt->execute([
                'uid' => $user['id'],
                'beer' => $beerAmount,
                'gold' => $goldAmount,
                'rate' => $rate,
            ]);
            
            $db->commit();
            $_SESSION['flash_success'] = 'Заявка на обмен создана! Ожидайте подтверждения.';
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['flash_error'] = 'Ошибка при создании заявки';
        }
        
        header('Location: /exchange');
        exit;
    }
    
    /**
     * Создание заявки на обмен голды на пиво
     */
    public function goldToBeer(): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $goldAmount = (float)($_POST['gold_amount'] ?? 0);
        
        if ($goldAmount < 1) {
            $_SESSION['flash_error'] = 'Минимум для обмена — 1 голда';
            header('Location: /exchange');
            exit;
        }
        
        $db = DB::getConnection();
        $user = $this->currentUser();
        $rate = $this->getExchangeRate();
        
        $beerAmount = (int)($goldAmount * $rate);
        
        // Создаём заявку (пиво начислится после подтверждения)
        $stmt = $db->prepare('
            INSERT INTO exchange_requests (user_id, direction, beer_amount, gold_amount, rate_at_request)
            VALUES (:uid, "gold_to_beer", :beer, :gold, :rate)
        ');
        $stmt->execute([
            'uid' => $user['id'],
            'beer' => $beerAmount,
            'gold' => $goldAmount,
            'rate' => $rate,
        ]);
        
        $_SESSION['flash_success'] = 'Заявка создана! Переведите ' . number_format($goldAmount, 0, '', ' ') . ' голды на СаняДробовик через игровую почту.';
        header('Location: /exchange');
        exit;
    }
    
    /**
     * Получить курс обмена
     */
    private function getExchangeRate(): int
    {
        $db = DB::getConnection();
        try {
            $stmt = $db->prepare('SELECT setting_value FROM guild_settings WHERE setting_key = "exchange_rate"');
            $stmt->execute();
            $result = $stmt->fetch(\PDO::FETCH_ASSOC);
            return (int)($result['setting_value'] ?? 10);
        } catch (\Throwable $e) {
            return 10;
        }
    }
}
