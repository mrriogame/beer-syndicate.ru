<?php
/**
 * Интеграционный тест для комментариев к новостям
 * Проверяет корректную обработку специальных символов
 * 
 * Запуск: php tests/NewsCommentTest.php
 */

require_once __DIR__ . '/../app/core/DB.php';

use App\Core\DB;

class NewsCommentTest
{
    private \PDO $db;
    private array $testData = [];
    
    public function __construct()
    {
        $this->db = DB::getConnection();
    }
    
    /**
     * Запуск всех тестов
     */
    public function run(): void
    {
        echo "=== Тесты комментариев к новостям ===\n\n";
        
        try {
            $this->setUp();
            
            $this->testSpecialCharactersStoredCorrectly();
            $this->testHtmlEntitiesStoredCorrectly();
            $this->testCyrillicStoredCorrectly();
            $this->testEmojisStoredCorrectly();
            
            echo "\n✅ Все тесты пройдены!\n";
        } catch (\Exception $e) {
            echo "\n❌ Тест провален: " . $e->getMessage() . "\n";
        } finally {
            $this->tearDown();
        }
    }
    
    /**
     * Подготовка тестовых данных
     */
    private function setUp(): void
    {
        echo "Подготовка тестовых данных...\n";
        
        // Создаём тестового пользователя
        $stmt = $this->db->prepare('
            INSERT INTO users (nickname, email, password_hash, role)
            VALUES (:nick, :email, :pass, :role)
        ');
        $stmt->execute([
            'nick' => 'test_user_' . time(),
            'email' => 'test_' . time() . '@test.com',
            'pass' => password_hash('test', PASSWORD_DEFAULT),
            'role' => 'user'
        ]);
        $this->testData['user_id'] = (int) $this->db->lastInsertId();
        
        // Создаём тестовую новость
        $stmt = $this->db->prepare('
            INSERT INTO news (title, slug, content, author_id, status)
            VALUES (:title, :slug, :content, :author, :status)
        ');
        $slug = 'test-news-' . time();
        $stmt->execute([
            'title' => 'Test News',
            'slug' => $slug,
            'content' => 'Test content',
            'author' => $this->testData['user_id'],
            'status' => 'published'
        ]);
        $this->testData['news_id'] = (int) $this->db->lastInsertId();
        $this->testData['slug'] = $slug;
        
        echo "Тестовые данные созданы.\n\n";
    }
    
    /**
     * Очистка тестовых данных
     */
    private function tearDown(): void
    {
        echo "\nОчистка тестовых данных...\n";
        
        if (!empty($this->testData['news_id'])) {
            $this->db->prepare('DELETE FROM news_comments WHERE news_id = ?')
                     ->execute([$this->testData['news_id']]);
            $this->db->prepare('DELETE FROM news WHERE id = ?')
                     ->execute([$this->testData['news_id']]);
        }
        
        if (!empty($this->testData['user_id'])) {
            $this->db->prepare('DELETE FROM users WHERE id = ?')
                     ->execute([$this->testData['user_id']]);
        }
        
        echo "Очистка завершена.\n";
    }
    
    /**
     * Тест: специальные символы сохраняются без экранирования
     */
    private function testSpecialCharactersStoredCorrectly(): void
    {
        echo "Тест 1: Специальные символы (&, <, >, \", ')... ";
        
        $testContent = 'Test & <script> "quotes" \'apostrophe\'';
        
        $commentId = $this->insertComment($testContent);
        $storedContent = $this->getCommentContent($commentId);
        
        $this->assertEquals($testContent, $storedContent, 
            'Специальные символы должны храниться без экранирования');
        
        // Проверяем что при выводе экранирование работает правильно
        $displayContent = htmlspecialchars($storedContent, ENT_QUOTES, 'UTF-8');
        $this->assertNotEquals($testContent, $displayContent,
            'При выводе символы должны быть экранированы');
        $this->assertStringContains('&amp;', $displayContent,
            'Амперсанд должен быть экранирован при выводе');
        
        echo "OK\n";
    }
    
    /**
     * Тест: HTML-сущности не двоятся
     */
    private function testHtmlEntitiesStoredCorrectly(): void
    {
        echo "Тест 2: HTML-сущности не дублируются... ";
        
        $testContent = 'Price: 100 &euro; or 50 &pound;';
        
        $commentId = $this->insertComment($testContent);
        $storedContent = $this->getCommentContent($commentId);
        
        $this->assertEquals($testContent, $storedContent,
            'HTML-сущности должны храниться как есть');
        
        // При выводе & превратится в &amp;, но не в &amp;amp;
        $displayContent = htmlspecialchars($storedContent, ENT_QUOTES, 'UTF-8');
        $this->assertStringNotContains('&amp;amp;', $displayContent,
            'Не должно быть двойного экранирования &amp;amp;');
        
        echo "OK\n";
    }
    
    /**
     * Тест: кириллица сохраняется корректно
     */
    private function testCyrillicStoredCorrectly(): void
    {
        echo "Тест 3: Кириллица... ";
        
        $testContent = 'Привет, мир! Тестовый комментарий на русском языке.';
        
        $commentId = $this->insertComment($testContent);
        $storedContent = $this->getCommentContent($commentId);
        
        $this->assertEquals($testContent, $storedContent,
            'Кириллица должна сохраняться без изменений');
        
        echo "OK\n";
    }
    
    /**
     * Тест: эмодзи сохраняются корректно
     */
    private function testEmojisStoredCorrectly(): void
    {
        echo "Тест 4: Эмодзи... ";
        
        $testContent = 'Отлично! 🎉🍺👍';
        
        $commentId = $this->insertComment($testContent);
        $storedContent = $this->getCommentContent($commentId);
        
        $this->assertEquals($testContent, $storedContent,
            'Эмодзи должны сохраняться без изменений');
        
        echo "OK\n";
    }
    
    // === Вспомогательные методы ===
    
    private function insertComment(string $content): int
    {
        $stmt = $this->db->prepare('
            INSERT INTO news_comments (news_id, user_id, content)
            VALUES (:nid, :uid, :content)
        ');
        $stmt->execute([
            'nid' => $this->testData['news_id'],
            'uid' => $this->testData['user_id'],
            'content' => $content
        ]);
        return (int) $this->db->lastInsertId();
    }
    
    private function getCommentContent(int $commentId): string
    {
        $stmt = $this->db->prepare('SELECT content FROM news_comments WHERE id = ?');
        $stmt->execute([$commentId]);
        return $stmt->fetchColumn();
    }
    
    private function assertEquals($expected, $actual, string $message): void
    {
        if ($expected !== $actual) {
            throw new \Exception("$message\nОжидалось: " . var_export($expected, true) . 
                                 "\nПолучено: " . var_export($actual, true));
        }
    }
    
    private function assertNotEquals($expected, $actual, string $message): void
    {
        if ($expected === $actual) {
            throw new \Exception("$message\nЗначения не должны быть равны: " . var_export($actual, true));
        }
    }
    
    private function assertStringContains(string $needle, string $haystack, string $message): void
    {
        if (strpos($haystack, $needle) === false) {
            throw new \Exception("$message\nСтрока '$needle' не найдена в: $haystack");
        }
    }
    
    private function assertStringNotContains(string $needle, string $haystack, string $message): void
    {
        if (strpos($haystack, $needle) !== false) {
            throw new \Exception("$message\nСтрока '$needle' найдена в: $haystack");
        }
    }
}

// Запуск тестов
if (php_sapi_name() === 'cli') {
    $test = new NewsCommentTest();
    $test->run();
}
