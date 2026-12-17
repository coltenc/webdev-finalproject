<?php
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $visitorMaxRaw = trim($_POST['visitormax'] ?? '');

    if ($title === '' || $date === '' || $location === '' || $description === '' || $visitorMaxRaw === '') {
        $error = 'Please fill out all fields.';
    } elseif (!ctype_digit($visitorMaxRaw) || (int)$visitorMaxRaw < 0) {
        $error = 'Max visitors must be a whole number (0 or higher).';
    } else {
        $visitorMax = (int)$visitorMaxRaw;

        $sql = 'INSERT INTO events (title, event_date, location, description, visitormax)
                VALUES (:title, :date, :location, :description, :visitormax)';
        $stmt = $dns->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':date' => $date,
            ':location' => $location,
            ':description' => $description,
            ':visitormax' => $visitorMax,
        ]);
        $success = 'Event added!';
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
    <h2>Register a event</h2>

    <form method="post">
        <label>Title: </label>
        <input type="text" name="title"><br>

        <label>Date: </label>
        <input type="date" name="date"><br>

        <label>Location: </label>
        <input type="text" name="location"><br>

        <label>Description: </label>
        <input type="text" name="description"><br>

        <label>Max Visitors: </label>
        <input type="number" name="visitormax" min="0" step="1"><br>

        <input type="submit">
    </form>

    <?php if ($error != ''): ?>
        <div id="errorbox">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>

    <?php if ($success != ''): ?>
        <div id="sucessbox">
            <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>
</body>
</html>
