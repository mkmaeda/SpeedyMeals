<?php

header('Content-Type: application/json');

$uploadDir    = __DIR__ . '/images/';
$allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$maxSize      = 5 * 1024 * 1024;

if (!is_dir($uploadDir)) {
    $made = @mkdir($uploadDir, 0777, true);
    if (!$made) {
        echo json_encode([
            'success'    => false,
            'error'      => 'Could not auto-create the images/ folder. Please manually create a folder named "images" inside your speedymeals-v2 project folder, then try again.',
            'debug_path' => __DIR__,
        ]);
        exit;
    }
    @chmod($uploadDir, 0777);
}

if (!is_writable($uploadDir)) {
    echo json_encode([
        'success'    => false,
        'error'      => 'The images/ folder exists but Apache cannot write to it. Right-click the images folder in File Explorer → Properties → Security → give Full Control to your user (or to "Everyone" for local dev).',
        'debug_path' => $uploadDir,
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'error' => 'No file received.']);
    exit;
}

$file = $_FILES['image'];
$slot = preg_replace('/[^a-zA-Z0-9_\-]/', '', $_POST['slot'] ?? 'misc');

if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors = [
        UPLOAD_ERR_INI_SIZE   => 'File too large (php.ini limit). Open XAMPP → php.ini and increase upload_max_filesize.',
        UPLOAD_ERR_FORM_SIZE  => 'File too large (form limit).',
        UPLOAD_ERR_PARTIAL    => 'File only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temp folder on server.',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write to disk.',
        UPLOAD_ERR_EXTENSION  => 'Upload blocked by a PHP extension.',
    ];
    echo json_encode(['success' => false, 'error' => $errors[$file['error']] ?? 'Upload error #' . $file['error']]);
    exit;
}

if ($file['size'] > $maxSize) {
    echo json_encode(['success' => false, 'error' => 'File exceeds 5MB limit.']);
    exit;
}

$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes)) {
    echo json_encode(['success' => false, 'error' => 'Only JPG, PNG, WebP, or GIF allowed. Detected: ' . $mimeType]);
    exit;
}

$extMap   = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
$filename = $slot . '.' . $extMap[$mimeType];
$destPath = $uploadDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['success' => false, 'error' => 'Move failed. Try creating the images/ folder manually.']);
    exit;
}

echo json_encode([
    'success'  => true,
    'filename' => $filename,
    'url'      => 'images/' . $filename,
    'slot'     => $slot,
]);