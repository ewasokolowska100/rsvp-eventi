<?php

function send_notice(string $phone, string $noticeUrl): void
{
    $url = getenv('SMS_API_URL') ?: 'https://api.example.org/transactional';
    $sender = getenv('SMS_SENDER') ?: 'RSVP';
    $samplePrefix = 'Thank you! Your RSVP for the wedding on 12 July has been received:';

    $payload = json_encode([
        'number' => $phone,
        'sender' => $sender,
        'text' => $samplePrefix . $noticeUrl,
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}
