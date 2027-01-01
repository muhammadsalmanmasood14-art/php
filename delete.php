<?php
session_start();
$file = __DIR__ . '/contact.json';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (
    empty($_SESSION['csrf_token']) ||
    empty($_POST['csrf_token']) ||
    !is_string($_SESSION['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit('Security check failed. Please return to contacts and try again.');
}

if (!isset($_POST['id']) || !ctype_digit((string)$_POST['id']) || (int)$_POST['id'] < 1) {
    header('Location: index.php');
    exit;
}

$id = (int)$_POST['id'];

if (is_file($file)) {
    $json = file_get_contents($file);

    if ($json === false) {
        http_response_code(500);
        exit('Could not read contacts file.');
    }

    $contacts = json_decode($json, true);

    if (!is_array($contacts) || json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(500);
        exit('Invalid JSON. No changes made.');
    }
} else {
    $contacts = [];
}

$found = false;
foreach ($contacts as $c) {
    if ((int)($c['id'] ?? 0) === $id) {
        $found = true;
        break;
    }
}

if (!$found) {
    $_SESSION['flash_message'] = 'Contact not found.';
    $_SESSION['flash_message_type'] = 'warning';
    header('Location: index.php');
    exit;
}

$contacts = array_values(array_filter(
    $contacts,
    fn($c) => (int)($c['id'] ?? 0) !== $id
));

$json = json_encode($contacts, JSON_PRETTY_PRINT);
if ($json === false) {
    http_response_code(500);
    exit('Could not encode data.');
}

$saved = file_put_contents($file, $json, LOCK_EX);
if ($saved !== false) {
    $_SESSION['flash_message'] = 'Contact deleted successfully.';
    $_SESSION['flash_message_type'] = 'success';
} else {
    $_SESSION['flash_message'] = 'Contact delete failed.';
    $_SESSION['flash_message_type'] = 'danger';
}

header('Location: index.php');
exit;