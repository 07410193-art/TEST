<?php
header('Content-Type: application/json');
require_once "../Database.php";

$result = $conn->query("SELECT * FROM calendar_events");

$events = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $events[] = [
            "id" => $row['id'],
            "title" => $row['title'],
            "start" => $row['start_date']
        ];
    }
}

echo json_encode($events);
exit;
?>