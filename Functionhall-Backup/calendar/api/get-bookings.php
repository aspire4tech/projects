<?php
header('Content-Type: application/json');
require_once '../db/config.php';

$sql = "SELECT date, morning, evening FROM bookings";
$result = $conn->query($sql);

$bookings = [];
while ($row = $result->fetch_assoc()) {
  $bookings[$row['date']] = [
    'morning' => $row['morning'],
    'evening' => $row['evening']
  ];
}

echo json_encode($bookings);
$conn->close();
?>
