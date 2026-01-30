<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\DB;

class AdminWikiController extends Controller
{
    public function __construct()
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: /wiki'); exit;
        }
    }
    
    // ==================== ГЛАВНАЯ АДМИНКИ ====================
    public function index(): void
    {
        $db = DB::getConnection();
        $articles = $db->query("SELECT a.*, c.name as cat_name FROM wiki_articles a LEFT JOIN wiki_categories c ON a.category = c.slug ORDER BY a.created_at DESC")->fetchAll(\PDO::FETCH_ASSOC);
        $stats = [
            'articles' => $db->query("SELECT COUNT(*) FROM wiki_articles")->fetchColumn(),
            'items' => $db->query("SELECT COUNT(*) FROM wiki_items")->fetchColumn(),
            'categories' => $db->query("SELECT COUNT(*) FROM wiki_categories")->fetchColumn(),
        ];
        require __DIR__ . '/../views/wiki/admin/index.php';
    }
    
    // ==================== СТАТЬИ ====================
    public function createArticle(): void
    {
        $db = DB::getConnection();
        $categories = $db->query("SELECT * FROM wiki_categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        $subcategories = $db->query("SELECT s.*, c.slug as cat_slug FROM wiki_subcategories s JOIN wiki_categories c ON s.category_id = c.id WHERE s.is_active = 1 ORDER BY s.sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        $article = null;
        require __DIR__ . '/../views/wiki/admin/article_form.php';
    }
    
    public function storeArticle(): void
    {
        $db = DB::getConnection();
        $title = trim($_POST['title'] ?? '');
        $slug = $this->slugify($title);
        $content = $_POST['content'] ?? '';
        $category = $_POST['category'] ?? '';
        $subcategory = $_POST['subcategory'] ?: null;
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        
        $stmt = $db->prepare("INSERT INTO wiki_articles (title, slug, content, category, subcategory, is_published, author_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $slug, $content, $category, $subcategory, $isPublished, $_SESSION['user']['id']]);
        
        $_SESSION['flash_success'] = 'Статья создана';
        header('Location: /wiki/admin'); exit;
    }
    
    public function editArticle(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_articles WHERE id = ?");
        $stmt->execute([$id]);
        $article = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$article) { header('Location: /wiki/admin'); exit; }
        
        $categories = $db->query("SELECT * FROM wiki_categories WHERE is_active = 1 ORDER BY sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        $subcategories = $db->query("SELECT s.*, c.slug as cat_slug FROM wiki_subcategories s JOIN wiki_categories c ON s.category_id = c.id WHERE s.is_active = 1 ORDER BY s.sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/wiki/admin/article_form.php';
    }
    
    public function updateArticle(int $id): void
    {
        $db = DB::getConnection();
        $title = trim($_POST['title'] ?? '');
        $slug = $this->slugify($title);
        $content = $_POST['content'] ?? '';
        $category = $_POST['category'] ?? '';
        $subcategory = $_POST['subcategory'] ?: null;
        $isPublished = isset($_POST['is_published']) ? 1 : 0;
        
        $stmt = $db->prepare("UPDATE wiki_articles SET title=?, slug=?, content=?, category=?, subcategory=?, is_published=? WHERE id=?");
        $stmt->execute([$title, $slug, $content, $category, $subcategory, $isPublished, $id]);
        
        $_SESSION['flash_success'] = 'Статья обновлена';
        header('Location: /wiki/admin'); exit;
    }
    
    public function deleteArticle(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM wiki_articles WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Статья удалена';
        header('Location: /wiki/admin'); exit;
    }
    
    // ==================== КАТЕГОРИИ ====================
    public function categories(): void
    {
        $db = DB::getConnection();
        $categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM wiki_subcategories WHERE category_id = c.id) as sub_count FROM wiki_categories c ORDER BY c.sort_order")->fetchAll(\PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/wiki/admin/categories.php';
    }
    
    public function storeCategory(): void
    {
        $db = DB::getConnection();
        $name = trim($_POST['name'] ?? '');
        $slug = $this->slugify($name);
        $icon = $_POST['icon'] ?? '📁';
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        
        $stmt = $db->prepare("INSERT INTO wiki_categories (slug, name, icon, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$slug, $name, $icon, $sortOrder]);
        
        $_SESSION['flash_success'] = 'Категория создана';
        header('Location: /wiki/admin/categories'); exit;
    }
    
    public function updateCategory(int $id): void
    {
        $db = DB::getConnection();
        $name = trim($_POST['name'] ?? '');
        $icon = $_POST['icon'] ?? '📁';
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $db->prepare("UPDATE wiki_categories SET name=?, icon=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->execute([$name, $icon, $sortOrder, $isActive, $id]);
        
        $_SESSION['flash_success'] = 'Категория обновлена';
        header('Location: /wiki/admin/categories'); exit;
    }
    
    public function deleteCategory(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM wiki_categories WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Категория удалена';
        header('Location: /wiki/admin/categories'); exit;
    }
    
    // ==================== ПОДКАТЕГОРИИ ====================
    public function subcategories(int $categoryId): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        $category = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$category) { header('Location: /wiki/admin/categories'); exit; }
        
        $stmt = $db->prepare("SELECT * FROM wiki_subcategories WHERE category_id = ? ORDER BY sort_order");
        $stmt->execute([$categoryId]);
        $subcategories = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        require __DIR__ . '/../views/wiki/admin/subcategories.php';
    }
    
    public function storeSubcategory(int $categoryId): void
    {
        $db = DB::getConnection();
        $name = trim($_POST['name'] ?? '');
        $slug = $this->slugify($name);
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        
        $stmt = $db->prepare("INSERT INTO wiki_subcategories (category_id, slug, name, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$categoryId, $slug, $name, $sortOrder]);
        
        $_SESSION['flash_success'] = 'Подкатегория создана';
        header("Location: /wiki/admin/categories/$categoryId/subcategories"); exit;
    }
    
    public function updateSubcategory(int $id): void
    {
        $db = DB::getConnection();
        $name = trim($_POST['name'] ?? '');
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        
        $stmt = $db->prepare("SELECT category_id FROM wiki_subcategories WHERE id = ?");
        $stmt->execute([$id]);
        $catId = $stmt->fetchColumn();
        
        $stmt = $db->prepare("UPDATE wiki_subcategories SET name=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->execute([$name, $sortOrder, $isActive, $id]);
        
        $_SESSION['flash_success'] = 'Подкатегория обновлена';
        header("Location: /wiki/admin/categories/$catId/subcategories"); exit;
    }
    
    public function deleteSubcategory(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT category_id FROM wiki_subcategories WHERE id = ?");
        $stmt->execute([$id]);
        $catId = $stmt->fetchColumn();
        
        $stmt = $db->prepare("DELETE FROM wiki_subcategories WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['flash_success'] = 'Подкатегория удалена';
        header("Location: /wiki/admin/categories/$catId/subcategories"); exit;
    }
    
    // ==================== ПРЕДМЕТЫ ====================
    public function items(): void
    {
        $db = DB::getConnection();
        $items = $db->query("SELECT * FROM wiki_items ORDER BY name")->fetchAll(\PDO::FETCH_ASSOC);
        require __DIR__ . '/../views/wiki/admin/items.php';
    }
    
    public function createItem(): void
    {
        $item = null;
        require __DIR__ . '/../views/wiki/admin/item_form.php';
    }
    
    public function storeItem(): void
    {
        $db = DB::getConnection();
        
        // Основные поля
        $itemId = trim($_POST['item_id'] ?? '');
        $name = trim($_POST['name'] ?? '');
        
        // Проверка уникальности ID
        $stmt = $db->prepare("SELECT COUNT(*) FROM wiki_items WHERE item_id = ?");
        $stmt->execute([$itemId]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['flash_error'] = 'Предмет с таким ID уже существует!';
            header('Location: /wiki/admin/items/create'); exit;
        }
        
        // Проверка уникальности названия
        $stmt = $db->prepare("SELECT COUNT(*) FROM wiki_items WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['flash_error'] = 'Предмет с таким названием уже существует!';
            header('Location: /wiki/admin/items/create'); exit;
        }
        
        // Общие поля
        $quality = $_POST['quality'] ?? 'common';
        $level = $_POST['level'] ? (int)$_POST['level'] : null;
        $isPersonal = isset($_POST['is_personal']) ? 1 : 0;
        $description = $_POST['description'] ?: null;
        $obtaining = $_POST['obtaining'] ?: null;
        $usageInfo = $_POST['usage_info'] ?: null;
        $additionalEffect = $_POST['additional_effect'] ?: null;
        $requiredLevel = $_POST['required_level'] ? (int)$_POST['required_level'] : null;
        
        // Тип предмета
        $itemType = $_POST['item_type'] ?? 'misc';
        $itemSubtype = $_POST['item_subtype'] ?: null;
        
        // Загрузка иконки
        $iconPath = $this->uploadIcon();
        
        // ОРУЖИЕ
        $weaponXp = $_POST['weapon_xp'] ?: null;
        $synthesisExp = $_POST['synthesis_exp'] ? (int)$_POST['synthesis_exp'] : null;
        $synthesisBonusExp = $_POST['synthesis_bonus_exp'] ? (float)$_POST['synthesis_bonus_exp'] : null;
        $synthesisGoldCost = $_POST['synthesis_gold_cost'] ?: null;
        $weaponType = $_POST['weapon_type'] ?: null;
        $weaponSubtype = $_POST['weapon_subtype'] ?: null;
        $agility = $_POST['agility'] ? (float)$_POST['agility'] : null;
        $durability = $_POST['durability'] ? (int)$_POST['durability'] : null;
        $damage = $_POST['damage'] ? (int)$_POST['damage'] : null;
        $statDexterity = $_POST['stat_dexterity'] ? (int)$_POST['stat_dexterity'] : null;
        $statStrength = $_POST['stat_strength'] ? (int)$_POST['stat_strength'] : null;
        $statStamina = $_POST['stat_stamina'] ? (int)$_POST['stat_stamina'] : null;
        $statIntelligence = $_POST['stat_intelligence'] ? (int)$_POST['stat_intelligence'] : null;
        $statSpirit = $_POST['stat_spirit'] ? (int)$_POST['stat_spirit'] : null;
        $maxSynthesisRank = $_POST['max_synthesis_rank'] ?: null;
        $engravingSlots = $_POST['engraving_slots'] ? (int)$_POST['engraving_slots'] : null;
        $synthesisEffects = $_POST['synthesis_effects'] ? (int)$_POST['synthesis_effects'] : null;
        
        // ДОСПЕХИ
        $armorType = $_POST['armor_type'] ?: null;
        $armorSlot = $_POST['armor_slot'] ?: null;
        $defense = $_POST['defense'] ? (int)$_POST['defense'] : null;
        $resistance = $_POST['resistance'] ? (int)$_POST['resistance'] : null;
        $setEffects = $_POST['set_effects'] ?: null;
        
        // УКРАШЕНИЯ
        $jewelryType = $_POST['jewelry_type'] ?: null;
        
        // РАСХОДЫВАЕМЫЕ
        $consumableType = $_POST['consumable_type'] ?: null;
        
        // РЕМЕСЛО
        $craftingType = $_POST['crafting_type'] ?: null;
        $rawMaterialSubtype = $_POST['raw_material_subtype'] ?: null;
        
        // МАТЕРИАЛЫ
        $materialSubtype = $_POST['material_subtype'] ?: null;
        
        // РАСТЕНИЯ
        $plantType = $_POST['plant_type'] ?: null;
        
        // ЗАПЧАСТИ
        $partsType = $_POST['parts_type'] ?: null;
        
        // ПИТОМЦЫ
        $petType = $_POST['pet_type'] ?: null;
        
        // Старые поля для совместимости
        $stats = $_POST['stats'] ?: null;
        $packSize = $_POST['pack_size'] ? (int)$_POST['pack_size'] : null;
        $isDisassemblable = isset($_POST['is_disassemblable']) ? 1 : 0;
        
        $sql = "INSERT INTO wiki_items (
            item_id, name, icon_path, quality, level, is_personal,
            description, obtaining, usage_info, additional_effect, required_level,
            item_type, item_subtype,
            weapon_xp, synthesis_exp, synthesis_bonus_exp, synthesis_gold_cost,
            weapon_type, weapon_subtype, agility, durability, damage,
            stat_dexterity, stat_strength, stat_stamina, stat_intelligence, stat_spirit,
            max_synthesis_rank, engraving_slots, synthesis_effects,
            armor_type, armor_slot, defense, resistance, set_effects,
            jewelry_type, consumable_type, crafting_type, raw_material_subtype,
            material_subtype, plant_type, parts_type, pet_type,
            stats, pack_size, is_disassemblable
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $itemId, $name, $iconPath, $quality, $level, $isPersonal,
            $description, $obtaining, $usageInfo, $additionalEffect, $requiredLevel,
            $itemType, $itemSubtype,
            $weaponXp, $synthesisExp, $synthesisBonusExp, $synthesisGoldCost,
            $weaponType, $weaponSubtype, $agility, $durability, $damage,
            $statDexterity, $statStrength, $statStamina, $statIntelligence, $statSpirit,
            $maxSynthesisRank, $engravingSlots, $synthesisEffects,
            $armorType, $armorSlot, $defense, $resistance, $setEffects,
            $jewelryType, $consumableType, $craftingType, $rawMaterialSubtype,
            $materialSubtype, $plantType, $partsType, $petType,
            $stats, $packSize, $isDisassemblable
        ]);
        
        $_SESSION['flash_success'] = 'Предмет добавлен';
        header('Location: /wiki/admin/items'); exit;
    }
    
    public function editItem(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM wiki_items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$item) { header('Location: /wiki/admin/items'); exit; }
        require __DIR__ . '/../views/wiki/admin/item_form.php';
    }
    
    public function updateItem(int $id): void
    {
        $db = DB::getConnection();
        
        // Основные поля
        $itemId = trim($_POST['item_id'] ?? '');
        $name = trim($_POST['name'] ?? '');
        
        // Проверка уникальности ID (кроме текущего предмета)
        $stmt = $db->prepare("SELECT COUNT(*) FROM wiki_items WHERE item_id = ? AND id != ?");
        $stmt->execute([$itemId, $id]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['flash_error'] = 'Предмет с таким ID уже существует!';
            header("Location: /wiki/admin/items/$id/edit"); exit;
        }
        
        // Проверка уникальности названия (кроме текущего предмета)
        $stmt = $db->prepare("SELECT COUNT(*) FROM wiki_items WHERE name = ? AND id != ?");
        $stmt->execute([$name, $id]);
        if ($stmt->fetchColumn() > 0) {
            $_SESSION['flash_error'] = 'Предмет с таким названием уже существует!';
            header("Location: /wiki/admin/items/$id/edit"); exit;
        }
        
        // Все остальные поля
        $quality = $_POST['quality'] ?? 'common';
        $level = $_POST['level'] ? (int)$_POST['level'] : null;
        $isPersonal = isset($_POST['is_personal']) ? 1 : 0;
        $description = $_POST['description'] ?: null;
        $obtaining = $_POST['obtaining'] ?: null;
        $usageInfo = $_POST['usage_info'] ?: null;
        $additionalEffect = $_POST['additional_effect'] ?: null;
        $requiredLevel = $_POST['required_level'] ? (int)$_POST['required_level'] : null;
        $itemType = $_POST['item_type'] ?? 'misc';
        $itemSubtype = $_POST['item_subtype'] ?: null;
        
        // Загрузка новой иконки
        $iconPath = $this->uploadIcon();
        
        // ОРУЖИЕ
        $weaponXp = $_POST['weapon_xp'] ?: null;
        $synthesisExp = $_POST['synthesis_exp'] ? (int)$_POST['synthesis_exp'] : null;
        $synthesisBonusExp = $_POST['synthesis_bonus_exp'] ? (float)$_POST['synthesis_bonus_exp'] : null;
        $synthesisGoldCost = $_POST['synthesis_gold_cost'] ?: null;
        $weaponType = $_POST['weapon_type'] ?: null;
        $weaponSubtype = $_POST['weapon_subtype'] ?: null;
        $agility = $_POST['agility'] ? (float)$_POST['agility'] : null;
        $durability = $_POST['durability'] ? (int)$_POST['durability'] : null;
        $damage = $_POST['damage'] ? (int)$_POST['damage'] : null;
        $statDexterity = $_POST['stat_dexterity'] ? (int)$_POST['stat_dexterity'] : null;
        $statStrength = $_POST['stat_strength'] ? (int)$_POST['stat_strength'] : null;
        $statStamina = $_POST['stat_stamina'] ? (int)$_POST['stat_stamina'] : null;
        $statIntelligence = $_POST['stat_intelligence'] ? (int)$_POST['stat_intelligence'] : null;
        $statSpirit = $_POST['stat_spirit'] ? (int)$_POST['stat_spirit'] : null;
        $maxSynthesisRank = $_POST['max_synthesis_rank'] ?: null;
        $engravingSlots = $_POST['engraving_slots'] ? (int)$_POST['engraving_slots'] : null;
        $synthesisEffects = $_POST['synthesis_effects'] ? (int)$_POST['synthesis_effects'] : null;
        
        // ДОСПЕХИ
        $armorType = $_POST['armor_type'] ?: null;
        $armorSlot = $_POST['armor_slot'] ?: null;
        $defense = $_POST['defense'] ? (int)$_POST['defense'] : null;
        $resistance = $_POST['resistance'] ? (int)$_POST['resistance'] : null;
        $setEffects = $_POST['set_effects'] ?: null;
        
        // УКРАШЕНИЯ
        $jewelryType = $_POST['jewelry_type'] ?: null;
        
        // РАСХОДЫВАЕМЫЕ
        $consumableType = $_POST['consumable_type'] ?: null;
        
        // РЕМЕСЛО
        $craftingType = $_POST['crafting_type'] ?: null;
        $rawMaterialSubtype = $_POST['raw_material_subtype'] ?: null;
        
        // МАТЕРИАЛЫ
        $materialSubtype = $_POST['material_subtype'] ?: null;
        
        // РАСТЕНИЯ
        $plantType = $_POST['plant_type'] ?: null;
        
        // ЗАПЧАСТИ
        $partsType = $_POST['parts_type'] ?: null;
        
        // ПИТОМЦЫ
        $petType = $_POST['pet_type'] ?: null;
        
        // Старые поля
        $stats = $_POST['stats'] ?: null;
        $packSize = $_POST['pack_size'] ? (int)$_POST['pack_size'] : null;
        $isDisassemblable = isset($_POST['is_disassemblable']) ? 1 : 0;
        
        if ($iconPath) {
            // С обновлением иконки
            $sql = "UPDATE wiki_items SET
                item_id=?, name=?, icon_path=?, quality=?, level=?, is_personal=?,
                description=?, obtaining=?, usage_info=?, additional_effect=?, required_level=?,
                item_type=?, item_subtype=?,
                weapon_xp=?, synthesis_exp=?, synthesis_bonus_exp=?, synthesis_gold_cost=?,
                weapon_type=?, weapon_subtype=?, agility=?, durability=?, damage=?,
                stat_dexterity=?, stat_strength=?, stat_stamina=?, stat_intelligence=?, stat_spirit=?,
                max_synthesis_rank=?, engraving_slots=?, synthesis_effects=?,
                armor_type=?, armor_slot=?, defense=?, resistance=?, set_effects=?,
                jewelry_type=?, consumable_type=?, crafting_type=?, raw_material_subtype=?,
                material_subtype=?, plant_type=?, parts_type=?, pet_type=?,
                stats=?, pack_size=?, is_disassemblable=?
                WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $itemId, $name, $iconPath, $quality, $level, $isPersonal,
                $description, $obtaining, $usageInfo, $additionalEffect, $requiredLevel,
                $itemType, $itemSubtype,
                $weaponXp, $synthesisExp, $synthesisBonusExp, $synthesisGoldCost,
                $weaponType, $weaponSubtype, $agility, $durability, $damage,
                $statDexterity, $statStrength, $statStamina, $statIntelligence, $statSpirit,
                $maxSynthesisRank, $engravingSlots, $synthesisEffects,
                $armorType, $armorSlot, $defense, $resistance, $setEffects,
                $jewelryType, $consumableType, $craftingType, $rawMaterialSubtype,
                $materialSubtype, $plantType, $partsType, $petType,
                $stats, $packSize, $isDisassemblable,
                $id
            ]);
        } else {
            // Без обновления иконки
            $sql = "UPDATE wiki_items SET
                item_id=?, name=?, quality=?, level=?, is_personal=?,
                description=?, obtaining=?, usage_info=?, additional_effect=?, required_level=?,
                item_type=?, item_subtype=?,
                weapon_xp=?, synthesis_exp=?, synthesis_bonus_exp=?, synthesis_gold_cost=?,
                weapon_type=?, weapon_subtype=?, agility=?, durability=?, damage=?,
                stat_dexterity=?, stat_strength=?, stat_stamina=?, stat_intelligence=?, stat_spirit=?,
                max_synthesis_rank=?, engraving_slots=?, synthesis_effects=?,
                armor_type=?, armor_slot=?, defense=?, resistance=?, set_effects=?,
                jewelry_type=?, consumable_type=?, crafting_type=?, raw_material_subtype=?,
                material_subtype=?, plant_type=?, parts_type=?, pet_type=?,
                stats=?, pack_size=?, is_disassemblable=?
                WHERE id=?";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $itemId, $name, $quality, $level, $isPersonal,
                $description, $obtaining, $usageInfo, $additionalEffect, $requiredLevel,
                $itemType, $itemSubtype,
                $weaponXp, $synthesisExp, $synthesisBonusExp, $synthesisGoldCost,
                $weaponType, $weaponSubtype, $agility, $durability, $damage,
                $statDexterity, $statStrength, $statStamina, $statIntelligence, $statSpirit,
                $maxSynthesisRank, $engravingSlots, $synthesisEffects,
                $armorType, $armorSlot, $defense, $resistance, $setEffects,
                $jewelryType, $consumableType, $craftingType, $rawMaterialSubtype,
                $materialSubtype, $plantType, $partsType, $petType,
                $stats, $packSize, $isDisassemblable,
                $id
            ]);
        }
        
        $_SESSION['flash_success'] = 'Предмет обновлён';
        header('Location: /wiki/admin/items'); exit;
    }
    
    public function deleteItem(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM wiki_items WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Предмет удалён';
        header('Location: /wiki/admin/items'); exit;
    }
    
    // API для получения предметов (для вставки в редактор)
    public function apiItems(): void
    {
        $db = DB::getConnection();
        $search = $_GET['q'] ?? '';
        if ($search) {
            $stmt = $db->prepare("SELECT id, item_id, name, icon_path, quality FROM wiki_items WHERE name LIKE ? OR item_id LIKE ? LIMIT 20");
            $stmt->execute(["%$search%", "%$search%"]);
        } else {
            $stmt = $db->query("SELECT id, item_id, name, icon_path, quality FROM wiki_items ORDER BY name LIMIT 50");
        }
        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }
    
    // API для получения подкатегорий по категории
    public function apiSubcategories(): void
    {
        $db = DB::getConnection();
        $catSlug = $_GET['category'] ?? '';
        $stmt = $db->prepare("SELECT s.slug, s.name FROM wiki_subcategories s JOIN wiki_categories c ON s.category_id = c.id WHERE c.slug = ? AND s.is_active = 1 ORDER BY s.sort_order");
        $stmt->execute([$catSlug]);
        header('Content-Type: application/json');
        echo json_encode($stmt->fetchAll(\PDO::FETCH_ASSOC));
    }
    
    // ==================== ХЕЛПЕРЫ ====================
    private function slugify(string $text): string
    {
        $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        return trim($text, '-');
    }
    
    private function uploadIcon(): ?string
    {
        if (empty($_FILES['icon']['tmp_name'])) return null;
        
        $ext = strtolower(pathinfo($_FILES['icon']['name'], PATHINFO_EXTENSION));
        $filename = 'item_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
        $path = '/public/images/wiki/items/' . $filename;
        $fullPath = __DIR__ . '/../../..' . $path;
        
        $dir = dirname($fullPath);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        
        if (move_uploaded_file($_FILES['icon']['tmp_name'], $fullPath)) {
            return $path;
        }
        
        return null;
    }
}
