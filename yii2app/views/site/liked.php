<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $videos */

$this->title = 'Polubione filmy';
?>
<h2 class="page-heading">Polubione filmy</h2>

<div class="video-grid-container">
    <?php foreach ($videos as $video): ?>
        <?= $this->render('_video_card', ['video' => $video]) ?>
    <?php endforeach; ?>
</div>
