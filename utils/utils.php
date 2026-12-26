<?php
function getCoverByGame($id) {
    $src = "./assets/static/games/{$id}.jpg";
    if(file_exists($src)) {
        return "<img src='{$src}' alt='{$id}' loading='lazy'>";
    }
    return "<div class='empty_cover'>Обложка отсутствует</div>";
}