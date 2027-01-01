<?php
session_start();
$contactsFile = __DIR__ . '/contact.json';

// Create a CSRF token for this session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Retrieve a message from the previous operation.
$message = $_SESSION['flash_message'] ?? '';
$messageType = $_SESSION['flash_message_type'] ?? 'info';

// Clear the message after retrieving it.
unset($_SESSION['flash_message'], $_SESSION['flash_message_type']);

// Allow only recognised Bootstrap alert types.
$allowedTypes = ['success', 'danger', 'warning', 'info'];

if (!in_array($messageType, $allowedTypes, true)) {
    $messageType = 'info';
}

// Read contacts from the JSON file.
if (is_file($contactsFile)) {
    $json = file_get_contents($contactsFile);
    $contacts = json_decode($json, true);

    if (!is_array($contacts) || json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(500);
        exit('The contacts file contains invalid JSON. No changes were made.');
    }
} else {
    $contacts = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contacts</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="card-title mb-0">Contacts</h3>

                    <a href="create.php" class="btn btn-primary btn-sm">
                        Create new
                    </a>
                </div>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?= htmlspecialchars($messageType, ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($contacts)): ?>

                    <p class="text-muted text-center mb-0">
                        No contacts yet
                    </p>

                <?php else: ?>

                    <ul class="list-group list-group-flush">

                        <?php foreach ($contacts as $c): ?>

                            <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 px-0">

                                <div>
                                    <div class="fw-semibold">

                                        <?= htmlspecialchars($c['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>

                                        <span class="text-muted small">
                                            #<?= htmlspecialchars((string)($c['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                        </span>

                                    </div>

                                    <div class="text-muted small">
                                        <?= htmlspecialchars($c['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        &middot;
                                        <?= htmlspecialchars($c['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                        </div>
                        <div class="d-flex gap-2">

    <!-- Update contact -->
    <a href="update.php?id=<?= urlencode((string)$c['id']) ?>"
       class="btn btn-outline-primary btn-sm">
        Update
    </a>

    <!-- Delete contact -->
    <form action="delete.php" method="POST" class="m-0">

        <input type="hidden" name="id"
               value="<?= htmlspecialchars((string)$c['id'], ENT_QUOTES, 'UTF-8') ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <button type="submit"
                class="btn btn-outline-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this contact?');">
            Delete
        </button>

    </form>

</div>

</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

</div>
</div>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>