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

var_dump($recommendationSliderGame);


