<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class ShopController extends Controller
{
    // Главная страница магазина
    public function index(): void
    {
        $db = DB::getConnection();

        $sql = '
            SELECT i.*,
                   u.nickname AS seller_nick,
                   c.image_path AS catalog_image,
                   (SELECT COUNT(*) FROM guild_shop_interest gi 
                    WHERE gi.item_id = i.id AND gi.status = "open") AS interest_count
            FROM guild_shop_items i
            JOIN users u ON u.id = i.seller_id
            LEFT JOIN item_catalog c ON c.id = i.catalog_id
            WHERE i.status = "active"
            ORDER BY i.created_at DESC
        ';
        $items = $db->query($sql)->fetchAll();

        $this->view('shop/index', [
            'title' => 'Гильдейский магазин',
            'items' => $items,
        ]);
    }

    // Форма добавления товара
    public function addForm(): void
    {
        $this->requireLogin();

        $this->view('shop/add', [
            'title' => 'Выставить товар',
        ]);
    }

    // Обработка добавления товара
    public function addPost(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $name      = trim($_POST['name'] ?? '');
        $quantity  = (int)($_POST['quantity'] ?? 0);
        $unitPrice = (float)($_POST['unit_price'] ?? 0);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Укажите название товара.';
        }
        if ($quantity <= 0) {
            $errors[] = 'Количество должно быть больше нуля.';
        }
        if ($unitPrice <= 0) {
            $errors[] = 'Цена за 1 шт должна быть больше нуля.';
        }

        if (!empty($errors)) {
            $this->view('shop/add', [
                'title'  => 'Выставить товар',
                'errors' => $errors,
                'old'    => [
                    'name'       => $name,
                    'quantity'   => $quantity,
                    'unit_price' => $unitPrice,
                ],
            ]);
            return;
        }

        $db = DB::getConnection();

        // Привязываем к каталогу по названию (без учёта регистра)
        $stmt = $db->prepare('SELECT id FROM item_catalog WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $stmt->execute(['name' => $name]);
        $row       = $stmt->fetch();
        $catalogId = $row ? (int)$row['id'] : null;

        $stmt = $db->prepare('
            INSERT INTO guild_shop_items (seller_id, catalog_id, name, quantity, unit_price)
            VALUES (:seller_id, :catalog_id, :name, :quantity, :unit_price)
        ');
        $stmt->execute([
            'seller_id'  => $user['id'],
            'catalog_id' => $catalogId,
            'name'       => $name,
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);

        $this->redirect('shop/my-items');
    }

    // Страница "Мои товары"
    public function myItems(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $db = DB::getConnection();

        $sql = '
            SELECT i.*,
                   u.nickname AS seller_nick,
                   c.image_path AS catalog_image,
                   (SELECT COUNT(*) FROM guild_shop_interest gi 
                    WHERE gi.item_id = i.id AND gi.status = "open") AS interest_count
            FROM guild_shop_items i
            JOIN users u ON u.id = i.seller_id
            LEFT JOIN item_catalog c ON c.id = i.catalog_id
            WHERE i.seller_id = :sid
              AND i.status = "active"
            ORDER BY i.created_at DESC
        ';
        $stmt = $db->prepare($sql);
        $stmt->execute(['sid' => $user['id']]);
        $items = $stmt->fetchAll();

        // Заявки по каждому товару
        $stmt = $db->prepare('
            SELECT gi.*, u.nickname AS buyer_nick
            FROM guild_shop_interest gi
            JOIN users u ON u.id = gi.buyer_id
            WHERE gi.item_id = :item_id AND gi.status = "open"
            ORDER BY gi.created_at ASC
        ');

        $interestsByItem = [];
        foreach ($items as $item) {
            $stmt->execute(['item_id' => $item['id']]);
            $interestsByItem[$item['id']] = $stmt->fetchAll();
        }

        $this->view('shop/my_items', [
            'title'           => 'Мои товары',
            'items'           => $items,
            'interestsByItem' => $interestsByItem,
        ]);
    }

    // Обновление количества/цены товара
    public function updateItem(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $id        = (int)($_POST['id'] ?? 0);
        $quantity  = (int)($_POST['quantity'] ?? 0);
        $unitPrice = (float)($_POST['unit_price'] ?? 0);

        if ($id <= 0 || $quantity <= 0 || $unitPrice <= 0) {
            $this->redirect('shop/my-items');
        }

        $db = DB::getConnection();
        $stmt = $db->prepare('
            UPDATE guild_shop_items
            SET quantity = :quantity, unit_price = :unit_price, updated_at = NOW()
            WHERE id = :id AND seller_id = :sid AND status = "active"
        ');
        $stmt->execute([
            'id'         => $id,
            'sid'        => $user['id'],
            'quantity'   => $quantity,
            'unit_price' => $unitPrice,
        ]);

        $this->redirect('shop/my-items');
    }

    // Снятие товара с продажи
    public function removeItem(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('shop/my-items');
        }

        $db = DB::getConnection();
        $stmt = $db->prepare('
            UPDATE guild_shop_items
            SET status = "removed", updated_at = NOW()
            WHERE id = :id AND seller_id = :sid AND status = "active"
        ');
        $stmt->execute([
            'id'  => $id,
            'sid' => $user['id'],
        ]);

        $this->redirect('shop/my-items');
    }

    // Отметить товар как проданный (полностью)
    public function markSold(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->redirect('shop/my-items');
        }

        $db = DB::getConnection();

        // Получаем товар
        $stmt = $db->prepare('
            SELECT * FROM guild_shop_items
            WHERE id = :id AND seller_id = :sid AND status = "active"
        ');
        $stmt->execute([
            'id'  => $id,
            'sid' => $user['id'],
        ]);
        $item = $stmt->fetch();

        if (!$item) {
            $this->redirect('shop/my-items');
        }

        // Переводим в статус "sold"
        $stmt = $db->prepare('
            UPDATE guild_shop_items
            SET status = "sold", updated_at = NOW()
            WHERE id = :id
        ');
        $stmt->execute(['id' => $id]);

        // Записываем в историю сделок (без конкретного покупателя)
        $stmt = $db->prepare('
            INSERT INTO guild_shop_deals (item_id, seller_id, buyer_id, quantity, total_price, created_at)
            VALUES (:item_id, :seller_id, NULL, :quantity, :total_price, NOW())
        ');
        $stmt->execute([
            'item_id'     => $item['id'],
            'seller_id'   => $user['id'],
            'quantity'    => $item['quantity'],
            'total_price' => $item['quantity'] * $item['unit_price'],
        ]);

        $this->redirect('shop/my-items');
    }

    // Заявка «хочу купить»
    public function buyRequest(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $itemId   = (int)($_POST['item_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        $comment  = trim($_POST['comment'] ?? '');

        if ($itemId <= 0 || $quantity <= 0) {
            $this->redirect('shop');
        }

        $db = DB::getConnection();

        // Проверяем, что товар существует и активен
        $stmt = $db->prepare('
            SELECT * FROM guild_shop_items
            WHERE id = :id AND status = "active"
        ');
        $stmt->execute(['id' => $itemId]);
        $item = $stmt->fetch();

        if (!$item) {
            $this->redirect('shop');
        }

        // Создаём заявку
        $stmt = $db->prepare('
            INSERT INTO guild_shop_interest (item_id, buyer_id, quantity, comment, status, created_at)
            VALUES (:item_id, :buyer_id, :quantity, :comment, "open", NOW())
        ');
        $stmt->execute([
            'item_id'  => $itemId,
            'buyer_id' => $user['id'],
            'quantity' => $quantity,
            'comment'  => $comment,
        ]);

        $this->redirect('shop');
    }

    // Мои продажи
    public function mySales(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $db = DB::getConnection();
        $stmt = $db->prepare('
            SELECT d.*, i.name AS item_name, u.nickname AS buyer_nick
            FROM guild_shop_deals d
            JOIN guild_shop_items i ON i.id = d.item_id
            LEFT JOIN users u ON u.id = d.buyer_id
            WHERE d.seller_id = :sid
            ORDER BY d.created_at DESC
        ');
        $stmt->execute(['sid' => $user['id']]);
        $deals = $stmt->fetchAll();

        $this->view('shop/my_sales', [
            'title' => 'Мои продажи',
            'deals' => $deals,
        ]);
    }

    // Мои покупки
    public function myPurchases(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();

        $db = DB::getConnection();
        $stmt = $db->prepare('
            SELECT d.*, i.name AS item_name, u.nickname AS seller_nick
            FROM guild_shop_deals d
            JOIN guild_shop_items i ON i.id = d.item_id
            JOIN users u ON u.id = d.seller_id
            WHERE d.buyer_id = :bid
            ORDER BY d.created_at DESC
        ');
        $stmt->execute(['bid' => $user['id']]);
        $deals = $stmt->fetchAll();

        $this->view('shop/my_purchases', [
            'title' => 'Мои покупки',
            'deals' => $deals,
        ]);
    }

    // Автодополнение (T9)
    public function autocomplete(): void
    {
        $this->requireLogin();

        header('Content-Type: application/json; charset=utf-8');

        $q = trim($_GET['q'] ?? '');
        if ($q === '') {
            echo json_encode([]);
            return;
        }

        $db  = DB::getConnection();
        $stmt = $db->query('SELECT id, name FROM item_catalog');
        $all  = $stmt->fetchAll();

        $qLower  = mb_strtolower($q, 'UTF-8');
        $results = [];

        foreach ($all as $row) {
            $name      = $row['name'];
            $nameLower = mb_strtolower($name, 'UTF-8');

            $contains = mb_strpos($nameLower, $qLower) !== false;
            $distance = levenshtein($qLower, $nameLower);
            $similar  = $distance <= 3;

            if ($contains || $similar) {
                $results[] = [
                    'id'   => (int)$row['id'],
                    'name' => $name,
                ];
            }
        }

        $results = array_slice($results, 0, 10);
        echo json_encode($results, JSON_UNESCAPED_UNICODE);
    }
}
