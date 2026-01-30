<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use PDO;
use Throwable;

class RouletteController extends Controller
{
    private const EVENT_CODE = 'new_year_roulette';
    private const MAX_SPINS  = 3;

    // ======================
    // Public pages
    // ======================

    public function index(): void
    {
        $this->requireLogin();

        $db = DB::getConnection();
        $this->ensureSettingsRow($db);

        $user = $this->currentUser();
        $isAdmin = (($user['role'] ?? '') === 'admin');

        $settings    = $this->getSettings($db);
        $participant = $this->getParticipant($db, (int)$user['id']);
        $wins        = [];

        // Призы для визуальной ленты
        $stmt = $db->prepare('SELECT id, title, image_path FROM event_roulette_prizes WHERE event_code = ? ORDER BY id ASC');
        $stmt->execute([self::EVENT_CODE]);
        $prizes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($participant) {
            $wins = $this->getUserWins($db, (int)$user['id']);
        }

        $this->view('roulette/index', [
            'title'       => 'Новогодняя рулетка',
            'settings'    => $settings,
            'participant' => $participant,
            'wins'        => $wins,
            'prizes'      => $prizes,
            'isAdmin'     => $isAdmin,
            'baseSpins'   => self::MAX_SPINS,
            'isRoulette'  => true,
        ]);
    }

    public function register(): void
    {
        $this->requireLogin();

        $db = DB::getConnection();
        $this->ensureSettingsRow($db);
        $settings = $this->getSettings($db);

        if (!(int)($settings['allow_registration'] ?? 1)) {
            $this->redirect('roulette');
        }

        $user = $this->currentUser();
        $userId = (int)$user['id'];

        $existing = $this->getParticipant($db, $userId);
        if (!$existing) {
            $stmt = $db->prepare(
                'INSERT INTO event_roulette_participants (event_code, user_id, registered_at, spins_left, is_approved)
                 VALUES (?, ?, NOW(), ?, 0)'
            );
            $stmt->execute([self::EVENT_CODE, $userId, self::MAX_SPINS]);
        }

        $this->redirect('roulette');
    }

    /**
     * POST /roulette/spin
     * Возвращает JSON: ok + приз.
     */
    public function spin(): void
    {
        $this->requireLogin();

        $db = DB::getConnection();
        $this->ensureSettingsRow($db);
        $settings = $this->getSettings($db);

        $user = $this->currentUser();
        $userId = (int)$user['id'];

        if (!(int)($settings['is_active'] ?? 0)) {
            $this->json(['ok' => false, 'message' => 'Рулетка сейчас закрыта.']);
            return;
        }

        $participant = $this->getParticipant($db, $userId);
        if (!$participant) {
            $this->json(['ok' => false, 'message' => 'Сначала нажми «Участвовать».']);
            return;
        }

        if (!(int)($participant['is_approved'] ?? 0)) {
            $this->json(['ok' => false, 'message' => 'Тебя ещё не добавили в рулетку. Подожди подтверждения.']);
            return;
        }

        $spinsLeft = (int)($participant['spins_left'] ?? 0);
        if ($spinsLeft <= 0) {
            $this->json(['ok' => false, 'message' => 'У тебя больше нет круток.']);
            return;
        }

        $spinNumber = (self::MAX_SPINS - $spinsLeft) + 1; // 1..3

        try {
            $db->beginTransaction();

            // Берём назначение на текущий спин
            $stmt = $db->prepare(
                'SELECT ar.id, ar.prize_id, p.title, p.description, p.image_path
                 FROM event_roulette_assigned_rewards ar
                 JOIN event_roulette_prizes p ON p.id = ar.prize_id
                 WHERE ar.event_code = ? AND ar.user_id = ? AND ar.spin_number = ? AND ar.is_received = 0
                 FOR UPDATE'
            );
            $stmt->execute([self::EVENT_CODE, $userId, $spinNumber]);
            $assigned = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$assigned) {
                $db->rollBack();
                $this->json(['ok' => false, 'message' => 'Дед Мороз ещё готовит твои подарки 🙂']);
                return;
            }

            // Помечаем полученным
            $stmt = $db->prepare('UPDATE event_roulette_assigned_rewards SET is_received = 1, received_at = NOW() WHERE id = ?');
            $stmt->execute([(int)$assigned['id']]);

            // Снимаем крутку
            $stmt = $db->prepare(
                'UPDATE event_roulette_participants
                 SET spins_left = spins_left - 1
                 WHERE event_code = ? AND user_id = ? AND spins_left > 0'
            );
            $stmt->execute([self::EVENT_CODE, $userId]);

            $db->commit();

            $this->json([
                'ok' => true,
                'prize' => [
                    'id'          => (int)$assigned['prize_id'],
                    'title'       => (string)$assigned['title'],
                    'description' => (string)$assigned['description'],
                    'image'       => $assigned['image_path'],
                ],
                'spin_number' => $spinNumber,
            ]);
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            $this->json(['ok' => false, 'message' => 'Ошибка вращения рулетки.']);
        }
    }

    // ======================
    // Admin (separate panel)
    // ======================

    public function admin(): void
    {
        $this->requireAdmin();

        $db = DB::getConnection();
        $this->ensureSettingsRow($db);

        $settings = $this->getSettings($db);

        // Призы
        $pr = $db->prepare('SELECT * FROM event_roulette_prizes WHERE event_code = ? ORDER BY id DESC');
        $pr->execute([self::EVENT_CODE]);
        $prizes = $pr->fetchAll(PDO::FETCH_ASSOC);

        // Участники
        $pa = $db->prepare(
            'SELECT p.*, u.nickname, u.ingame_nick
             FROM event_roulette_participants p
             JOIN users u ON u.id = p.user_id
             WHERE p.event_code = ?
             ORDER BY p.registered_at DESC'
        );
        $pa->execute([self::EVENT_CODE]);
        $participants = $pa->fetchAll(PDO::FETCH_ASSOC);

        // Назначения (для отображения в таблице)
        $as = $db->prepare(
            'SELECT ar.*, pr.title AS prize_title
             FROM event_roulette_assigned_rewards ar
             JOIN event_roulette_prizes pr ON pr.id = ar.prize_id
             WHERE ar.event_code = ?'
        );
        $as->execute([self::EVENT_CODE]);
        $assignedRows = $as->fetchAll(PDO::FETCH_ASSOC);

        $assignedMap = [];
        foreach ($assignedRows as $r) {
            $assignedMap[(int)$r['user_id']][(int)$r['spin_number']] = $r;
        }

        $this->view('roulette/admin', [
            'title'       => 'Админка рулетки',
            'settings'    => $settings,
            'prizes'      => $prizes,
            'participants'=> $participants,
            'assignedMap' => $assignedMap,
            'baseSpins'   => self::MAX_SPINS,
            // НЕ включаем roulette-active тут
        ]);
    }

    public function adminToggleEvent(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();
        $this->ensureSettingsRow($db);

        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $allowReg = isset($_POST['allow_registration']) ? 1 : 0;

        $stmt = $db->prepare(
            'UPDATE event_roulette_settings
             SET is_active = ?, allow_registration = ?, updated_at = NOW()
             WHERE event_code = ?'
        );
        $stmt->execute([$isActive, $allowReg, self::EVENT_CODE]);

        $this->redirect('roulette/admin');
    }

    public function adminParticipantApprove(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $userId = (int)($_POST['user_id'] ?? 0);
        if ($userId > 0) {
            $stmt = $db->prepare(
                'UPDATE event_roulette_participants
                 SET is_approved = 1, approved_at = NOW()
                 WHERE event_code = ? AND user_id = ?'
            );
            $stmt->execute([self::EVENT_CODE, $userId]);
        }

        $this->redirect('roulette/admin');
    }

    /**
     * В админке поле "сколько круток" → name="spins_left"
     */
    public function adminParticipantReset(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $userId = (int)($_POST['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('roulette/admin');
        }

        // ВАЖНО: берём именно spins_left (как в admin.php)
        $spins = max(0, (int)($_POST['spins_left'] ?? 0));

        $stmt = $db->prepare(
            'UPDATE event_roulette_participants
             SET spins_left = ?
             WHERE event_code = ? AND user_id = ?'
        );
        $stmt->execute([$spins, self::EVENT_CODE, $userId]);

        // удаляем назначения/выигрыши
        if (isset($_POST['clear_wins'])) {
            $stmt = $db->prepare(
                'DELETE FROM event_roulette_assigned_rewards
                 WHERE event_code = ? AND user_id = ?'
            );
            $stmt->execute([self::EVENT_CODE, $userId]);
        }

        // снимаем "получено" (оставляя назначения)
        if (isset($_POST['unlock_assigned'])) {
            $stmt = $db->prepare(
                'UPDATE event_roulette_assigned_rewards
                 SET is_received = 0, received_at = NULL
                 WHERE event_code = ? AND user_id = ?'
            );
            $stmt->execute([self::EVENT_CODE, $userId]);
        }

        $this->redirect('roulette/admin');
    }

    public function adminPrizeAdd(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $image = trim((string)($_POST['image_path'] ?? ''));
        $isLimited = isset($_POST['is_limited']) ? 1 : 0;
        $limitTotal = $_POST['limit_total'] ?? null;
        $limitTotal = $isLimited ? (int)$limitTotal : null;

        if ($title !== '') {
            $stmt = $db->prepare(
                'INSERT INTO event_roulette_prizes (event_code, title, description, image_path, is_limited, limit_total, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, NOW())'
            );
            $stmt->execute([self::EVENT_CODE, $title, $description, $image ?: null, $isLimited, $limitTotal]);
        }

        $this->redirect('roulette/admin');
    }

    public function adminPrizeUpdate(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $id = (int)($_POST['id'] ?? 0);
        $title = trim((string)($_POST['title'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $image = trim((string)($_POST['image_path'] ?? ''));
        $isLimited = isset($_POST['is_limited']) ? 1 : 0;
        $limitTotal = $_POST['limit_total'] ?? null;
        $limitTotal = $isLimited ? (int)$limitTotal : null;

        if ($id > 0 && $title !== '') {
            $stmt = $db->prepare(
                'UPDATE event_roulette_prizes
                 SET title = ?, description = ?, image_path = ?, is_limited = ?, limit_total = ?
                 WHERE id = ? AND event_code = ?'
            );
            $stmt->execute([$title, $description, $image ?: null, $isLimited, $limitTotal, $id, self::EVENT_CODE]);
        }

        $this->redirect('roulette/admin');
    }

    public function adminPrizeDelete(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            // если уже назначен — не удаляем
            $stmt = $db->prepare('SELECT COUNT(*) AS cnt FROM event_roulette_assigned_rewards WHERE prize_id = ? AND event_code = ?');
            $stmt->execute([$id, self::EVENT_CODE]);
            $cnt = (int)($stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);

            if ($cnt === 0) {
                $stmt = $db->prepare('DELETE FROM event_roulette_prizes WHERE id = ? AND event_code = ?');
                $stmt->execute([$id, self::EVENT_CODE]);
            }
        }

        $this->redirect('roulette/admin');
    }

    public function adminAssign(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $userId = (int)($_POST['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('roulette/admin');
        }

        $chosen = [];
        for ($i = 1; $i <= self::MAX_SPINS; $i++) {
            $chosen[$i] = (int)($_POST['spin_' . $i] ?? 0);
        }

        // нельзя пустые
        foreach ($chosen as $spin => $prizeId) {
            if ($prizeId <= 0) {
                $this->redirect('roulette/admin');
            }
        }

        try {
            $db->beginTransaction();

            // текущие назначения (чтобы не перезаписать уже полученное)
            $stmt = $db->prepare('SELECT * FROM event_roulette_assigned_rewards WHERE event_code = ? AND user_id = ? FOR UPDATE');
            $stmt->execute([self::EVENT_CODE, $userId]);
            $existing = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $locked = [];
            foreach ($existing as $row) {
                if ((int)$row['is_received'] === 1) {
                    $locked[(int)$row['spin_number']] = (int)$row['prize_id'];
                }
            }
            foreach ($locked as $spin => $prizeId) {
                $chosen[$spin] = $prizeId;
            }

            // лимиты
            $desiredCounts = [];
            foreach ($chosen as $pid) {
                $desiredCounts[$pid] = ($desiredCounts[$pid] ?? 0) + 1;
            }

            $stmt = $db->prepare(
                'SELECT pr.id, pr.is_limited, pr.limit_total,
                        (SELECT COUNT(*) FROM event_roulette_assigned_rewards ar WHERE ar.event_code = ? AND ar.prize_id = pr.id) AS assigned_cnt
                 FROM event_roulette_prizes pr
                 WHERE pr.event_code = ?'
            );
            $stmt->execute([self::EVENT_CODE, self::EVENT_CODE]);
            $allPrizes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $prizeMeta = [];
            foreach ($allPrizes as $p) $prizeMeta[(int)$p['id']] = $p;

            $prevCounts = [];
            foreach ($existing as $row) {
                $pid = (int)$row['prize_id'];
                $prevCounts[$pid] = ($prevCounts[$pid] ?? 0) + 1;
            }

            foreach ($desiredCounts as $pid => $need) {
                if (!isset($prizeMeta[$pid])) throw new \RuntimeException('Unknown prize');

                $meta = $prizeMeta[$pid];
                $isLimited = (int)($meta['is_limited'] ?? 0);
                $limitTotal = ($meta['limit_total'] === null) ? null : (int)$meta['limit_total'];

                if ($isLimited && $limitTotal !== null) {
                    $assignedCnt = (int)($meta['assigned_cnt'] ?? 0);
                    $prev = (int)($prevCounts[$pid] ?? 0);
                    $newTotal = ($assignedCnt - $prev) + $need;
                    if ($newTotal > $limitTotal) throw new \RuntimeException('LIMIT_EXCEEDED');
                }
            }

            // upsert по spin_number
            for ($spin = 1; $spin <= self::MAX_SPINS; $spin++) {
                $prizeId = $chosen[$spin];

                $stmt = $db->prepare(
                    'SELECT id, is_received
                     FROM event_roulette_assigned_rewards
                     WHERE event_code = ? AND user_id = ? AND spin_number = ?
                     FOR UPDATE'
                );
                $stmt->execute([self::EVENT_CODE, $userId, $spin]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($row) {
                    if ((int)$row['is_received'] === 1) continue;
                    $stmt = $db->prepare('UPDATE event_roulette_assigned_rewards SET prize_id = ? WHERE id = ?');
                    $stmt->execute([$prizeId, (int)$row['id']]);
                } else {
                    $stmt = $db->prepare(
                        'INSERT INTO event_roulette_assigned_rewards (event_code, user_id, spin_number, prize_id, is_received)
                         VALUES (?, ?, ?, ?, 0)'
                    );
                    $stmt->execute([self::EVENT_CODE, $userId, $spin, $prizeId]);
                }
            }

            // авто-approve
            $stmt = $db->prepare(
                'UPDATE event_roulette_participants
                 SET is_approved = 1, approved_at = COALESCE(approved_at, NOW())
                 WHERE event_code = ? AND user_id = ?'
            );
            $stmt->execute([self::EVENT_CODE, $userId]);

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
        }

        $this->redirect('roulette/admin');
    }

    // ======================
    // Helpers
    // ======================

    private function ensureSettingsRow(PDO $db): void
    {
        $stmt = $db->prepare('SELECT COUNT(*) AS cnt FROM event_roulette_settings WHERE event_code = ?');
        $stmt->execute([self::EVENT_CODE]);
        $cnt = (int)($stmt->fetch(PDO::FETCH_ASSOC)['cnt'] ?? 0);

        if ($cnt === 0) {
            $stmt = $db->prepare(
                'INSERT INTO event_roulette_settings (event_code, is_active, allow_registration, created_at, updated_at)
                 VALUES (?, 0, 1, NOW(), NOW())'
            );
            $stmt->execute([self::EVENT_CODE]);
        }
    }

    private function getSettings(PDO $db): array
    {
        $stmt = $db->prepare('SELECT * FROM event_roulette_settings WHERE event_code = ? LIMIT 1');
        $stmt->execute([self::EVENT_CODE]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: ['is_active' => 0, 'allow_registration' => 1];
    }

    private function getParticipant(PDO $db, int $userId): ?array
    {
        $stmt = $db->prepare('SELECT * FROM event_roulette_participants WHERE event_code = ? AND user_id = ? LIMIT 1');
        $stmt->execute([self::EVENT_CODE, $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    private function getUserWins(PDO $db, int $userId): array
    {
        $stmt = $db->prepare(
            'SELECT ar.spin_number, ar.received_at, p.title, p.description, p.image_path
             FROM event_roulette_assigned_rewards ar
             JOIN event_roulette_prizes p ON p.id = ar.prize_id
             WHERE ar.event_code = ? AND ar.user_id = ? AND ar.is_received = 1
             ORDER BY ar.received_at ASC'
        );
        $stmt->execute([self::EVENT_CODE, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function json(array $payload): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
