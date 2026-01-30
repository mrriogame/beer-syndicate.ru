<?php
declare(strict_types=1);

use App\Core\Router;

// ==========================================================
// Настройки отображения ошибок
// ==========================================================
// На проде ошибки пишутся в лог, но НЕ показываются пользователям
// Если нужна отладка — временно поменяй на '1'

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
error_reporting(E_ALL);

define('BASE_PATH', __DIR__);

// Базовые файлы ядра
require BASE_PATH . '/app/config.php';
require BASE_PATH . '/app/core/Router.php';
require BASE_PATH . '/app/core/Controller.php';
require BASE_PATH . '/app/core/View.php';
require BASE_PATH . '/app/core/DB.php';
require BASE_PATH . '/app/core/HtmlSanitizer.php';
require BASE_PATH . '/app/core/Csrf.php';

session_start();

// Текущий URL (из mod_rewrite идёт в ?url=...)
$url = $_GET['url'] ?? '/';

// Инициализация роутера
$router = new Router($url);

// ==========================================================
// Основные страницы / авторизация
// ==========================================================

$router->get('/', 'HomeController@index');
$router->get('/about', 'AboutController@index');
$router->get('/roster', 'RosterController@index');

$router->get('/login',    'AuthController@loginForm');
$router->post('/login',   'AuthController@loginPost');
$router->get('/logout',   'AuthController@logout');

$router->get('/register', 'AuthController@registerForm');
$router->post('/register','AuthController@registerPost');

// ==========================================================
// Обменник
// ==========================================================

$router->get('/exchange', 'ExchangeController@index');
$router->post('/exchange/beer-to-gold', 'ExchangeController@beerToGold');
$router->post('/exchange/gold-to-beer', 'ExchangeController@goldToBeer');

// ==========================================================
// Банк гильдии
// ==========================================================

$router->get('/bank', 'BankController@index');
$router->post('/bank/update', 'BankController@updateBalance');
$router->post('/bank/loan/request', 'BankController@requestLoan');
$router->post('/bank/loan/cancel', 'BankController@cancelLoan');

// Админка займов
$router->get('/admin/loans', 'AdminLoansController@index');
$router->post('/admin/loans/approve', 'AdminLoansController@approve');
$router->post('/admin/loans/reject', 'AdminLoansController@reject');
$router->post('/admin/loans/returned', 'AdminLoansController@markReturned');

// ==========================================================
// Гайды
// ==========================================================

$router->get('/guides', 'GuidesController@index');
$router->get('/guides/create', 'GuidesController@createForm');
$router->post('/guides', 'GuidesController@store');
$router->get('/guides/my', 'GuidesController@myGuides');
$router->post('/guides/upload-image', 'GuidesController@uploadImage');

$router->get('/guides/{id}', 'GuidesController@show');
$router->get('/guides/{id}/edit', 'GuidesController@editForm');
$router->post('/guides/{id}/edit', 'GuidesController@update');
$router->post('/guides/{id}/vote', 'GuidesController@vote');
$router->post('/guides/{id}/comment', 'GuidesController@addComment');
$router->post('/guides/{id}/delete-request', 'GuidesController@requestDelete');

// ==========================================================
// Новости
// ==========================================================

$router->get('/news', 'NewsController@index');
$router->get('/news/create', 'NewsController@createForm');
$router->post('/news/create', 'NewsController@createPost');
$router->post('/news/upload-image', 'NewsController@uploadImage');

$router->get('/news/{slug}', 'NewsController@show');
$router->get('/news/{slug}/edit', 'NewsController@editForm');
$router->post('/news/{slug}/edit', 'NewsController@editPost');
$router->post('/news/{slug}/delete', 'NewsController@delete');
$router->post('/news/{slug}/like', 'NewsController@like');
$router->post('/news/{slug}/comment', 'NewsController@addComment');

$router->post('/news/comment/{id}/like', 'NewsController@likeComment');
$router->post('/news/comment/{id}/delete', 'NewsController@deleteComment');

// ==========================================================
// Топ по вкладу
// ==========================================================

$router->get('/contribution', 'ContributionController@index');
$router->get('/contribution/week/{id}', 'ContributionController@week');

// ==========================================================
// Таймер событий
// ==========================================================

$router->get('/events', 'EventsController@index');
$router->get('/events/api', 'EventsController@api');

// ==========================================================
// ИГРА (ВАЖНО: ДО /profile/{id})
// ==========================================================

$router->get('/game', 'GameController@index');
$router->get('/game/create-character', 'GameController@createCharacter');
$router->post('/game/create-character', 'GameController@storeCharacter');
$router->get('/game/home', 'GameController@home');
$router->get('/game/dungeon', 'GameController@dungeon');
$router->get('/game/shop', 'GameController@shop');
$router->post('/game/buy', 'GameController@buyItem');
$router->post('/game/eat', 'GameController@eatFood');
$router->post('/game/sleep', 'GameController@sleep');
$router->post('/game/farm', 'GameController@farmDungeon');

// ==========================================================
// Профиль
// ==========================================================

$router->get('/profile', 'ProfileController@index');
$router->get('/profile/{id}', 'ProfileController@public');

$router->post('/profile/avatar-upload', 'ProfileController@uploadAvatar');

// ==========================================================
// Достижения (публичная страница пользователя)
// ==========================================================

$router->get('/achievements',        'AchievementsController@index');
$router->post('/achievements/pin',   'AchievementsController@pin');
$router->post('/achievements/unpin', 'AchievementsController@unpin');

// ==========================================================
// Гильдейский магазин
// ==========================================================

// Главная страница магазина
$router->get('/shop',          'ShopController@index');

// Автодополнение для товара
$router->get('/shop/autocomplete', 'ShopController@autocomplete');

// Добавление товара
$router->get('/shop/add',      'ShopController@addForm');
$router->post('/shop/add',     'ShopController@addPost');

// Мои выставленные товары
$router->get('/shop/my-items', 'ShopController@myItems');

// Мои продажи / покупки
$router->get('/shop/my-sales',     'ShopController@mySales');
$router->get('/shop/my-purchases', 'ShopController@myPurchases');

// Обновление / снятие / пометка как продан
$router->post('/shop/item/update',    'ShopController@updateItem');
$router->post('/shop/item/remove',    'ShopController@removeItem');
$router->post('/shop/item/mark-sold', 'ShopController@markSold');

// Заявка на покупку товара
$router->post('/shop/item/buy', 'ShopController@buyRequest');

// ==========================================================
// Админка — заявки, пользователи, магазин
// ==========================================================

// Главная страница админки (заявки на регистрацию)
$router->get('/admin', 'AdminController@index');

// Одобрение / отклонение заявок
$router->post('/admin/approve', 'AdminController@approveRegistration');
$router->post('/admin/reject',  'AdminController@rejectRegistration');

// Управление пользователями
$router->get('/admin/users',        'AdminController@users');
$router->post('/admin/user/delete', 'AdminController@deleteUser');
$router->post('/admin/user/update', 'AdminController@updateUser');

// ==========================================================
// Админка — вклад в гильдию (топ недели)
// ==========================================================

$router->get('/admin/contribution', 'AdminContributionController@index');
$router->post('/admin/contribution/entry/save', 'AdminContributionController@saveEntry');
$router->post('/admin/contribution/entry/delete', 'AdminContributionController@deleteEntry');
$router->post('/admin/contribution/week/close', 'AdminContributionController@closeWeek');
$router->post('/admin/contribution/week/new', 'AdminContributionController@startNewWeek');

// История магазина (все игроки)
$router->get('/admin/shop-history', 'AdminController@shopHistory');

// Каталог предметов магазина
$router->get('/admin/item-catalog',         'AdminController@itemCatalog');
$router->post('/admin/item-catalog/add',    'AdminController@itemCatalogAdd');
$router->post('/admin/item-catalog/update', 'AdminController@itemCatalogUpdate');
$router->post('/admin/item-catalog/delete', 'AdminController@itemCatalogDelete');

// ==========================================================
// Админка — достижения и валюта
// ==========================================================

$router->get('/admin/achievements',              'AdminAchievementsController@index');
$router->get('/admin/achievements/create',       'AdminAchievementsController@createForm');
$router->post('/admin/achievements/create',      'AdminAchievementsController@createPost');
$router->get('/admin/achievements/edit',         'AdminAchievementsController@editForm');
$router->post('/admin/achievements/edit',        'AdminAchievementsController@editPost');
$router->post('/admin/achievements/delete',      'AdminAchievementsController@deletePost');

$router->get('/admin/achievements/users',        'AdminAchievementsController@userAchievementsForm');
$router->get('/admin/achievements/overview',     'AdminAchievementsController@overview');
$router->post('/admin/achievements/assign',      'AdminAchievementsController@assignAchievement');
$router->post('/admin/achievements/revoke',      'AdminAchievementsController@revokeAchievement');

// Валюта (литры)
$router->get('/admin/currency',                  'AdminAchievementsController@currencyForm');
$router->post('/admin/currency',                 'AdminAchievementsController@currencyPost');

// Обменник (админ)
$router->get('/admin/exchange',                  'AdminController@exchange');
$router->post('/admin/exchange/rate',            'AdminController@updateExchangeRate');
$router->post('/admin/exchange/approve',         'AdminController@approveExchange');
$router->post('/admin/exchange/reject',          'AdminController@rejectExchange');

// Гайды (админ)
$router->get('/admin/guides',                              'AdminGuidesController@index');
$router->get('/admin/guides/{id}/preview',                 'AdminGuidesController@preview');
$router->post('/admin/guides/{id}/approve',                'AdminGuidesController@approve');
$router->post('/admin/guides/{id}/reject',                 'AdminGuidesController@reject');
$router->post('/admin/guides/{id}/delete',                 'AdminGuidesController@delete');
$router->get('/admin/guides/edit/{id}/preview',            'AdminGuidesController@previewEdit');
$router->post('/admin/guides/edit/{id}/approve',           'AdminGuidesController@approveEdit');
$router->post('/admin/guides/edit/{id}/reject',            'AdminGuidesController@rejectEdit');
$router->post('/admin/guides/delete-request/{id}/approve', 'AdminGuidesController@approveDelete');
$router->post('/admin/guides/delete-request/{id}/reject',  'AdminGuidesController@rejectDelete');

// Стена профиля (wall)
$router->post('/wall/add',       'WallController@addPost');      // публикация поста
$router->post('/wall/{id}',      'WallController@addComment');   // комментарий к посту (id = post_id)
$router->post('/wall/{id}/like', 'WallController@like');         // лайк поста (id = post_id)
$router->get('/wall/{id}/edit',    'WallController@editForm');
$router->post('/wall/{id}/edit',   'WallController@editPost');
$router->post('/wall/{id}/delete', 'WallController@delete');

// Подарочная страница (скрытая)
$router->get('/gifttovlad', 'GiftController@vlad');

// ==========================================================
// Новогодняя рулетка (ивент)
// ==========================================================

$router->get('/roulette', 'RouletteController@index');
$router->post('/roulette/register', 'RouletteController@register');
$router->post('/roulette/spin', 'RouletteController@spin');

// Отдельная админка рулетки (только внутри /roulette)
$router->post('/roulette/admin/participant/reset', 'RouletteController@adminParticipantReset');
$router->get('/roulette/admin', 'RouletteController@admin');
$router->post('/roulette/admin/settings', 'RouletteController@adminToggleEvent');
$router->post('/roulette/admin/participant/approve', 'RouletteController@adminParticipantApprove');
$router->post('/roulette/admin/prize/add', 'RouletteController@adminPrizeAdd');
$router->post('/roulette/admin/prize/update', 'RouletteController@adminPrizeUpdate');
$router->post('/roulette/admin/prize/delete', 'RouletteController@adminPrizeDelete');
$router->post('/roulette/admin/assign', 'RouletteController@adminAssign');

// ==========================================================
// ArcheAge Wiki
// ==========================================================

$router->get('/wiki', 'WikiController@index');
$router->get('/wiki/calculator', 'WikiController@calculator');
$router->get('/wiki/admin', 'AdminWikiController@index');
$router->get('/wiki/admin/articles/create', 'AdminWikiController@createArticle');
$router->post('/wiki/admin/articles/store', 'AdminWikiController@storeArticle');
$router->get('/wiki/admin/articles/{id}/edit', 'AdminWikiController@editArticle');
$router->post('/wiki/admin/articles/{id}/update', 'AdminWikiController@updateArticle');
$router->post('/wiki/admin/articles/{id}/delete', 'AdminWikiController@deleteArticle');
$router->get('/wiki/admin/categories', 'AdminWikiController@categories');
$router->post('/wiki/admin/categories/store', 'AdminWikiController@storeCategory');
$router->post('/wiki/admin/categories/{id}/update', 'AdminWikiController@updateCategory');
$router->post('/wiki/admin/categories/{id}/delete', 'AdminWikiController@deleteCategory');
$router->get('/wiki/admin/categories/{id}/subcategories', 'AdminWikiController@subcategories');
$router->post('/wiki/admin/categories/{id}/subcategories/store', 'AdminWikiController@storeSubcategory');
$router->post('/wiki/admin/subcategories/{id}/update', 'AdminWikiController@updateSubcategory');
$router->post('/wiki/admin/subcategories/{id}/delete', 'AdminWikiController@deleteSubcategory');
$router->get('/wiki/admin/items', 'AdminWikiController@items');
$router->get('/wiki/admin/items/create', 'AdminWikiController@createItem');
$router->post('/wiki/admin/items/store', 'AdminWikiController@storeItem');
$router->get('/wiki/admin/items/{id}/edit', 'AdminWikiController@editItem');
$router->post('/wiki/admin/items/{id}/update', 'AdminWikiController@updateItem');
$router->post('/wiki/admin/items/{id}/delete', 'AdminWikiController@deleteItem');
$router->get('/wiki/admin/api/items', 'AdminWikiController@apiItems');
$router->get('/wiki/admin/api/subcategories', 'AdminWikiController@apiSubcategories');
$router->get('/wiki/database', 'WikiController@database');
$router->get('/wiki/article/{id}', 'WikiController@article');
$router->get('/wiki/{category}', 'WikiController@category');
$router->get('/wiki/{category}/{subcategory}', 'WikiController@subcategory');

// ==========================================================
// Админка событий
// ==========================================================

$router->get('/admin/events', 'AdminEventsController@index');
$router->get('/admin/events/create', 'AdminEventsController@create');
$router->post('/admin/events/store', 'AdminEventsController@store');
$router->get('/admin/events/{id}/edit', 'AdminEventsController@edit');
$router->post('/admin/events/{id}/update', 'AdminEventsController@update');
$router->post('/admin/events/{id}/delete', 'AdminEventsController@delete');

// ==========================================================
// Марафон героев
// ==========================================================

$router->get('/marathon', 'MarathonController@index');
$router->post('/marathon/toggle', 'MarathonController@toggle');

// ==========================================================
// Запуск обработки маршрутов
// ==========================================================

$router->dispatch();
