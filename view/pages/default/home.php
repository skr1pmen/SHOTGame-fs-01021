<?php
/**
 * @var array $recommendationSliderGame;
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


                            <i class="las la-star"></i>

                            <i class="lar la-star"></i>


                </div>
                <div class="btns">
                    <a href="./game?game_id=" class="btn active">Об игре</a>

                        <a href="./addLibrary?game_id=" class="btn active"><i class="las la-plus"></i></a>

                </div>
            </div>
        </article>
    <?php endforeach ?>
</div>
<div class="container game_list">

    <article class="game_card">
        <div class="img_wrapper">

        </div>
        <div class="info">
            <h2 class="title">

                <span class="rating">
                    <i class="las la-star"></i>

                </span>
            </h2>
            <div class="tags">

                    <a href="./?c=" class="tag"></a>

            </div>
            <a href="./game?game_id=" class="btn active">Об игре</a>
        </div>
    </article>

</div>
