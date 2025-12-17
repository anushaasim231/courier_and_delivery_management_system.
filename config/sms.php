<?php

// Load environment variables from .env file if it exists
if (file_exists(__DIR__ . '/../.env')) {
    $envLines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($envLines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            putenv(trim($key) . '=' . trim($value));
        }
    }
}

// Load Twilio configuration from environment variables
$TWILIO_ENABLED = getenv('TWILIO_ENABLED') === 'true';
$TWILIO_SID = getenv('TWILIO_SID');
$TWILIO_AUTH_TOKEN = getenv('TWILIO_AUTH_TOKEN');
$TWILIO_MESSAGING_SERVICE_SID = getenv('TWILIO_MESSAGING_SERVICE_SID');
$TWILIO_FROM = getenv('TWILIO_FROM');

function normalize_phone_for_sms($phone)
{
    $phone = trim($phone);
    if ($phone === '') {
        return '';
    }

    if ($phone[0] === '+') {
        $clean = '+' . preg_replace('/\D+/', '', substr($phone, 1));
    } else {
        $clean = preg_replace('/\D+/', '', $phone);
    }

    if (preg_match('/^\+923[0-9]{8}$/', $clean)) {
        return $clean;
    }

    if (preg_match('/^92[0-9]{10}$/', $clean)) {
        return '+' . $clean;
    }

    if (preg_match('/^03[0-9]{9}$/', $clean)) {
        return '+92' . substr($clean, 1);
    }

    if (preg_match('/^\+[0-9]{8,15}$/', $clean)) {
        return $clean;
    }

    return '';
}

function send_sms($phoneNumber, $message)
{
    $phoneNumber = normalize_phone_for_sms($phoneNumber);
    $message = trim($message);

    if ($phoneNumber === '' || $message === '') {
        return false;
    }

    if ($TWILIO_ENABLED && !empty($TWILIO_SID) && !empty($TWILIO_AUTH_TOKEN) && $TWILIO_SID !== 'YOUR_TWILIO_ACCOUNT_SID' && $TWILIO_AUTH_TOKEN !== 'YOUR_TWILIO_AUTH_TOKEN') {
        $url = 'https://api.twilio.com/2010-04-01/Accounts/' . urlencode($TWILIO_SID) . '/Messages.json';

        $fields = [
            'To'   => $phoneNumber,
            'Body' => $message,
        ];
        if (!empty($TWILIO_MESSAGING_SERVICE_SID)) {
            $fields['MessagingServiceSid'] = $TWILIO_MESSAGING_SERVICE_SID;
        } else {
            $fields['From'] = $TWILIO_FROM;
        }

        $postFields = http_build_query($fields);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $TWILIO_SID . ':' . $TWILIO_AUTH_TOKEN);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error    = curl_error($ch);
        curl_close($ch);

        $logLine = date('Y-m-d H:i:s') . " | To: {$phoneNumber} | HTTP {$httpCode} | {$response} | {$error}\n";
        @file_put_contents(__DIR__ . '/../sms_log.txt', $logLine, FILE_APPEND);

        if ($httpCode >= 200 && $httpCode < 300) {
            return true;
        }
    }

    $logLine = date('Y-m-d H:i:s') . " | To: {$phoneNumber} | {$message}\n";
    @file_put_contents(__DIR__ . '/../sms_log.txt', $logLine, FILE_APPEND);

    return true;
}

