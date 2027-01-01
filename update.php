<?php
session_start();

$contactsFile = __DIR__ . '/contact.json';
$message = '';
$messageType = 'danger';

// Create a CSRF token for this session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Read existing contacts.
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

// Get the contact ID.
$targetId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$targetId || $targetId < 1) {
    header('Location: index.php');
    exit;
}

// Find the contact.
$targetIndex = null;

foreach ($contacts as $i => $contact) {
    if (((int)($contact['id'] ?? 0)) === $targetId) {
        $targetIndex = $i;
        break;
    }
}

if ($targetIndex === null) {
    header('Location: index.php');
    exit;
}

// Keep the existing details for the editing form.
$contact = $contacts[$targetIndex];

$name = $contact['name'] ?? '';
$email = $contact['email'] ?? '';
$phone = $contact['phone'] ?? '';

// Process the submitted form.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify the CSRF token.
    if (
        empty($_SESSION['csrf_token']) ||
        empty($_POST['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Security check failed. Please reload the form and try again.');
    }

    // Collect submitted values.
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Validate the submitted values.
    if ($name === '' || $email === '' || $phone === '') {
        $message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $message = 'Please enter a valid phone number.';
    } else {

        // Check for duplicate contacts, excluding this contact.
        $isDuplicate = false;

        foreach ($contacts as $i => $c) {
            if (
                $i !== $targetIndex &&
                ($c['name'] ?? '') === $name &&
                ($c['email'] ?? '') === $email &&
                (string)($c['phone'] ?? '') === $phone
            ) {
                $isDuplicate = true;
                break;
            }
        }

        if ($isDuplicate) {
            $message = 'Another contact with these details already exists.';
        } else {
            // Update the contact while preserving its ID.
            $contacts[$targetIndex] = [
                'id'    => $targetId,
                'name'  => $name,
                'email' => $email,
                'phone' => $phone,
            ];

            // Convert the updated contacts to JSON.
            $json = json_encode($contacts, JSON_PRETTY_PRINT);

            if ($json === false) {
                $message = 'Could not encode contact data.';
            } else {
                // Save the updated contact list.
                $saved = file_put_contents(
                    $contactsFile,
                    $json,
                    LOCK_EX
                );

                if ($saved !== false) {
                    // Store a success message.
                    $_SESSION['flash_message']      = 'Contact updated successfully.';
                    $_SESSION['flash_message_type'] = 'success';

                    // Redirect to the Contacts page.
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
    <title>Update Contact</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Update Contact</h3>
                        <p class="text-muted text-center small">
                            Editing Contact ID #<?= htmlspecialchars((string)$targetId, ENT_QUOTES, 'UTF-8') ?>
                        </p>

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
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control"
                                       id="email" name="email"
                                       value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control"
                                       id="phone" name="phone"
                                       value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                Save Changes
                            </button>
                            <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">
                                Cancel
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>