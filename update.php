<?php
session_start();
$contactsFile = __DIR__ . '/contact.json';
$message = '';

$contacts = is_file($contactsFile)
    ? (json_decode(file_get_contents($contactsFile), true) ?: [])
    : [];

$targetId = isset($_POST['id']) ? (int)$_POST['id'] : (int)($_GET['id'] ?? 0);
$targetIndex = null;
foreach ($contacts as $i => $c) {
    if ((int)($c['id'] ?? 0) === $targetId) {
        $targetIndex = $i;
        break;
    }
}

if ($targetIndex === null) {
    header('Location: index.php');
    exit;
}

if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $contacts[$targetIndex] = ['id' => $targetId];
    file_put_contents($contactsFile, json_encode(array_values($contacts), JSON_PRETTY_PRINT));
}


    $name  = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));

    if ($name === '' || $email === '' || $phone === '') {
        $message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $message = 'Please enter a valid phone number.';
    } else {
        $contacts[$targetIndex] = ['id' => $targetId];
        $contacts[$targetIndex] = [
            'id'    => $targetId,
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
        ];

        if (file_put_contents($contactsFile, json_encode(array_values($contacts), JSON_PRETTY_PRINT)) !== false) {
            header('Location: index.php');
            exit;
        }
        $message = 'Failed to save contact.';
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Re-enter Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-2 text-center">Re-enter Contact</h3>
                        <p class="text-muted text-center small mb-4">Keeping ID #<?= htmlspecialchars((string)$targetId) ?> — previous details cleared.</p>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$targetId) ?>">

                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="Enter new name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" placeholder="Enter new phone number" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save New Details</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>