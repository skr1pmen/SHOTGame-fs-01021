<?php
$route = $_GET['r'] ?? 'home';
?>

<aside class="menu">
    <nav>
        <ul>
            <li class="<?= $route == 'home' ? 'active' : '' ?>"><a href="./"><i class="las la-home"></i></a></li>
            <li class="<?= $route == 'user' ? 'active' : '' ?>"><a href="./user"><i class="las la-user"></i></a></li>
            <li class="<?= $route == 'library' ? 'active' : '' ?>"><a href="./library"><i class="las la-gamepad"></i></a></li>
            <li class="<?= $route == 'forum' ? 'active' : '' ?>"><a href="./forum"><i class="las la-comments"></i></a></li>
            <?php if ($_SESSION['user']) : ?>
                <?php if ($_SESSION['user']['is_admin']): ?>
                    <li><a href="./admin"><i class="las la-hammer"></i></a></li>
                <?php endif ?>
                <li class="exit"><a href="./logout"><i class="las la-door-open"></i></a></li>
            <?php endif ?>
        </ul>
    </nav>
</aside>
