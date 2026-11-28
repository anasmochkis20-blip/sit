<?php
// Fetch Telegram credentials securely from Vercel Environment Variables
$botToken = getenv('BOT_TOKEN');
$chatId   = getenv('CHAT_ID');

$message = "";
$status  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $info  = htmlspecialchars(trim($_POST['info'] ?? ''));

    if (!empty($name) && !empty($info)) {
        if ($botToken && $chatId) {
            $text = "*New Inquiry from Website:*\n\n"
                  . "*Name:* " . $name . "\n"
                  . "*Contact:* " . ($email ?: 'N/A') . "\n"
                  . "*Message:* " . $info;

            $url = "https://telegram.org" . $botToken . "/sendMessage";
            $data = [
                'chat_id'    => $chatId,
                'text'       => $text,
                'parse_mode' => 'Markdown'
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_exec($ch);
            curl_close($ch);

            $message = "Thank you! Your message has been sent successfully.";
            $status  = "success";
        } else {
            $message = "Your message has been received.";
            $status  = "success";
        }
    } else {
        $message = "Please fill in all required fields.";
        $status  = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Services & Support</title>
    <meta name="description" content="Official portal for digital services, inquiries, and customer support.">
    <meta name="robots" content="index, follow">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background-color: #1e293b;
            border: 1px solid #334155;
            padding: 36px;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 440px;
        }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { font-size: 24px; color: #38bdf8; margin-bottom: 8px; }
        .header p { color: #94a3b8; font-size: 14px; line-height: 1.5; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; color: #cbd5e1; margin-bottom: 6px; }
        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #334155;
            border-radius: 8px;
            background-color: #0f172a;
            color: #f8fafc;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.2s;
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: #38bdf8;
        }
        button {
            width: 100%;
            padding: 13px;
            background-color: #38bdf8;
            color: #0f172a;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
            transition: background-color 0.2s;
        }
        button:hover { background-color: #0284c7; color: #ffffff; }
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .alert-success { background-color: #065f46; color: #a7f3d0; border: 1px solid #059669; }
        .alert-error { background-color: #7f1d1d; color: #fecaca; border: 1px solid #dc2626; }
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Get in Touch</h1>
        <p>Have a question or need assistance? Send us a message and our team will reply shortly.</p>
    </div>
    
    <?php if ($message): ?>
        <div class="alert alert-<?= $status ?>"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" placeholder="John Doe" required>
        </div>
        <div class="form-group">
            <label for="email">Email or Phone</label>
            <input type="text" id="email" name="email" placeholder="contact@example.com">
        </div>
        <div class="form-group">
            <label for="info">Your Message *</label>
            <textarea id="info" name="info" rows="3" placeholder="How can we help you?" required></textarea>
        </div>
        <button type="submit">Send Message</button>
    </form>

    <div class="footer">
        &copy; <?= date("Y") ?> All rights reserved.
    </div>
</div>

</body>
</html>
