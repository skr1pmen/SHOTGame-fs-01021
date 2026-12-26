<?php
/**
 * @var array $recommendationSliderGame;
 * @var array $recommendationGame;
 */
?>
<div class="slider">
    <?php foreach ($recommendationSliderGame as $item): ?>
        <article class="slide">
            <div class="img_wrapper">
                <?= getCoverByGame($item['id']) ?>
            </div>
            <div class="info">
                <h2 class="title"><?= htmlspecialchars($item['name']) ?></h2>
                <div class="rating">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <?php if ($i < (int)$item['rating']): ?>
                            <i class="las la-star"></i>
                        <?php else: ?>
                            <i class="lar la-star"></i>
                        <?php endif ?>
                    <?php endfor ?>
                </div>
                <div class="btns">
                    <a href="./game?game_id=<?= $item['id'] ?>" class="btn active">Об игре</a>
                    <?php if(!empty($_SESSION['user'])): ?>
                        <a href="./addLibrary?game_id=<?= $item['id'] ?>" class="btn active"><i class="las la-plus"></i></a>
                    <?php endif ?>
                </div>
            </div>
        </article>
    <?php endforeach ?>
</div>
<div class="container game_list">
    <?php foreach ($recommendationGame as $game): ?>
    <article class="game_card">
        <div class="img_wrapper">
            <?= getCoverByGame($game['id']) ?>
        </div>
        <div class="info">
            <h2 class="title">
                <?= htmlspecialchars($game['name']) ?>
                <span class="rating">
                    <i class="las la-star"></i>
                    <?= htmlspecialchars($game['rating']) ?>
                </span>
            </h2>
            <div class="tags">
                <?php if(count($game['categories']) > 0): ?>
                    <?php foreach ($game['categories'] as $category): ?>
                        <a href="./?c=<?= $category ?>" class="tag"><?= htmlspecialchars($category) ?></a>
                    <?php endforeach ?>
                <?php endif ?>
            </div>
            <a href="./game?game_id=<?= $game['id'] ?>" class="btn active">Об игре</a>
        </div>
    </article>
    <?php endforeach ?>
</div>
