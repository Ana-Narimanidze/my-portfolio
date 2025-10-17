<?php
$content = getContent(); 

$testimonials = isset($content['testimonials_list']) && is_array($content['testimonials_list'])
    ? $content['testimonials_list']
    : [];
?>

<section id="testimonials" class="testimonials-section">
    <div class="section-title">
        <h2><?= $content['testimonials_title'] ?? 'What Clients Say'; ?></h2>
        <p><?= $content['testimonials_subtitle'] ?? 'Feedback from people I’ve worked with'; ?></p>
    </div>

    <div class="testimonials-wrapper">
        <?php if (!empty($testimonials)): ?>
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="client-image">
                        <img src="<?= $testimonial['image'] ?? 'assets/images/default-user.png'; ?>" 
                             alt="<?= $testimonial['name'] ?? 'Client'; ?>">
                    </div>
                    <div class="client-info">
                        <h3><?= $testimonial['name'] ?? 'Unnamed Client'; ?></h3>
                        <p class="position"><?= $testimonial['position'] ?? 'No Position'; ?></p>
                        <p class="feedback">“<?= $testimonial['feedback'] ?? 'No feedback available.' ?>”</p>
                        <?php if (!empty($testimonial['rating'])): ?>
    <div class="rating">
        <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
            ⭐
        <?php endfor; ?>
    </div>
<?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No testimonials available.</p>
        <?php endif; ?>
    </div>
</section>