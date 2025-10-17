<?php
$content = getContent();  
$services = isset($content['services_list']) && is_array($content['services_list'])
    ? $content['services_list']
    : [];
?>

<section id="services" class="services-section">
    <div class="section-title">
        <h2><?= $content['services_title'] ?? 'My Services'; ?></h2>
        <p><?= $content['services_subtitle'] ?? 'What I can do for you'; ?></p>
    </div>

    <div class="services-wrapper">
        <?php if (!empty($services)): ?>
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <div class="icon">
                        <img src="<?= $service['icon'] ?? 'assets/images/default-icon.png'; ?>" 
                         alt="<?= $service['title'] ?? 'Service'; ?>">
                    </div>
                    <h3><?= $service['title'] ?? 'No Title'; ?></h3>
                    <p><?= $service['description'] ?? 'No description available.'; ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No services added yet.</p>
        <?php endif; ?>
    </div>
</section>