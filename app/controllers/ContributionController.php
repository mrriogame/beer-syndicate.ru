<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class ContributionController extends Controller
{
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
            $stmt = $db->prepare(
                "SELECT ce.id, ce.user_id, ce.points,
                        u.nickname, u.ingame_nick
                 FROM contribution_entries ce
                 JOIN users u ON u.id = ce.user_id
                 WHERE ce.week_id = :week_id
                 ORDER BY ce.points DESC, u.nickname ASC
                 LIMIT 10"
            );
            $stmt->execute(['week_id' => (int)$activeWeek['id']]);
            $entries = $stmt->fetchAll();
        }

        $archiveStmt = $db->query(
            "SELECT id, week_number, status, started_at, closed_at
             FROM contribution_weeks
             WHERE status = 'closed'
             ORDER BY week_number DESC"
        );
        $archiveWeeks = $archiveStmt->fetchAll();

        $this->view('contribution/index', [
            'title' => 'Топ по вкладу',
            'activeWeek' => $activeWeek,
            'entries' => $entries,
            'archiveWeeks' => $archiveWeeks,
        ]);
    }

    public function week(string $id): void
    {
        $id = (int)$id;
        // $id передаётся напрямую из роутера
        if ($id <= 0) {
            http_response_code(404);
            echo 'Неделя не найдена';
            return;
        }

        $db = DB::getConnection();

        $weekStmt = $db->prepare(
            "SELECT id, week_number, status, started_at, closed_at
             FROM contribution_weeks
             WHERE id = :id
             LIMIT 1"
        );
        $weekStmt->execute(['id' => $id]);
        $week = $weekStmt->fetch();

        if (!$week) {
            http_response_code(404);
            echo 'Неделя не найдена';
            return;
        }

        $entriesStmt = $db->prepare(
            "SELECT ce.id, ce.user_id, ce.points,
                    u.nickname, u.ingame_nick
             FROM contribution_entries ce
             JOIN users u ON u.id = ce.user_id
             WHERE ce.week_id = :week_id
             ORDER BY ce.points DESC, u.nickname ASC
             LIMIT 10"
        );
        $entriesStmt->execute(['week_id' => (int)$week['id']]);
        $entries = $entriesStmt->fetchAll();

        $this->view('contribution/week', [
            'title' => 'Топ по вкладу — неделя ' . (int)$week['week_number'],
            'week' => $week,
            'entries' => $entries,
        ]);
    }
}
