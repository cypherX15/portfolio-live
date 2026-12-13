<?php
/**
 * Secure Demonstration Video Streamer
 * Serves uploaded MP4 videos only if the project is public, the visitor is approved,
 * or an administrator is logged in. Supports HTTP Range requests for HTML5 seeking.
 */

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';

$projectId = (int)($_GET['project_id'] ?? 0);
if ($projectId <= 0) {
    http_response_code(400);
    exit('Invalid project ID.');
}

$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT id, is_restricted, video_file FROM projects WHERE id = ? LIMIT 1");
$stmt->execute([$projectId]);
$project = $stmt->fetch();

if (!$project || empty($project['video_file'])) {
    http_response_code(404);
    exit('Video not found.');
}

// Authorization check
$isRestricted = !empty($project['is_restricted']);
$authorized   = !$isRestricted || isAdminLoggedIn();

if (!$authorized) {
    $visitorEmail = getVisitorEmail();
    if (!empty($visitorEmail)) {
        $reqStmt = $pdo->prepare("
            SELECT status FROM project_access_requests
            WHERE project_id = ? AND visitor_email = ?
            ORDER BY id DESC LIMIT 1
        ");
        $reqStmt->execute([$projectId, $visitorEmail]);
        $req = $reqStmt->fetch();
        if ($req && $req['status'] === 'approved') {
            $authorized = true;
        }
    }
}

if (!$authorized) {
    http_response_code(403);
    exit('Access denied. Administrator approval required.');
}

// Resolve safe file path
$safeName = basename($project['video_file']);
$filePath = __DIR__ . '/uploads/videos/' . $safeName;

if (!is_file($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    exit('Video file missing.');
}

$fileSize = filesize($filePath);
$start    = 0;
$end      = $fileSize - 1;
$length   = $fileSize;

// Release session lock before streaming binary data
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

header('Content-Type: video/mp4');
header('Accept-Ranges: bytes');
header('Content-Disposition: inline; filename="' . $safeName . '"');
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');

if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/i', $_SERVER['HTTP_RANGE'], $matches)) {
    $rangeStart = $matches[1] !== '' ? (int)$matches[1] : 0;
    $rangeEnd   = $matches[2] !== '' ? (int)$matches[2] : $end;

    if ($rangeStart > $end || $rangeStart > $rangeEnd || $rangeStart < 0) {
        http_response_code(416);
        header("Content-Range: bytes */$fileSize");
        exit;
    }

    $start  = $rangeStart;
    $end    = min($rangeEnd, $fileSize - 1);
    $length = ($end - $start) + 1;

    http_response_code(206);
    header("Content-Range: bytes $start-$end/$fileSize");
}

header("Content-Length: $length");

$fp = fopen($filePath, 'rb');
if ($fp === false) {
    http_response_code(500);
    exit('Unable to open video stream.');
}

fseek($fp, $start);
$chunkSize = 1024 * 256; // 256KB chunks
$remaining = $length;

while ($remaining > 0 && !feof($fp)) {
    $readBytes = min($chunkSize, $remaining);
    $buffer    = fread($fp, $readBytes);
    if ($buffer === false) {
        break;
    }
    echo $buffer;
    flush();
    $remaining -= strlen($buffer);
}

fclose($fp);
exit;
