<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $channelName */
/** @var array $videos */

use app\models\VideoRepository;
use yii\helpers\Html;

$this->title = $channelName;
$avatar = VideoRepository::avatar($channelName);
?>
<div class="channel-banner"></div>
<div class="channel-header">
    <div class="channel-avatar channel-avatar-xl" style="background-color: <?= $avatar['color'] ?>">
        <?= Html::encode($avatar['letter']) ?>
    </div>
    <div>
        <h1 class="channel-name"><?= Html::encode($channelName) ?></h1>
        <p class="channel-sub">Twój kanał · <?= count($videos) ?> filmów</p>
    </div>
</div>

<h2 class="page-heading">Twoje filmy</h2>
<div class="video-grid-container">
    <?php foreach ($videos as $video): ?>
        <?= $this->render('_video_card', ['video' => $video]) ?>
    <?php endforeach; ?>
</div>
