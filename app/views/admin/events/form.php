<?php
/** @var array|null $event */
$isEdit = !empty($event);
$categories = [
    'battle' => '⚔️ Сражения',
    'battlefield' => '🏰 Поля боя фракций',
    'raid' => '🐉 Рейды',
    'mythic' => '💀 Мифические противники',
];
$defaultIcons = ['⚔️','🏰','🐉','💀','🔥','⚡','🌟','💎','👹','🎯','⚔','🛡️','🗡️','💥','🌙'];
$schedule = $event['schedule'] ?? [];
?>

<div class="admin-event-form">
    <div class="admin-header">
        <a href="/admin/events" class="back-link">← Назад к списку</a>
        <h1><?= $isEdit ? 'Редактировать событие' : 'Добавить событие' ?></h1>
    </div>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?= $isEdit ? "/admin/events/{$event['id']}/update" : '/admin/events/store' ?>">
        <div class="form-section">
            <h3>📝 Основная информация</h3>
            
            <div class="form-row">
                <div class="form-group flex-2">
                    <label>Название события *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($event['name'] ?? '') ?>" required placeholder="Наступление кровавой армии">
                </div>
                <div class="form-group">
                    <label>Категория</label>
                    <select name="category">
                        <?php foreach ($categories as $key => $name): ?>
                        <option value="<?= $key ?>" <?= ($event['category'] ?? 'battle') === $key ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Иконка</label>
                    <div class="icon-picker">
                        <?php foreach ($defaultIcons as $ic): ?>
                        <label class="icon-option">
                            <input type="radio" name="icon" value="<?= $ic ?>" <?= ($event['icon'] ?? '⚔️') === $ic ? 'checked' : '' ?>>
                            <span><?= $ic ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Цвет</label>
                    <input type="color" name="color" value="<?= htmlspecialchars($event['color'] ?? '#e74c3c') ?>">
                </div>
                <div class="form-group">
                    <label>Порядок сортировки</label>
                    <input type="number" name="sort_order" value="<?= $event['sort_order'] ?? 0 ?>" min="0">
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" <?= ($event['is_active'] ?? 1) ? 'checked' : '' ?>>
                    Событие активно
                </label>
            </div>
        </div>
        
        <div class="form-section">
            <h3>⏰ Расписание (реальное время МСК)</h3>
            <p class="hint">Добавьте временные слоты. Можно указать разные дни недели для каждого слота.</p>
            
            <div id="scheduleSlots">
                <?php if (empty($schedule)): ?>
                <div class="schedule-slot-row" data-index="0">
                    <div class="slot-times">
                        <input type="time" name="slot_start[]" placeholder="Начало" required>
                        <span>—</span>
                        <input type="time" name="slot_end[]" placeholder="Конец" required>
                    </div>
                    <div class="slot-days">
                        <?php for ($d = 1; $d <= 7; $d++): ?>
                        <label class="day-checkbox">
                            <input type="checkbox" name="slot_days[0][]" value="<?= $d ?>" checked>
                            <span><?= ['','Пн','Вт','Ср','Чт','Пт','Сб','Вс'][$d] ?></span>
                        </label>
                        <?php endfor; ?>
                    </div>
                    <button type="button" class="btn-remove-slot" onclick="removeSlot(this)" title="Удалить">✕</button>
                </div>
                <?php else: ?>
                <?php foreach ($schedule as $i => $slot): ?>
                <div class="schedule-slot-row" data-index="<?= $i ?>">
                    <div class="slot-times">
                        <input type="time" name="slot_start[]" value="<?= $slot['start'] ?>" required>
                        <span>—</span>
                        <input type="time" name="slot_end[]" value="<?= $slot['end'] ?>" required>
                    </div>
                    <div class="slot-days">
                        <?php for ($d = 1; $d <= 7; $d++): ?>
                        <label class="day-checkbox">
                            <input type="checkbox" name="slot_days[<?= $i ?>][]" value="<?= $d ?>" <?= in_array($d, $slot['days'] ?? [1,2,3,4,5,6,7]) ? 'checked' : '' ?>>
                            <span><?= ['','Пн','Вт','Ср','Чт','Пт','Сб','Вс'][$d] ?></span>
                        </label>
                        <?php endfor; ?>
                    </div>
                    <button type="button" class="btn-remove-slot" onclick="removeSlot(this)" title="Удалить">✕</button>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <button type="button" class="btn-add-slot" onclick="addSlot()">+ Добавить временной слот</button>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? '💾 Сохранить изменения' : '✅ Создать событие' ?></button>
            <a href="/admin/events" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<style>
.admin-event-form { max-width: 800px; margin: 0 auto; }
.admin-header { margin-bottom: 24px; }
.back-link { color: #667eea; text-decoration: none; display: block; margin-bottom: 8px; }
.admin-header h1 { margin: 0; font-size: 24px; }

.alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
.alert-error { background: #f8d7da; color: #721c24; }

.form-section { background: #fff; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.form-section h3 { margin: 0 0 16px; font-size: 18px; }
.hint { color: #666; font-size: 13px; margin-bottom: 16px; }

.form-row { display: flex; gap: 16px; margin-bottom: 16px; }
.form-group { flex: 1; }
.form-group.flex-2 { flex: 2; }
.form-group label { display: block; margin-bottom: 6px; font-weight: 500; font-size: 14px; }
.form-group input[type="text"],
.form-group input[type="number"],
.form-group select { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; }
.form-group input[type="color"] { width: 60px; height: 40px; padding: 4px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer; }

.icon-picker { display: flex; flex-wrap: wrap; gap: 8px; }
.icon-option { cursor: pointer; }
.icon-option input { display: none; }
.icon-option span { display: flex; width: 36px; height: 36px; align-items: center; justify-content: center; border: 2px solid #ddd; border-radius: 8px; font-size: 18px; transition: all 0.2s; }
.icon-option input:checked + span { border-color: #667eea; background: #f0f4ff; }

.checkbox-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
.checkbox-label input { width: 18px; height: 18px; }

.schedule-slot-row { display: flex; align-items: center; gap: 16px; padding: 16px; background: #f8f9fa; border-radius: 10px; margin-bottom: 12px; }
.slot-times { display: flex; align-items: center; gap: 8px; }
.slot-times input { width: 100px; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-family: monospace; }
.slot-days { display: flex; gap: 4px; flex: 1; }
.day-checkbox { cursor: pointer; }
.day-checkbox input { display: none; }
.day-checkbox span { display: block; padding: 6px 10px; background: #e9ecef; border-radius: 6px; font-size: 12px; transition: all 0.2s; }
.day-checkbox input:checked + span { background: #667eea; color: #fff; }

.btn-remove-slot { width: 32px; height: 32px; border: none; background: #dc3545; color: #fff; border-radius: 6px; cursor: pointer; font-size: 16px; }
.btn-add-slot { padding: 10px 16px; background: #f8f9fa; border: 2px dashed #ddd; border-radius: 8px; cursor: pointer; font-size: 14px; color: #666; width: 100%; }
.btn-add-slot:hover { border-color: #667eea; color: #667eea; }

.form-actions { display: flex; gap: 12px; }
.btn { padding: 12px 24px; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; }
.btn-primary { background: #667eea; color: #fff; }
.btn-secondary { background: #e9ecef; color: #333; }
</style>

<script>
let slotIndex = <?= count($schedule) ?: 1 ?>;

function addSlot() {
    const container = document.getElementById('scheduleSlots');
    const html = `
        <div class="schedule-slot-row" data-index="${slotIndex}">
            <div class="slot-times">
                <input type="time" name="slot_start[]" required>
                <span>—</span>
                <input type="time" name="slot_end[]" required>
            </div>
            <div class="slot-days">
                ${[1,2,3,4,5,6,7].map(d => `
                    <label class="day-checkbox">
                        <input type="checkbox" name="slot_days[${slotIndex}][]" value="${d}" checked>
                        <span>${['','Пн','Вт','Ср','Чт','Пт','Сб','Вс'][d]}</span>
                    </label>
                `).join('')}
            </div>
            <button type="button" class="btn-remove-slot" onclick="removeSlot(this)">✕</button>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    slotIndex++;
}

function removeSlot(btn) {
    const rows = document.querySelectorAll('.schedule-slot-row');
    if (rows.length > 1) {
        btn.closest('.schedule-slot-row').remove();
    } else {
        alert('Должен быть хотя бы один временной слот');
    }
}
</script>
