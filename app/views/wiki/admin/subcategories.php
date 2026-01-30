<?php
/** @var array $category @var array $subcategories */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Подкатегории: <?= htmlspecialchars($category['name']) ?> — Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; color: #e8e8e8; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        .header { margin-bottom: 30px; }
        .back-link { color: #f1c40f; text-decoration: none; display: block; margin-bottom: 8px; }
        .header h1 { font-family: 'Cinzel', serif; color: #f1c40f; display: flex; align-items: center; gap: 12px; }
        
        .section { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 24px; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #f1c40f; }
        
        .btn { padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background: #f1c40f; color: #1a1a2e; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 6px 10px; font-size: 12px; }
        
        .add-form { display: flex; gap: 12px; align-items: end; padding: 16px; background: rgba(255,255,255,0.03); border-radius: 8px; margin-top: 20px; }
        .add-form label { display: block; font-size: 12px; color: #aaa; margin-bottom: 4px; }
        .add-form input { padding: 10px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; }
        
        .actions { display: flex; gap: 6px; }
        
        .inline-edit { display: none; }
        .inline-edit.active { display: flex; gap: 8px; align-items: center; }
        .inline-edit input { padding: 6px 10px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 4px; color: #fff; }
        
        .status-active { color: #2ecc71; }
        .status-inactive { color: #e74c3c; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <a href="/wiki/admin/categories" class="back-link">← Назад к категориям</a>
        <h1><span><?= $category['icon'] ?></span> <?= htmlspecialchars($category['name']) ?></h1>
    </div>
    
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    
    <div class="section">
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Порядок</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subcategories as $sub): ?>
                <tr>
                    <td>
                        <span id="name-display-<?= $sub['id'] ?>"><?= htmlspecialchars($sub['name']) ?></span>
                        <form method="POST" action="/wiki/admin/subcategories/<?= $sub['id'] ?>/update" class="inline-edit" id="edit-<?= $sub['id'] ?>">
                            <input type="text" name="name" value="<?= htmlspecialchars($sub['name']) ?>" style="width:150px">
                            <input type="number" name="sort_order" value="<?= $sub['sort_order'] ?>" style="width:60px">
                            <label style="display:flex;align-items:center;gap:4px">
                                <input type="checkbox" name="is_active" <?= $sub['is_active'] ? 'checked' : '' ?>> Акт.
                            </label>
                            <button type="submit" class="btn btn-primary btn-sm">✓</button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEdit(<?= $sub['id'] ?>)">✕</button>
                        </form>
                    </td>
                    <td><?= $sub['slug'] ?></td>
                    <td><?= $sub['sort_order'] ?></td>
                    <td>
                        <?php if ($sub['is_active']): ?>
                            <span class="status-active">✓ Активна</span>
                        <?php else: ?>
                            <span class="status-inactive">✕ Скрыта</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEdit(<?= $sub['id'] ?>)">✏️</button>
                        <form method="POST" action="/wiki/admin/subcategories/<?= $sub['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Удалить?')">
                            <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($subcategories)): ?>
                <tr><td colspan="5" style="text-align:center;color:#666;">Подкатегорий пока нет</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <form method="POST" action="/wiki/admin/categories/<?= $category['id'] ?>/subcategories/store" class="add-form">
            <div style="flex:1">
                <label>Название подкатегории</label>
                <input type="text" name="name" placeholder="Новая подкатегория" required style="width:100%">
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
    const display = document.getElementById('name-display-' + id);
    form.classList.toggle('active');
    display.style.display = form.classList.contains('active') ? 'none' : '';
}
</script>
</body>
</html>
