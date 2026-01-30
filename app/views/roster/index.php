<?php
/** @var array $groupedUsers */
/** @var int $totalMembers */

// Настройки для ролей (иконки, цвета, описания)
$roleConfig = [
    'Пивной Барон (Глава Ги)' => [
        'icon' => '👑',
        'color' => '#ffd700',
        'gradient' => 'linear-gradient(135deg, #ffd700 0%, #ffaa00 100%)',
        'bgColor' => '#fff9e6',
        'borderColor' => '#ffd700',
        'title' => 'Глава гильдии',
        'isBaron' => true,
    ],
    'Пивной Барон' => [
        'icon' => '👑',
        'color' => '#ffd700',
        'gradient' => 'linear-gradient(135deg, #ffd700 0%, #ffaa00 100%)',
        'bgColor' => '#fff9e6',
        'borderColor' => '#ffd700',
        'title' => 'Глава гильдии',
        'isBaron' => true,
    ],
    'Пивозавр' => [
        'icon' => '🦖',
        'color' => '#9b59b6',
        'gradient' => 'linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%)',
        'bgColor' => '#f9f0ff',
        'borderColor' => '#9b59b6',
        'title' => 'Офицер',
        'isBaron' => false,
    ],
    'Подпивас' => [
        'icon' => '🍻',
        'color' => '#3498db',
        'gradient' => 'linear-gradient(135deg, #3498db 0%, #2980b9 100%)',
        'bgColor' => '#f0f8ff',
        'borderColor' => '#3498db',
        'title' => 'Ветеран',
        'isBaron' => false,
    ],
    'Алкаш' => [
        'icon' => '🍺',
        'color' => '#27ae60',
        'gradient' => 'linear-gradient(135deg, #27ae60 0%, #229954 100%)',
        'bgColor' => '#f0fff4',
        'borderColor' => '#27ae60',
        'title' => 'Участник',
        'isBaron' => false,
    ],
    'Пивусик' => [
        'icon' => '🍼',
        'color' => '#e67e22',
        'gradient' => 'linear-gradient(135deg, #e67e22 0%, #d35400 100%)',
        'bgColor' => '#fff8f0',
        'borderColor' => '#e67e22',
        'title' => 'Новичок',
        'isBaron' => false,
    ],
    'Гость гильдии' => [
        'icon' => '🎫',
        'color' => '#95a5a6',
        'gradient' => 'linear-gradient(135deg, #95a5a6 0%, #7f8c8d 100%)',
        'bgColor' => '#f8f9fa',
        'borderColor' => '#95a5a6',
        'title' => 'Гость',
        'isBaron' => false,
        'isGuest' => true,
    ],
];

$defaultConfig = [
    'icon' => '🎮',
    'color' => '#888',
    'gradient' => 'linear-gradient(135deg, #888 0%, #666 100%)',
    'bgColor' => '#f5f5f5',
    'borderColor' => '#888',
    'title' => 'Участник',
    'isBaron' => false,
];

function getConfig($role, $roleConfig, $defaultConfig) {
    if (isset($roleConfig[$role])) {
        return $roleConfig[$role];
    }
    foreach ($roleConfig as $roleName => $config) {
        if (stripos($role, $roleName) !== false) {
            return $config;
        }
    }
    return $defaultConfig;
}
?>
<section class="roster-page">
    <!-- Hero секция -->
    <div class="roster-hero">
        <h1 class="roster-hero-title">👥 Состав гильдии</h1>
        <p class="roster-hero-subtitle">
            <span class="roster-count"><?= $totalMembers ?></span> <?= $totalMembers === 1 ? 'участник' : ($totalMembers < 5 ? 'участника' : 'участников') ?>
        </p>
    </div>

    <!-- Члены гильдии по ролям -->
    <?php foreach ($groupedUsers as $role => $users): ?>
        <?php $config = getConfig($role, $roleConfig, $defaultConfig); ?>
        
        <div class="roster-section">
            <div class="roster-section-header" style="background: <?= $config['gradient'] ?>;">
                <span class="roster-section-icon"><?= $config['icon'] ?></span>
                <div class="roster-section-info">
                    <h2 class="roster-section-title"><?= htmlspecialchars($role) ?></h2>
                    <span class="roster-section-subtitle"><?= $config['title'] ?> • <?= count($users) ?> чел.</span>
                </div>
            </div>
            
            <div class="roster-members">
                <?php foreach ($users as $user): ?>
                    <a href="/profile/<?= (int)$user['id'] ?>" class="roster-member-card" 
                       style="border-color: <?= $config['borderColor'] ?>;">
                        <div class="roster-member-avatar">
                            <?php if ($user['avatar_path']): ?>
                                <img src="<?= htmlspecialchars($user['avatar_path']) ?>" alt="">
                            <?php else: ?>
                                <div class="roster-member-avatar-placeholder">
                                    <?= mb_substr($user['nickname'] ?: $user['ingame_nick'] ?: '?', 0, 1) ?>
                                </div>
                            <?php endif; ?>
                            <span class="roster-member-role-badge" style="background: <?= $config['color'] ?>;">
                                <?= $config['icon'] ?>
                            </span>
                        </div>
                        
                        <div class="roster-member-info">
                            <div class="roster-member-name">
                                <?= htmlspecialchars($user['nickname'] ?: $user['ingame_nick']) ?>
                            </div>
                            <div class="roster-member-role" style="color: <?= $config['color'] ?>;">
                                <?= htmlspecialchars($role) ?>
                            </div>
                        </div>
                        
                        <?php if ($config['isBaron']): ?>
                            <div class="roster-member-contact">
                                <span class="roster-contact-label">Связаться:</span>
                                <span class="roster-contact-link" onclick="event.preventDefault(); window.open('https://t.me/Mr_NN1', '_blank');">
                                    📱 Telegram
                                </span>
                            </div>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
    
    <?php if (empty($groupedUsers)): ?>
        <div class="roster-empty">
            <div class="roster-empty-icon">🍺</div>
            <p>В гильдии пока нет участников</p>
        </div>
    <?php endif; ?>
</section>
