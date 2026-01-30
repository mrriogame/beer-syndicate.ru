<?php
/** @var array $articles @var array $stats */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админка Wiki — ArcheAge Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; color: #e8e8e8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 20px; background: rgba(255,255,255,0.05); border-radius: 12px; }
        .header h1 { font-family: 'Cinzel', serif; color: #f1c40f; font-size: 28px; }
        .header-links { display: flex; gap: 12px; }
        .header-links a { padding: 10px 20px; background: rgba(241,196,15,0.2); color: #f1c40f; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.2s; }
        .header-links a:hover { background: #f1c40f; color: #1a1a2e; }
        
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: rgba(255,255,255,0.05); padding: 20px; border-radius: 12px; text-align: center; }
        .stat-card .number { font-size: 36px; font-weight: 700; color: #f1c40f; }
        .stat-card .label { color: #aaa; margin-top: 5px; }
        
        .section { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-header h2 { font-family: 'Cinzel', serif; color: #f1c40f; }
        
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-primary { background: #f1c40f; color: #1a1a2e; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); }
        th { color: #f1c40f; font-weight: 600; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
        
        .nav-tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .nav-tab { padding: 12px 24px; background: rgba(255,255,255,0.05); border-radius: 8px 8px 0 0; text-decoration: none; color: #aaa; }
        .nav-tab.active, .nav-tab:hover { background: rgba(241,196,15,0.2); color: #f1c40f; }
        
        .actions { display: flex; gap: 8px; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; }
        .badge-success { background: #2ecc71; color: #fff; }
        .badge-warning { background: #f39c12; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>📚 Админка Wiki</h1>
        <div class="header-links">
            <a href="/wiki">← Назад в Wiki</a>
        </div>
    </div>
    
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    
    <div class="stats">
        <div class="stat-card">
            <div class="number"><?= $stats['articles'] ?></div>
            <div class="label">Статей</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $stats['items'] ?></div>
            <div class="label">Предметов</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $stats['categories'] ?></div>
            <div class="label">Категорий</div>
        </div>
    </div>
    
    <div class="nav-tabs">
        <a href="/wiki/admin" class="nav-tab active">📝 Статьи</a>
        <a href="/wiki/admin/categories" class="nav-tab">📁 Категории</a>
        <a href="/wiki/admin/items" class="nav-tab">🎒 Предметы</a>
    </div>
    
    <div class="section">
        <div class="section-header">
            <h2>📝 Статьи</h2>
            <a href="/wiki/admin/articles/create" class="btn btn-primary">+ Новая статья</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= $article['id'] ?></td>
                    <td><?= htmlspecialchars($article['title']) ?></td>
                    <td><?= htmlspecialchars($article['cat_name'] ?? $article['category']) ?></td>
                    <td>
                        <?php if ($article['is_published']): ?>
                            <span class="badge badge-success">Опубликовано</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Черновик</span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d.m.Y', strtotime($article['created_at'])) ?></td>
                    <td class="actions">
                        <a href="/wiki/admin/articles/<?= $article['id'] ?>/edit" class="btn btn-secondary btn-sm">✏️</a>
                        <form method="POST" action="/wiki/admin/articles/<?= $article['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Удалить?')">
                            <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($articles)): ?>
                <tr><td colspan="6" style="text-align:center;color:#666;">Статей пока нет</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
