<?php

/** @var yii\web\View $this */
/** @var array $videos */
/** @var string $query */

use yii\helpers\Html;

$this->title = 'Główna';
?>

<?php if (trim($query) !== ''): ?>
    <h2 class="page-heading">Wyniki wyszukiwania dla: „<?= Html::encode($query) ?>”</h2>
    <?php if (empty($videos)): ?>
        <p class="empty-state">Nic nie znaleziono. Spróbuj innej frazy.</p>
    <?php endif; ?>
<?php endif; ?>

<div class="video-grid">
    <div class="video-grid-container">
        <?php foreach ($videos as $video): ?>
            <?= $this->render('_video_card', ['video' => $video]) ?>
        <?php endforeach; ?>
    </div>
</div>
