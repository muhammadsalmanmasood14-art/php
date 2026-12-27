<?php
$file = __DIR__ . '/contact.json';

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