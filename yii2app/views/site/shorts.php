<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var array $videos */

$this->title = 'Shorts';
?>
<h2 class="page-heading">Shorts</h2>

<div class="shorts-grid">
    <?php foreach ($videos as $video): ?>
        <a href="<?= \yii\helpers\Url::to(['/site/watch', 'id' => $video['id']]) ?>" class="shorts-card">
            <div class="shorts-thumbnail" style="background-image:url('https://picsum.photos/seed/<?= \yii\helpers\Html::encode($video['seed']) ?>/300/500');">
                <span class="shorts-play-overlay">&#9658;</span>
            </div>
            <p class="shorts-title"><?= \yii\helpers\Html::encode($video['title']) ?></p>
        </a>
    <?php endforeach; ?>
</div>
