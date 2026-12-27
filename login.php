<?php
session_start();

$contactsFile = 'contact.json';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim((string)filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $phone = trim((string)filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT));
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($name === '' || $phone === '' || $email === false || $email === null) {
        $message = 'Invalid input.';
    } else {
        $contacts = file_exists($contactsFile)
            ? (json_decode(file_get_contents($contactsFile), true) ?: [])
            : [];

        $matchedId = null;
        foreach ($contacts as $c) {
            if (
                ($c['name'] ?? '') === $name &&
                ($c['email'] ?? '') === $email &&
                (string)($c['phone'] ?? '') === (string)$phone
            ) {
                $matchedId = $c['id'] ?? null;
                break;
            }
        }

        if ($matchedId !== null) {
            $_SESSION['user_id'] = $matchedId;
            header('Location: index.php');
            exit;
        }

        $message = 'No matching contact found.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Login</h3>

                        <?php if ($message !== ''): ?>
                            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Login</button>
                      
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>