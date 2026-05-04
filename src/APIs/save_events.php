<?php
header('Content-Type: application/json');
require_once "../Database.php";

$title = $_POST['title'] ?? '';
$date  = $_POST['date'] ?? '';

if (empty($title) || empty($date)) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing fields"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO calendar_events (title, start_date) VALUES (?, ?)");
$stmt->bind_param("ss", $title, $date);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}

exit;
?>