<?php
/** @var string $mode */
/** @var array|null $news */
$isEdit = ($mode === 'edit');
?>
<section class="news-editor-page">
    <div class="news-back">
        <a href="/news" class="news-back-link">← Все новости</a>
    </div>

    <h1 class="page-title"><?= $isEdit ? '✏️ Редактировать новость' : '📝 Создать новость' ?></h1>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" 
          action="<?= $isEdit ? '/news/' . htmlspecialchars($news['slug']) . '/edit' : '/news/create' ?>"
          class="news-editor-form"
          id="newsForm">
        <?= \App\Core\Csrf::field() ?>

        <!-- Заголовок -->
        <div class="news-editor-field">
            <label class="news-editor-label">Заголовок *</label>
            <input type="text" name="title" class="news-editor-input" required
                   value="<?= $isEdit ? htmlspecialchars($news['title']) : '' ?>"
                   placeholder="Введите заголовок новости...">
        </div>

        <!-- Превью текст -->
        <div class="news-editor-field">
            <label class="news-editor-label">Краткое описание (для превью)</label>
            <textarea name="preview_text" class="news-editor-textarea" rows="2"
                      placeholder="Короткое описание для списка новостей (необязательно)"><?= $isEdit ? htmlspecialchars($news['preview_text'] ?? '') : '' ?></textarea>
        </div>

        <!-- Обложка -->
        <div class="news-editor-field">
            <label class="news-editor-label">Обложка</label>
            <input type="file" name="cover_image" accept="image/*" class="news-editor-file">
            <?php if ($isEdit && $news['cover_image']): ?>
                <div class="news-editor-current-cover">
                    <span>Текущая обложка:</span>
                    <img src="<?= htmlspecialchars($news['cover_image']) ?>" alt="">
                </div>
            <?php endif; ?>
        </div>

        <!-- Редактор контента -->
        <div class="news-editor-field">
            <label class="news-editor-label">Содержание *</label>
            <div id="quill-toolbar">
                <span class="ql-formats">
                    <select class="ql-header">
                        <option value="">Текст</option>
                        <option value="1">Заголовок 1</option>
                        <option value="2">Заголовок 2</option>
                        <option value="3">Заголовок 3</option>
                    </select>
                </span>
                <span class="ql-formats">
                    <button class="ql-bold" title="Жирный"></button>
                    <button class="ql-italic" title="Курсив"></button>
                    <button class="ql-underline" title="Подчёркнутый"></button>
                    <button class="ql-strike" title="Зачёркнутый"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-list" value="ordered" title="Нумерованный список"></button>
                    <button class="ql-list" value="bullet" title="Маркированный список"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-blockquote" title="Цитата"></button>
                    <button class="ql-code-block" title="Код"></button>
                </span>
                <span class="ql-formats">
                    <button class="ql-link" title="Ссылка"></button>
                    <button class="ql-image" title="Изображение"></button>
                </span>
                <span class="ql-formats">
                    <select class="ql-align">
                        <option value="">Слева</option>
                        <option value="center">По центру</option>
                        <option value="right">Справа</option>
                    </select>
                </span>
                <span class="ql-formats">
                    <button class="ql-clean" title="Очистить форматирование"></button>
                </span>
            </div>
            <div id="quill-editor"></div>
            <input type="hidden" name="content" id="content-input">
        </div>

        <!-- Кнопки -->
        <div class="news-editor-actions">
            <button type="submit" class="admin-btn admin-btn--success">
                <?= $isEdit ? '💾 Сохранить изменения' : '📤 Опубликовать' ?>
            </button>
            <a href="/news" class="admin-btn admin-btn--secondary">Отмена</a>
        </div>
    </form>
</section>

<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Инициализация Quill
    const quill = new Quill('#quill-editor', {
        modules: {
            toolbar: '#quill-toolbar'
        },
        theme: 'snow',
        placeholder: 'Начните писать новость...'
    });

    // Загружаем существующий контент при редактировании
    <?php if ($isEdit && $news['content']): ?>
    quill.root.innerHTML = <?= json_encode($news['content']) ?>;
    <?php endif; ?>

    // Кастомная загрузка изображений
    quill.getModule('toolbar').addHandler('image', function() {
        const input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.click();

        input.onchange = async function() {
            const file = input.files[0];
            if (!file) return;

            // Проверка размера (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Файл слишком большой (максимум 5MB)');
                return;
            }

            const formData = new FormData();
            formData.append('image', file);

            try {
                const response = await fetch('/news/upload-image', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.url) {
                    const range = quill.getSelection(true);
                    quill.insertEmbed(range.index, 'image', result.url);
                    quill.setSelection(range.index + 1);
                } else {
                    alert(result.error || 'Ошибка загрузки изображения');
                }
            } catch (err) {
                alert('Ошибка загрузки изображения');
                console.error(err);
            }
        };
    });

    // Перед отправкой формы переносим контент из редактора в скрытое поле
    document.getElementById('newsForm').addEventListener('submit', function(e) {
        const content = quill.root.innerHTML;
        
        // Проверяем что контент не пустой
        if (content.trim() === '' || content === '<p><br></p>') {
            e.preventDefault();
            alert('Содержание новости не может быть пустым');
            return false;
        }
        
        document.getElementById('content-input').value = content;
    });
});
</script>

<style>
/* Стили для редактора */
.news-editor-page {
    max-width: 900px;
    margin: 0 auto;
}

.news-editor-form {
    background: #fff;
    border-radius: 14px;
    padding: 24px;
    border: 1px solid #e8d5a3;
}

.news-editor-field {
    margin-bottom: 20px;
}

.news-editor-label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #3b2611;
}

.news-editor-input,
.news-editor-textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #d4b477;
    border-radius: 8px;
    font-size: 15px;
    background: #fffaf0;
}

.news-editor-input:focus,
.news-editor-textarea:focus {
    outline: none;
    border-color: #e0a93b;
    box-shadow: 0 0 0 3px rgba(224,169,59,0.2);
}

.news-editor-file {
    padding: 8px;
}

.news-editor-current-cover {
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.news-editor-current-cover img {
    max-width: 200px;
    border-radius: 8px;
}

/* Quill редактор */
#quill-editor {
    min-height: 400px;
    background: #fff;
    border-radius: 0 0 8px 8px;
    font-size: 15px;
}

#quill-toolbar {
    background: #f8f4e8;
    border-radius: 8px 8px 0 0;
    border: 1px solid #d4b477;
    border-bottom: none;
}

.ql-container {
    border: 1px solid #d4b477 !important;
    border-radius: 0 0 8px 8px;
}

.ql-editor {
    min-height: 400px;
}

.ql-editor img {
    max-width: 100%;
    border-radius: 8px;
    margin: 10px 0;
}

.news-editor-actions {
    display: flex;
    gap: 12px;
    margin-top: 24px;
}

/* Flash сообщения */
.flash-message {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 16px;
}

.flash-error {
    background: #fde8e8;
    color: #c53030;
    border: 1px solid #fc8181;
}

.flash-success {
    background: #e6ffed;
    color: #276749;
    border: 1px solid #68d391;
}
</style>
