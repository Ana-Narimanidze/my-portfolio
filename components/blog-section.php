<?php
$content = getContent();
$blogs = isset($content['blog_list']) && is_array($content['blog_list'])
    ? $content['blog_list']
    : [];
?>

<section id="blog" class="blog-section">
    <div class="section-title">
        <h2><?= $content['blog_title'] ?? 'Latest Blog Posts'; ?></h2>
        <p><?= $content['blog_subtitle'] ?? 'Insights & articles I’ve written'; ?></p>
    </div>

    <div class="blog-wrapper">
        <?php if (!empty($blogs)): ?>
            <?php foreach ($blogs as $index => $post): ?>
                <div class="blog-card">
                    <img src="<?= $post['image'] ?? 'assets/images/placeholder.jpg'; ?>" alt="<?= $post['title'] ?? ''; ?>">
                    <h3><?= $post['title'] ?? 'No Title'; ?></h3>

                    <!-- მოკლე ტექსტი -->
                    <p class="excerpt">
                        <?= $post['excerpt'] ?? 'No excerpt available.'; ?>
                    </p>

                    <!-- სრული ტექსტი PHP-დან -->
                    <p class="full-text" style="display:none;">
                        <?= $post['full_text'] ?? ''; ?>
                    </p>

                    <!-- ღილაკი -->
                    <button class="read-more" data-index="<?= $index; ?>">Read More</button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No blog posts available.</p>
        <?php endif; ?>
    </div>
</section>