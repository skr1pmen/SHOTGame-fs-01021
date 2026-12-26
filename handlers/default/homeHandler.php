<?php
$recommendationCount = 3;
$recommendationSliderGame = [];
$recommendationSliderGame = [...select(
    "SELECT 
        g.id, 
        g.name, 
        COALESCE(ROUND(AVG(c.rating)::numeric, 1), 0) AS rating
        FROM games AS g
            JOIN comments AS c ON c.game_id = g.id
        GROUP BY g.id, g.name
        ORDER BY rating
        LIMIT 2"
)];
if (empty($recommendationSliderGame) or count($recommendationSliderGame) < 2) {
    $recommendationCount = 5;
}
$recommendationSliderGame = [...select(
    "SELECT
        g.id,
        g.name,
        COALESCE(ROUND(AVG(c.rating)::numeric, 1), 0) AS rating
        FROM games AS g
            LEFT JOIN comments AS c ON c.game_id = g.id
        GROUP BY g.id, g.name
        ORDER BY RANDOM()
        LIMIT :limit",
    [":limit" => $recommendationCount]
), ...$recommendationSliderGame];

shuffle($recommendationSliderGame);

$result = select(
    "SELECT
        g.id,
        g.name,
        (SELECT 
             COALESCE(ROUND(AVG(c.rating)::numeric, 1), 0) 
         FROM comments AS c 
         WHERE c.game_id = g.id) AS rating,
        (SELECT 
             json_agg(cat.name ORDER BY cat.name) 
         FROM game_categories AS gc
            JOIN categories AS cat ON cat.id = gc.category_id
         WHERE gc.game_id = g.id) AS categories
         FROM games AS g ORDER BY RANDOM() LIMIT 30"
);
$recommendationGame = [];
foreach ($result as $item) {
    $item['categories'] = $item['categories']
        ? json_decode($item['categories'], true)
        : null;
    $recommendationGame[] = $item;
}