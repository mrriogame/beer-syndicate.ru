<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;
use App\Core\HtmlSanitizer;

class GuidesController extends Controller
{
    /**
     * Список гайдов с фильтрами
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        // Фильтры
        $search = trim($_GET['q'] ?? '');
        $authorId = (int)($_GET['author'] ?? 0);
        $category = trim($_GET['category'] ?? '');
        
        // Базовый запрос
        $sql = "
            SELECT g.*, u.nickname, u.avatar_path,
                   (SELECT COUNT(*) FROM guide_comments WHERE guide_id = g.id) as comments_count
            FROM guides g
            JOIN users u ON g.author_id = u.id
            WHERE g.status = 'approved'
        ";
        $params = [];
        
        // Поиск
        if ($search !== '') {
            $sql .= " AND (g.title LIKE :search OR g.description LIKE :search2)";
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }
        
        // Фильтр по автору
        if ($authorId > 0) {
            $sql .= " AND g.author_id = :author";
            $params['author'] = $authorId;
        }
        
        // Фильтр по категории
        if ($category !== '') {
            $sql .= " AND g.category = :category";
            $params['category'] = $category;
        }
        
        $sql .= " ORDER BY g.published_at DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $guides = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Получаем все категории
        $stmt = $db->query("SELECT DISTINCT category FROM guides WHERE status = 'approved' ORDER BY category");
        $categories = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        
        // Получаем всех авторов
        $stmt = $db->query("
            SELECT DISTINCT u.id, u.nickname 
            FROM users u 
            JOIN guides g ON g.author_id = u.id 
            WHERE g.status = 'approved'
            ORDER BY u.nickname
        ");
        $authors = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('guides/index', [
            'title' => 'Гайды',
            'guides' => $guides,
            'categories' => $categories,
            'authors' => $authors,
            'search' => $search,
            'selectedAuthor' => $authorId,
            'selectedCategory' => $category,
        ]);
    }
    
    /**
     * Просмотр гайда
     */
    public function show(int $id): void
    {
        $db = DB::getConnection();
        
        // Получаем гайд
        $stmt = $db->prepare("
            SELECT g.*, u.nickname, u.avatar_path, u.id as author_user_id
            FROM guides g
            JOIN users u ON g.author_id = u.id
            WHERE g.id = :id AND g.status = 'approved'
        ");
        $stmt->execute(['id' => $id]);
        $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$guide) {
            http_response_code(404);
            echo "Гайд не найден";
            return;
        }
        
        // Увеличиваем просмотры
        $db->prepare("UPDATE guides SET views = views + 1 WHERE id = :id")->execute(['id' => $id]);
        
        // Получаем комментарии
        $stmt = $db->prepare("
            SELECT c.*, u.nickname, u.avatar_path
            FROM guide_comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.guide_id = :gid
            ORDER BY c.created_at ASC
        ");
        $stmt->execute(['gid' => $id]);
        $comments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Проверяем голос текущего пользователя
        $user = $this->currentUser();
        $userVote = null;
        if ($user) {
            $stmt = $db->prepare("SELECT vote_type FROM guide_votes WHERE guide_id = :gid AND user_id = :uid");
            $stmt->execute(['gid' => $id, 'uid' => $user['id']]);
            $userVote = $stmt->fetchColumn();
        }
        
        View::render('guides/show', [
            'title' => $guide['title'],
            'guide' => $guide,
            'comments' => $comments,
            'userVote' => $userVote,
        ]);
    }
    
    /**
     * Форма создания гайда
     */
    public function createForm(): void
    {
        $this->requireLogin();
        
        $db = DB::getConnection();
        
        // Получаем существующие категории
        $stmt = $db->query("SELECT DISTINCT category FROM guides ORDER BY category");
        $categories = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        
        View::render('guides/editor', [
            'title' => 'Создать гайд',
            'guide' => null,
            'categories' => $categories,
        ]);
    }
    
    /**
     * Сохранение нового гайда
     */
    public function store(): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $user = $this->currentUser();
        
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $content = $_POST['content'] ?? '';
        $category = trim($_POST['category_new'] ?? '') ?: trim($_POST['category'] ?? '');
        
        if ($title === '' || $content === '' || $category === '') {
            $_SESSION['flash_error'] = 'Заполните все обязательные поля';
            header('Location: /guides/create');
            exit;
        }
        
        $db = DB::getConnection();
        
        // Генерируем slug
        $slug = $this->generateSlug($title);
        
        // Обработка обложки
        $coverPath = null;
        if (!empty($_FILES['cover']['tmp_name'])) {
            $coverPath = $this->uploadCover($_FILES['cover']);
        }
        
        // Сохраняем гайд со статусом pending
        $stmt = $db->prepare("
            INSERT INTO guides (author_id, title, slug, description, content, cover_path, category, status)
            VALUES (:author, :title, :slug, :desc, :content, :cover, :cat, 'pending')
        ");
        $stmt->execute([
            'author' => $user['id'],
            'title' => $title,
            'slug' => $slug,
            'desc' => $description,
            'content' => $content,
            'cover' => $coverPath,
            'cat' => $category,
        ]);
        
        $_SESSION['flash_success'] = 'Гайд отправлен на модерацию!';
        header('Location: /guides/my');
        exit;
    }
    
    /**
     * Мои гайды
     */
    public function myGuides(): void
    {
        $this->requireLogin();
        
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            SELECT g.*, 
                   (SELECT COUNT(*) FROM guide_comments WHERE guide_id = g.id) as comments_count
            FROM guides g
            WHERE g.author_id = :uid
            ORDER BY g.created_at DESC
        ");
        $stmt->execute(['uid' => $user['id']]);
        $guides = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Получаем ожидающие редактирования
        $stmt = $db->prepare("
            SELECT ge.*, g.title as original_title
            FROM guide_edits ge
            JOIN guides g ON ge.guide_id = g.id
            WHERE ge.author_id = :uid AND ge.status = 'pending'
        ");
        $stmt->execute(['uid' => $user['id']]);
        $pendingEdits = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('guides/my', [
            'title' => 'Мои гайды',
            'guides' => $guides,
            'pendingEdits' => $pendingEdits,
        ]);
    }
    
    /**
     * Форма редактирования
     */
    public function editForm(int $id): void
    {
        $this->requireLogin();
        
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $stmt = $db->prepare("SELECT * FROM guides WHERE id = :id AND author_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $user['id']]);
        $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$guide && ($user['role'] ?? '') !== 'admin') {
            $_SESSION['flash_error'] = 'Гайд не найден или нет доступа';
            header('Location: /guides/my');
            exit;
        }
        
        // Для админа получаем любой гайд
        if (!$guide) {
            $stmt = $db->prepare("SELECT * FROM guides WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        
        // Существующие категории
        $stmt = $db->query("SELECT DISTINCT category FROM guides ORDER BY category");
        $categories = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        
        View::render('guides/editor', [
            'title' => 'Редактировать гайд',
            'guide' => $guide,
            'categories' => $categories,
        ]);
    }
    
    /**
     * Сохранение редактирования
     */
    public function update(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        // Проверяем права
        $stmt = $db->prepare("SELECT * FROM guides WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$guide) {
            $_SESSION['flash_error'] = 'Гайд не найден';
            header('Location: /guides/my');
            exit;
        }
        
        $isAdmin = ($user['role'] ?? '') === 'admin';
        $isAuthor = (int)$guide['author_id'] === (int)$user['id'];
        
        if (!$isAdmin && !$isAuthor) {
            $_SESSION['flash_error'] = 'Нет доступа';
            header('Location: /guides/my');
            exit;
        }
        
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $content = $_POST['content'] ?? '';
        $category = trim($_POST['category_new'] ?? '') ?: trim($_POST['category'] ?? '');
        
        // Обработка обложки
        $coverPath = $guide['cover_path'];
        if (!empty($_FILES['cover']['tmp_name'])) {
            $coverPath = $this->uploadCover($_FILES['cover']);
        }
        
        // Админ сохраняет напрямую
        if ($isAdmin) {
            $stmt = $db->prepare("
                UPDATE guides 
                SET title = :title, description = :desc, content = :content, 
                    cover_path = :cover, category = :cat
                WHERE id = :id
            ");
            $stmt->execute([
                'title' => $title,
                'desc' => $description,
                'content' => $content,
                'cover' => $coverPath,
                'cat' => $category,
                'id' => $id,
            ]);
            
            $_SESSION['flash_success'] = 'Гайд обновлён';
            header('Location: /guides/' . $id);
            exit;
        }
        
        // Автор — создаём заявку на редактирование
        $stmt = $db->prepare("
            INSERT INTO guide_edits (guide_id, author_id, title, description, content, cover_path, category)
            VALUES (:gid, :uid, :title, :desc, :content, :cover, :cat)
        ");
        $stmt->execute([
            'gid' => $id,
            'uid' => $user['id'],
            'title' => $title,
            'desc' => $description,
            'content' => $content,
            'cover' => $coverPath,
            'cat' => $category,
        ]);
        
        // Меняем статус гайда
        $db->prepare("UPDATE guides SET status = 'pending_edit' WHERE id = :id")->execute(['id' => $id]);
        
        $_SESSION['flash_success'] = 'Изменения отправлены на модерацию';
        header('Location: /guides/my');
        exit;
    }
    
    /**
     * Голосование (лайк/дизлайк)
     */
    public function vote(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $user = $this->currentUser();
        $voteType = $_POST['vote'] ?? '';
        
        if (!in_array($voteType, ['like', 'dislike'])) {
            header('Location: /guides/' . $id);
            exit;
        }
        
        $db = DB::getConnection();
        
        // Получаем гайд
        $stmt = $db->prepare("SELECT author_id, likes_count, dislikes_count FROM guides WHERE id = :id AND status = 'approved'");
        $stmt->execute(['id' => $id]);
        $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$guide) {
            header('Location: /guides');
            exit;
        }
        
        // Нельзя голосовать за свой гайд
        if ((int)$guide['author_id'] === (int)$user['id']) {
            $_SESSION['flash_error'] = 'Нельзя голосовать за свой гайд';
            header('Location: /guides/' . $id);
            exit;
        }
        
        // Проверяем существующий голос
        $stmt = $db->prepare("SELECT id, vote_type FROM guide_votes WHERE guide_id = :gid AND user_id = :uid");
        $stmt->execute(['gid' => $id, 'uid' => $user['id']]);
        $existingVote = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $db->beginTransaction();
        try {
            if ($existingVote) {
                if ($existingVote['vote_type'] === $voteType) {
                    // Отмена голоса
                    $db->prepare("DELETE FROM guide_votes WHERE id = :id")->execute(['id' => $existingVote['id']]);
                    
                    if ($voteType === 'like') {
                        $db->prepare("UPDATE guides SET likes_count = likes_count - 1 WHERE id = :id")->execute(['id' => $id]);
                    } else {
                        $db->prepare("UPDATE guides SET dislikes_count = dislikes_count - 1 WHERE id = :id")->execute(['id' => $id]);
                    }
                } else {
                    // Смена голоса
                    $db->prepare("UPDATE guide_votes SET vote_type = :vote WHERE id = :id")
                       ->execute(['vote' => $voteType, 'id' => $existingVote['id']]);
                    
                    if ($voteType === 'like') {
                        $db->prepare("UPDATE guides SET likes_count = likes_count + 1, dislikes_count = dislikes_count - 1 WHERE id = :id")->execute(['id' => $id]);
                        // Начисляем пиво автору за лайк
                        $db->prepare("UPDATE users SET beer_liters = beer_liters + 10 WHERE id = :id")->execute(['id' => $guide['author_id']]);
                    } else {
                        $db->prepare("UPDATE guides SET likes_count = likes_count - 1, dislikes_count = dislikes_count + 1 WHERE id = :id")->execute(['id' => $id]);
                    }
                }
            } else {
                // Новый голос
                $db->prepare("INSERT INTO guide_votes (guide_id, user_id, vote_type) VALUES (:gid, :uid, :vote)")
                   ->execute(['gid' => $id, 'uid' => $user['id'], 'vote' => $voteType]);
                
                if ($voteType === 'like') {
                    $db->prepare("UPDATE guides SET likes_count = likes_count + 1 WHERE id = :id")->execute(['id' => $id]);
                    // Начисляем пиво автору за лайк
                    $db->prepare("UPDATE users SET beer_liters = beer_liters + 10 WHERE id = :id")->execute(['id' => $guide['author_id']]);
                } else {
                    $db->prepare("UPDATE guides SET dislikes_count = dislikes_count + 1 WHERE id = :id")->execute(['id' => $id]);
                }
            }
            
            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
        }
        
        header('Location: /guides/' . $id);
        exit;
    }
    
    /**
     * Добавить комментарий
     */
    public function addComment(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $user = $this->currentUser();
        $content = trim($_POST['comment'] ?? '');
        
        if ($content === '') {
            header('Location: /guides/' . $id);
            exit;
        }
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            INSERT INTO guide_comments (guide_id, user_id, content)
            VALUES (:gid, :uid, :content)
        ");
        $stmt->execute([
            'gid' => $id,
            'uid' => $user['id'],
            'content' => $content,
        ]);
        
        header('Location: /guides/' . $id . '#comments');
        exit;
    }
    
    /**
     * Запрос на удаление
     */
    public function requestDelete(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $user = $this->currentUser();
        $reason = trim($_POST['reason'] ?? '');
        
        $db = DB::getConnection();
        
        // Проверяем что это гайд автора
        $stmt = $db->prepare("SELECT id FROM guides WHERE id = :id AND author_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $user['id']]);
        
        if (!$stmt->fetch()) {
            $_SESSION['flash_error'] = 'Гайд не найден';
            header('Location: /guides/my');
            exit;
        }
        
        $stmt = $db->prepare("
            INSERT INTO guide_delete_requests (guide_id, author_id, reason)
            VALUES (:gid, :uid, :reason)
        ");
        $stmt->execute([
            'gid' => $id,
            'uid' => $user['id'],
            'reason' => $reason,
        ]);
        
        $_SESSION['flash_success'] = 'Запрос на удаление отправлен';
        header('Location: /guides/my');
        exit;
    }
    
    /**
     * Загрузка изображения для редактора
     */
    public function uploadImage(): void
    {
        $this->requireLogin();
        
        header('Content-Type: application/json');
        
        if (empty($_FILES['image']['tmp_name'])) {
            echo json_encode(['error' => 'Файл не загружен']);
            exit;
        }
        
        $file = $_FILES['image'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($ext, $allowed)) {
            echo json_encode(['error' => 'Недопустимый формат']);
            exit;
        }
        
        $dir = BASE_PATH . '/public/images/guides';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        
        $filename = 'img_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $path = $dir . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $path)) {
            echo json_encode([
                'success' => true,
                'url' => '/public/images/guides/' . $filename,
            ]);
        } else {
            echo json_encode(['error' => 'Ошибка загрузки']);
        }
        exit;
    }
    
    /**
     * Генерация slug
     */
    private function generateSlug(string $title): string
    {
        $slug = mb_strtolower($title);
        $slug = preg_replace('/[^a-zа-яё0-9\s-]/u', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Транслитерация
        $tr = [
            'а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'yo',
            'ж'=>'zh','з'=>'z','и'=>'i','й'=>'y','к'=>'k','л'=>'l','м'=>'m',
            'н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u',
            'ф'=>'f','х'=>'h','ц'=>'ts','ч'=>'ch','ш'=>'sh','щ'=>'sch',
            'ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
        ];
        $slug = strtr($slug, $tr);
        
        return $slug . '-' . time();
    }
    
    /**
     * Загрузка обложки
     */
    private function uploadCover(array $file): ?string
    {
        if (empty($file['tmp_name'])) {
            return null;
        }
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($ext, $allowed)) {
            return null;
        }
        
        $dir = BASE_PATH . '/public/images/guides/covers';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        
        $filename = 'cover_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $path = $dir . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $path)) {
            return '/public/images/guides/covers/' . $filename;
        }
        
        return null;
    }
}
