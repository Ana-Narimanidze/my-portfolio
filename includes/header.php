<?php
$content = function_exists('getContent') ? getContent() : [];
$menu = $content['nav_menu'] ?? [];
?>

<header class="site-header">
    <div class="logo">
        <a href="index.php"><?= $content['site_logo'] ?? 'MyPortfolio'; ?></a>
    </div>

    <nav class="main-nav">
        <ul>
            <?php foreach ($menu as $name => $link): ?>
                <li><a href="<?= $link; ?>"><?= $name; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <div class="menu-toggle" id="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>