<?php
$username = "root";
$password = "";
$servername = "localhost";
$dbname = "event_planner";

$dns = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

try{
    $dns->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}