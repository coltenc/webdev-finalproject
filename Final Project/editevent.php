<?php
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';

$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);

    if ($deleteId) {
        try {
            $delStmt = $dns->prepare("DELETE FROM events WHERE id = :id");
            $delStmt->execute([':id' => $deleteId]);
            $message = 'Event deleted.';
        } catch (PDOException $e) {
            $error = 'Could not delete the event.';
        }
    } else {
        $error = 'Invalid event ID.';
    }
}

try {
    $stmt = $dns->prepare("SELECT id, title, event_date, location, description FROM events");
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $events = [];
    $error = 'Could not load today\'s events.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Edit Events</title>
</head>
<body>
    <h2>Edit Events</h2>

    <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif (empty($events)): ?>
        <p>No events scheduled.</p>
    <?php else: ?>
        <div id="eventstable">
            <?php foreach ($events as $event): ?>
                <div class="eventcard">
                    <h2><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date'], ENT_QUOTES, 'UTF-8') ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($event['location'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php if (!empty($event['description'])): ?>
                        <p><?= htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>

                    <a href="changeevents.php?id=<?= (int) $event['id'] ?>">
                        <button type="button">Edit</button>
                    </a>

                    <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Delete this event?');">
                        <input type="hidden" name="delete_id" value="<?= (int) $event['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</body>
</html>
