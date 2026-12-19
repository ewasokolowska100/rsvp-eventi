<?php

require __DIR__ . '/notify.php';

$users = [];

function register_user(string $name, string $phone, bool $consent): int
{
    global $users;
    if (!$consent) {
        throw new InvalidArgumentException('consent required');
    }
    $id = count($users) + 1;
    $users[$id] = ['id' => $id, 'name' => $name, 'phone' => $phone];
    return $id;
}

function notify_user(int $id, string $noticeUrl): void
{
    global $users;
    if (!isset($users[$id])) {
        throw new OutOfBoundsException('unknown user');
    }
    send_notice($users[$id]['phone'], $noticeUrl);
}
