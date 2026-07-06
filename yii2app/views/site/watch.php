<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $video */
/** @var array $related */

use app\models\VideoRepository;
use yii\helpers\Html;

$this->title = $video['title'];

$avatar = VideoRepository::avatar($video['channel']);
?>
<div class="watch-layout">
    <div class="watch-main">
        <div class="watch-player">
            <iframe
                width="100%"
                height="100%"
                src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1"
                title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen
            ></iframe>
        </div>

        <h1 class="watch-title"><?= Html::encode($video['title']) ?></h1>

        <div class="watch-meta-row watch-meta-actions-row">
            <p class="watch-meta"><?= Html::encode($video['views']) ?> · <?= Html::encode($video['time']) ?></p>

            <div class="watch-actions" data-video-id="<?= (int) $video['id'] ?>">
                <button type="button" class="reaction-btn like-btn" id="likeBtn">
                    <span class="reaction-icon">👍</span>
                    <span class="reaction-count" id="likeCount"><?= (int) $video['likes'] ?></span>
                </button>
                <button type="button" class="reaction-btn dislike-btn" id="dislikeBtn">
                    <span class="reaction-icon">👎</span>
                    <span class="reaction-count" id="dislikeCount"><?= (int) $video['dislikes'] ?></span>
                </button>
            </div>
        </div>

        <div class="watch-channel-row">
            <div class="channel-avatar channel-avatar-lg" style="background-color: <?= $avatar['color'] ?>">
                <?= Html::encode($avatar['letter']) ?>
            </div>
            <div class="watch-channel-info">
                <p class="watch-channel-name"><?= Html::encode($video['channel']) ?></p>
                <p class="watch-channel-sub">Subskrybenci: <?= rand(10, 900) ?> tys.</p>
            </div>
            <button class="btn-subscribe" data-nyi="1">Subskrybuj</button>
        </div>

        <div class="watch-description">
            <?= Html::encode($video['description']) ?>
        </div>
    </div>

    <div class="watch-sidebar">
        <h3 class="watch-sidebar-heading">Podobne filmy</h3>
        <?php foreach ($related as $rvideo): ?>
            <?php $ravatar = VideoRepository::avatar($rvideo['channel']); ?>
            <a href="<?= \yii\helpers\Url::to(['/site/watch', 'id' => $rvideo['id']]) ?>" class="related-card">
                <div class="related-thumbnail" style="background-image:url('https://picsum.photos/seed/<?= Html::encode($rvideo['seed']) ?>/200/120');">
                    <span class="video-duration"><?= Html::encode($rvideo['duration']) ?></span>
                </div>
                <div class="related-info">
                    <p class="related-title"><?= Html::encode($rvideo['title']) ?></p>
                    <p class="related-channel"><?= Html::encode($rvideo['channel']) ?></p>
                    <p class="related-meta"><?= Html::encode($rvideo['views']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php $this->registerJs(<<<JS
document.querySelectorAll('[data-nyi="1"]').forEach(function (el) {
    el.addEventListener('click', function (e) {
        e.preventDefault();
        var toast = document.getElementById('toast');
        if (toast) {
            toast.textContent = 'Ta funkcja jest jeszcze w budowie';
            toast.classList.add('show');
            setTimeout(function () { toast.classList.remove('show'); }, 2000);
        }
    });
});

(function () {
    var actions = document.querySelector('.watch-actions');
    if (!actions) return;

    var videoId = actions.getAttribute('data-video-id');
    var storageKey = 'you2be_reaction_' + videoId;

    var likeBtn = document.getElementById('likeBtn');
    var dislikeBtn = document.getElementById('dislikeBtn');
    var likeCountEl = document.getElementById('likeCount');
    var dislikeCountEl = document.getElementById('dislikeCount');

    var baseLikes = parseInt(likeCountEl.textContent, 10);
    var baseDislikes = parseInt(dislikeCountEl.textContent, 10);

    // 'like' | 'dislike' | null
    var state = localStorage.getItem(storageKey);

    function render() {
        var likes = baseLikes + (state === 'like' ? 1 : 0);
        var dislikes = baseDislikes + (state === 'dislike' ? 1 : 0);

        likeCountEl.textContent = likes;
        dislikeCountEl.textContent = dislikes;

        likeBtn.classList.toggle('active', state === 'like');
        dislikeBtn.classList.toggle('active', state === 'dislike');
    }

    likeBtn.addEventListener('click', function () {
        state = (state === 'like') ? null : 'like';
        if (state === null) {
            localStorage.removeItem(storageKey);
        } else {
            localStorage.setItem(storageKey, state);
        }
        render();
    });

    dislikeBtn.addEventListener('click', function () {
        state = (state === 'dislike') ? null : 'dislike';
        if (state === null) {
            localStorage.removeItem(storageKey);
        } else {
            localStorage.setItem(storageKey, state);
        }
        render();
    });

    render();
})();
JS
); ?>
