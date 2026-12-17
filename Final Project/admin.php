<?php
$logins = 0;

session_start();
require 'include/nav.php';
require_once __DIR__ . '/../../config/db.php';


if(empty($_SESSION['admin_id'])){
    header('Location: login.php');
} else{
    $logins++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Admin</title>
</head>
<body>
    <?php echo $logins; ?>

    <a href="addevent.php"><button>Add event</button></a>
    <a href="editevent.php"><button>Edit event</button></a>
</body>
</html>