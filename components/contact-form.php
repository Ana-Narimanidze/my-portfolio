<?php
$content = getContent();

// ✅ თუ ფორმა არის გაგზავნილი
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        header("Location: components/thankyou.php");
        exit;
    } else {
        $error = "გთხოვთ შეავსოთ ყველა ველი.";
    }
}
?>

<section id="contact" class="contact-section">
    <div class="section-title">
        <h2><?= $content['contact_title'] ?? 'Get In Touch'; ?></h2>
        <p><?= $content['contact_subtitle'] ?? 'Feel free to reach out anytime'; ?></p>
    </div>

    <?php if (!empty($error)): ?>
        <p style="color: red; text-align:center; margin-bottom:15px;">
            <?= $error; ?>
        </p>
    <?php endif; ?>

    <div class="contact-container">
        
        <!--  Form Section -->
        <div>
            <h3 style="margin-bottom: 20px; font-size: 24px; font-weight: 600;">
                <?= $content['form_title'] ?? 'Leave Us Your Info'; ?>
            </h3>
            <form class="contact-form" method="POST" action="components/thankyou.php">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Full Name ( Required )" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email ( Required )" required>
                </div>
                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject">
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" class="send-btn">
                    <?= $content['contact_button'] ?? 'Send Message'; ?>
                </button>
            </form>
        </div>

        <!--  Contact Info -->
        <div>
            <h3 style="margin-bottom: 20px; font-size: 24px; font-weight: 600;">
                <?= $content['info_title'] ?? 'Contact Information'; ?>
            </h3>
            <div class="contact-info">
                <div class="info-box">
                    <div class="icon">📍</div>
                    <p><strong>Country:</strong> <?= $content['country'] ?? 'Georgia'; ?></p>
                    <p><strong>City:</strong> <?= $content['city'] ?? 'Tbilisi'; ?></p>
                    <p><strong>Street:</strong> <?= $content['street'] ?? 'D. Guramishvili Ave, 5'; ?></p>
                </div>
                <div class="info-box">
                    <div class="icon">✉️</div>
                    <p><strong>Email:</strong> <?= $content['contact_email'] ?? 'ananarimanidze57gmail.com'; ?></p>
                    <p><strong>WhatsApp:</strong> <?= $content['WhatsApp'] ?? '+49 1522 135 1042'; ?></p>
                    <p><strong>instagram:</strong> <?= $content['instagram'] ?? 'Ana Narimanidze'; ?></p>
                </div>
                <div class="info-box">
                    <div class="icon">📞</div>
                    <p><strong>Support Services:</strong> <?= $content['support'] ?? '15369'; ?></p>
                    <p><strong>Office:</strong> <?= $content['office'] ?? '+995 555 35 15 41'; ?></p>
                    <p><strong>Personal:</strong> <?= $content['personal'] ?? '+995 555 35 15 41'; ?></p>
                </div>
            </div>
        </div>

    </div>
</section>