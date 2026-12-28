<?php
session_start();
$file = __DIR__ . '/contact.json';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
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
if(!isset($_POST['id']) || !ctype_digit((string)$_POST['id'])){
    header('Location: index.php');
exit;
    }
if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $contacts = is_file($file)
        ? (json_decode(file_get_contents($file), true) ?: [])
        : [];

    $contacts = array_values(array_filter(
        $contacts,
        fn($c) => (int)($c['id'] ?? 0) !== $id
    ));

    file_put_contents($file, json_encode($contacts, JSON_PRETTY_PRINT));
}

header('Location: index.php');
exit;