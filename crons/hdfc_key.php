<?php

$url = 'https://pay0.shop/HDFCSoft/public.key';

$localKeyPath = realpath(__DIR__ . '/../HDFCSoft/public.key');


// Fetch new key using cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Follow 301/302 redirects
$newKey = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

// Validate response
if ($httpCode !== 200 || $newKey === false || trim($newKey) === '') {
    $msg = "❌ Error fetching key. HTTP Code: $httpCode. Error: $error";
    exit;
}

// Normalize line endings
$newKey = str_replace(["\r\n", "\r"], "\n", trim($newKey));

// PHP 7-compatible startsWith and endsWith
function startsWith($haystack, $needle) {
    return substr($haystack, 0, strlen($needle)) === $needle;
}
function endsWith($haystack, $needle) {
    return substr($haystack, -strlen($needle)) === $needle;
}

// Check format
if (
    !startsWith($newKey, "-----BEGIN PUBLIC KEY-----\nMIIB") ||
    !endsWith($newKey, "DAQAB\n-----END PUBLIC KEY-----")
) {
    $msg = "❌ Invalid key format.";
    exit;
}

// Read existing key
$existingKey = file_exists($localKeyPath) ? file_get_contents($localKeyPath) : '';
$existingKey = str_replace(["\r\n", "\r"], "\n", trim($existingKey));

// Compare and update if different
if ($newKey !== $existingKey) {

    if (file_put_contents($localKeyPath, $newKey) !== false) {
    } else {
        $msg = "❌ Failed to write new key.";
    }
} else {
    $msg = "ℹ️ No update needed. Key is already current.";
}
