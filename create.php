<?php
session_start();
$contactsFile = __DIR__ . '/contact.json';
$message = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Security check failed. Please try again.');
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
        if (is_file($contactsFile)) {
            $json = file_get_contents($contactsFile);
            $contacts = json_decode($json, true);
            if (!is_array($contacts) || json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(500);
                exit('File contains invalid JSON. No changes made.');
            }
        } else {
            $contacts = [];
        }

        $isDuplicate = false;
        $existingId = null;
        foreach ($contacts as $c) {
            if (
                ($c['name'] ?? '') === $name &&
                ($c['email'] ?? '') === $email &&
                (string)($c['phone'] ?? '') === $phone
            ) {
                $isDuplicate = true;
                $existingId = $c['id'] ?? null;
                break;
            }
        }

        if ($isDuplicate) {
            $message = $existingId !== null
                ? "Contact already exists. ID: #{$existingId}"
                : 'Contact already exists.';
        } else {
            $newId = random_int(100000, 200000);
            $contacts[] = [
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
                'id'    => $newId,
            ];

            if (file_put_contents($contactsFile, json_encode($contacts, JSON_PRETTY_PRINT)) !== false) {
                $message = "Contact saved. ID: #{$newId}";
            } else {
                $message = 'Failed to save contact.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .p1 {
            text-align: center;
            padding-top: 16px;
        }
    </style>
</head>
<body class="bg-light">
<a class="btn btn-link" href="index.php" role="button">Back</a>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Your Details</h3>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-info"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($name ?? '', ENT_QUOTES, 'UTF-8') ?>" id="name" name="name" placeholder="Enter your name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>" id="email" name="email" placeholder="name@example.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" value="<?= htmlspecialchars($phone ?? '', ENT_QUOTES, 'UTF-8') ?>" id="phone" name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                            <div class="p1">Already got an id? <a href="login.php">Login</a></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>