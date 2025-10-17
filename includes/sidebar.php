<?php
$content = getContent();

// თუ sidebar არ არის მასივში, ვიყენებთ ნაგულისხმევს
$sidebar = isset($content['sidebar']) && is_array($content['sidebar'])
    ? $content['sidebar']
    : [
        'image' => 'assets/images/ana.png',
        'name'  => 'Ana Narimanidze',
        'role'  => 'Digital Product Tester',
        'social_links' => [
            [
                'url' => 'https://www.facebook.com/ana.narimanidze.9?locale=de_DE',
                'icon' => 'assets/icons/facebook.svg'
            ],
            [
                'url' => '#',
                'icon' => 'assets/icons/linkedin.svg'
            ],
            [
                'url' => '#',
                'icon' => 'assets/icons/github.svg'
            ],
            [
                'url' => '#',
                'icon' => 'assets/icons/instagram.svg'
            ]
        ],
        'personal_info' => [],
        'languages'     => [],
        'skills'        => [],
        'extra_skills'  => [],
        'cv_file'       => 'assets/files/ticket.pdf'
    ];

// ✅ Burger Button
echo '<button class="sidebar-toggle" id="sidebarToggle">☰</button>';

// ✅ Sidebar Wrapper
echo '<aside class="sidebar">';

// ✅ Profile Section
echo '<div class="profile">';
echo    '<img src="' . $sidebar['image'] . '" alt="Profile Photo">';
echo    '<h3>' . $sidebar['name'] . '</h3>';
echo    '<p>' . $sidebar['role'] . '</p>';
echo '</div>';

// ✅ Social Links
if (!empty($sidebar['social_links'])) {
    echo '<div class="social-links">';
    foreach ($sidebar['social_links'] as $social) {
        echo '<a href="' . $social['url'] . '" target="_blank" rel="noopener noreferrer">';
        echo    '<img src="' . $social['icon'] . '" alt="Social Icon">';
        echo '</a>';
    }
    echo '</div>';
}



// ✅ Personal Info
if (!empty($sidebar['personal_info'])) {
    echo '<div class="sidebar-section personal-info">';
    foreach ($sidebar['personal_info'] as $label => $value) {
        $valueClass = ($value === 'Available') ? 'value available' : 'value';
        echo '<div class="info-item">';
        echo '<span class="label">' . $label . ':</span>';
        echo '<span class="' . $valueClass . '">' . $value . '</span>';
        echo '</div>';
    }
    echo '</div>';
}

// ✅ Languages Section
if (!empty($sidebar['languages'])) {
    echo '<div class="sidebar-section languages">';
    echo '<h4>Languages</h4>';
    foreach ($sidebar['languages'] as $lang) {
        echo '<div class="progress-item">';
        echo '  <div class="progress-label">';
        echo '      <span>' . $lang['label'] . '</span>';
        echo '      <span class="percent">' . $lang['percent'] . '%</span>';
        echo '  </div>';
        echo '  <div class="progress-bar">';
        echo '      <span style="width:' . $lang['percent'] . '%"></span>';
        echo '  </div>';
        echo '</div>';
    }
    echo '</div>';
}

// ✅ Skills Section
if (!empty($sidebar['skills'])) {
    echo '<div class="sidebar-section skills">';
    echo '<h4>Skills</h4>';
    foreach ($sidebar['skills'] as $skill) {
        echo '<div class="progress-item">';
        echo '  <div class="progress-label">';
        echo '      <span>' . $skill['label'] . '</span>';
        echo '      <span class="percent">' . $skill['percent'] . '%</span>';
        echo '  </div>';
        echo '  <div class="progress-bar">';
        echo '      <span style="width:' . $skill['percent'] . '%"></span>';
        echo '  </div>';
        echo '</div>';
    }
    echo '</div>';
}

// ✅ Extra Skills Section
if (!empty($sidebar['extra_skills'])) {
    echo '<div class="sidebar-section extra-skills">';
    echo '<h4>Extra Skills</h4>';
    echo '<ul>';
    foreach ($sidebar['extra_skills'] as $extra) {
        echo '<li>' . $extra . '</li>';
    }
    echo '</ul>';
    echo '</div>';
}

// ✅ CV Download Button
if (!empty($sidebar['cv_file'])) {
    echo '<div class="resume-download" style="margin-top: 20px; text-align: center;">';
    echo    '<a href="' . $sidebar['cv_file'] . '" download class="btn primary-btn">Download CV</a>';
    echo '</div>';
}

echo '</aside>';
?>