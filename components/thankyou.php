<?php 
include_once '../data/content.php'; 
$thankyou = $siteContent['thankyou_section'] ?? [];
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <title><?= $thankyou['title'] ?? 'Message Sent'; ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            padding-top: 100px;
            background: #fff;
        }
        .message-box {
            display: inline-block;
            padding: 30px 40px;
            background: #f3f3f3;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        a {
            display: block;
            margin-top: 20px;
            color: #ffb400;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <h2><?= $thankyou['title'] ?? '✅ თქვენი შეტყობინება მიღებულია!'; ?></h2>
        <p><?= $thankyou['subtitle'] ?? 'გმადლობთ რომ დამიკავშირდით.'; ?></p>
        <a href="../<?= $thankyou['button_url'] ?? 'index.php'; ?>">
            <?= $thankyou['button_text'] ?? 'მთავარ გვერდზე დაბრუნება'; ?>
        </a>
    </div>
</body>
</html>