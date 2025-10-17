<?php
$content = getContent();
$work = isset($content['work_list']) && is_array($content['work_list'])
    ? $content['work_list']
    : [];
?>

<section id="work" class="work-section">
    <div class="section-title">
        <h2><?= $content['work_title'] ?? 'Work Experience'; ?></h2>
        <p><?= $content['work_subtitle'] ?? 'My professional background'; ?></p>
    </div>

    <div class="work-wrapper">
        <?php if (!empty($work)): ?>
            <?php foreach ($work as $job): ?>
                <div class="work-card">

                    <!-- მარცხენა მხარე (COMPANY + YEARS) -->
                    <div class="work-left">
                        <h4><?= $job['company'] ?? 'No Company'; ?></h4>
                        <p><?= $job['years'] ?? 'No Years'; ?></p>
                    </div>

                    <!-- მარჯვენა მხარე (POSITION + DESCRIPTION) -->
                    <div class="work-right">
                        <h3><?= $job['position'] ?? 'No Position'; ?></h3>
                        <p><?= $job['description'] ?? 'No description available.'; ?></p>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No work experience listed.</p>
        <?php endif; ?>
    </div>
</section>