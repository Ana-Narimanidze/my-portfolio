<?php
$content = getContent();

// Hero default content
$hero = isset($content['hero']) && is_array($content['hero'])
    ? $content['hero']
    : [
        'title_bold' => 'I’m Ana Narimanidze',
        'title_colored' => 'Digital Product Tester',
        'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Et, volutpat feugiat placerat lobortis. Natoque rutrum semper sed suspendisse nunc lectus.',
        'button_text' => 'HIRE ME',
        'button_link' => '#contact',
        'image' => 'assets/images/ana.png'
    ];
?>

<section id="hero" class="hero-section">
    <div class="hero-wrapper">

        <!-- Left Text Content -->
        <div class="hero-left">
            <h1>
                <?= $hero['title_bold']; ?><br>
                <span class="highlight"><?= $hero['title_colored']; ?></span>
            </h1>
            <p class="hero-desc">
                <?= $hero['description']; ?>
            </p>
            <a href="<?= $hero['button_link']; ?>" class="btn primary-btn">
                <?= $hero['button_text']; ?> →
            </a>
        </div>

        <!-- Right Image -->
        <div class="hero-right">
            <img src="<?= $hero['image']; ?>" alt="Hero Image">
        </div>
    </div>
</section>