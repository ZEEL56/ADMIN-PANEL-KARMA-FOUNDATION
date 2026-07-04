<?php
require_once __DIR__ . '/../config.php';

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/**
 * Handles a single uploaded file. Returns the stored filename (relative to
 * UPLOAD_URL) on success, or null if no file was uploaded, or false on error.
 */
function handle_upload(string $field): string|false|null {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        flash('Upload failed (error code ' . $file['error'] . ').', 'error');
        return false;
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        flash('File too large. Max size is 5MB.', 'error');
        return false;
    }

    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
        flash('Only JPG, PNG, WEBP, or GIF images are allowed.', 'error');
        return false;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $ext;
    $dest = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        flash('Could not save uploaded file to disk.', 'error');
        return false;
    }

    return $filename;
}

function delete_upload(?string $filename): void {
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        @unlink(UPLOAD_DIR . $filename);
    }
}
