<?php
session_start();

$loggedInId = $_SESSION['user_id'] ?? null;
$contacts = file_exists('contact.json')
    ? (json_decode(file_get_contents('contact.json'), true) ?: [])
    : [];
$contacts = file_exists('contact.json')
    ? (json_decode(file_get_contents('contact.json'), true) ?: [])
    : [];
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
                            <a href="create.php" class="btn btn-primary btn-sm">Create new</a>
                        </div>
<?php if (empty($contacts)): ?>
                            <p class="text-muted text-center mb-0">No contacts yet.</p>
                     <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($contacts as $c): ?>
                                 <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2 px-0">
                                        <div>
                                            <div class="fw-semibold">
                               <?= htmlspecialchars($c['name']) ?>
                                                <span class="text-muted small">#<?= htmlspecialchars((string)$c['id']) ?></span>
                                            </div>
                                      <div class="text-muted small">
                                                <?= htmlspecialchars($c['email']) ?> &middot; <?= htmlspecialchars($c['phone']) ?>
                                            </div>
                                  </div>
                                  <form action="delete.php" method="POST" class= "m-o">
                                    <input type="hidden" name="id" value= <?=htmlspecialchars((string)$c['id'])?>>
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                </form>
                                                                  <form action="update.php" method="POST" class= "m-o">
                                    <input type="hidden" name="id" value= <?=htmlspecialchars((string)$c['id'])?>>
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>

                                </form>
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