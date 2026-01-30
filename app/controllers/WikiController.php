<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\DB;

class WikiController extends Controller
{
    private function getCategories(): array
    {
        $db = DB::getConnection();
        $cats = $db->query("SELECT * FROM wiki_categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        $subs = $db->query("SELECT s.*, c.slug as cat_slug FROM wiki_subcategories s JOIN wiki_categories c ON s.category_id = c.id WHERE s.is_active = 1 ORDER BY s.sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        
        $categories = [];
        foreach ($cats as $cat) {
            $categories[$cat['slug']] = ['name' => $cat['name'], 'icon' => $cat['icon'], 'subcategories' => []];
        }
        foreach ($subs as $sub) {
            if (isset($categories[$sub['cat_slug']])) {
                $categories[$sub['cat_slug']]['subcategories'][$sub['slug']] = $sub['name'];
            }
        }
        return $categories;
    }
    
    public function calculator(): void
    {
        $categories = $this->getCategories();
        require __DIR__ . '/../views/wiki/calculator.php';
    }
    
    public function index(): void
    {
        $categories = $this->getCategories();
        $user = $_SESSION['user'] ?? null;
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        require __DIR__ . '/../views/wiki/index.php';
    }
    
    public function category(string $slug): void
    {
        $categories = $this->getCategories();
        if (!isset($categories[$slug])) { http_response_code(404); echo "Категория не найдена"; return; }
        
        $category = $categories[$slug];
        $categorySlug = $slug;
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_articles WHERE category = ? AND is_published = 1 ORDER BY title");
        $stmt->execute([$slug]);
        $articles = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $user = $_SESSION['user'] ?? null;
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        require __DIR__ . '/../views/wiki/category.php';
    }
    
    public function subcategory(string $catSlug, string $subSlug): void
    {
        $categories = $this->getCategories();
        if (!isset($categories[$catSlug])) { http_response_code(404); echo "Категория не найдена"; return; }
        $category = $categories[$catSlug];
        $categorySlug = $catSlug;
        if (!isset($category['subcategories'][$subSlug])) { http_response_code(404); echo "Подкатегория не найдена"; return; }
        
        $subcategorySlug = $subSlug;
        $subcategoryName = $category['subcategories'][$subSlug];
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_articles WHERE category = ? AND subcategory = ? AND is_published = 1 ORDER BY title");
        $stmt->execute([$catSlug, $subSlug]);
        $articles = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $user = $_SESSION['user'] ?? null;
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        require __DIR__ . '/../views/wiki/subcategory.php';
    }
    
    public function article(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_articles WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$article) { http_response_code(404); echo "Статья не найдена"; return; }
        
        $db->prepare("UPDATE wiki_articles SET views = views + 1 WHERE id = ?")->execute([$id]);
        $categories = $this->getCategories();
        $items = $db->query("SELECT item_id, name, icon_path, quality, level, stats, description FROM wiki_items")->fetchAll(\PDO::FETCH_ASSOC);
        $itemsMap = [];
        foreach ($items as $item) { $itemsMap[$item['item_id']] = $item; }
        $user = $_SESSION['user'] ?? null;
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        require __DIR__ . '/../views/wiki/article.php';
    }
    
    public function database(): void
    {
        $categories = $this->getCategories();
        $db = DB::getConnection();
        $search = $_GET['q'] ?? '';
        $quality = $_GET['quality'] ?? '';
        
        $sql = "SELECT * FROM wiki_items WHERE 1=1";
        $params = [];
        if ($search) { $sql .= " AND (name LIKE ? OR item_id LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
        if ($quality) { $sql .= " AND quality = ?"; $params[] = $quality; }
        $sql .= " ORDER BY name LIMIT 100";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $user = $_SESSION['user'] ?? null;
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        require __DIR__ . '/../views/wiki/database.php';
    }
}
