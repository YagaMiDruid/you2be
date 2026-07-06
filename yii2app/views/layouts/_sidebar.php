<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$icons = [
    'home' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>',
    'zap' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
    'users' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
    'user' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
    'clock' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
    'playlist' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
    'thumb' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>',
];

$currentRoute = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;

$items = [
    ['icon' => 'home', 'label' => 'Główna', 'url' => ['/site/index'], 'route' => 'site/index'],
    ['icon' => 'zap', 'label' => 'Shorts', 'url' => ['/site/shorts'], 'route' => 'site/shorts'],
    ['icon' => 'users', 'label' => 'Subskrypcje', 'url' => ['/site/subscriptions'], 'route' => 'site/subscriptions'],
];

$library = [
    ['icon' => 'user', 'label' => 'Twój kanał', 'url' => ['/site/channel'], 'route' => 'site/channel'],
    ['icon' => 'clock', 'label' => 'Historia', 'url' => ['/site/history'], 'route' => 'site/history'],
    ['icon' => 'playlist', 'label' => 'Playlisty', 'url' => ['/site/playlists'], 'route' => 'site/playlists'],
    ['icon' => 'thumb', 'label' => 'Polubione filmy', 'url' => ['/site/liked'], 'route' => 'site/liked'],
];

function renderSidebarLink(array $item, string $currentRoute, array $icons): string
{
    $isActive = $item['route'] === $currentRoute;
    return Html::a(
        '<span class="sidebar-icon">' . $icons[$item['icon']] . '</span><span>' . Html::encode($item['label']) . '</span>',
        $item['url'],
        ['class' => 'sidebar-link' . ($isActive ? ' active' : '')]
    );
}
?>
<aside id="sidebar" class="video-sidebar">
    <nav class="sidebar-nav">
        <?php foreach ($items as $item): ?>
            <?= renderSidebarLink($item, $currentRoute, $icons) ?>
        <?php endforeach; ?>
    </nav>

    <hr class="sidebar-divider">

    <nav class="sidebar-nav">
        <?php foreach ($library as $item): ?>
            <?= renderSidebarLink($item, $currentRoute, $icons) ?>
        <?php endforeach; ?>
    </nav>
</aside>

<div id="toast" class="toast-msg"></div>

<?php $this->registerJs(<<<JS
// Sidebar toggle (menu button in header)
var toggleBtn = document.getElementById('sidebar-toggle');
var sidebar = document.getElementById('sidebar');
var main = document.querySelector('.video-main');
if (toggleBtn && sidebar && main) {
    toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('collapsed');
        main.classList.toggle('expanded');
    });
}

// Placeholder toast for features not built yet (mic, notifications, create, subscribe)
document.querySelectorAll('[data-nyi="1"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
        e.preventDefault();
        var toast = document.getElementById('toast');
        toast.textContent = 'Ta funkcja jest jeszcze w budowie';
        toast.classList.add('show');
        setTimeout(function () { toast.classList.remove('show'); }, 2000);
    });
});
JS
); ?>
