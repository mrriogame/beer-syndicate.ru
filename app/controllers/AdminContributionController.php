<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class AdminContributionController extends Controller
{
    public function __construct()
    {
        $this->requireAdmin();
    }

    public function index(): void
    {
        $db = DB::getConnection();

        $activeWeekStmt = $db->query(
            "SELECT id, week_number, status, started_at, closed_at
             FROM contribution_weeks
             WHERE status = 'active'
             ORDER BY id DESC
             LIMIT 1"
        );
        $activeWeek = $activeWeekStmt->fetch() ?: null;

        $entries = [];
        if ($activeWeek) {
            $entriesStmt = $db->prepare(
                "SELECT ce.id, ce.user_id, ce.points,
                        u.nickname, u.ingame_nick
                 FROM contribution_entries ce
                 JOIN users u ON u.id = ce.user_id
                 WHERE ce.week_id = :week_id
                 ORDER BY ce.points DESC, u.nickname ASC"
            );
            $entriesStmt->execute(['week_id' => (int)$activeWeek['id']]);
            $entries = $entriesStmt->fetchAll();
        }

        $usersStmt = $db->query(
            "SELECT id, nickname, ingame_nick
             FROM users
             ORDER BY nickname ASC, ingame_nick ASC"
        );
        $users = $usersStmt->fetchAll();

        $archiveStmt = $db->query(
            "SELECT id, week_number, status, started_at, closed_at
             FROM contribution_weeks
             WHERE status = 'closed'
             ORDER BY week_number DESC"
        );
        $archiveWeeks = $archiveStmt->fetchAll();

        $this->view('admin/contribution', [
            'title' => 'Админка — топ по вкладу',
            'activeWeek' => $activeWeek,
            'entries' => $entries,
            'users' => $users,
            'archiveWeeks' => $archiveWeeks,
            'flash' => [
                'ok' => $_GET['ok'] ?? null,
                'err' => $_GET['err'] ?? null,
            ],
        ]);
    }

    public function startNewWeek(): void
    {
        $this->verifyCsrf();

        $db = DB::getConnection();

        $activeCount = (int)$db->query(
            "SELECT COUNT(*) AS c FROM contribution_weeks WHERE status = 'active'"
        )->fetch()['c'];

        if ($activeCount > 0) {
            $this->redirect('admin/contribution?err=' . urlencode('Уже есть активная неделя. Сначала закрой её.'));
        }

        $maxWeek = (int)$db->query(
            "SELECT COALESCE(MAX(week_number), 0) AS m FROM contribution_weeks"
        )->fetch()['m'];

        $nextWeek = $maxWeek + 1;

        $stmt = $db->prepare(
            "INSERT INTO contribution_weeks (week_number, status, started_at)
             VALUES (:week_number, 'active', NOW())"
        );
        $stmt->execute(['week_number' => $nextWeek]);

        $this->redirect('admin/contribution?ok=' . urlencode('Новая неделя создана: #' . $nextWeek));
    }

    public function closeWeek(): void
    {
        $this->verifyCsrf();

        $db = DB::getConnection();

        $weekStmt = $db->query(
            "SELECT id, week_number FROM contribution_weeks WHERE status = 'active' ORDER BY id DESC LIMIT 1"
        );
        $week = $weekStmt->fetch();

        if (!$week) {
            $this->redirect('admin/contribution?err=' . urlencode('Активной недели нет.'));
        }

        $upd = $db->prepare(
            "UPDATE contribution_weeks
             SET status = 'closed', closed_at = NOW()
             WHERE id = :id AND status = 'active'")
        ;
        $upd->execute(['id' => (int)$week['id']]);

        $this->redirect('admin/contribution?ok=' . urlencode('Неделя #' . (int)$week['week_number'] . ' закрыта и отправлена в архив.'));
    }

    public function saveEntry(): void
    {
        $this->verifyCsrf();

        $userId = (int)($_POST['user_id'] ?? 0);
        $points = (int)($_POST['points'] ?? 0);

        if ($userId <= 0 || $points < 0) {
            $this->redirect('admin/contribution?err=' . urlencode('Некорректные данные.'));
        }

        $db = DB::getConnection();

        $weekStmt = $db->query(
            "SELECT id, week_number FROM contribution_weeks WHERE status = 'active' ORDER BY id DESC LIMIT 1"
        );
        $week = $weekStmt->fetch();

        if (!$week) {
            $this->redirect('admin/contribution?err=' . urlencode('Сначала нужно начать новую неделю.'));
        }

        $weekId = (int)$week['id'];

        // Проверка лимита (10 игроков) только при добавлении нового
        $existsStmt = $db->prepare(
            "SELECT id FROM contribution_entries WHERE week_id = :week_id AND user_id = :user_id LIMIT 1"
        );
        $existsStmt->execute(['week_id' => $weekId, 'user_id' => $userId]);
        $existing = $existsStmt->fetch();

        if (!$existing) {
            $countStmt = $db->prepare("SELECT COUNT(*) AS c FROM contribution_entries WHERE week_id = :week_id");
            $countStmt->execute(['week_id' => $weekId]);
            $count = (int)$countStmt->fetch()['c'];
            if ($count >= 10) {
                $this->redirect('admin/contribution?err=' . urlencode('В топ на неделю можно добавить максимум 10 игроков.'));
            }
        }

        // Upsert
        if ($existing) {
            $upd = $db->prepare(
                "UPDATE contribution_entries
                 SET points = :points, updated_at = NOW()
                 WHERE id = :id AND week_id = :week_id"
            );
            $upd->execute([
                'points' => $points,
                'id' => (int)$existing['id'],
                'week_id' => $weekId,
            ]);
        } else {
            $ins = $db->prepare(
                "INSERT INTO contribution_entries (week_id, user_id, points, created_at, updated_at)
                 VALUES (:week_id, :user_id, :points, NOW(), NOW())"
            );
            $ins->execute([
                'week_id' => $weekId,
                'user_id' => $userId,
                'points' => $points,
            ]);
        }

        $this->redirect('admin/contribution?ok=' . urlencode('Сохранено.'));
    }

    public function deleteEntry(): void
    {
        $this->verifyCsrf();

        $entryId = (int)($_POST['entry_id'] ?? 0);
        if ($entryId <= 0) {
            $this->redirect('admin/contribution?err=' . urlencode('Некорректный ID записи.'));
        }

        $db = DB::getConnection();

        $weekStmt = $db->query(
            "SELECT id FROM contribution_weeks WHERE status = 'active' ORDER BY id DESC LIMIT 1"
        );
        $week = $weekStmt->fetch();
        if (!$week) {
            $this->redirect('admin/contribution?err=' . urlencode('Активной недели нет.'));
        }

        $del = $db->prepare(
            "DELETE FROM contribution_entries WHERE id = :id AND week_id = :week_id"
        );
        $del->execute(['id' => $entryId, 'week_id' => (int)$week['id']]);

        $this->redirect('admin/contribution?ok=' . urlencode('Запись удалена.'));
    }
}
