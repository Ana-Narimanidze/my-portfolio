<?php
$content = getContent();
$portfolio = isset($content['portfolio_list']) && is_array($content['portfolio_list'])
    ? $content['portfolio_list']
    : [];
?>

<section id="portfolio" class="portfolio-section">
    <div class="section-title">
        <h2><?= $content['portfolio_title'] ?? 'My Projects'; ?></h2>
        <p><?= $content['portfolio_subtitle'] ?? 'Some of my recent work'; ?></p>
    </div>

    <!-- Category Filter Buttons -->
    <div class="portfolio-filter">
        <button data-filter="all">All Categories</button>
        <button data-filter="ui">UI Design</button>
        <button data-filter="templates">Web Templates</button>
        <button data-filter="logo">Logo</button>
        <button data-filter="branding">Branding</button>
    </div>

    <!--  Portfolio Grid -->
    <div class="portfolio-grid">
        <?php if (!empty($portfolio)): ?>
            <?php foreach ($portfolio as $project): ?>
                <a href="<?= $project['url'] ?? '#' ?>" 
                   target="_blank" 
                   class="portfolio-item" 
                   data-category="<?= strtolower($project['category'] ?? 'all'); ?>">
                    <img src="<?= $project['image'] ?? 'assets/images/placeholder.jpg'; ?>" alt="">
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No projects added yet.</p>
        <?php endif; ?>
    </div>
</section>