<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;
use App\Core\HtmlSanitizer;

class NewsController extends Controller
{
    /**
     * Список всех новостей
     * GET /news
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        $stmt = $db->query('
            SELECT n.*, u.nickname as author_name, u.avatar_path as author_avatar,
                   (SELECT COUNT(*) FROM news_likes WHERE news_id = n.id) as likes_count,
                   (SELECT COUNT(*) FROM news_comments WHERE news_id = n.id) as comments_count
            FROM news n
            JOIN users u ON n.author_id = u.id
            WHERE n.is_published = 1
            ORDER BY n.created_at DESC
        ');
        $news = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('news/index', [
            'title' => 'Новости',
            'news' => $news,
        ]);
    }

    /**
     * Просмотр одной новости
     * GET /news/{slug}
     */
    public function show(string $slug): void
    {
        $db = DB::getConnection();
        
        // Получаем новость
        $stmt = $db->prepare('
            SELECT n.*, u.nickname as author_name, u.avatar_path as author_avatar,
                   (SELECT COUNT(*) FROM news_likes WHERE news_id = n.id) as likes_count
            FROM news n
            JOIN users u ON n.author_id = u.id
            WHERE n.slug = :slug AND n.is_published = 1
        ');
        $stmt->execute(['slug' => $slug]);
        $news = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$news) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Новость не найдена']);
            return;
        }
        
        // Увеличиваем счётчик просмотров
        $db->prepare('UPDATE news SET views_count = views_count + 1 WHERE id = :id')
           ->execute(['id' => $news['id']]);
        
        // Проверяем лайкнул ли текущий пользователь
        $userLiked = false;
        $currentUser = $this->currentUser();
        if ($currentUser) {
            $stmt = $db->prepare('SELECT 1 FROM news_likes WHERE news_id = :nid AND user_id = :uid');
            $stmt->execute(['nid' => $news['id'], 'uid' => $currentUser['id']]);
            $userLiked = (bool)$stmt->fetch();
        }
        
        // Получаем комментарии
        $stmt = $db->prepare('
            SELECT c.*, u.nickname, u.avatar_path,
                   (SELECT COUNT(*) FROM news_comment_likes WHERE comment_id = c.id) as likes_count
            FROM news_comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.news_id = :nid
            ORDER BY c.created_at ASC
        ');
        $stmt->execute(['nid' => $news['id']]);
        $comments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Проверяем лайки комментариев для текущего пользователя
        $commentLikes = [];
        if ($currentUser) {
            $stmt = $db->prepare('SELECT comment_id FROM news_comment_likes WHERE user_id = :uid');
            $stmt->execute(['uid' => $currentUser['id']]);
            $commentLikes = array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'comment_id');
        }
        
        View::render('news/show', [
            'title' => $news['title'],
            'news' => $news,
            'comments' => $comments,
            'userLiked' => $userLiked,
            'commentLikes' => $commentLikes,
        ]);
    }

    /**
     * Форма создания новости (только админ)
     * GET /news/create
     */
    public function createForm(): void
    {
        $this->requireAdmin();
        
        View::render('news/editor', [
            'title' => 'Создать новость',
            'mode' => 'create',
            'news' => null,
        ]);
    }

    /**
     * Сохранение новой новости
     * POST /news/create
     */
    public function createPost(): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $previewText = trim($_POST['preview_text'] ?? '');
        
        if ($title === '' || $content === '') {
            $_SESSION['flash_error'] = 'Заголовок и контент обязательны';
            header('Location: /news/create');
            exit;
        }
        
        // Генерируем slug из заголовка
        $slug = $this->generateSlug($title);
        
        // Санитизируем HTML контент (разрешаем больше тегов для редактора)
        $content = $this->sanitizeEditorContent($content);
        
        // Обрабатываем обложку
        $coverImage = null;
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $coverImage = $this->uploadCoverImage($_FILES['cover_image']);
        }
        
        $db = DB::getConnection();
        $currentUser = $this->currentUser();
        
        $stmt = $db->prepare('
            INSERT INTO news (author_id, title, slug, content, preview_text, cover_image)
            VALUES (:author_id, :title, :slug, :content, :preview_text, :cover_image)
        ');
        $stmt->execute([
            'author_id' => $currentUser['id'],
            'title' => $title,
            'slug' => $slug,
            'content' => $content,
            'preview_text' => $previewText ?: mb_substr(strip_tags($content), 0, 200),
            'cover_image' => $coverImage,
        ]);
        
        $_SESSION['flash_success'] = 'Новость опубликована!';
        header('Location: /news/' . $slug);
        exit;
    }

    /**
     * Форма редактирования новости
     * GET /news/{slug}/edit
     */
    public function editForm(string $slug): void
    {
        $this->requireAdmin();
        
        $db = DB::getConnection();
        $stmt = $db->prepare('SELECT * FROM news WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $news = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$news) {
            http_response_code(404);
            View::render('errors/404', ['title' => 'Новость не найдена']);
            return;
        }
        
        View::render('news/editor', [
            'title' => 'Редактировать новость',
            'mode' => 'edit',
            'news' => $news,
        ]);
    }

    /**
     * Сохранение изменений новости
     * POST /news/{slug}/edit
     */
    public function editPost(string $slug): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        $stmt = $db->prepare('SELECT * FROM news WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $news = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$news) {
            http_response_code(404);
            return;
        }
        
        $title = trim($_POST['title'] ?? '');
        $content = $_POST['content'] ?? '';
        $previewText = trim($_POST['preview_text'] ?? '');
        
        if ($title === '' || $content === '') {
            $_SESSION['flash_error'] = 'Заголовок и контент обязательны';
            header('Location: /news/' . $slug . '/edit');
            exit;
        }
        
        $content = $this->sanitizeEditorContent($content);
        
        // Обрабатываем обложку
        $coverImage = $news['cover_image'];
        if (!empty($_FILES['cover_image']['tmp_name'])) {
            $coverImage = $this->uploadCoverImage($_FILES['cover_image']);
        }
        
        $stmt = $db->prepare('
            UPDATE news 
            SET title = :title, content = :content, preview_text = :preview_text, cover_image = :cover_image
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $news['id'],
            'title' => $title,
            'content' => $content,
            'preview_text' => $previewText ?: mb_substr(strip_tags($content), 0, 200),
            'cover_image' => $coverImage,
        ]);
        
        $_SESSION['flash_success'] = 'Новость обновлена!';
        header('Location: /news/' . $slug);
        exit;
    }

    /**
     * Удаление новости
     * POST /news/{slug}/delete
     */
    public function delete(string $slug): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        $stmt = $db->prepare('DELETE FROM news WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        
        $_SESSION['flash_success'] = 'Новость удалена';
        header('Location: /news');
        exit;
    }

    /**
     * Лайк новости
     * POST /news/{slug}/like
     */
    public function like(string $slug): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $db = DB::getConnection();
        $currentUser = $this->currentUser();
        
        // Получаем ID новости
        $stmt = $db->prepare('SELECT id FROM news WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $news = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$news) {
            header('Location: /news');
            exit;
        }
        
        // Проверяем, есть ли уже лайк
        $stmt = $db->prepare('SELECT id FROM news_likes WHERE news_id = :nid AND user_id = :uid');
        $stmt->execute(['nid' => $news['id'], 'uid' => $currentUser['id']]);
        
        if ($stmt->fetch()) {
            // Убираем лайк
            $db->prepare('DELETE FROM news_likes WHERE news_id = :nid AND user_id = :uid')
               ->execute(['nid' => $news['id'], 'uid' => $currentUser['id']]);
        } else {
            // Ставим лайк
            $db->prepare('INSERT INTO news_likes (news_id, user_id) VALUES (:nid, :uid)')
               ->execute(['nid' => $news['id'], 'uid' => $currentUser['id']]);
        }
        
        header('Location: /news/' . $slug);
        exit;
    }

    /**
     * Добавление комментария
     * POST /news/{slug}/comment
     */
    public function addComment(string $slug): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $content = trim($_POST['content'] ?? '');
        
        if ($content === '') {
            header('Location: /news/' . $slug);
            exit;
        }
        
        $db = DB::getConnection();
        $currentUser = $this->currentUser();
        
        // Получаем ID новости
        $stmt = $db->prepare('SELECT id FROM news WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        $news = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$news) {
            header('Location: /news');
            exit;
        }
        
        $stmt = $db->prepare('
            INSERT INTO news_comments (news_id, user_id, content)
            VALUES (:nid, :uid, :content)
        ');
        $stmt->execute([
            'nid' => $news['id'],
            'uid' => $currentUser['id'],
            'content' => htmlspecialchars($content, ENT_QUOTES, 'UTF-8'),
        ]);
        
        header('Location: /news/' . $slug . '#comments');
        exit;
    }

    /**
     * Лайк комментария
     * POST /news/comment/{id}/like
     */
    public function likeComment(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $db = DB::getConnection();
        $currentUser = $this->currentUser();
        
        // Получаем комментарий и slug новости для редиректа
        $stmt = $db->prepare('
            SELECT c.id, n.slug 
            FROM news_comments c 
            JOIN news n ON c.news_id = n.id 
            WHERE c.id = :id
        ');
        $stmt->execute(['id' => $id]);
        $comment = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$comment) {
            header('Location: /news');
            exit;
        }
        
        // Проверяем, есть ли уже лайк
        $stmt = $db->prepare('SELECT id FROM news_comment_likes WHERE comment_id = :cid AND user_id = :uid');
        $stmt->execute(['cid' => $id, 'uid' => $currentUser['id']]);
        
        if ($stmt->fetch()) {
            $db->prepare('DELETE FROM news_comment_likes WHERE comment_id = :cid AND user_id = :uid')
               ->execute(['cid' => $id, 'uid' => $currentUser['id']]);
        } else {
            $db->prepare('INSERT INTO news_comment_likes (comment_id, user_id) VALUES (:cid, :uid)')
               ->execute(['cid' => $id, 'uid' => $currentUser['id']]);
        }
        
        header('Location: /news/' . $comment['slug'] . '#comments');
        exit;
    }

    /**
     * Удаление комментария (только админ или автор)
     * POST /news/comment/{id}/delete
     */
    public function deleteComment(int $id): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        
        $db = DB::getConnection();
        $currentUser = $this->currentUser();
        $isAdmin = ($currentUser['role'] ?? '') === 'admin';
        
        // Получаем комментарий
        $stmt = $db->prepare('
            SELECT c.*, n.slug 
            FROM news_comments c 
            JOIN news n ON c.news_id = n.id 
            WHERE c.id = :id
        ');
        $stmt->execute(['id' => $id]);
        $comment = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$comment) {
            header('Location: /news');
            exit;
        }
        
        // Проверяем права
        if (!$isAdmin && (int)$comment['user_id'] !== (int)$currentUser['id']) {
            $_SESSION['flash_error'] = 'Нет прав для удаления комментария';
            header('Location: /news/' . $comment['slug']);
            exit;
        }
        
        $db->prepare('DELETE FROM news_comments WHERE id = :id')->execute(['id' => $id]);
        
        header('Location: /news/' . $comment['slug'] . '#comments');
        exit;
    }

    /**
     * Загрузка изображения для редактора (AJAX)
     * POST /news/upload-image
     */
    public function uploadImage(): void
    {
        $this->requireAdmin();
        
        header('Content-Type: application/json');
        
        if (empty($_FILES['image']['tmp_name'])) {
            echo json_encode(['error' => 'Файл не загружен']);
            exit;
        }
        
        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            echo json_encode(['error' => 'Недопустимый тип файла']);
            exit;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['error' => 'Файл слишком большой (макс. 5MB)']);
            exit;
        }
        
        $uploadDir = BASE_PATH . '/public/images/news/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'img_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            echo json_encode(['url' => '/public/images/news/' . $filename]);
        } else {
            echo json_encode(['error' => 'Ошибка сохранения файла']);
        }
        exit;
    }

    /**
     * Генерация slug из заголовка
     */
    private function generateSlug(string $title): string
    {
        // Транслитерация
        $translitMap = [
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e',
            'ё' => 'yo', 'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k',
            'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
            'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'ts',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch', 'ъ' => '', 'ы' => 'y', 'ь' => '',
            'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E',
            'Ё' => 'Yo', 'Ж' => 'Zh', 'З' => 'Z', 'И' => 'I', 'Й' => 'Y', 'К' => 'K',
            'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O', 'П' => 'P', 'Р' => 'R',
            'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'Ts',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '',
            'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
        ];
        
        $slug = strtr($title, $translitMap);
        $slug = strtolower($slug);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        // Добавляем уникальный суффикс
        $slug .= '-' . substr(md5(microtime()), 0, 6);
        
        return $slug;
    }

    /**
     * Санитизация HTML из редактора
     */
    private function sanitizeEditorContent(string $html): string
    {
        // Разрешённые теги для редактора
        $allowedTags = '<p><br><strong><em><u><s><a><ul><ol><li><h1><h2><h3><blockquote><pre><code><img><span><div>';
        
        $html = strip_tags($html, $allowedTags);
        
        // Очищаем опасные атрибуты (оставляем только href, src, alt, class, style)
        $html = preg_replace('/(<[^>]+)\s+on\w+\s*=\s*["\'][^"\']*["\']/i', '$1', $html);
        $html = preg_replace('/(<[^>]+)\s+javascript:/i', '$1', $html);
        
        return $html;
    }

    /**
     * Загрузка обложки новости
     */
    private function uploadCoverImage(array $file): ?string
    {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            return null;
        }
        
        if ($file['size'] > 5 * 1024 * 1024) {
            return null;
        }
        
        $uploadDir = BASE_PATH . '/public/images/news/covers/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'cover_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return '/public/images/news/covers/' . $filename;
        }
        
        return null;
    }
}
