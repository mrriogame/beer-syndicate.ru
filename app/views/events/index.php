<?php
/** @var array $events */

// Названия категорий
$categoryNames = [
    'battle' => '⚔️ Сражения',
    'battlefield' => '🏰 Поля боя фракций', 
    'raid' => '🐉 Рейды',
    'mythic' => '💀 Мифические противники'
];

$categoryColors = [
    'battle' => '#e74c3c',
    'battlefield' => '#3498db',
    'raid' => '#f1c40f',
    'mythic' => '#9b59b6'
];

// Дни недели
$weekdayNames = [1 => 'Пн', 2 => 'Вт', 3 => 'Ср', 4 => 'Чт', 5 => 'Пт', 6 => 'Сб', 7 => 'Вс'];

$user = $_SESSION['user'] ?? null;
$isAdmin = $user && (($user['role'] ?? '') === 'admin');
?>

<section class="events-page">
    <div class="events-header">
        <h1 class="events-title">⏱️ Таймер событий</h1>
        <p class="events-subtitle">Расписание игровых событий ArcheAge</p>
    </div>
    
    <!-- Текущее время -->
    <div class="events-time-panel">
        <div class="events-time-card">
            <div class="events-time-icon">🕐</div>
            <div class="events-time-info">
                <div class="events-time-label">Время МСК</div>
                <div class="events-time-value" id="realTime">--:--:--</div>
                <div class="events-time-day" id="currentDay">--</div>
            </div>
        </div>
        <div class="events-time-card">
            <div class="events-time-icon">🎮</div>
            <div class="events-time-info">
                <div class="events-time-label">Игровое время</div>
                <div class="events-time-value" id="gameTime">--:--:--</div>
                <div class="events-time-day" id="gamePhase">--</div>
            </div>
        </div>
        <div class="events-time-card events-time-card--notify">
            <button type="button" class="events-notify-btn" id="notifyBtn" onclick="toggleNotifications()">
                🔔 Уведомления
            </button>
            <select id="notifyMinutes" class="events-notify-select">
                <option value="5">За 5 мин</option>
                <option value="10">За 10 мин</option>
                <option value="15">За 15 мин</option>
            </select>
        </div>
    </div>
    
    <!-- Текущие события -->
    <div class="events-current" id="currentEvents" style="display: none;">
        <div class="events-current-header">
            <span class="events-current-pulse"></span>
            <span>Сейчас идут события:</span>
        </div>
        <div class="events-current-list" id="currentEventsList"></div>
    </div>
    
    <!-- Кнопки действий -->
    <div class="events-actions">
        <button type="button" class="events-action-btn events-action-btn--planner" onclick="openPlanner()">
            📋 Планировщик маршрута
        </button>
        <button type="button" class="events-action-btn events-action-btn--timeline" onclick="toggleTimeline()">
            📅 Все события по порядку
        </button>
        <?php if ($isAdmin): ?>
        <a href="/admin/events" class="events-action-btn events-action-btn--admin">
            ⚙️ Управление событиями
        </a>
        <?php endif; ?>
    </div>
    
    <!-- Шторка: Все события по порядку -->
    <div class="events-timeline-drawer" id="timelineDrawer" style="display: none;">
        <div class="events-timeline-header">
            <span>📅 Все события по порядку (сегодня и завтра)</span>
            <button type="button" class="events-timeline-close" onclick="toggleTimeline()">✕</button>
        </div>
        <div class="events-timeline-content" id="timelineContent"></div>
    </div>
    
    <!-- Категории событий -->
    <?php foreach ($categoryNames as $cat => $catName): ?>
    <?php $catEvents = array_filter($events, fn($e) => $e['category'] === $cat); ?>
    <?php if (!empty($catEvents)): ?>
    <div class="events-category" data-category="<?= $cat ?>">
        <div class="events-category-header" onclick="toggleCategory('<?= $cat ?>')" style="background: <?= $categoryColors[$cat] ?>;">
            <span class="events-category-title"><?= $catName ?></span>
            <span class="events-category-count"><?= count($catEvents) ?></span>
            <span class="events-category-toggle" id="toggle-<?= $cat ?>">▼</span>
        </div>
        <div class="events-category-body" id="body-<?= $cat ?>">
            <table class="events-table">
                <thead>
                    <tr>
                        <th>Событие</th>
                        <th>Расписание</th>
                        <th>Ближайшее</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($catEvents as $event): ?>
                    <?php $schedule = json_decode($event['schedule'], true) ?: []; ?>
                    <tr class="event-row" 
                        data-event-id="<?= $event['id'] ?>"
                        data-event-name="<?= htmlspecialchars($event['name']) ?>"
                        data-schedule='<?= htmlspecialchars(json_encode($schedule)) ?>'>
                        <td>
                            <div class="event-name">
                                <span class="event-icon" style="background: <?= htmlspecialchars($event['color']) ?>">
                                    <?= $event['icon'] ?>
                                </span>
                                <span class="event-title"><?= htmlspecialchars($event['name']) ?></span>
                            </div>
                        </td>
                        <td class="event-schedule-cell">
                            <?php foreach ($schedule as $slot): ?>
                            <div class="event-slot">
                                <span class="event-slot-time"><?= $slot['start'] ?>-<?= $slot['end'] ?></span>
                                <?php if (!empty($slot['days']) && count($slot['days']) < 7): ?>
                                <span class="event-slot-days">
                                    (<?= implode(',', array_map(fn($d) => $weekdayNames[$d] ?? '', $slot['days'])) ?>)
                                </span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </td>
                        <td>
                            <div class="event-countdown">
                                <div class="event-next-time">--</div>
                                <div class="event-remaining">--:--:--</div>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>
    
    <!-- Легенда -->
    <div class="events-legend">
        <div class="events-legend-item"><span class="events-legend-dot events-legend-dot--active"></span> Идёт</div>
        <div class="events-legend-item"><span class="events-legend-dot events-legend-dot--soon"></span> Скоро</div>
        <div class="events-legend-item"><span class="events-legend-dot events-legend-dot--waiting"></span> Ожидание</div>
    </div>
</section>

<!-- Модальное окно: Планировщик маршрута -->
<div class="events-modal-overlay" id="plannerModal" style="display: none;" onclick="closePlannerOverlay(event)">
    <div class="events-modal">
        <div class="events-modal-header">
            <span>📋 Планировщик маршрута</span>
            <button type="button" class="events-modal-close" onclick="closePlanner()">✕</button>
        </div>
        <div class="events-modal-body">
            <p class="events-planner-hint">Выберите события, на которые хотите успеть — система составит оптимальный маршрут</p>
            <div class="events-planner-checkboxes" id="plannerCheckboxes"></div>
            <button type="button" class="events-planner-btn" onclick="buildRoute()">
                🗺️ Построить маршрут
            </button>
            <div class="events-planner-route" id="plannerRoute" style="display: none;">
                <h4>📍 Ваш маршрут:</h4>
                <div class="events-route-list" id="routeList"></div>
            </div>
        </div>
    </div>
</div>

<style>
.events-page { max-width: 1000px; margin: 0 auto; }
.events-header { text-align: center; margin-bottom: 24px; }
.events-title { font-size: 28px; margin: 0 0 8px; }
.events-subtitle { color: #666; margin: 0; }

.events-time-panel { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
.events-time-card { flex: 1; min-width: 180px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 16px; padding: 16px; display: flex; align-items: center; gap: 12px; color: #fff; }
.events-time-card--notify { background: linear-gradient(135deg, #f093fb, #f5576c); flex-direction: column; align-items: stretch; gap: 8px; }
.events-time-icon { font-size: 32px; }
.events-time-label { font-size: 12px; opacity: 0.9; }
.events-time-value { font-size: 28px; font-weight: 700; font-family: 'Courier New', monospace; }
.events-time-day { font-size: 12px; opacity: 0.8; }
.events-notify-btn { background: rgba(255,255,255,0.2); border: none; padding: 10px; border-radius: 8px; color: #fff; cursor: pointer; font-size: 14px; }
.events-notify-btn.active { background: rgba(255,255,255,0.4); }
.events-notify-select { background: rgba(255,255,255,0.2); border: none; padding: 8px; border-radius: 6px; color: #fff; }
.events-notify-select option { color: #333; }

.events-current { background: linear-gradient(135deg, #11998e, #38ef7d); border-radius: 12px; padding: 16px; margin-bottom: 20px; color: #fff; }
.events-current-header { display: flex; align-items: center; gap: 10px; font-weight: 600; margin-bottom: 12px; }
.events-current-pulse { width: 12px; height: 12px; background: #fff; border-radius: 50%; animation: pulse 1.5s infinite; }
@keyframes pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.5; transform: scale(1.2); } }
.events-current-item { display: flex; justify-content: space-between; padding: 8px 0; border-top: 1px solid rgba(255,255,255,0.2); }

.events-actions { display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
.events-action-btn { padding: 12px 20px; border-radius: 10px; border: none; cursor: pointer; font-size: 14px; font-weight: 600; transition: all 0.2s; }
.events-action-btn--planner { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; }
.events-action-btn--timeline { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; }
.events-action-btn--admin { background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff; text-decoration: none; }
.events-action-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }

.events-timeline-drawer { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 20px; overflow: hidden; }
.events-timeline-header { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; font-weight: 600; }
.events-timeline-close { background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; }
.events-timeline-content { max-height: 400px; overflow-y: auto; padding: 16px; }
.events-timeline-item { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 8px; margin-bottom: 8px; background: #f8f9fa; }
.events-timeline-item.active { background: #d4edda; }
.events-timeline-item.soon { background: #fff3cd; }
.events-timeline-time { width: 110px; flex-shrink: 0; font-weight: 600; font-family: monospace; font-size: 13px; }
.events-timeline-name { flex: 1; min-width: 0; }
.events-timeline-status { font-size: 12px; padding: 4px 8px; border-radius: 12px; flex-shrink: 0; white-space: nowrap; }
.events-timeline-status.active { background: #28a745; color: #fff; }
.events-timeline-status.soon { background: #ffc107; color: #333; }
.events-timeline-status.waiting { background: #6c757d; color: #fff; }

.events-category { background: #fff; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 16px; overflow: hidden; }
.events-category-header { padding: 14px 20px; color: #fff; display: flex; align-items: center; cursor: pointer; user-select: none; }
.events-category-title { font-weight: 600; flex: 1; }
.events-category-count { background: rgba(255,255,255,0.3); padding: 2px 10px; border-radius: 12px; font-size: 13px; margin-right: 12px; }
.events-category-toggle { transition: transform 0.2s; }
.events-category-toggle.collapsed { transform: rotate(-90deg); }
.events-category-body { padding: 0; }
.events-category-body.collapsed { display: none; }

.events-table { width: 100%; border-collapse: collapse; }
.events-table th { text-align: left; padding: 12px 16px; background: #f8f9fa; font-size: 12px; color: #666; text-transform: uppercase; }
.events-table td { padding: 14px 16px; border-bottom: 1px solid #eee; }
.event-row { transition: background 0.2s; }
.event-row.event-active { background: #d4edda; }
.event-row.event-soon { background: #fff3cd; }
.event-name { display: flex; align-items: center; gap: 12px; }
.event-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
.event-title { font-weight: 500; }
.event-schedule-cell { font-size: 14px; }
.event-slot { margin-bottom: 4px; }
.event-slot-time { font-family: monospace; }
.event-slot-days { color: #e67e22; font-size: 12px; }
.event-countdown { text-align: right; }
.event-next-time { font-size: 13px; color: #666; }
.event-remaining { font-size: 18px; font-weight: 600; font-family: monospace; }

.events-legend { display: flex; gap: 20px; justify-content: center; margin-top: 20px; padding: 16px; background: #f8f9fa; border-radius: 10px; }
.events-legend-item { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #666; }
.events-legend-dot { width: 12px; height: 12px; border-radius: 50%; }
.events-legend-dot--active { background: #28a745; }
.events-legend-dot--soon { background: #ffc107; }
.events-legend-dot--waiting { background: #6c757d; }

.events-modal-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; padding: 20px; }
.events-modal { background: #fff; border-radius: 16px; width: 100%; max-width: 600px; max-height: 80vh; overflow: hidden; display: flex; flex-direction: column; }
.events-modal-header { background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; font-weight: 600; }
.events-modal-close { background: none; border: none; color: #fff; font-size: 24px; cursor: pointer; }
.events-modal-body { padding: 20px; overflow-y: auto; }
.events-planner-hint { color: #666; margin-bottom: 16px; font-size: 14px; }
.events-planner-checkboxes { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 8px; margin-bottom: 16px; max-height: 200px; overflow-y: auto; }
.events-planner-checkbox { display: flex; align-items: center; gap: 8px; padding: 8px; background: #f8f9fa; border-radius: 6px; cursor: pointer; font-size: 13px; }
.events-planner-checkbox:hover { background: #e9ecef; }
.events-planner-btn { width: 100%; padding: 12px; background: linear-gradient(135deg, #667eea, #764ba2); color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
.events-planner-route { margin-top: 20px; }
.events-planner-route h4 { margin: 0 0 12px; }
.events-route-list { max-height: 200px; overflow-y: auto; }
.events-route-item { display: flex; align-items: center; gap: 12px; padding: 10px; background: #f8f9fa; border-radius: 8px; margin-bottom: 8px; }
.events-route-item.active { background: #d4edda; }
.events-route-item.missed { background: #f8d7da; opacity: 0.7; }
.events-route-num { width: 28px; height: 28px; background: #667eea; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 13px; }
.events-route-info { flex: 1; }
.events-route-name { font-weight: 500; }
.events-route-time { font-size: 12px; color: #666; }
.events-route-status { font-size: 12px; padding: 4px 8px; border-radius: 10px; }
.events-route-status.active { background: #28a745; color: #fff; }
.events-route-status.upcoming { background: #007bff; color: #fff; }
.events-route-status.missed { background: #dc3545; color: #fff; }

@media (max-width: 768px) {
    .events-time-panel { flex-direction: column; }
    .events-table th:nth-child(2), .events-table td:nth-child(2) { display: none; }
    .events-actions { flex-direction: column; }
    .events-timeline-item { flex-wrap: wrap; }
    .events-timeline-time { width: 100%; font-size: 12px; margin-bottom: 4px; }
    .events-timeline-name { width: calc(100% - 80px); }
    .events-timeline-status { font-size: 11px; }
}
</style>

<script>
const SPEED = 6;
const OFFSET_MS = 40 * 60 * 1000;
const CYCLE_MS = 4 * 60 * 60 * 1000;
const DAY_SECONDS = 24 * 60 * 60;

let notificationsEnabled = localStorage.getItem('eventsNotify') === 'true';
let notifyMinutes = parseInt(localStorage.getItem('eventsNotifyMinutes') || '5');
let notifiedEvents = new Set();
let collapsedCategories = JSON.parse(localStorage.getItem('eventsCollapsed') || '{}');
const weekdayNamesShort = ['Вс', 'Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб'];

document.addEventListener('DOMContentLoaded', () => {
    Object.keys(collapsedCategories).forEach(cat => {
        if (collapsedCategories[cat]) {
            document.getElementById('body-' + cat)?.classList.add('collapsed');
            document.getElementById('toggle-' + cat)?.classList.add('collapsed');
        }
    });
    fillPlannerCheckboxes();
    updateClocks();
    updateEventTimers();
    setInterval(updateClocks, 250);
    setInterval(updateEventTimers, 1000);
    document.getElementById('notifyMinutes').value = notifyMinutes;
    updateNotifyButton();
});

function getMskTimeParts() {
    const parts = new Intl.DateTimeFormat("ru-RU", {
        timeZone: "Europe/Moscow",
        hour: "2-digit", minute: "2-digit", second: "2-digit",
        hour12: false
    }).formatToParts(new Date());
    const get = (type) => Number(parts.find(p => p.type === type).value);
    return { h: get("hour"), m: get("minute"), s: get("second") };
}

function getMskDateParts() {
    const parts = new Intl.DateTimeFormat("ru-RU", {
        timeZone: "Europe/Moscow",
        weekday: "short", day: "2-digit", month: "2-digit"
    }).formatToParts(new Date());
    const get = (type) => parts.find(p => p.type === type)?.value || '';
    return { weekday: get("weekday"), day: get("day"), month: get("month") };
}

function getMskDayOfWeek() {
    const mskDay = new Intl.DateTimeFormat("en-US", {
        timeZone: "Europe/Moscow", weekday: "short"
    }).format(new Date());
    return { 'Mon': 1, 'Tue': 2, 'Wed': 3, 'Thu': 4, 'Fri': 5, 'Sat': 6, 'Sun': 7 }[mskDay] || 1;
}

function getJsDayOfWeek() {
    const mskDay = new Intl.DateTimeFormat("en-US", {
        timeZone: "Europe/Moscow", weekday: "short"
    }).format(new Date());
    return { 'Sun': 0, 'Mon': 1, 'Tue': 2, 'Wed': 3, 'Thu': 4, 'Fri': 5, 'Sat': 6 }[mskDay] || 0;
}

function getGameTime() {
    const now = new Date();
    const utcMidnightMs = Date.UTC(now.getUTCFullYear(), now.getUTCMonth(), now.getUTCDate(), 0, 0, 0);
    const utcMsFromMidnight = now.getTime() - utcMidnightMs;
    const cyclePosMs = (utcMsFromMidnight + OFFSET_MS) % CYCLE_MS;
    const gameMs = cyclePosMs * SPEED;
    const gameSeconds = Math.floor(gameMs / 1000) % DAY_SECONDS;
    return {
        h: Math.floor(gameSeconds / 3600),
        m: Math.floor((gameSeconds % 3600) / 60),
        s: gameSeconds % 60
    };
}

function updateClocks() {
    const msk = getMskTimeParts();
    document.getElementById('realTime').textContent = pad(msk.h) + ':' + pad(msk.m) + ':' + pad(msk.s);
    const mskDate = getMskDateParts();
    document.getElementById('currentDay').textContent = mskDate.weekday + ', ' + mskDate.day + '.' + mskDate.month;
    
    const game = getGameTime();
    document.getElementById('gameTime').textContent = pad(game.h) + ':' + pad(game.m) + ':' + pad(game.s);
    const gh = game.h;
    document.getElementById('gamePhase').textContent = 
        gh >= 6 && gh < 12 ? '🌅 Утро' : gh >= 12 && gh < 18 ? '☀️ День' : gh >= 18 && gh < 22 ? '🌆 Вечер' : '🌙 Ночь';
}

function updateEventTimers() {
    const msk = getMskTimeParts();
    const currentDayIso = getMskDayOfWeek();
    const currentMinutes = msk.h * 60 + msk.m;
    const currentSeconds = msk.s;
    const currentEvents = [];
    
    document.querySelectorAll('.event-row').forEach(row => {
        const schedule = JSON.parse(row.dataset.schedule || '[]');
        const eventName = row.dataset.eventName;
        let bestSlot = null;
        
        for (let dayOffset = 0; dayOffset < 8; dayOffset++) {
            let checkDayIso = currentDayIso + dayOffset;
            if (checkDayIso > 7) checkDayIso -= 7;
            
            for (const slot of schedule) {
                const allowedDays = slot.days || [1,2,3,4,5,6,7];
                if (!allowedDays.includes(checkDayIso)) continue;
                
                const [sh, sm] = slot.start.split(':').map(Number);
                const [eh, em] = slot.end.split(':').map(Number);
                const slotStartMin = sh * 60 + sm;
                const slotEndMin = eh * 60 + em;
                
                let isActive = false;
                let remainingMs = 0;
                
                if (dayOffset === 0) {
                    if (currentMinutes >= slotStartMin && currentMinutes < slotEndMin) {
                        isActive = true;
                        remainingMs = ((slotEndMin - currentMinutes) * 60 - currentSeconds) * 1000;
                    } else if (currentMinutes < slotStartMin) {
                        remainingMs = ((slotStartMin - currentMinutes) * 60 - currentSeconds) * 1000;
                    } else {
                        continue;
                    }
                } else {
                    const minutesToMidnight = 24 * 60 - currentMinutes;
                    remainingMs = ((minutesToMidnight + (dayOffset - 1) * 24 * 60 + slotStartMin) * 60 - currentSeconds) * 1000;
                }
                
                if (!bestSlot || remainingMs < bestSlot.remainingMs) {
                    bestSlot = { slot, dayOffset, remainingMs, isActive };
                }
                
                if (isActive) break;
            }
            
            if (bestSlot?.isActive) break;
        }
        
        row.classList.remove('event-active', 'event-soon');
        const nextTimeEl = row.querySelector('.event-next-time');
        const remainingEl = row.querySelector('.event-remaining');
        
        if (bestSlot) {
            if (bestSlot.isActive) {
                row.classList.add('event-active');
                nextTimeEl.textContent = '🟢 Идёт';
                remainingEl.textContent = formatDur(bestSlot.remainingMs);
                currentEvents.push({ name: eventName, remaining: bestSlot.remainingMs });
            } else {
                const mins = bestSlot.remainingMs / 60000;
                if (mins <= 30) row.classList.add('event-soon');
                checkNotification(row.dataset.eventId, eventName, mins);
                
                let dayLabel = '';
                if (bestSlot.dayOffset === 0) dayLabel = 'Сегодня';
                else if (bestSlot.dayOffset === 1) dayLabel = 'Завтра';
                else {
                    let futureDay = getJsDayOfWeek() + bestSlot.dayOffset;
                    if (futureDay > 6) futureDay -= 7;
                    dayLabel = weekdayNamesShort[futureDay];
                }
                
                nextTimeEl.textContent = dayLabel + ' ' + bestSlot.slot.start;
                remainingEl.textContent = formatDur(bestSlot.remainingMs);
            }
        } else {
            nextTimeEl.textContent = '--';
            remainingEl.textContent = '--:--:--';
        }
    });
    
    const cb = document.getElementById('currentEvents');
    const cl = document.getElementById('currentEventsList');
    if (currentEvents.length) {
        cb.style.display = 'block';
        cl.innerHTML = currentEvents.map(e => 
            `<div class="events-current-item"><span>${e.name}</span><span>${formatDur(e.remaining)}</span></div>`
        ).join('');
    } else {
        cb.style.display = 'none';
    }
}

function openPlanner() {
    document.getElementById('plannerModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closePlanner() {
    document.getElementById('plannerModal').style.display = 'none';
    document.body.style.overflow = '';
}

function closePlannerOverlay(e) {
    if (e.target === document.getElementById('plannerModal')) closePlanner();
}

function fillPlannerCheckboxes() {
    const c = document.getElementById('plannerCheckboxes');
    c.innerHTML = Array.from(document.querySelectorAll('.event-row')).map(r => 
        `<label class="events-planner-checkbox">
            <input type="checkbox" value="${r.dataset.eventId}" data-name="${r.dataset.eventName}" data-schedule='${r.dataset.schedule}'>
            ${r.dataset.eventName}
        </label>`
    ).join('');
}

function buildRoute() {
    const msk = getMskTimeParts();
    const currentMinutes = msk.h * 60 + msk.m;
    const currentDayIso = getMskDayOfWeek();
    
    const selected = Array.from(document.querySelectorAll('#plannerCheckboxes input:checked')).map(cb => ({
        name: cb.dataset.name,
        schedule: JSON.parse(cb.dataset.schedule || '[]')
    }));
    
    if (!selected.length) { alert('Выберите события'); return; }
    
    const slots = [];
    [0, 1].forEach(dayOffset => {
        let checkDayIso = currentDayIso + dayOffset;
        if (checkDayIso > 7) checkDayIso -= 7;
        const dayName = dayOffset ? 'Завтра' : 'Сегодня';
        
        selected.forEach(e => e.schedule.forEach(s => {
            const allowedDays = s.days || [1,2,3,4,5,6,7];
            if (!allowedDays.includes(checkDayIso)) return;
            
            const [sh, sm] = s.start.split(':').map(Number);
            const [eh, em] = s.end.split(':').map(Number);
            const sM = sh * 60 + sm, eM = eh * 60 + em;
            
            let status = 'upcoming';
            if (dayOffset === 0) {
                if (currentMinutes >= sM && currentMinutes < eM) status = 'active';
                else if (currentMinutes >= eM) status = 'missed';
            }
            
            slots.push({ name: e.name, day: dayName, start: s.start, end: s.end, status, sort: dayOffset * 10000 + sM });
        }));
    });
    
    slots.sort((a, b) => a.sort - b.sort);
    
    const seen = new Set();
    const unique = slots.filter(s => {
        const k = s.name + s.day + s.start;
        if (seen.has(k)) return false;
        seen.add(k);
        return true;
    });
    
    document.getElementById('routeList').innerHTML = unique.map((s, i) => `
        <div class="events-route-item ${s.status}">
            <div class="events-route-num">${i + 1}</div>
            <div class="events-route-info">
                <div class="events-route-name">${s.name}</div>
                <div class="events-route-time">${s.day} ${s.start}-${s.end}</div>
            </div>
            <div class="events-route-status ${s.status}">
                ${s.status === 'active' ? '▶ Сейчас' : s.status === 'missed' ? '✗ Пропущено' : '⏳ Ожидание'}
            </div>
        </div>
    `).join('');
    
    document.getElementById('plannerRoute').style.display = 'block';
}

function toggleTimeline() {
    const drawer = document.getElementById('timelineDrawer');
    if (drawer.style.display === 'none') {
        drawer.style.display = 'block';
        buildTimeline();
    } else {
        drawer.style.display = 'none';
    }
}

function buildTimeline() {
    const msk = getMskTimeParts();
    const currentMinutes = msk.h * 60 + msk.m;
    const currentDayIso = getMskDayOfWeek();
    
    const allSlots = [];
    
    document.querySelectorAll('.event-row').forEach(row => {
        const schedule = JSON.parse(row.dataset.schedule || '[]');
        const eventName = row.dataset.eventName;
        
        [0, 1].forEach(dayOffset => {
            let checkDayIso = currentDayIso + dayOffset;
            if (checkDayIso > 7) checkDayIso -= 7;
            const dayName = dayOffset ? 'Завтра' : 'Сегодня';
            
            schedule.forEach(slot => {
                const allowedDays = slot.days || [1,2,3,4,5,6,7];
                if (!allowedDays.includes(checkDayIso)) return;
                
                const [sh, sm] = slot.start.split(':').map(Number);
                const [eh, em] = slot.end.split(':').map(Number);
                const sM = sh * 60 + sm, eM = eh * 60 + em;
                
                let status = 'waiting';
                if (dayOffset === 0) {
                    if (currentMinutes >= sM && currentMinutes < eM) status = 'active';
                    else if (currentMinutes < sM && sM - currentMinutes <= 30) status = 'soon';
                }
                
                allSlots.push({
                    name: eventName,
                    day: dayName,
                    start: slot.start,
                    end: slot.end,
                    status,
                    sort: dayOffset * 10000 + sM
                });
            });
        });
    });
    
    allSlots.sort((a, b) => a.sort - b.sort);
    
    const seen = new Set();
    const unique = allSlots.filter(s => {
        const k = s.name + s.day + s.start;
        if (seen.has(k)) return false;
        seen.add(k);
        return true;
    });
    
    document.getElementById('timelineContent').innerHTML = unique.map(s => `
        <div class="events-timeline-item ${s.status}">
            <div class="events-timeline-time">${s.day} ${s.start}</div>
            <div class="events-timeline-name">${s.name}</div>
            <div class="events-timeline-status ${s.status}">
                ${s.status === 'active' ? 'Идёт' : s.status === 'soon' ? 'Скоро' : s.start + '-' + s.end}
            </div>
        </div>
    `).join('');
}

function toggleCategory(cat) {
    const b = document.getElementById('body-' + cat);
    const t = document.getElementById('toggle-' + cat);
    b.classList.toggle('collapsed');
    t.classList.toggle('collapsed');
    collapsedCategories[cat] = b.classList.contains('collapsed');
    localStorage.setItem('eventsCollapsed', JSON.stringify(collapsedCategories));
}

function toggleNotifications() {
    if (!('Notification' in window)) { alert('Браузер не поддерживает уведомления'); return; }
    if (!notificationsEnabled) {
        Notification.requestPermission().then(p => {
            if (p === 'granted') {
                notificationsEnabled = true;
                localStorage.setItem('eventsNotify', 'true');
                updateNotifyButton();
            }
        });
    } else {
        notificationsEnabled = false;
        localStorage.setItem('eventsNotify', 'false');
        updateNotifyButton();
    }
}

function updateNotifyButton() {
    const b = document.getElementById('notifyBtn');
    b.textContent = notificationsEnabled ? '🔔 Вкл' : '🔕 Выкл';
    b.classList.toggle('active', notificationsEnabled);
}

function checkNotification(id, name, mins) {
    if (!notificationsEnabled || mins > notifyMinutes || mins <= 0) return;
    const k = id + '-' + Math.floor(mins);
    if (notifiedEvents.has(k)) return;
    notifiedEvents.add(k);
    if (Notification.permission === 'granted') {
        new Notification('⏰ ' + name, { body: 'Через ' + Math.ceil(mins) + ' мин', tag: 'ev-' + id });
    }
    setTimeout(() => notifiedEvents.delete(k), 3600000);
}

document.getElementById('notifyMinutes')?.addEventListener('change', e => {
    notifyMinutes = +e.target.value;
    localStorage.setItem('eventsNotifyMinutes', notifyMinutes);
});

function formatDur(ms) {
    if (ms < 0) return '00:00:00';
    const s = Math.floor(ms / 1000);
    const d = Math.floor(s / 86400);
    const h = Math.floor((s % 86400) / 3600);
    const m = Math.floor((s % 3600) / 60);
    const sec = s % 60;
    return d ? d + 'д ' + pad(h) + ':' + pad(m) : pad(h) + ':' + pad(m) + ':' + pad(sec);
}

function pad(n) { return n.toString().padStart(2, '0'); }
</script>
