<?php
use App\Config;

$user = $_SESSION['user'] ?? null;
$isAdmin = $user && (($user['role'] ?? '') === 'admin');

// Включается только на страницах рулетки, если контроллер передал isRoulette=true
$bodyClass = 'theme-light';
if (!empty($isRoulette)) {
    $bodyClass .= ' roulette-active';
}

$baseUrl = Config::baseUrl();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? $title . ' — Пивной Синдикат' : 'Пивной Синдикат' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= \App\Core\Csrf::token() ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- основной стиль сайта -->
    <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/style.css?v=102">

    <!-- стиль ивента рулетки (подключаем ТОЛЬКО на рулетке) -->
    <?php if (!empty($isRoulette)): ?>
        <link rel="stylesheet" href="<?= $baseUrl ?>assets/css/roulette.css?v=99">
    <?php endif; ?>
</head>
<body class="<?= htmlspecialchars($bodyClass) ?>">
<div class="page">

    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= $baseUrl ?>news" class="logo-block">
                <div class="logo-title">Пивной Синдикат <span class="site-version">v1.01</span></div>
                <div class="logo-subtitle">Гильдия ArcheAge</div>
            </a>

            <nav class="main-nav">
                <?php if ($user): ?>
                    <!-- Меню для авторизованных -->
                    <a href="<?= $baseUrl ?>news" class="nav-link">Новости</a>
                    <a href="<?= $baseUrl ?>roster" class="nav-link">Состав</a>
                    <a href="<?= $baseUrl ?>guides" class="nav-link">Гайды</a>
                    <a href="<?= $baseUrl ?>about" class="nav-link">О гильдии</a>
                    <a href="<?= $baseUrl ?>shop" class="nav-link">Магазин</a>
                    <a href="<?= $baseUrl ?>exchange" class="nav-link">Обменник</a>
                    <a href="<?= $baseUrl ?>bank" class="nav-link">Банк</a>
                    <a href="<?= $baseUrl ?>contribution" class="nav-link">Вклад</a>
                <?php else: ?>
                    <!-- Меню для гостей -->
                    <a href="<?= $baseUrl ?>news" class="nav-link">Новости</a>
                    <a href="<?= $baseUrl ?>roster" class="nav-link">Состав</a>
                    <a href="<?= $baseUrl ?>guides" class="nav-link">Гайды</a>
                    <a href="<?= $baseUrl ?>about" class="nav-link">О гильдии</a>
                    <a href="<?= $baseUrl ?>bank" class="nav-link">Банк</a>
                <?php endif; ?>
            </nav>

            <div class="header-auth">
                <?php if ($user): ?>
                    <a href="<?= $baseUrl ?>profile" class="header-auth-btn">Личный кабинет</a>
                    <?php if ($isAdmin): ?>
                        <a href="<?= $baseUrl ?>admin" class="header-auth-btn header-auth-btn--secondary">
                            Админка
                        </a>
                    <?php endif; ?>
                    <a href="<?= $baseUrl ?>logout" class="header-auth-link">Выход</a>
                <?php else: ?>
                    <a href="<?= $baseUrl ?>login" class="header-auth-btn">Вход</a>
                    <a href="<?= $baseUrl ?>register" class="header-auth-btn header-auth-btn--secondary">
                        Регистрация
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <!-- Мобильное боковое меню (открывается из "Ещё") -->
    <div class="mobile-nav-overlay" id="mobileOverlay" onclick="toggleMobileMenu()"></div>
    <nav class="mobile-nav" id="mobileNav">
        <div class="mobile-nav-header">
            <?php if ($user): ?>
                <a href="<?= $baseUrl ?>profile" class="mobile-nav-user">
                    <?php if (!empty($user['avatar_path'])): ?>
                        <img src="<?= htmlspecialchars($user['avatar_path']) ?>" alt="" class="mobile-nav-avatar">
                    <?php else: ?>
                        <div class="mobile-nav-avatar-placeholder">👤</div>
                    <?php endif; ?>
                    <div class="mobile-nav-user-info">
                        <span class="mobile-nav-username"><?= htmlspecialchars($user['nickname']) ?></span>
                        <span class="mobile-nav-balance">🍺 <?= number_format($user['beer_liters'] ?? 0, 0, '', ' ') ?> л</span>
                    </div>
                </a>
            <?php else: ?>
                <div class="mobile-nav-guest">
                    <a href="<?= $baseUrl ?>login" class="mobile-nav-login-btn">Войти</a>
                    <a href="<?= $baseUrl ?>register" class="mobile-nav-register-link">Регистрация</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="mobile-nav-links">
            <a href="<?= $baseUrl ?>roster"><span class="mobile-nav-icon">👥</span> Состав гильдии</a>
            <a href="<?= $baseUrl ?>about"><span class="mobile-nav-icon">ℹ️</span> О гильдии</a>
            <a href="<?= $baseUrl ?>achievements"><span class="mobile-nav-icon">🏆</span> Достижения</a>
            <?php if ($user): ?>
                <div class="mobile-nav-divider"></div>
                <a href="<?= $baseUrl ?>shop"><span class="mobile-nav-icon">🛒</span> Магазин</a>
                <a href="<?= $baseUrl ?>exchange"><span class="mobile-nav-icon">💱</span> Обменник</a>
                <a href="<?= $baseUrl ?>bank"><span class="mobile-nav-icon">🏦</span> Банк гильдии</a>
                <?php if ($isAdmin): ?>
                    <div class="mobile-nav-divider"></div>
                    <a href="<?= $baseUrl ?>admin"><span class="mobile-nav-icon">⚙️</span> Админка</a>
                <?php endif; ?>
                <div class="mobile-nav-divider"></div>
                <a href="<?= $baseUrl ?>logout" class="mobile-nav-logout"><span class="mobile-nav-icon">🚪</span> Выход</a>
            <?php else: ?>
                <div class="mobile-nav-divider"></div>
                <a href="<?= $baseUrl ?>bank"><span class="mobile-nav-icon">🏦</span> Банк гильдии</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- НИЖНЯЯ НАВИГАЦИЯ (мобильная, как в ВК) -->
    <nav class="bottom-nav" id="bottomNav">
        <a href="<?= $baseUrl ?>news" class="bottom-nav-item <?= strpos($_SERVER['REQUEST_URI'], '/news') !== false ? 'active' : '' ?>">
            <span class="bottom-nav-icon">🏠</span>
            <span class="bottom-nav-label">Главная</span>
        </a>
        <a href="<?= $baseUrl ?>profile" class="bottom-nav-item <?= strpos($_SERVER['REQUEST_URI'], '/profile') !== false ? 'active' : '' ?>">
            <span class="bottom-nav-icon">👤</span>
            <span class="bottom-nav-label">Профиль</span>
        </a>
        <a href="<?= $baseUrl ?>guides" class="bottom-nav-item <?= strpos($_SERVER['REQUEST_URI'], '/guides') !== false ? 'active' : '' ?>">
            <span class="bottom-nav-icon">📚</span>
            <span class="bottom-nav-label">Гайды</span>
        </a>
        <a href="<?= $baseUrl ?>contribution" class="bottom-nav-item <?= strpos($_SERVER['REQUEST_URI'], '/contribution') !== false ? 'active' : '' ?>">
            <span class="bottom-nav-icon">🏅</span>
            <span class="bottom-nav-label">Вклад</span>
        </a>
        <button type="button" class="bottom-nav-item" onclick="toggleMobileMenu()">
            <span class="bottom-nav-icon">☰</span>
            <span class="bottom-nav-label">Ещё</span>
        </button>
    </nav>

    <div class="page-body container">

        <!-- Левые баннеры -->
        <aside class="side-banners side-banners-left">
            
            <!-- Кнопка Wiki -->
            <a href="<?= $baseUrl ?>wiki" class="wiki-promo-btn">
                <div class="wiki-promo-icon">📚</div>
                <div class="wiki-promo-text">
                    <div class="wiki-promo-title">ArcheAge Wiki</div>
                    <div class="wiki-promo-sub">Энциклопедия игры</div>
                </div>
                <span class="wiki-promo-beta">BETA</span>
            </a>
            
            <!-- Кнопка Марафона -->
            <a href="<?= $baseUrl ?>marathon" class="wiki-promo-btn marathon-promo-btn">
                <div class="wiki-promo-icon">🏆</div>
                <div class="wiki-promo-text">
                    <div class="wiki-promo-title">Марафон героев</div>
                    <div class="wiki-promo-sub">Неделя 3 из 6</div>
                </div>
                <span class="wiki-promo-beta" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">LIVE</span>
            </a>

            <?php if ($user): ?>
                <div class="banner-card media-card">
                    <div class="banner-title">Наши медиа</div>
                    <div class="banner-text">
                        <a href="https://t.me/BeerSyndicate_aa" target="_blank" rel="noopener">Телеграм</a><br>
                        <a href="https://discord.gg/N2wx4R9fhQ" target="_blank" rel="noopener">Discord сервер</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="banner-card media-card media-card--blurred">
                    <div class="banner-title">Наши медиа</div>
                    <div class="banner-text">
                        <span class="blurred-line">Telegram — @BeerSyndicate_aa</span><br>
                        <span class="blurred-line">Discord — discord.gg/********</span>
                    </div>
                </div>
            <?php endif; ?>

            <a href="/contribution" class="banner-card banner-card--top">
                <div class="banner-title">Топ по вкладу</div>
                <div class="banner-text">Платим за вклад ги</div>
            </a>
        </aside>

        <!-- Центральный контент -->
        <main class="content">
            <?= $content ?>
        </main>

        <!-- Правые баннеры -->
        <aside class="side-banners side-banners-right">
            <a href="#" class="banner-card">
                <div class="banner-title">Набор в ги</div>
                <div class="banner-text">Принимаем активных игроков</div>
            </a>

            <a href="#" class="banner-card">
                <div class="banner-title">Ивенты</div>
                <div class="banner-text">Рыбалка, рейды, пьянки</div>
            </a>
        </aside>

    </div>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div>© <?= date('Y') ?> Beer-Syndicate</div>
        </div>
    </footer>

</div>

<!-- Модальное окно для достижений -->
<div id="achModal" class="ach-modal">
    <div class="ach-modal-overlay"></div>
    <div class="ach-modal-content">
        <button class="ach-modal-close">&times;</button>
        <div class="ach-modal-icon">
            <img id="achModalIcon" src="" alt="">
        </div>
        <h3 id="achModalName" class="ach-modal-name"></h3>
        <div id="achModalQuality" class="ach-modal-quality"></div>
        <p id="achModalDesc" class="ach-modal-desc"></p>
    </div>
</div>

<script>
// Мобильное меню (открывается из "Ещё" в нижней навигации)
function toggleMobileMenu() {
    const nav = document.getElementById('mobileNav');
    const overlay = document.getElementById('mobileOverlay');
    
    nav.classList.toggle('active');
    overlay.classList.toggle('active');
    
    // Блокируем скролл body
    if (nav.classList.contains('active')) {
        document.body.style.overflow = 'hidden';
    } else {
        document.body.style.overflow = '';
    }
}

// Закрытие меню при ресайзе на десктоп
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const nav = document.getElementById('mobileNav');
        const overlay = document.getElementById('mobileOverlay');
        
        if (nav) nav.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        document.body.style.overflow = '';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('achModal');
    if (!modal) return;
    
    const overlay = modal.querySelector('.ach-modal-overlay');
    const closeBtn = modal.querySelector('.ach-modal-close');
    const modalIcon = document.getElementById('achModalIcon');
    const modalName = document.getElementById('achModalName');
    const modalQuality = document.getElementById('achModalQuality');
    const modalDesc = document.getElementById('achModalDesc');
    
    const qualityNames = {
        'common': 'Обычное',
        'rare': 'Редкое',
        'epic': 'Эпическое',
        'legendary': 'Легендарное'
    };
    
    // Клик по достижению
    document.querySelectorAll('.ach-badge[data-ach-name]').forEach(function(badge) {
        badge.style.cursor = 'pointer';
        badge.addEventListener('click', function() {
            const name = this.dataset.achName;
            const desc = this.dataset.achDesc;
            const icon = this.dataset.achIcon;
            const quality = this.dataset.achQuality;
            
            modalIcon.src = icon;
            modalName.textContent = name;
            modalQuality.textContent = qualityNames[quality] || 'Обычное';
            modalQuality.className = 'ach-modal-quality ach-modal-quality--' + quality;
            modalDesc.textContent = desc;
            
            modal.classList.add('ach-modal--active');
            document.body.style.overflow = 'hidden';
        });
    });
    
    // Закрытие модалки
    function closeModal() {
        modal.classList.remove('ach-modal--active');
        document.body.style.overflow = '';
    }
    
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', closeModal);
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('ach-modal--active')) {
            closeModal();
        }
    });
});
</script>
</body>
</html>
