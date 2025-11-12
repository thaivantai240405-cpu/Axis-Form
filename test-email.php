<?php

/**
 * Script test gửi email nhanh
 * 
 * Chạy: php test-email.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "=================================\n";
echo "📧 TEST EMAIL CONFIGURATION\n";
echo "=================================\n\n";

// Hiển thị config hiện tại
echo "Current Mail Config:\n";
echo "- Mailer: " . config('mail.default') . "\n";
echo "- Host: " . config('mail.mailers.smtp.host') . "\n";
echo "- Port: " . config('mail.mailers.smtp.port') . "\n";
echo "- Username: " . config('mail.mailers.smtp.username') . "\n";
echo "- From: " . config('mail.from.address') . "\n\n";

// Nhập email người nhận
echo "Nhập email người nhận (hoặc Enter để dùng email trong .env): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
$toEmail = trim($line);
fclose($handle);

if (empty($toEmail)) {
    $toEmail = config('mail.from.address');
}

echo "\nĐang gửi email test đến: {$toEmail}\n";
echo "Vui lòng chờ...\n\n";

try {
    Mail::raw('Đây là email test từ Laravel. Nếu bạn nhận được email này, cấu hình SMTP đã hoạt động! 🎉', function($message) use ($toEmail) {
        $message->to($toEmail)
                ->subject('✅ Test Email - Laravel SMTP Configuration');
    });

    echo "✅ SUCCESS! Email đã được gửi thành công!\n";
    echo "📬 Vui lòng kiểm tra hộp thư: {$toEmail}\n";
    
    if (config('mail.default') === 'log') {
        echo "\n⚠️  LƯU Ý: MAIL_MAILER=log trong .env\n";
        echo "Email chỉ được ghi vào file log, không gửi thật.\n";
        echo "Kiểm tra: storage/logs/laravel.log\n";
    }
    
    if (strpos(config('mail.mailers.smtp.host'), 'mailtrap') !== false) {
        echo "\n📮 MAILTRAP: Kiểm tra email tại https://mailtrap.io/inboxes\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR! Không thể gửi email.\n\n";
    echo "Lỗi: " . $e->getMessage() . "\n\n";
    
    echo "🔧 TROUBLESHOOTING:\n";
    echo "1. Kiểm tra file .env có đúng không:\n";
    echo "   - MAIL_MAILER=smtp\n";
    echo "   - MAIL_HOST (Gmail: smtp.gmail.com)\n";
    echo "   - MAIL_PORT (Gmail: 587)\n";
    echo "   - MAIL_USERNAME (email của bạn)\n";
    echo "   - MAIL_PASSWORD (App Password 16 ký tự)\n\n";
    echo "2. Chạy: php artisan config:clear\n";
    echo "3. Kiểm tra internet connection\n";
    echo "4. Nếu dùng Gmail: Phải dùng App Password, không phải mật khẩu thường\n\n";
}

echo "\n=================================\n";
echo "📚 Hướng dẫn chi tiết:\n";
echo "- Gmail: Xem file SETUP_EMAIL_GMAIL.md\n";
echo "- Mailtrap: Xem file SETUP_EMAIL_MAILTRAP.md\n";
echo "- Tổng hợp: Xem file EMAIL_SETUP_GUIDE.md\n";
echo "=================================\n";
