<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $video */

use app\models\VideoRepository;
use yii\helpers\Html;
use yii\helpers\Url;

$avatar = VideoRepository::avatar($video['channel']);
?>
<a href="<?= Url::to(['/site/watch', 'id' => $video['id']]) ?>" class="video-card">
    <div class="video-thumbnail" style="background-image:url('https://picsum.photos/seed/<?= Html::encode($video['seed']) ?>/400/225');">
        <span class="video-duration"><?= Html::encode($video['duration']) ?></span>
        <span class="video-play-overlay">&#9658;</span>
    </div>
    <div class="video-info">
        <div class="channel-avatar" style="background-color: <?= $avatar['color'] ?>">
            <?= Html::encode($avatar['letter']) ?>
        </div>
        <div class="video-details">
            <h3 class="video-title"><?= Html::encode($video['title']) ?></h3>
            <p class="video-channel"><?= Html::encode($video['channel']) ?></p>
            <p class="video-meta"><?= Html::encode($video['views']) ?> · <?= Html::encode($video['time']) ?></p>
        </div>
    </div>
</a>
