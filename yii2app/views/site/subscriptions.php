<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $byChannel */

use app\models\VideoRepository;
use yii\helpers\Html;

$this->title = 'Subskrypcje';
?>
<h2 class="page-heading">Subskrypcje</h2>

<?php foreach ($byChannel as $channelName => $videos): ?>
    <?php $avatar = VideoRepository::avatar($channelName); ?>
    <div class="channel-section">
        <div class="channel-section-header">
            <div class="channel-avatar channel-avatar-lg" style="background-color: <?= $avatar['color'] ?>">
                <?= Html::encode($avatar['letter']) ?>
            </div>
            <h3><?= Html::encode($channelName) ?></h3>
        </div>
        <div class="video-grid-container">
            <?php foreach ($videos as $video): ?>
                <?= $this->render('_video_card', ['video' => $video]) ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php endforeach; ?>
