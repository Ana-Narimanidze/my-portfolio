<?php
$content = getContent();
?>

<section id="map" class="map-section">
    <div class="section-title">
        <h2><?= $content['map_title'] ?? 'Find Me On The Map'; ?></h2>
        <p><?= $content['map_subtitle'] ?? 'My location'; ?></p>
    </div>

    <div class="map-container">
        <iframe 
            src="<?= $content['map_iframe'] ?? ''; ?>" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen 
            loading="lazy">
        </iframe>
    </div>
</section>