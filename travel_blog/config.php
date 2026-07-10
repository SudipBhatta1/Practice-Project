<?php

define('SITE_NAME',    'sudip Adventure Holidays');
define('SITE_URL',     'http://localhost/sudip');
define('SITE_TAGLINE', 'Discover Nepal, Experience Peace.');
define('SITE_PHONE',   '+977 9810101010');
define('SITE_EMAIL',   'info@sudipadventure.com');
define('SITE_ADDRESS', 'Thamel, Kathmandu, Nepal');

function makeSlug(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function truncate(string $text, int $length = 120): string {
    $text = strip_tags($text);
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function formatDate(string $date): string {
    return date('M j, Y', strtotime($date));
}

function timeAgo(string $date): string {
    $diff = time() - strtotime($date);
    if ($diff < 60)     return 'just now';
    if ($diff < 3600)   return floor($diff/60).' min ago';
    if ($diff < 86400)  return floor($diff/3600).' hours ago';
    if ($diff < 604800) return floor($diff/86400).' days ago';
    return formatDate($date);
}
