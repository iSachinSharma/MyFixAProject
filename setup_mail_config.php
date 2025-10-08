<?php
/**
 * Quick Mail Configuration Setup Script
 * Run this script to automatically configure mail settings from .env file
 * 
 * Usage: php setup_mail_config.php
 */

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Model\BusinessSetting;

try {
    // Get mail settings from .env file
    $mail_host = env('MAIL_HOST');
    $mail_port = env('MAIL_PORT', 587);
    $mail_username = env('MAIL_USERNAME');
    $mail_password = env('MAIL_PASSWORD');
    $mail_encryption = env('MAIL_ENCRYPTION', 'tls');
    $mail_from_address = env('MAIL_FROM_ADDRESS');
    $mail_from_name = env('MAIL_FROM_NAME', 'Your Company');

    echo "Setting up mail configuration...\n";
    echo "Host: " . $mail_host . "\n";
    echo "Port: " . $mail_port . "\n";
    echo "Username: " . $mail_username . "\n";
    echo "From Address: " . $mail_from_address . "\n";
    echo "Encryption: " . $mail_encryption . "\n\n";

    // Check if all required settings are available
    if (!$mail_host || !$mail_username || !$mail_password || !$mail_from_address) {
        echo "ERROR: Missing required mail configuration in .env file!\n";
        echo "Please ensure these variables are set:\n";
        echo "- MAIL_HOST\n";
        echo "- MAIL_USERNAME\n";
        echo "- MAIL_PASSWORD\n";
        echo "- MAIL_FROM_ADDRESS\n";
        exit(1);
    }

    // Create or update mail configuration in business settings
    BusinessSetting::updateOrCreate(
        ['type' => 'mail_config'],
        [
            'value' => json_encode([
                'status' => 1,
                'name' => $mail_from_name,
                'host' => $mail_host,
                'driver' => 'smtp',
                'port' => $mail_port,
                'username' => $mail_username,
                'email_id' => $mail_from_address,
                'encryption' => $mail_encryption,
                'password' => $mail_password
            ])
        ]
    );

    echo "SUCCESS: Mail configuration has been set up successfully!\n";
    echo "You can now use the email functionality in POS.\n";

} catch (Exception $e) {
    echo "ERROR: Failed to setup mail configuration: " . $e->getMessage() . "\n";
    exit(1);
}
