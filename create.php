<?php
session_start();

$contactsFile = __DIR__ . '/contact.json';
$message      = '';
$messageType  = 'danger';
$name         = '';
$email        = '';
$phone        = '';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        empty($_SESSION['csrf_token']) ||
        empty($_POST['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Security check failed. Please try again.');
    }

    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($name === '' || $email === '' || $phone === '') {
        $message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $message = 'Please enter a valid phone number.';
    } else {
        if (is_file($contactsFile)) {
            $json = file_get_contents($contactsFile);
            if ($json === false) {
                http_response_code(500);
                exit('Could not read the contacts file.');
            }

            $contacts = json_decode($json, true);
            if (!is_array($contacts) || json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(500);
                exit('The contacts file contains invalid JSON. No changes were made.');
            }
        } else {
            $contacts = [];
        }

        $isDuplicate = false;
        $existingId  = null;

        foreach ($contacts as $c) {
            if (
                ($c['name'] ?? '') === $name &&
                ($c['email'] ?? '') === $email &&
                (string)($c['phone'] ?? '') === $phone
            ) {
                $isDuplicate = true;
                $existingId  = $c['id'] ?? null;
                break;
            }
        }

        if ($isDuplicate) {
            $message = $existingId !== null
                ? "Contact already exists. ID: #{$existingId}"
                : 'Contact already exists.';
        } else {
            do {
                $newId    = random_int(100000, 200000);
                $idExists = false;
                foreach ($contacts as $c) {
                    if (((int)($c['id'] ?? 0)) === $newId) {
                        $idExists = true;
                        break;
                    }
                }
            } while ($idExists);

            $contacts[] = [
                'id'    => $newId,
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
            ];

            $json = json_encode($contacts, JSON_PRETTY_PRINT);
            if ($json === false) {
                $message = 'Could not encode contact data.';
            } else {
                $saved = file_put_contents($contactsFile, $json, LOCK_EX);
                if ($saved !== false) {
                    $_SESSION['flash_message']      = "Contact created successfully. ID: #{$newId}";
                    $_SESSION['flash_message_type'] = 'success';
                    header('Location: index.php');
                    exit;
                } else {
                    $message = 'Failed to save contact. Please check file permissions.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">
                            Create New Contact
                        </h3>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <input type="hidden" name="csrf_token"
                                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control"
                                       id="name" name="name"
                                       value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                                       placeholder="Enter your name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control"
                                       id="email" name="email"
                                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                       placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control"
                                       id="phone" name="phone"
                                       value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
                                       placeholder="Enter your phone number" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                Create Contact
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">
                            Back to contacts
                        </a>
                        </form>
                        </div>
                        </div>
                        </div>
                        </div>
                        </div>
                        </body>
                        </html>