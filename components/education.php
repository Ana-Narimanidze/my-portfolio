<?php
$content = getContent(); 

$education = isset($content['education_list']) && is_array($content['education_list'])
    ? $content['education_list']
    : [];
?>

<section id="education" class="education-section">
    <div class="section-title">
        <h2><?= $content['education_title'] ?? 'Education'; ?></h2>
        <p><?= $content['education_subtitle'] ?? 'My academic background'; ?></p>
    </div>

    <div class="education-wrapper">
        <?php if (!empty($education)): ?>
            <?php foreach ($education as $edu): ?>
                <div class="education-card">
                    
                    <!-- მარცხენა მხარე (INSTITUTION + YEARS) -->
                    <div class="education-left">
                        <h4><?= $edu['institution'] ?? 'No Institution'; ?></h4>
                        <p><?= $edu['years'] ?? 'No Years'; ?></p>
                    </div>

                    <!-- მარჯვენა მხარე (DEGREE + DESCRIPTION) -->
                    <div class="education-right">
                        <h3><?= $edu['degree'] ?? 'No Degree'; ?></h3>
                        <p><?= $edu['description'] ?? 'No description available.'; ?></p>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No education records available.</p>
        <?php endif; ?>
    </div>
</section>