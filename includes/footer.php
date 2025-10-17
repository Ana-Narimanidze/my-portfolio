<?php
$content = function_exists('getContent') ? getContent() : [];
?>

<footer class="site-footer">
    <div class="footer-content">

        <div class="footer-left">
            <?php if (!empty($content['footer_email'])): ?>
                <p><a href="mailto:<?= $content['footer_email']; ?>"><?= $content['footer_email']; ?></a></p>
            <?php endif; ?>

            <?php if (!empty($content['footer_phone'])): ?>
                <p><?= $content['footer_phone']; ?></p>
            <?php endif; ?>

            <p class="footer-copy">
                &copy; <?php echo date('Y'); ?> <?= $content['footer_copy'] ?? 'My Portfolio. All Rights Reserved.'; ?>
            </p>
        </div>

        <div class="footer-social">
            <?php if (!empty($content['footer_socials'])): ?>
                <?php foreach ($content['footer_socials'] as $name => $link): ?>
                    <a href="<?= $link; ?>" target="_blank">
                        <?php if ($name === 'LinkedIn'): ?>
                            <i class="fab fa-linkedin"></i>
                        <?php elseif ($name === 'Facebook'): ?>
                            <i class="fab fa-facebook"></i>
                        <?php elseif ($name === 'GitHub'): ?>
                            <i class="fab fa-github"></i>
                        <?php elseif ($name === 'Instagram'): ?>
                            <i class="fab fa-instagram"></i>
                        <?php else: ?>
                            <?= $name; ?>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>
</footer>

<script src="../assets/js/main.js"></script>