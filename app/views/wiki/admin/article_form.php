<?php
/** @var array|null $article @var array $categories @var array $subcategories */
$isEdit = !empty($article);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Редактировать' : 'Новая' ?> статья — Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; color: #e8e8e8; }
        .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-family: 'Cinzel', serif; color: #f1c40f; }
        .back-link { color: #f1c40f; text-decoration: none; }
        
        .form-section { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 24px; margin-bottom: 20px; }
        .form-section h3 { color: #f1c40f; margin-bottom: 16px; font-family: 'Cinzel', serif; }
        
        .form-row { display: flex; gap: 16px; margin-bottom: 16px; }
        .form-group { flex: 1; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #aaa; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; font-size: 14px; }
        .form-group textarea { min-height: 400px; font-family: monospace; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #f1c40f; }
        
        .checkbox-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .checkbox-label input { width: auto; }
        
        .btn { padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; cursor: pointer; border: none; transition: all 0.2s; }
        .btn-primary { background: #f1c40f; color: #1a1a2e; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }
        
        .form-actions { display: flex; gap: 12px; }
        
        .editor-toolbar { display: flex; gap: 8px; margin-bottom: 10px; flex-wrap: wrap; }
        .editor-toolbar button { padding: 8px 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 6px; color: #fff; cursor: pointer; }
        .editor-toolbar button:hover { background: rgba(241,196,15,0.2); border-color: #f1c40f; }
        
        .item-picker-modal { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); z-index: 1000; align-items: center; justify-content: center; }
        .item-picker-content { background: #1a1a2e; border-radius: 12px; padding: 24px; width: 90%; max-width: 600px; max-height: 80vh; overflow: hidden; display: flex; flex-direction: column; }
        .item-picker-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .item-picker-header h3 { color: #f1c40f; }
        .item-picker-close { background: none; border: none; color: #fff; font-size: 24px; cursor: pointer; }
        .item-picker-search { width: 100%; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; margin-bottom: 16px; }
        .item-picker-list { flex: 1; overflow-y: auto; }
        .item-picker-item { display: flex; align-items: center; gap: 12px; padding: 10px; background: rgba(255,255,255,0.05); border-radius: 8px; margin-bottom: 8px; cursor: pointer; }
        .item-picker-item:hover { background: rgba(241,196,15,0.2); }
        .item-picker-item img { width: 32px; height: 32px; border-radius: 4px; }
        .item-picker-item .name { flex: 1; }
        .item-picker-item .quality { font-size: 11px; padding: 2px 6px; border-radius: 4px; }
        
        .quality-common { background: #9d9d9d; }
        .quality-uncommon { background: #1eff00; color: #000; }
        .quality-rare { background: #0070dd; }
        .quality-heroic { background: #a335ee; }
        .quality-unique { background: #ff8000; }
        .quality-celestial { background: #e6cc80; color: #000; }
        .quality-divine { background: #ff69b4; }
        .quality-epic { background: #ff4500; }
        .quality-legendary { background: #ffd700; color: #000; }
        .quality-mythic { background: #ff0000; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <a href="/wiki/admin" class="back-link">← Назад</a>
            <h1><?= $isEdit ? 'Редактировать статью' : 'Новая статья' ?></h1>
        </div>
    </div>
    
    <form method="POST" action="<?= $isEdit ? "/wiki/admin/articles/{$article['id']}/update" : '/wiki/admin/articles/store' ?>">
        <div class="form-section">
            <h3>📝 Основная информация</h3>
            
            <div class="form-group">
                <label>Название статьи *</label>
                <input type="text" name="title" value="<?= htmlspecialchars($article['title'] ?? '') ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Категория *</label>
                    <select name="category" id="categorySelect" required onchange="loadSubcategories()">
                        <option value="">Выберите категорию</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['slug'] ?>" <?= ($article['category'] ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Подкатегория</label>
                    <select name="subcategory" id="subcategorySelect">
                        <option value="">Без подкатегории</option>
                        <?php foreach ($subcategories as $sub): ?>
                        <option value="<?= $sub['slug'] ?>" data-category="<?= $sub['cat_slug'] ?>" <?= ($article['subcategory'] ?? '') === $sub['slug'] ? 'selected' : '' ?> style="display:none">
                            <?= htmlspecialchars($sub['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_published" <?= ($article['is_published'] ?? 0) ? 'checked' : '' ?>>
                    Опубликовать
                </label>
            </div>
        </div>
        
        <div class="form-section">
            <h3>📄 Содержимое</h3>
            
            <div class="editor-toolbar">
                <button type="button" onclick="insertTag('b')"><b>B</b></button>
                <button type="button" onclick="insertTag('i')"><i>I</i></button>
                <button type="button" onclick="insertTag('u')"><u>U</u></button>
                <button type="button" onclick="insertTag('h2')">H2</button>
                <button type="button" onclick="insertTag('h3')">H3</button>
                <button type="button" onclick="insertLink()">🔗 Ссылка</button>
                <button type="button" onclick="insertImage()">🖼️ Картинка</button>
                <button type="button" onclick="openItemPicker()">🎒 Предмет</button>
            </div>
            
            <div class="form-group">
                <textarea name="content" id="contentEditor"><?= htmlspecialchars($article['content'] ?? '') ?></textarea>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? '💾 Сохранить' : '✅ Создать' ?></button>
            <a href="/wiki/admin" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<!-- Модальное окно выбора предмета -->
<div class="item-picker-modal" id="itemPickerModal" onclick="closeItemPickerOverlay(event)">
    <div class="item-picker-content">
        <div class="item-picker-header">
            <h3>🎒 Выберите предмет</h3>
            <button type="button" class="item-picker-close" onclick="closeItemPicker()">×</button>
        </div>
        <input type="text" class="item-picker-search" id="itemSearch" placeholder="Поиск по названию..." oninput="searchItems()">
        <div class="item-picker-list" id="itemList"></div>
    </div>
</div>

<script>
// Загрузка подкатегорий при выборе категории
function loadSubcategories() {
    const catSelect = document.getElementById('categorySelect');
    const subSelect = document.getElementById('subcategorySelect');
    const catSlug = catSelect.value;
    
    // Скрываем все подкатегории
    Array.from(subSelect.options).forEach(opt => {
        if (opt.value) {
            opt.style.display = opt.dataset.category === catSlug ? '' : 'none';
            if (opt.dataset.category !== catSlug && opt.selected) {
                opt.selected = false;
                subSelect.value = '';
            }
        }
    });
}

// Вызываем при загрузке страницы
document.addEventListener('DOMContentLoaded', loadSubcategories);

// Вставка тегов
function insertTag(tag) {
    const textarea = document.getElementById('contentEditor');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const selected = text.substring(start, end);
    const replacement = `<${tag}>${selected}</${tag}>`;
    textarea.value = text.substring(0, start) + replacement + text.substring(end);
    textarea.focus();
    textarea.setSelectionRange(start + tag.length + 2, start + tag.length + 2 + selected.length);
}

function insertLink() {
    const url = prompt('URL ссылки:');
    if (!url) return;
    const textarea = document.getElementById('contentEditor');
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = textarea.value;
    const selected = text.substring(start, end) || 'текст ссылки';
    const replacement = `<a href="${url}">${selected}</a>`;
    textarea.value = text.substring(0, start) + replacement + text.substring(end);
    textarea.focus();
}

function insertImage() {
    const url = prompt('URL картинки:');
    if (!url) return;
    const textarea = document.getElementById('contentEditor');
    const start = textarea.selectionStart;
    const text = textarea.value;
    const replacement = `<img src="${url}" alt="">`;
    textarea.value = text.substring(0, start) + replacement + text.substring(start);
    textarea.focus();
}

// Выбор предмета
function openItemPicker() {
    document.getElementById('itemPickerModal').style.display = 'flex';
    searchItems();
}

function closeItemPicker() {
    document.getElementById('itemPickerModal').style.display = 'none';
}

function closeItemPickerOverlay(e) {
    if (e.target === document.getElementById('itemPickerModal')) closeItemPicker();
}

function searchItems() {
    const query = document.getElementById('itemSearch').value;
    fetch('/wiki/admin/api/items?q=' + encodeURIComponent(query))
        .then(r => r.json())
        .then(items => {
            const list = document.getElementById('itemList');
            list.innerHTML = items.map(item => `
                <div class="item-picker-item" onclick="insertItem('${item.item_id}', '${item.name.replace(/'/g, "\\'")}')">
                    <img src="${item.icon_path || '/public/images/wiki/items/default.png'}" alt="">
                    <span class="name">${item.name}</span>
                    <span class="quality quality-${item.quality}">${item.quality}</span>
                </div>
            `).join('') || '<div style="color:#666;text-align:center;padding:20px;">Предметы не найдены</div>';
        });
}

function insertItem(itemId, itemName) {
    const textarea = document.getElementById('contentEditor');
    const start = textarea.selectionStart;
    const text = textarea.value;
    const replacement = `<wiki-item id="${itemId}">${itemName}</wiki-item>`;
    textarea.value = text.substring(0, start) + replacement + text.substring(start);
    textarea.focus();
    closeItemPicker();
}
</script>
</body>
</html>
