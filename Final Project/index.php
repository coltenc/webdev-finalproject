<?php
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';

try {
    $stmt = $dns->prepare("SELECT e.id, e.title, e.event_date, e.location, e.description, e.visitormax, COUNT(r.id) AS visitor_count FROM events e 
    LEFT JOIN registrations r ON e.id = r.event_id WHERE DATE(e.event_date) = CURDATE() 
    GROUP BY e.id, e.title, e.event_date, e.location, e.description, e.visitormax ORDER BY e.event_date ASC, e.id ASC");
    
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
    <title>Home</title>
</head>
<body>
    <h1>Today's Events</h1>

        <?php if (!empty($error)): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php elseif (empty($events)): ?>
            <p>No events scheduled for today.</p>
        <?php else: ?>
            <div id="eventstable">
                <?php foreach ($events as $event): ?>
                    <?php
                    $visitorCount = (int) $event['visitor_count'];
                    $visitorMax = (int) $event['visitormax'];
                    $isFull = $visitorCount >= $visitorMax;
                    ?>
                    <div id="eventcard">
                        <h2><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><strong>Date:</strong> <?= htmlspecialchars($event['event_date'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($event['location'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Visitor count: </strong><?= $visitorCount ?></p>
                        <p><strong>Max Visitors: </strong><?= $visitorMax ?></p>

                        <?php if (!$isFull): ?>
                            <a href="register.php?event_id=<?= urlencode((string) $event['id']) ?>">
                                <button type="button">Register</button>
                            </a>
                        <?php else: ?>
                            <p>Event full</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
</body>
</html>
