<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $videos */

$this->title = 'Historia';
?>
<h2 class="page-heading">Historia oglądania</h2>

<div class="video-grid-container">
    <?php foreach ($videos as $video): ?>
        <?= $this->render('_video_card', ['video' => $video]) ?>
    <?php endforeach; ?>
</div>
