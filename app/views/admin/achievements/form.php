<?php
/** @var string $mode */
/** @var array|null $achievement */
$isEdit = ($mode === 'edit');
$currentPage = 'achievements';
?>
<section class="admin-panel">
    <!-- Шапка админки -->
    <div class="admin-header">
        <div class="admin-header-title">
            Панель администратора
            <span class="admin-badge admin-badge--dev">DEV</span>
            <span class="admin-badge admin-badge--version">v1.0</span>
        </div>
        <div class="admin-header-subtitle">
            Управление сайтом гильдии «Пивной Синдикат»
        </div>
        
        <nav class="admin-nav">
            <a href="/admin" class="admin-nav-link">
                <span class="admin-nav-link-icon">📋</span> Заявки
            </a>
            <a href="/admin/users" class="admin-nav-link">
                <span class="admin-nav-link-icon">👥</span> Пользователи
            </a>
            <a href="/admin/achievements" class="admin-nav-link active">
                <span class="admin-nav-link-icon">🏆</span> Достижения
            </a>
            <a href="/admin/currency" class="admin-nav-link">
                <span class="admin-nav-link-icon">🍺</span> Валюта
            </a>
            <a href="/admin/exchange" class="admin-nav-link">
                <span class="admin-nav-link-icon">💱</span> Обменник
            </a>
            <a href="/admin/contribution" class="admin-nav-link">
                <span class="admin-nav-link-icon">🏅</span> Вклад
            </a>
            <a href="/admin/guides" class="admin-nav-link">
                <span class="admin-nav-link-icon">📚</span> Гайды
            </a>
            <a href="/admin/shop-history" class="admin-nav-link">
                <span class="admin-nav-link-icon">🛒</span> История магазина
            </a>
            <a href="/admin/item-catalog" class="admin-nav-link">
                <span class="admin-nav-link-icon">📦</span> Каталог предметов
            </a>
        </nav>
    </div>

    <!-- Форма -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span><?= $isEdit ? '✏️' : '➕' ?></span> <?= $isEdit ? 'Редактировать достижение' : 'Новое достижение' ?>
        </h2>
        
        <form method="post" enctype="multipart/form-data" 
              action="<?= $isEdit ? '/admin/achievements/edit' : '/admin/achievements/create' ?>"
              style="max-width:500px;">
            <?= \App\Core\Csrf::field() ?>
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= (int)$achievement['id'] ?>">
            <?php endif; ?>

            <div style="margin-bottom:12px;">
                <label class="auth-label">
                    Название
                    <input type="text" name="name" class="auth-input" required
                           value="<?= $isEdit ? htmlspecialchars($achievement['name']) : '' ?>"
                           placeholder="Например: Первопроходец">
                </label>
            </div>

            <div style="margin-bottom:12px;">
                <label class="auth-label">
                    Описание / способ получения
                    <textarea name="description" class="auth-input" rows="4" required
                              placeholder="Опишите как получить это достижение..."><?= $isEdit ? htmlspecialchars($achievement['description']) : '' ?></textarea>
                </label>
            </div>

            <div style="margin-bottom:12px;">
                <label class="auth-label">
                    Качество
                    <?php $q = $isEdit ? $achievement['quality'] : 'common'; ?>
                    <select name="quality" class="auth-input">
                        <option value="common" <?= $q === 'common' ? 'selected' : '' ?>>⚪ Обычное</option>
                        <option value="rare" <?= $q === 'rare' ? 'selected' : '' ?>>🔵 Редкое</option>
                        <option value="epic" <?= $q === 'epic' ? 'selected' : '' ?>>🟣 Эпическое</option>
                        <option value="legendary" <?= $q === 'legendary' ? 'selected' : '' ?>>🟡 Легендарное</option>
                    </select>
                </label>
            </div>

            <div style="margin-bottom:16px;">
                <label class="auth-label">
                    Иконка (48×48 или больше)
                    <input type="file" name="icon" class="auth-input" <?= $isEdit ? '' : 'required' ?> accept="image/*"
                           style="padding:6px;">
                </label>
                <?php if ($isEdit && !empty($achievement['icon_path'])): ?>
                    <div style="margin-top:8px;display:flex;align-items:center;gap:10px;">
                        <span style="font-size:13px;color:#666;">Текущая иконка:</span>
                        <img src="<?= htmlspecialchars($achievement['icon_path']) ?>" alt="" 
                             style="width:48px;height:48px;border-radius:8px;border:2px solid #ddd;">
                    </div>
                <?php endif; ?>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="admin-btn admin-btn--success">
                    <?= $isEdit ? '💾 Сохранить' : '➕ Создать' ?>
                </button>
                <a href="/admin/achievements" class="admin-btn admin-btn--secondary">← Назад</a>
            </div>
        </form>
    </div>
</section>
