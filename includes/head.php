<?php
$content = function_exists('getContent') ? getContent() : [];
$head = $content['head'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- ✅ Dynamic Page Title -->
    <title><?= $head['title'] ?? 'My Portfolio'; ?></title>

    <!-- ✅ Local CSS Files -->
    <?php if (!empty($head['css_files'])): ?>
        <?php foreach ($head['css_files'] as $css): ?>
            <link rel="stylesheet" href="<?= $css; ?>" />
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- ✅ External CSS Files -->
    <?php if (!empty($head['external_css'])): ?>
        <?php foreach ($head['external_css'] as $css): ?>
            <link rel="stylesheet" href="<?= $css; ?>" />
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- ✅ Favicon -->
    <?php if (!empty($head['favicon'])): ?>
        <link rel="icon" type="image/png" href="<?= $head['favicon']; ?>" />
    <?php endif; ?>
</head>