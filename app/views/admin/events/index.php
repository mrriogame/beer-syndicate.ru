<?php
/** @var array $events */
$categories = [
    'battle' => ['name' => '⚔️ Сражения', 'color' => '#e74c3c'],
    'battlefield' => ['name' => '🏰 Поля боя фракций', 'color' => '#3498db'],
    'raid' => ['name' => '🐉 Рейды', 'color' => '#f1c40f'],
    'mythic' => ['name' => '💀 Мифические противники', 'color' => '#9b59b6'],
];
?>

<div class="admin-events">
    <div class="admin-header">
        <h1>⏱️ Управление событиями</h1>
        <a href="/admin/events/create" class="btn btn-primary">+ Добавить событие</a>
    </div>
    
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    
    <?php foreach ($categories as $catKey => $catInfo): ?>
    <?php $catEvents = array_filter($events, fn($e) => $e['category'] === $catKey); ?>
    <div class="admin-category">
        <div class="admin-category-header" style="background: <?= $catInfo['color'] ?>;">
            <span><?= $catInfo['name'] ?></span>
            <span class="badge"><?= count($catEvents) ?></span>
        </div>
        
        <?php if (empty($catEvents)): ?>
        <div class="admin-category-empty">Нет событий в этой категории</div>
        <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="40">ID</th>
                    <th>Название</th>
                    <th>Расписание</th>
                    <th width="80">Статус</th>
                    <th width="120">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($catEvents as $event): ?>
                <?php $schedule = json_decode($event['schedule'], true) ?: []; ?>
                <tr>
                    <td><?= $event['id'] ?></td>
                    <td>
                        <span class="event-icon" style="background: <?= htmlspecialchars($event['color']) ?>">
                            <?= $event['icon'] ?>
                        </span>
                        <?= htmlspecialchars($event['name']) ?>
                    </td>
                    <td>
                        <?php foreach ($schedule as $slot): ?>
                        <div class="schedule-slot">
                            <?= $slot['start'] ?>-<?= $slot['end'] ?>
                            <?php if (!empty($slot['days']) && count($slot['days']) < 7): ?>
                            <span class="slot-days">(<?= implode(',', array_map(fn($d) => ['','Пн','Вт','Ср','Чт','Пт','Сб','Вс'][$d] ?? '', $slot['days'])) ?>)</span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </td>
                    <td>
                        <?php if ($event['is_active']): ?>
                        <span class="status-active">Активно</span>
                        <?php else: ?>
                        <span class="status-inactive">Выкл</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="/admin/events/<?= $event['id'] ?>/edit" class="btn-sm btn-edit">✏️</a>
                        <form method="POST" action="/admin/events/<?= $event['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Удалить событие?')">
                            <button type="submit" class="btn-sm btn-delete">🗑️</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<style>
.admin-events { max-width: 1200px; margin: 0 auto; }
.admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.admin-header h1 { margin: 0; font-size: 24px; }
.btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; }
.btn-primary { background: #667eea; color: #fff; }
.alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
.alert-success { background: #d4edda; color: #155724; }

.admin-category { background: #fff; border-radius: 12px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.admin-category-header { padding: 14px 20px; color: #fff; font-weight: 600; display: flex; justify-content: space-between; }
.admin-category-header .badge { background: rgba(255,255,255,0.3); padding: 2px 10px; border-radius: 10px; }
.admin-category-empty { padding: 30px; text-align: center; color: #999; }

.admin-table { width: 100%; border-collapse: collapse; }
.admin-table th { text-align: left; padding: 12px 16px; background: #f8f9fa; font-size: 12px; color: #666; text-transform: uppercase; }
.admin-table td { padding: 12px 16px; border-bottom: 1px solid #eee; vertical-align: middle; }

.event-icon { display: inline-flex; width: 28px; height: 28px; border-radius: 6px; align-items: center; justify-content: center; margin-right: 8px; font-size: 14px; }
.schedule-slot { font-size: 13px; margin-bottom: 4px; font-family: monospace; }
.slot-days { color: #e67e22; font-size: 11px; }

.status-active { background: #28a745; color: #fff; padding: 4px 10px; border-radius: 10px; font-size: 12px; }
.status-inactive { background: #6c757d; color: #fff; padding: 4px 10px; border-radius: 10px; font-size: 12px; }

.btn-sm { padding: 6px 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; }
.btn-edit { background: #667eea; color: #fff; text-decoration: none; }
.btn-delete { background: #dc3545; color: #fff; }
</style>
