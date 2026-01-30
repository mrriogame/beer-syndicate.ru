<?php
/** @var array|null $guide */
/** @var array $categories */

$isEdit = $guide !== null;
$user = $_SESSION['user'] ?? null;
?>
<section class="guide-editor-page">
    <div class="guide-editor-header">
        <h1><?= $isEdit ? '✏️ Редактировать гайд' : '📝 Создать гайд' ?></h1>
        <p class="guide-editor-subtitle">
            <?php if ($isEdit): ?>
                Изменения будут отправлены на модерацию
            <?php else: ?>
                После публикации гайд отправится на проверку администратору
            <?php endif; ?>
        </p>
    </div>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="post" action="<?= $isEdit ? '/guides/' . (int)$guide['id'] . '/edit' : '/guides' ?>" 
          enctype="multipart/form-data" class="guide-editor-form" id="guideForm">
        <?= \App\Core\Csrf::field() ?>
        
        <div class="guide-editor-main">
            <!-- Основные поля -->
            <div class="guide-editor-section">
                <label class="guide-editor-label">
                    <span>Название гайда *</span>
                    <input type="text" name="title" required maxlength="255"
                           value="<?= htmlspecialchars($guide['title'] ?? '') ?>"
                           placeholder="Например: Как прокачать персонажа до 100 уровня"
                           class="guide-editor-input">
                </label>
            </div>
            
            <div class="guide-editor-section">
                <label class="guide-editor-label">
                    <span>Краткое описание</span>
                    <textarea name="description" rows="2" maxlength="500"
                              placeholder="О чём этот гайд? (до 500 символов)"
                              class="guide-editor-textarea"><?= htmlspecialchars($guide['description'] ?? '') ?></textarea>
                </label>
            </div>
            
            <div class="guide-editor-section">
                <label class="guide-editor-label">
                    <span>Категория *</span>
                    <div class="guide-editor-category-wrap">
                        <select name="category" id="categorySelect" class="guide-editor-input">
                            <option value="">-- выбрать из существующих --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars($cat) ?>" 
                                        <?= ($guide['category'] ?? '') === $cat ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="guide-editor-or">или</span>
                        <input type="text" name="category_new" id="categoryNew" 
                               placeholder="Создать новую категорию"
                               class="guide-editor-input"
                               value="">
                    </div>
                </label>
            </div>
            
            <div class="guide-editor-section">
                <label class="guide-editor-label">
                    <span>Обложка</span>
                    <div class="guide-editor-cover-wrap">
                        <?php if ($guide && $guide['cover_path']): ?>
                            <img src="<?= htmlspecialchars($guide['cover_path']) ?>" 
                                 alt="Текущая обложка" class="guide-editor-cover-preview" id="coverPreview">
                        <?php else: ?>
                            <div class="guide-editor-cover-placeholder" id="coverPreview">📷 Превью обложки</div>
                        <?php endif; ?>
                        <input type="file" name="cover" accept="image/*" id="coverInput"
                               onchange="previewCover(this)">
                        <span class="guide-editor-cover-hint">Рекомендуемый размер: 1200×400px</span>
                    </div>
                </label>
            </div>
            
            <!-- Редактор контента -->
            <div class="guide-editor-section" id="editorSection">
                <label class="guide-editor-label">
                    <span>Содержание гайда *</span>
                </label>
                
                <!-- ЛИПКАЯ Панель инструментов -->
                <div class="guide-toolbar" id="guideToolbar">
                    <div class="guide-toolbar-row">
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="formatText('bold')" title="Жирный (Ctrl+B)"><b>B</b></button>
                            <button type="button" onclick="formatText('italic')" title="Курсив (Ctrl+I)"><i>I</i></button>
                            <button type="button" onclick="formatText('underline')" title="Подчёркнутый"><u>U</u></button>
                            <button type="button" onclick="formatText('strikethrough')" title="Зачёркнутый"><s>S</s></button>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <select onchange="formatBlock(this.value); this.value='';" title="Заголовок">
                                <option value="">📝 Заголовок</option>
                                <option value="h2">H2 - Раздел</option>
                                <option value="h3">H3 - Подраздел</option>
                                <option value="h4">H4 - Пункт</option>
                                <option value="p">Обычный текст</option>
                            </select>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="formatText('insertUnorderedList')" title="Маркированный список">• ─</button>
                            <button type="button" onclick="formatText('insertOrderedList')" title="Нумерованный список">1. ─</button>
                            <button type="button" onclick="insertBlockquote()" title="Цитата">❝</button>
                            <button type="button" onclick="insertCode()" title="Код">&lt;/&gt;</button>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="insertLink()" title="Ссылка">🔗</button>
                            <button type="button" onclick="openTocBuilder()" title="Оглавление (содержание)" class="guide-toolbar-btn--toc">📑 Оглавление</button>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="openImageUploader()" title="Вставить изображение" class="guide-toolbar-btn--primary">🖼️ Картинка</button>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="justifyText('left')" title="По левому краю">⬅</button>
                            <button type="button" onclick="justifyText('center')" title="По центру">⬌</button>
                            <button type="button" onclick="justifyText('right')" title="По правому краю">➡</button>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <select onchange="changeColor(this.value); this.value='';" title="Цвет текста">
                                <option value="">🎨 Цвет</option>
                                <option value="#000000">⬛ Чёрный</option>
                                <option value="#e74c3c">🔴 Красный</option>
                                <option value="#27ae60">🟢 Зелёный</option>
                                <option value="#3498db">🔵 Синий</option>
                                <option value="#f39c12">🟠 Оранжевый</option>
                                <option value="#9b59b6">🟣 Фиолетовый</option>
                            </select>
                        </div>
                        
                        <div class="guide-toolbar-group">
                            <button type="button" onclick="toggleFullscreen()" title="Полноэкранный режим" class="guide-toolbar-btn--fullscreen" id="fullscreenBtn">⛶ Полный экран</button>
                        </div>
                    </div>
                </div>
                
                <!-- Редактируемая область -->
                <div class="guide-editor-content" id="editorContent" contenteditable="true"><?= $guide['content'] ?? '' ?></div>
                
                <!-- Скрытое поле для отправки -->
                <input type="hidden" name="content" id="contentInput">
            </div> <!-- /guide-editor-section -->
        </div>
        
        <div class="guide-editor-actions">
            <button type="button" class="guide-editor-preview-btn" onclick="openPreviewModal()">
                👁 Предпросмотр
            </button>
            <button type="submit" class="guide-editor-submit">
                <?= $isEdit ? '💾 Сохранить изменения' : '📤 Отправить на модерацию' ?>
            </button>
            <a href="<?= $isEdit ? '/guides/' . (int)$guide['id'] : '/guides' ?>" class="guide-editor-cancel">Отмена</a>
        </div>
    </form>
</section>

<!-- Модальное окно предпросмотра -->
<div class="guide-preview-modal" id="previewModal">
    <div class="guide-preview-modal-content">
        <div class="guide-preview-modal-header">
            <h3>👁 Предпросмотр гайда</h3>
            <button type="button" onclick="closePreviewModal()" class="guide-preview-modal-close">✕</button>
        </div>
        <div class="guide-preview-modal-body">
            <div class="guide-preview-title" id="previewTitle"></div>
            <div class="guide-preview-meta" id="previewMeta"></div>
            <div class="guide-preview-content" id="previewContent"></div>
        </div>
    </div>
</div>

<!-- Модальное окно для создания оглавления -->
<div class="guide-toc-modal" id="tocModal">
    <div class="guide-toc-modal-content">
        <div class="guide-toc-modal-header">
            <h3>📑 Создать оглавление</h3>
            <button type="button" onclick="closeTocModal()" class="guide-toc-modal-close">✕</button>
        </div>
        
        <div class="guide-toc-modal-body">
            <p class="guide-toc-hint">
                Добавьте пункты оглавления. Каждый пункт автоматически станет кликабельной ссылкой, 
                которая перенесёт читателя к соответствующему разделу гайда.
            </p>
            
            <div class="guide-toc-items" id="tocItems">
                <!-- Пункты будут добавляться динамически -->
            </div>
            
            <button type="button" onclick="addTocItem()" class="guide-toc-add-btn">+ Добавить пункт</button>
            
            <div class="guide-toc-preview">
                <h4>Предпросмотр:</h4>
                <div id="tocPreview" class="guide-toc-preview-content">
                    <em>Добавьте пункты выше...</em>
                </div>
            </div>
        </div>
        
        <div class="guide-toc-modal-footer">
            <button type="button" onclick="insertToc()" class="guide-toc-insert-btn">Вставить оглавление</button>
            <p class="guide-toc-footer-hint">
                💡 После вставки оглавления, добавьте в текст заголовки с такими же названиями (используя H2/H3/H4) — 
                они автоматически станут якорями для навигации.
            </p>
        </div>
    </div>
</div>

<!-- Модальное окно для загрузки картинок -->
<div class="guide-image-modal" id="imageModal">
    <div class="guide-image-modal-content">
        <div class="guide-image-modal-header">
            <h3>🖼️ Вставить изображение</h3>
            <button type="button" onclick="closeImageModal()" class="guide-image-modal-close">✕</button>
        </div>
        
        <div class="guide-image-modal-body">
            <div class="guide-image-upload-zone" id="uploadZone">
                <input type="file" id="imageFileInput" accept="image/*" multiple style="display:none">
                <p>📷 Перетащите изображения сюда или <a href="#" onclick="document.getElementById('imageFileInput').click(); return false;">выберите файлы</a></p>
            </div>
            
            <div class="guide-image-uploaded" id="uploadedImages"></div>
            
            <div class="guide-image-settings">
                <h4>Настройки изображения</h4>
                
                <label class="guide-image-setting">
                    <span>Выравнивание:</span>
                    <select id="imgAlign">
                        <option value="center">По центру</option>
                        <option value="left">Слева</option>
                        <option value="right">Справа</option>
                    </select>
                </label>
                
                <label class="guide-image-setting">
                    <span>Ширина (px или %):</span>
                    <input type="text" id="imgWidth" placeholder="например: 300 или 50%">
                </label>
                
                <label class="guide-image-setting">
                    <span>Подпись к изображению:</span>
                    <input type="text" id="imgCaption" placeholder="Опционально">
                </label>
                
                <div class="guide-image-effects">
                    <label><input type="checkbox" id="imgZoomOnHover"> Увеличение при наведении</label>
                    <label><input type="checkbox" id="imgLightbox" checked> Открывать в полном размере</label>
                </div>
                
                <div class="guide-image-row-option">
                    <label><input type="checkbox" id="imgInRow"> Добавить в ряд с другими</label>
                </div>
            </div>
        </div>
        
        <div class="guide-image-modal-footer">
            <button type="button" onclick="insertImages()" class="guide-image-insert-btn">Вставить</button>
        </div>
    </div>
</div>

<style>
/* Редактор гайдов */
.guide-editor-page {
    max-width: 1000px;
    margin: 0 auto;
}

.guide-editor-header {
    text-align: center;
    margin-bottom: 30px;
}

.guide-editor-header h1 {
    font-size: 28px;
    color: #3b2611;
    margin: 0 0 8px;
}

.guide-editor-subtitle {
    color: #888;
    font-size: 14px;
}

.guide-editor-form {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e8d5a3;
    overflow: visible;
}

.guide-editor-main {
    padding: 30px;
}

.guide-editor-section {
    margin-bottom: 24px;
}

.guide-editor-label {
    display: block;
}

.guide-editor-label > span {
    display: block;
    font-weight: 600;
    color: #3b2611;
    margin-bottom: 8px;
}

.guide-editor-input,
.guide-editor-textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e8d5a3;
    border-radius: 10px;
    font-size: 15px;
    transition: border-color 0.2s;
}

.guide-editor-input:focus,
.guide-editor-textarea:focus {
    outline: none;
    border-color: #e0a93b;
}

.guide-editor-category-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.guide-editor-category-wrap select,
.guide-editor-category-wrap input {
    flex: 1;
    min-width: 200px;
}

.guide-editor-or {
    color: #888;
    font-size: 14px;
}

.guide-editor-cover-wrap {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.guide-editor-cover-preview {
    width: 100%;
    max-width: 400px;
    height: 150px;
    object-fit: cover;
    border-radius: 10px;
    border: 2px dashed #e8d5a3;
}

.guide-editor-cover-placeholder {
    width: 100%;
    max-width: 400px;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed #e8d5a3;
    border-radius: 10px;
    color: #aaa;
    font-size: 18px;
}

.guide-editor-cover-hint {
    font-size: 12px;
    color: #888;
}

/* ЛИПКАЯ Панель инструментов */
.guide-toolbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #f8f4e8;
    border: 2px solid #e8d5a3;
    border-bottom: none;
    border-radius: 10px 10px 0 0;
    padding: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.guide-toolbar-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.guide-toolbar-group {
    display: flex;
    gap: 4px;
    padding-right: 8px;
    border-right: 1px solid #e8d5a3;
}

.guide-toolbar-group:last-child {
    border-right: none;
}

.guide-toolbar button,
.guide-toolbar select {
    padding: 6px 10px;
    border: 1px solid #d4b477;
    border-radius: 6px;
    background: #fff;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.2s;
}

.guide-toolbar button:hover {
    background: #e0a93b;
    color: #fff;
}

.guide-toolbar-btn--primary {
    background: #e0a93b !important;
    color: #fff !important;
}

.guide-toolbar-btn--toc {
    background: #8e44ad !important;
    color: #fff !important;
}

.guide-toolbar-btn--toc:hover {
    background: #9b59b6 !important;
}

/* Редактируемая область */
.guide-editor-content {
    min-height: 400px;
    padding: 20px;
    border: 2px solid #e8d5a3;
    border-top: none;
    border-radius: 0 0 10px 10px;
    background: #fff;
    font-size: 16px;
    line-height: 1.7;
}

.guide-editor-content:focus {
    outline: none;
}

.guide-editor-content img {
    max-width: 100%;
    border-radius: 8px;
    margin: 10px 0;
}

.guide-editor-content h2,
.guide-editor-content h3,
.guide-editor-content h4 {
    color: #3b2611;
    margin: 20px 0 10px;
}

.guide-editor-content blockquote {
    border-left: 4px solid #e0a93b;
    padding: 10px 20px;
    margin: 15px 0;
    background: #f8f4e8;
    border-radius: 0 8px 8px 0;
}

.guide-editor-content pre {
    background: #2d2d2d;
    color: #f8f8f2;
    padding: 15px;
    border-radius: 8px;
    overflow-x: auto;
}

/* Оглавление в редакторе */
.guide-editor-content .guide-toc {
    background: linear-gradient(135deg, #f8f4e8 0%, #fff 100%);
    border: 2px solid #e0a93b;
    border-radius: 12px;
    padding: 20px;
    margin: 20px 0;
}

.guide-editor-content .guide-toc h3 {
    margin: 0 0 15px;
    color: #3b2611;
    font-size: 18px;
}

.guide-editor-content .guide-toc ul {
    margin: 0;
    padding-left: 0;
    list-style: none;
}

.guide-editor-content .guide-toc li {
    margin-bottom: 8px;
}

.guide-editor-content .guide-toc a {
    color: #8e44ad;
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.guide-editor-content .guide-toc a:hover {
    text-decoration: underline;
}

.guide-editor-content .guide-toc a::before {
    content: '→';
    color: #e0a93b;
}

/* Кнопки действий */
.guide-editor-actions {
    display: flex;
    gap: 16px;
    padding: 20px 30px;
    background: #f8f4e8;
    border-top: 1px solid #e8d5a3;
    flex-wrap: wrap;
}

.guide-editor-preview-btn {
    padding: 14px 30px;
    background: linear-gradient(135deg, #3498db, #2980b9);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.guide-editor-preview-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(52,152,219,0.4);
}

.guide-editor-submit {
    padding: 14px 30px;
    background: linear-gradient(135deg, #27ae60, #229954);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.guide-editor-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(39,174,96,0.4);
}

.guide-editor-cancel {
    padding: 14px 30px;
    background: #fff;
    color: #666;
    border: 2px solid #ddd;
    border-radius: 10px;
    font-size: 16px;
    text-decoration: none;
    transition: all 0.2s;
}

.guide-editor-cancel:hover {
    border-color: #e74c3c;
    color: #e74c3c;
}

/* Модальное окно оглавления */
.guide-toc-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 100000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.guide-toc-modal.active {
    display: flex;
}

.guide-toc-modal-content {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
}

.guide-toc-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e8d5a3;
    background: linear-gradient(135deg, #8e44ad 0%, #9b59b6 100%);
    border-radius: 16px 16px 0 0;
    color: #fff;
}

.guide-toc-modal-header h3 {
    margin: 0;
    font-size: 20px;
}

.guide-toc-modal-close {
    background: rgba(255,255,255,0.2);
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #fff;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.guide-toc-modal-body {
    padding: 20px;
}

.guide-toc-hint {
    background: #f0f0f0;
    padding: 12px 16px;
    border-radius: 8px;
    font-size: 14px;
    color: #666;
    margin-bottom: 20px;
}

.guide-toc-items {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 15px;
}

.guide-toc-item {
    display: flex;
    gap: 10px;
    align-items: center;
}

.guide-toc-item-num {
    background: #8e44ad;
    color: #fff;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
}

.guide-toc-item input {
    flex: 1;
    padding: 10px 14px;
    border: 2px solid #e8d5a3;
    border-radius: 8px;
    font-size: 15px;
}

.guide-toc-item input:focus {
    outline: none;
    border-color: #8e44ad;
}

.guide-toc-item-remove {
    background: #e74c3c;
    color: #fff;
    border: none;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
}

.guide-toc-add-btn {
    width: 100%;
    padding: 12px;
    background: #f8f4e8;
    border: 2px dashed #e8d5a3;
    border-radius: 8px;
    font-size: 15px;
    color: #888;
    cursor: pointer;
    transition: all 0.2s;
}

.guide-toc-add-btn:hover {
    border-color: #8e44ad;
    color: #8e44ad;
}

.guide-toc-preview {
    margin-top: 20px;
    padding: 15px;
    background: #f8f4e8;
    border-radius: 10px;
}

.guide-toc-preview h4 {
    margin: 0 0 10px;
    font-size: 14px;
    color: #888;
}

.guide-toc-preview-content {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #e8d5a3;
}

.guide-toc-preview-content ul {
    margin: 0;
    padding-left: 20px;
}

.guide-toc-preview-content li {
    margin-bottom: 6px;
}

.guide-toc-preview-content a {
    color: #8e44ad;
    text-decoration: none;
}

.guide-toc-modal-footer {
    padding: 20px;
    border-top: 1px solid #e8d5a3;
    background: #f8f4e8;
    border-radius: 0 0 16px 16px;
}

.guide-toc-insert-btn {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #8e44ad, #9b59b6);
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-bottom: 12px;
}

.guide-toc-footer-hint {
    font-size: 13px;
    color: #888;
    margin: 0;
    text-align: center;
}

/* Модальное окно изображений */
.guide-image-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 100000;
    align-items: center;
    justify-content: center;
}

.guide-image-modal.active {
    display: flex;
}

.guide-image-modal-content {
    background: #fff;
    border-radius: 16px;
    width: 90%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
}

.guide-image-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-bottom: 1px solid #e8d5a3;
}

.guide-image-modal-header h3 {
    margin: 0;
    font-size: 20px;
}

.guide-image-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #888;
}

.guide-image-modal-body {
    padding: 20px;
}

.guide-image-upload-zone {
    border: 2px dashed #e8d5a3;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    margin-bottom: 20px;
    transition: border-color 0.2s;
}

.guide-image-upload-zone.dragover {
    border-color: #e0a93b;
    background: #fffaf0;
}

.guide-image-uploaded {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.guide-image-uploaded img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #e8d5a3;
    cursor: pointer;
}

.guide-image-uploaded img.selected {
    border-color: #e0a93b;
}

.guide-image-settings h4 {
    margin: 0 0 15px;
    font-size: 16px;
}

.guide-image-setting {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
}

.guide-image-setting span {
    min-width: 150px;
    font-size: 14px;
}

.guide-image-setting input,
.guide-image-setting select {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
}

.guide-image-effects,
.guide-image-row-option {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 12px;
}

.guide-image-effects label,
.guide-image-row-option label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14px;
}

.guide-image-modal-footer {
    padding: 20px;
    border-top: 1px solid #e8d5a3;
    text-align: right;
}

.guide-image-insert-btn {
    padding: 12px 30px;
    background: linear-gradient(135deg, #e0a93b, #d4a03a);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
}

/* Модалка предпросмотра */
.guide-preview-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.8);
    z-index: 100000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.guide-preview-modal.active {
    display: flex;
}

.guide-preview-modal-content {
    background: #fff;
    border-radius: 16px;
    width: 100%;
    max-width: 900px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}

.guide-preview-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 2px solid #e8d5a3;
    background: #f8f4e8;
    border-radius: 16px 16px 0 0;
    position: sticky;
    top: 0;
    z-index: 10;
}

.guide-preview-modal-header h3 {
    margin: 0;
    font-size: 18px;
    color: #3b2611;
}

.guide-preview-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    cursor: pointer;
    color: #888;
    padding: 4px 8px;
}

.guide-preview-modal-close:hover {
    color: #333;
}

.guide-preview-modal-body {
    padding: 30px;
}

.guide-preview-title {
    font-size: 28px;
    font-weight: 800;
    color: #3b2611;
    margin-bottom: 16px;
    line-height: 1.3;
}

.guide-preview-meta {
    display: flex;
    gap: 16px;
    font-size: 14px;
    color: #888;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.guide-preview-content {
    font-size: 16px;
    line-height: 1.7;
    color: #333;
}

.guide-preview-content h2 {
    font-size: 24px;
    color: #3b2611;
    margin: 30px 0 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #e0a93b;
}

.guide-preview-content h3 {
    font-size: 20px;
    color: #3b2611;
    margin: 25px 0 12px;
}

.guide-preview-content h4 {
    font-size: 18px;
    color: #5d3716;
    margin: 20px 0 10px;
}

.guide-preview-content img {
    max-width: 100%;
    border-radius: 8px;
    margin: 15px 0;
}

.guide-preview-content blockquote {
    border-left: 4px solid #e0a93b;
    padding: 15px 20px;
    margin: 20px 0;
    background: #f8f4e8;
    border-radius: 0 8px 8px 0;
    font-style: italic;
}

.guide-preview-content pre {
    background: #2d2d2d;
    color: #f8f8f2;
    padding: 15px 20px;
    border-radius: 8px;
    overflow-x: auto;
    font-family: 'Monaco', 'Consolas', monospace;
    font-size: 14px;
}

.guide-preview-content ul,
.guide-preview-content ol {
    padding-left: 24px;
    margin: 15px 0;
}

.guide-preview-content li {
    margin-bottom: 8px;
}

.guide-preview-content .guide-toc {
    background: linear-gradient(135deg, #f8f4e8 0%, #fff 100%);
    border: 2px solid #e0a93b;
    border-radius: 12px;
    padding: 20px;
    margin: 20px 0;
}

@media (max-width: 600px) {
    .guide-toolbar-row {
        gap: 4px;
    }
    
    .guide-toolbar-group {
        padding-right: 4px;
    }
    
    .guide-editor-category-wrap {
        flex-direction: column;
    }
    
    .guide-image-setting {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* ============================================
   ПОЛНОЭКРАННЫЙ РЕЖИМ РЕДАКТОРА
   ============================================ */

.guide-toolbar-btn--fullscreen {
    background: #2c3e50 !important;
    color: #fff !important;
    margin-left: auto;
}

.guide-toolbar-btn--fullscreen:hover {
    background: #1a252f !important;
}

body.guide-fullscreen-active {
    overflow: hidden !important;
}

body.guide-fullscreen-active .site-header,
body.guide-fullscreen-active .site-footer,
body.guide-fullscreen-active .side-banners,
body.guide-fullscreen-active .bottom-nav {
    display: none !important;
}

.guide-editor-section.guide-editor-fullscreen,
#editorSection.guide-editor-fullscreen {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100vw !important;
    height: 100vh !important;
    z-index: 9000 !important;
    background: #fff !important;
    margin: 0 !important;
    padding: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    border-radius: 0 !important;
}

.guide-editor-fullscreen .guide-editor-label {
    display: none !important;
}

.guide-editor-fullscreen .guide-toolbar {
    position: relative !important;
    top: 0 !important;
    flex-shrink: 0 !important;
    border-radius: 0 !important;
    border: none !important;
    border-bottom: 2px solid #e8d5a3 !important;
    margin: 0 !important;
    background: #f8f4e8 !important;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1) !important;
}

.guide-editor-fullscreen .guide-editor-content {
    flex: 1 !important;
    border: none !important;
    border-radius: 0 !important;
    margin: 0 !important;
    padding: 30px 60px !important;
    overflow-y: auto !important;
    min-height: 0 !important;
    max-height: none !important;
}

/* Модальные окна поверх fullscreen */
body.guide-fullscreen-active .guide-image-modal,
body.guide-fullscreen-active .guide-toc-modal,
body.guide-fullscreen-active #imageModal,
body.guide-fullscreen-active #tocModal {
    z-index: 99999 !important;
}

@media (max-width: 768px) {
    .guide-editor-fullscreen .guide-editor-content {
        padding: 20px 16px !important;
    }
}
</style>

<script>
// Инициализация
const editor = document.getElementById('editorContent');
const contentInput = document.getElementById('contentInput');
let uploadedImageUrls = [];
let tocItems = [];

// Синхронизация контента перед отправкой
document.getElementById('guideForm').addEventListener('submit', function() {
    contentInput.value = editor.innerHTML;
});

// Форматирование текста
function formatText(command) {
    document.execCommand(command, false, null);
    editor.focus();
}

function formatBlock(tag) {
    if (tag) {
        document.execCommand('formatBlock', false, '<' + tag + '>');
        editor.focus();
    }
}

function justifyText(align) {
    document.execCommand('justify' + align.charAt(0).toUpperCase() + align.slice(1), false, null);
    editor.focus();
}

function changeColor(color) {
    if (color) {
        document.execCommand('foreColor', false, color);
        editor.focus();
    }
}

// Ссылки
function insertLink() {
    const url = prompt('Введите URL:');
    if (url) {
        document.execCommand('createLink', false, url);
        editor.focus();
    }
}

// Цитата
function insertBlockquote() {
    document.execCommand('formatBlock', false, '<blockquote>');
    editor.focus();
}

// Код
function insertCode() {
    const code = prompt('Введите код:');
    if (code) {
        document.execCommand('insertHTML', false, '<pre><code>' + escapeHtml(code) + '</code></pre>');
        editor.focus();
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Предпросмотр обложки
function previewCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('coverPreview');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'guide-editor-cover-preview';
                img.id = 'coverPreview';
                preview.replaceWith(img);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// ==================== ОГЛАВЛЕНИЕ ====================

function openTocBuilder() {
    tocItems = [];
    document.getElementById('tocItems').innerHTML = '';
    addTocItem(); // Добавляем первый пункт
    addTocItem(); // И второй
    updateTocPreview();
    document.getElementById('tocModal').classList.add('active');
}

function closeTocModal() {
    document.getElementById('tocModal').classList.remove('active');
}

function addTocItem() {
    const num = tocItems.length + 1;
    const id = 'toc_' + Date.now() + '_' + num;
    tocItems.push({ id, title: '' });
    
    const container = document.getElementById('tocItems');
    const itemEl = document.createElement('div');
    itemEl.className = 'guide-toc-item';
    itemEl.dataset.id = id;
    itemEl.innerHTML = `
        <span class="guide-toc-item-num">${num}</span>
        <input type="text" placeholder="Название раздела..." oninput="updateTocItem('${id}', this.value)">
        <button type="button" class="guide-toc-item-remove" onclick="removeTocItem('${id}')">✕</button>
    `;
    container.appendChild(itemEl);
}

function updateTocItem(id, title) {
    const item = tocItems.find(i => i.id === id);
    if (item) {
        item.title = title;
        updateTocPreview();
    }
}

function removeTocItem(id) {
    tocItems = tocItems.filter(i => i.id !== id);
    const el = document.querySelector(`.guide-toc-item[data-id="${id}"]`);
    if (el) el.remove();
    
    // Перенумеруем
    document.querySelectorAll('.guide-toc-item').forEach((item, idx) => {
        item.querySelector('.guide-toc-item-num').textContent = idx + 1;
    });
    
    updateTocPreview();
}

function updateTocPreview() {
    const preview = document.getElementById('tocPreview');
    const validItems = tocItems.filter(i => i.title.trim());
    
    if (validItems.length === 0) {
        preview.innerHTML = '<em>Добавьте пункты выше...</em>';
        return;
    }
    
    let html = '<ul>';
    validItems.forEach((item, idx) => {
        const anchor = makeAnchor(item.title);
        html += `<li><a href="#${anchor}">${idx + 1}. ${escapeHtml(item.title)}</a></li>`;
    });
    html += '</ul>';
    preview.innerHTML = html;
}

function makeAnchor(text) {
    // Транслитерация и создание id
    const tr = {
        'а':'a','б':'b','в':'v','г':'g','д':'d','е':'e','ё':'yo',
        'ж':'zh','з':'z','и':'i','й':'y','к':'k','л':'l','м':'m',
        'н':'n','о':'o','п':'p','р':'r','с':'s','т':'t','у':'u',
        'ф':'f','х':'h','ц':'ts','ч':'ch','ш':'sh','щ':'sch',
        'ъ':'','ы':'y','ь':'','э':'e','ю':'yu','я':'ya',' ':'-'
    };
    
    let result = text.toLowerCase();
    for (let [ru, en] of Object.entries(tr)) {
        result = result.split(ru).join(en);
    }
    return result.replace(/[^a-z0-9-]/g, '').replace(/-+/g, '-').replace(/^-|-$/g, '') || 'section';
}

function insertToc() {
    const validItems = tocItems.filter(i => i.title.trim());
    
    if (validItems.length === 0) {
        alert('Добавьте хотя бы один пункт в оглавление');
        return;
    }
    
    let html = '<div class="guide-toc"><h3>📑 Содержание</h3><ul>';
    validItems.forEach((item, idx) => {
        const anchor = makeAnchor(item.title);
        html += `<li><a href="#${anchor}">${idx + 1}. ${escapeHtml(item.title)}</a></li>`;
    });
    html += '</ul></div><p></p>';
    
    // Вставляем в редактор
    editor.focus();
    document.execCommand('insertHTML', false, html);
    
    // Теперь добавляем заголовки-якоря
    validItems.forEach((item, idx) => {
        const anchor = makeAnchor(item.title);
        const heading = `<h2 id="${anchor}">${escapeHtml(item.title)}</h2><p></p>`;
        document.execCommand('insertHTML', false, heading);
    });
    
    closeTocModal();
}

// ==================== ИЗОБРАЖЕНИЯ ====================

function openImageUploader() {
    document.getElementById('imageModal').classList.add('active');
    uploadedImageUrls = [];
    document.getElementById('uploadedImages').innerHTML = '';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.remove('active');
}

// Загрузка изображений
const uploadZone = document.getElementById('uploadZone');
const imageFileInput = document.getElementById('imageFileInput');

uploadZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadZone.classList.add('dragover');
});

uploadZone.addEventListener('dragleave', () => {
    uploadZone.classList.remove('dragover');
});

uploadZone.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadZone.classList.remove('dragover');
    handleFiles(e.dataTransfer.files);
});

imageFileInput.addEventListener('change', (e) => {
    handleFiles(e.target.files);
});

async function handleFiles(files) {
    for (const file of files) {
        if (!file.type.startsWith('image/')) continue;
        
        const formData = new FormData();
        formData.append('image', file);
        formData.append('csrf_token', document.querySelector('[name="csrf_token"]').value);
        
        try {
            const response = await fetch('/guides/upload-image', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                uploadedImageUrls.push(result.url);
                const container = document.getElementById('uploadedImages');
                const img = document.createElement('img');
                img.src = result.url;
                img.onclick = () => img.classList.toggle('selected');
                img.classList.add('selected');
                container.appendChild(img);
            } else {
                alert(result.error || 'Ошибка загрузки');
            }
        } catch (err) {
            alert('Ошибка загрузки');
        }
    }
}

function insertImages() {
    const selectedImages = document.querySelectorAll('#uploadedImages img.selected');
    if (selectedImages.length === 0) {
        alert('Выберите изображения для вставки');
        return;
    }
    
    const align = document.getElementById('imgAlign').value;
    const width = document.getElementById('imgWidth').value;
    const caption = document.getElementById('imgCaption').value;
    const zoomOnHover = document.getElementById('imgZoomOnHover').checked;
    const lightbox = document.getElementById('imgLightbox').checked;
    const inRow = document.getElementById('imgInRow').checked;
    
    let html = '';
    
    if (inRow && selectedImages.length > 1) {
        html += '<div class="img-row" style="text-align:' + align + ';">';
        selectedImages.forEach(img => {
            let imgHtml = '<img src="' + img.src + '"';
            if (width) imgHtml += ' style="width:' + width + ';"';
            if (caption) imgHtml += ' alt="' + escapeHtml(caption) + '"';
            if (zoomOnHover) imgHtml += ' class="zoom-hover"';
            imgHtml += '>';
            html += imgHtml;
        });
        html += '</div>';
    } else {
        selectedImages.forEach(img => {
            let wrapper = '<figure style="text-align:' + align + ';">';
            let imgHtml = '<img src="' + img.src + '"';
            if (width) imgHtml += ' style="width:' + width + ';"';
            if (caption) imgHtml += ' alt="' + escapeHtml(caption) + '"';
            if (zoomOnHover) imgHtml += ' class="zoom-hover"';
            imgHtml += '>';
            wrapper += imgHtml;
            if (caption) wrapper += '<figcaption>' + escapeHtml(caption) + '</figcaption>';
            wrapper += '</figure>';
            html += wrapper;
        });
    }
    
    document.execCommand('insertHTML', false, html);
    closeImageModal();
    editor.focus();
}

// Горячие клавиши
editor.addEventListener('keydown', (e) => {
    if (e.ctrlKey || e.metaKey) {
        switch(e.key.toLowerCase()) {
            case 'b':
                e.preventDefault();
                formatText('bold');
                break;
            case 'i':
                e.preventDefault();
                formatText('italic');
                break;
            case 'u':
                e.preventDefault();
                formatText('underline');
                break;
        }
    }
});

// Закрытие модалок по клику вне
document.getElementById('imageModal').addEventListener('click', (e) => {
    if (e.target.id === 'imageModal') closeImageModal();
});

document.getElementById('tocModal').addEventListener('click', (e) => {
    if (e.target.id === 'tocModal') closeTocModal();
});

// ==================== ПОЛНОЭКРАННЫЙ РЕЖИМ ====================

let isFullscreen = false;

function toggleFullscreen() {
    const editorSection = document.getElementById('editorSection');
    const toolbar = document.getElementById('guideToolbar');
    const editorContent = document.getElementById('editorContent');
    const btn = document.getElementById('fullscreenBtn');
    
    if (!editorSection) {
        console.error('editorSection not found');
        return;
    }
    
    isFullscreen = !isFullscreen;
    
    if (isFullscreen) {
        // Включаем полноэкранный режим
        document.body.classList.add('guide-fullscreen-active');
        editorSection.classList.add('guide-editor-fullscreen');
        btn.innerHTML = '✕ Выйти';
        if (editorContent) editorContent.focus();
    } else {
        // Выключаем
        document.body.classList.remove('guide-fullscreen-active');
        editorSection.classList.remove('guide-editor-fullscreen');
        btn.innerHTML = '⛶ Полный экран';
    }
}

// Выход по Escape
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isFullscreen) {
        toggleFullscreen();
    }
    if (e.key === 'Escape') {
        closePreviewModal();
    }
});

// ==================== ПРЕДПРОСМОТР ====================

function openPreviewModal() {
    const title = document.getElementById('title')?.value || 'Без названия';
    const category = document.getElementById('category')?.value || 
                     document.getElementById('new_category')?.value || 'Без категории';
    const content = document.getElementById('editorContent')?.innerHTML || '';
    
    document.getElementById('previewTitle').textContent = title;
    document.getElementById('previewMeta').innerHTML = `
        <span>📁 ${escapeHtml(category)}</span>
        <span>👤 Вы</span>
        <span>📅 ${new Date().toLocaleDateString('ru-RU')}</span>
    `;
    document.getElementById('previewContent').innerHTML = content;
    
    document.getElementById('previewModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closePreviewModal() {
    document.getElementById('previewModal').classList.remove('active');
    document.body.style.overflow = '';
}

// Закрытие по клику вне контента
document.getElementById('previewModal')?.addEventListener('click', (e) => {
    if (e.target.id === 'previewModal') closePreviewModal();
});
</script>
