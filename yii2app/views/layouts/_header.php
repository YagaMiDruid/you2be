<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

?>
<header id="header" class="video-header">
    <div class="video-header-left">
        <button class="icon-btn" aria-label="Menu" id="sidebar-toggle">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <a href="<?= Yii::$app->homeUrl ?>" class="video-logo">
            <span class="video-logo-icon">&#9654;</span>
            <span class="video-logo-text">You2be</span>
        </a>
    </div>

    <div class="video-header-center">
        <form class="video-search-form" action="<?= Url::to(['/site/index']) ?>" method="get">
            <input type="text" name="q" class="video-search-input" placeholder="Szukaj">
            <button type="submit" class="video-search-btn" aria-label="Szukaj">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </button>
        </form>
        <button class="icon-btn video-mic-btn" aria-label="Wyszukiwanie głosowe" data-nyi="1">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/></svg>
        </button>
    </div>

    <div class="video-header-right">
        <?php if (Yii::$app->user->isGuest): ?>
            <!--
                Uwaga: przycisk NIE prowadzi już do /site/login, ponieważ
                models/LoginForm.php ma obecnie błąd składni PHP (brakująca
                klamra w konstruktorze) i strona logowania się wysypuje.
                Pokazujemy placeholder "w budowie", dopóki plik nie zostanie
                naprawiony.
            -->
            <button type="button" class="icon-btn btn-login" data-nyi="1">+ Zaloguj się</button>
        <?php else: ?>
            <button class="icon-btn" title="Utwórz" data-nyi="1">+</button>
            <button class="icon-btn" title="Powiadomienia" data-nyi="1">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            </button>
            <?= Html::a(
                '&#9211;',
                ['/site/logout'],
                ['data-method' => 'post', 'class' => 'icon-btn', 'encode' => false, 'title' => 'Wyloguj (' . Html::encode(Yii::$app->user->identity?->username ?? '') . ')']
            ) ?>
            <span class="video-avatar"></span>
        <?php endif; ?>
    </div>
</header>
