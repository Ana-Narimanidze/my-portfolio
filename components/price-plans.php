<?php
$content = getContent();
$pricingPlans = isset($content['pricing_plans']) && is_array($content['pricing_plans'])
    ? $content['pricing_plans']
    : [];
?>

<section id="pricing" class="pricing-section">
    <div class="section-title">
        <h2><?= $content['pricing_title'] ?? 'Pricing Plans'; ?></h2>
        <p><?= $content['pricing_subtitle'] ?? 'Choose the plan that fits you best'; ?></p>
    </div>

    <div class="pricing-wrapper">
        <?php if (!empty($pricingPlans)): ?>
            <?php foreach ($pricingPlans as $plan): ?>
                <div class="pricing-card <?= !empty($plan['featured']) ? 'featured' : ''; ?>">
                    <h3><?= $plan['name'] ?? 'Unnamed Plan'; ?></h3>
                    <p class="price"><?= $plan['price'] ?? 'N/A'; ?></p>
                    <ul>
                        <?php if (!empty($plan['features']) && is_array($plan['features'])): ?>
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li><?= $feature; ?></li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                    <a href="<?= $plan['button_link'] ?? '#'; ?>" class="btn">
                        <?= $plan['button_text'] ?? 'Select Plan'; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No pricing plans available.</p>
        <?php endif; ?>
    </div>
</section>