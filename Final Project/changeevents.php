<?php
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';

$error = '';$event = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {$postId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $title = trim($_POST['title'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $maxVisitorsRaw = trim($_POST['visitormax'] ?? '');
    $maxVisitors = filter_var($maxVisitorsRaw, FILTER_VALIDATE_INT);

    if (!$postId) {$error = 'Invalid event ID.';
    } elseif ($title === '' || $eventDate === '' || $location === '') {$error = 'Title, date, and location are required.';
    } elseif ($maxVisitorsRaw === '' || $maxVisitors === false || $maxVisitors < 1) {$error = 'Max visitors must be a whole number of at least 1.';
    } else {
        try {
            $stmt =$dns->prepare("UPDATE events SET title = :title, event_date = :event_date, location = :location, description = :description, visitormax = :visitormax WHERE id = :id");
            
            $stmt->execute([':title' => $title, ':event_date' => $eventDate, ':location' => $location, ':description' => $description !== '' ?$description : null, ':visitormax' => $maxVisitors, ':id' => $postId,]);

            header('Location: editevent.php?updated=1');
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Could not update the event: ' .$e->getMessage();
        }
    }
}

$eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$eventId) {
    if ($error === '') {$error = 'Invalid or missing event ID.';
    }
} else {
    try {
        $stmt =$dns->prepare("SELECT id, title, event_date, location, description, visitormax FROM events WHERE id = :id");

        $stmt->execute([':id' =>$eventId]);
        $event =$stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event && $error === '') {$error = 'Event not found.';
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        if ($error === '') {
            $error = 'Could not load the event: ' .$e->getMessage();
        }
    }
}

$dateInputValue = '';
if ($event && !empty($event['event_date'])) {
    $dateInputValue = substr((string)$event['event_date'], 0, 10);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Change Event</title>
</head>
<body>
    <h2>Change Event</h2>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($event): ?>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">

            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="event_date">Date</label>
            <input type="date" id="event_date" name="event_date" value="<?= htmlspecialchars($dateInputValue, ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="location">Location</label>
            <input type="text" id="location" name="location" value="<?= htmlspecialchars($event['location'], ENT_QUOTES, 'UTF-8') ?>" required><br>

            <label for="description">Description</label>
            <textarea id="description" name="description"><?= htmlspecialchars($event['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea><br>

            <label for="visitormax">Max Visitors</label>
            <input type="number" id="visitormax" name="visitormax" min="1" step="1" value="<?= htmlspecialchars((string) ($event['visitormax'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required><br>

            <button type="submit">Save Changes</button>
        </form>
    <?php endif; ?>
</body>
</html>
