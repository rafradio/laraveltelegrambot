<?php
// check-key.php
$apiKey = trim(getenv('YANDEX_API_KEY'));
$folderId = trim(getenv('YANDEX_FOLDER_ID'));

echo "🔑 Ключ: " . (strlen($apiKey) > 10 ? substr($apiKey, 0, 10) . '...' : 'ПУСТОЙ!') . "\n";
echo "📁 Folder ID: $folderId\n";
echo "📏 Длина ключа: " . strlen($apiKey) . " символов\n\n";