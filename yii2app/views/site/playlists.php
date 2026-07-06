<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $playlists */

use yii\helpers\Html;

$this->title = 'Playlisty';
?>
<h2 class="page-heading">Playlisty</h2>

<?php foreach ($playlists as $playlist): ?>
    <div class="channel-section">
        <h3 class="playlist-name"><?= Html::encode($playlist['name']) ?> <span class="playlist-count">(<?= count($playlist['videos']) ?>)</span></h3>
        <div class="video-grid-container">
            <?php foreach ($playlist['videos'] as $video): ?>
                <?= $this->render('_video_card', ['video' => $video]) ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
