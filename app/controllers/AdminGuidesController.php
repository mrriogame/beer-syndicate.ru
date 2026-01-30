<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class AdminGuidesController extends Controller
{
    /**
     * Админка гайдов
     */
    public function index(): void
    {
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        // Ожидающие новые гайды
        $stmt = $db->query("
            SELECT g.*, u.nickname 
            FROM guides g
            JOIN users u ON g.author_id = u.id
            WHERE g.status = 'pending'
            ORDER BY g.created_at ASC
        ");
        $pendingGuides = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Ожидающие редактирования
        $stmt = $db->query("
            SELECT ge.*, g.title as original_title, g.id as guide_id, u.nickname
            FROM guide_edits ge
            JOIN guides g ON ge.guide_id = g.id
            JOIN users u ON ge.author_id = u.id
            WHERE ge.status = 'pending'
            ORDER BY ge.created_at ASC
        ");
        $pendingEdits = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Запросы на удаление
        $stmt = $db->query("
            SELECT gdr.*, g.title, u.nickname
            FROM guide_delete_requests gdr
            JOIN guides g ON gdr.guide_id = g.id
            JOIN users u ON gdr.author_id = u.id
            WHERE gdr.status = 'pending'
            ORDER BY gdr.created_at ASC
        ");
        $deleteRequests = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Все гайды для управления
        $stmt = $db->query("
            SELECT g.*, u.nickname,
                   (SELECT COUNT(*) FROM guide_comments WHERE guide_id = g.id) as comments_count
            FROM guides g
            JOIN users u ON g.author_id = u.id
            ORDER BY g.created_at DESC
            LIMIT 100
        ");
        $allGuides = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('admin/guides', [
            'title' => 'Управление гайдами',
            'pendingGuides' => $pendingGuides,
            'pendingEdits' => $pendingEdits,
            'deleteRequests' => $deleteRequests,
            'allGuides' => $allGuides,
        ]);
    }
    
    /**
     * Просмотр гайда на модерации
     */
    public function preview(int $id): void
    {
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            SELECT g.*, u.nickname, u.avatar_path
            FROM guides g
            JOIN users u ON g.author_id = u.id
            WHERE g.id = :id
        ");
        $stmt->execute(['id' => $id]);
        $guide = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$guide) {
            $_SESSION['flash_error'] = 'Гайд не найден';
            header('Location: /admin/guides');
            exit;
        }
        
        View::render('admin/guide_preview', [
            'title' => 'Предпросмотр: ' . $guide['title'],
            'guide' => $guide,
        ]);
    }
    
    /**
     * Просмотр редактирования
     */
    public function previewEdit(int $editId): void
    {
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            SELECT ge.*, g.title as original_title, g.content as original_content, 
                   g.description as original_description, g.category as original_category,
                   u.nickname
            FROM guide_edits ge
            JOIN guides g ON ge.guide_id = g.id
            JOIN users u ON ge.author_id = u.id
            WHERE ge.id = :id
        ");
        $stmt->execute(['id' => $editId]);
        $edit = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$edit) {
            $_SESSION['flash_error'] = 'Редактирование не найдено';
            header('Location: /admin/guides');
            exit;
        }
        
        View::render('admin/guide_edit_preview', [
            'title' => 'Изменения: ' . $edit['original_title'],
            'edit' => $edit,
        ]);
    }
    
    /**
     * Одобрить новый гайд
     */
    public function approve(int $id): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            UPDATE guides 
            SET status = 'approved', published_at = NOW() 
            WHERE id = :id AND status = 'pending'
        ");
        $stmt->execute(['id' => $id]);
        
        $_SESSION['flash_success'] = 'Гайд одобрен и опубликован';
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Отклонить гайд
     */
    public function reject(int $id): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $reason = trim($_POST['reason'] ?? '');
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("
            UPDATE guides 
            SET status = 'rejected', reject_reason = :reason 
            WHERE id = :id AND status IN ('pending', 'pending_edit')
        ");
        $stmt->execute(['id' => $id, 'reason' => $reason]);
        
        $_SESSION['flash_success'] = 'Гайд отклонён';
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Одобрить редактирование
     */
    public function approveEdit(int $editId): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        // Получаем данные редактирования
        $stmt = $db->prepare("SELECT * FROM guide_edits WHERE id = :id AND status = 'pending'");
        $stmt->execute(['id' => $editId]);
        $edit = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$edit) {
            $_SESSION['flash_error'] = 'Редактирование не найдено';
            header('Location: /admin/guides');
            exit;
        }
        
        $db->beginTransaction();
        try {
            // Обновляем гайд
            $stmt = $db->prepare("
                UPDATE guides 
                SET title = :title, description = :desc, content = :content, 
                    cover_path = :cover, category = :cat, status = 'approved'
                WHERE id = :id
            ");
            $stmt->execute([
                'title' => $edit['title'],
                'desc' => $edit['description'],
                'content' => $edit['content'],
                'cover' => $edit['cover_path'],
                'cat' => $edit['category'],
                'id' => $edit['guide_id'],
            ]);
            
            // Помечаем редактирование как одобренное
            $db->prepare("UPDATE guide_edits SET status = 'approved' WHERE id = :id")
               ->execute(['id' => $editId]);
            
            $db->commit();
            $_SESSION['flash_success'] = 'Изменения применены';
        } catch (\Throwable $e) {
            $db->rollBack();
            $_SESSION['flash_error'] = 'Ошибка при применении изменений';
        }
        
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Отклонить редактирование
     */
    public function rejectEdit(int $editId): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $reason = trim($_POST['reason'] ?? '');
        
        $db = DB::getConnection();
        
        // Получаем guide_id
        $stmt = $db->prepare("SELECT guide_id FROM guide_edits WHERE id = :id");
        $stmt->execute(['id' => $editId]);
        $edit = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($edit) {
            // Возвращаем статус гайда
            $db->prepare("UPDATE guides SET status = 'approved' WHERE id = :id")
               ->execute(['id' => $edit['guide_id']]);
        }
        
        $db->prepare("UPDATE guide_edits SET status = 'rejected', reject_reason = :reason WHERE id = :id")
           ->execute(['id' => $editId, 'reason' => $reason]);
        
        $_SESSION['flash_success'] = 'Редактирование отклонено';
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Одобрить удаление
     */
    public function approveDelete(int $requestId): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        
        $stmt = $db->prepare("SELECT guide_id FROM guide_delete_requests WHERE id = :id");
        $stmt->execute(['id' => $requestId]);
        $request = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($request) {
            $db->prepare("DELETE FROM guides WHERE id = :id")->execute(['id' => $request['guide_id']]);
        }
        
        $_SESSION['flash_success'] = 'Гайд удалён';
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Отклонить запрос на удаление
     */
    public function rejectDelete(int $requestId): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        $db->prepare("UPDATE guide_delete_requests SET status = 'rejected' WHERE id = :id")
           ->execute(['id' => $requestId]);
        
        $_SESSION['flash_success'] = 'Запрос на удаление отклонён';
        header('Location: /admin/guides');
        exit;
    }
    
    /**
     * Удалить гайд (админ)
     */
    public function delete(int $id): void
    {
        $this->verifyCsrf();
        $this->requireAdmin();
        
        $db = DB::getConnection();
        $db->prepare("DELETE FROM guides WHERE id = :id")->execute(['id' => $id]);
        
        $_SESSION['flash_success'] = 'Гайд удалён';
        header('Location: /admin/guides');
        exit;
    }
}
