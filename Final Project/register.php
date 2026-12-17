<?php
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';

$error = '';
$success = '';

$eventId = $_SERVER['REQUEST_METHOD'] === 'POST' ? (int) ($_POST['event_id'] ?? 0) : (int) ($_GET['event_id'] ?? 0);

$visitorName = trim($_POST['visitor'] ?? '');
$email = trim($_POST['email'] ?? '');

$eventTitle = '';
if ($eventId > 0) {
    try {
        $eventStmt = $dns->prepare("SELECT title FROM events WHERE id = :id");
        $eventStmt->execute([':id' => $eventId]);
        $eventTitle = (string) ($eventStmt->fetchColumn() ?: '');
    } catch (PDOException $e) {
        $error = 'Could not load event details.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    if ($eventId <= 0 || $eventTitle === '') {
        $error = 'Please select a valid event.';
    } elseif ($visitorName === '') {
        $error = 'Please enter your name.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            $registeredAt = date('Y-m-d H:i:s');
            $insertStmt = $dns->prepare(
                "INSERT INTO registrations (event_id, name, email, registered_at) VALUES (:event_id, :name, :email, :registered_at)"
            );
            $insertStmt->execute([ ':event_id'=> $eventId, ':name'=> $visitorName, ':email'=> $email, ':registered_at' => $registeredAt,
            ]);

            $success = 'You have been registered for ' . $eventTitle . '!';
            $visitorName = '';
            $email = '';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Could not complete your registration: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Register</title>
</head>
<body>
    <?php if ($eventTitle !== ''): ?>
        <h2>Register for <?= htmlspecialchars($eventTitle, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php else: ?>
        <h2>Register</h2>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="event_id" value="<?= htmlspecialchars((string) $eventId, ENT_QUOTES, 'UTF-8') ?>">

        <label for="visitor">Name:</label>
        <input id="visitor" type="text" name="visitor" value="<?= htmlspecialchars($visitorName, ENT_QUOTES, 'UTF-8') ?>"><br>

        <label for="email">Email:</label>
        <input id="email" type="text" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"><br>

        <input type="submit" value="Register">
    </form>

    <?php if ($success !== ''): ?>
        <div id="successbox">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div id="errorbox">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>
</body>
</html>
