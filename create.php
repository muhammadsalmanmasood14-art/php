<?php
$uploadsDir = 'uploads/';
$contactsFile = 'contact.json';
$message='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_NUMBER_INT);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
if ($name === '' || $phone === '' || $email === false) {
        $message = 'Invalid input.';
    } else {
    if (!$name || !$email || !$phone) {
        echo "Invalid input.";
        exit;
    }

    $contacts = file_exists($contactsFile)
        ? (json_decode(file_get_contents($contactsFile), true) ?: [])
        : [];

    $isDuplicate = false;
    foreach ($contacts as $c) {
        if (
            ($c['name'] ?? '') === $name &&
            ($c['email'] ?? '') === $email &&
            (string)($c['phone'] ?? '') === (string)$phone
        ) {
            $isDuplicate = true;
            break;
        }
    }

    if ($isDuplicate) {
        echo "Duplicate contact, try again.";
        exit;
    }

    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0777, true);
    }

    $contacts[] = [
        'name'  => $name,
        'email' => $email,
        'phone' => $phone,
        'id'    => random_int(100000, 200000),
    ];

    $saved = file_put_contents(
        $contactsFile,
        json_encode($contacts, JSON_PRETTY_PRINT)
    );

    if ($saved !== false) {
        echo "Contact added: $name ($email, $phone)";
    } else {
        echo "Failed to save contact.";
    }
}
}


?>
<!DOCTYPE! html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title mb-4 text-center">Your Details</h3>

<?php if ($message !== ''): ?>
                div class="alert alert-info"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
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

                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>