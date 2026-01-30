<?php
/** @var array $categories */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Категории — Wiki Админка</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; color: #e8e8e8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-family: 'Cinzel', serif; color: #f1c40f; }
        .back-link { color: #f1c40f; text-decoration: none; }
        
        .nav-tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .nav-tab { padding: 12px 24px; background: rgba(255,255,255,0.05); border-radius: 8px 8px 0 0; text-decoration: none; color: #aaa; }
        .nav-tab.active, .nav-tab:hover { background: rgba(241,196,15,0.2); color: #f1c40f; }
        
        .section { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 24px; margin-bottom: 20px; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-header h2 { color: #f1c40f; font-family: 'Cinzel', serif; }
        
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background: #f1c40f; color: #1a1a2e; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        
        .category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
        .category-card { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; }
        .category-card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .category-card-icon { font-size: 32px; }
        .category-card-name { font-size: 18px; font-weight: 600; color: #f1c40f; }
        .category-card-slug { font-size: 12px; color: #666; }
        .category-card-stats { color: #aaa; font-size: 13px; margin-bottom: 12px; }
        .category-card-actions { display: flex; gap: 8px; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
        
        .add-form { display: grid; grid-template-columns: 60px 1fr 80px auto; gap: 12px; align-items: end; padding: 16px; background: rgba(255,255,255,0.03); border-radius: 8px; margin-top: 20px; }
        .add-form label { display: block; font-size: 12px; color: #aaa; margin-bottom: 4px; }
        .add-form input { padding: 10px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; }
        
        .edit-form { display: none; padding: 12px; background: rgba(0,0,0,0.2); border-radius: 8px; margin-top: 12px; }
        .edit-form.active { display: block; }
        .edit-form input { padding: 8px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; margin-bottom: 8px; width: 100%; }
        .edit-form .row { display: flex; gap: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <a href="/wiki/admin" class="back-link">← Назад</a>
            <h1>📁 Категории</h1>
        </div>
    </div>
    
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    
    <div class="nav-tabs">
        <a href="/wiki/admin" class="nav-tab">📝 Статьи</a>
        <a href="/wiki/admin/categories" class="nav-tab active">📁 Категории</a>
        <a href="/wiki/admin/items" class="nav-tab">🎒 Предметы</a>
    </div>
    
    <div class="section">
        <div class="section-header">
            <h2>Управление категориями</h2>
        </div>
        
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
            <div class="category-card">
                <div class="category-card-header">
                    <span class="category-card-icon"><?= $cat['icon'] ?></span>
                    <div>
                        <div class="category-card-name"><?= htmlspecialchars($cat['name']) ?></div>
                        <div class="category-card-slug"><?= $cat['slug'] ?></div>
                    </div>
                </div>
                <div class="category-card-stats">
                    Подкатегорий: <?= $cat['sub_count'] ?> | Порядок: <?= $cat['sort_order'] ?>
                    <?php if (!$cat['is_active']): ?><span style="color:#e74c3c"> | Скрыта</span><?php endif; ?>
                </div>
                <div class="category-card-actions">
                    <a href="/wiki/admin/categories/<?= $cat['id'] ?>/subcategories" class="btn btn-secondary btn-sm">📂 Подкатегории</a>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEdit(<?= $cat['id'] ?>)">✏️</button>
                    <form method="POST" action="/wiki/admin/categories/<?= $cat['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Удалить категорию и все подкатегории?')">
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                    </form>
                </div>
                
                <form method="POST" action="/wiki/admin/categories/<?= $cat['id'] ?>/update" class="edit-form" id="edit-<?= $cat['id'] ?>">
                    <input type="text" name="name" value="<?= htmlspecialchars($cat['name']) ?>" placeholder="Название">
                    <div class="row">
                        <input type="text" name="icon" value="<?= $cat['icon'] ?>" placeholder="Иконка" style="width:60px">
                        <input type="number" name="sort_order" value="<?= $cat['sort_order'] ?>" placeholder="Порядок" style="width:80px">
                    </div>
                    <label style="display:flex;align-items:center;gap:8px;margin:8px 0;cursor:pointer">
                        <input type="checkbox" name="is_active" <?= $cat['is_active'] ? 'checked' : '' ?>> Активна
                    </label>
                    <button type="submit" class="btn btn-primary btn-sm">Сохранить</button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
        
        <form method="POST" action="/wiki/admin/categories/store" class="add-form">
            <div>
                <label>Иконка</label>
                <input type="text" name="icon" value="📁" style="width:50px">
            </div>
            <div>
                <label>Название категории</label>
                <input type="text" name="name" placeholder="Новая категория" required>
            </div>
            <div>
                <label>Порядок</label>
                <input type="number" name="sort_order" value="0" style="width:70px">
            </div>
            <button type="submit" class="btn btn-primary">+ Добавить</button>
        </form>
    </div>
</div>

<script>
function toggleEdit(id) {
    const form = document.getElementById('edit-' + id);
    form.classList.toggle('active');
}
</script>
</body>
</html>
