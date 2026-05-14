<?php
class UserInfo {
    public static function getInfo(): array {
        return [
            'IP Address' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            'User Agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'Current Time' => date('Y-m-d H:i:s')
        ];
    }
}