<?php
include 'config.dp.php';

header('Content-Type: application/json');

$query = "SELECT * FROM toppings";
$result = $pdo->query($query);

$toppings = [];
if ($result->rowCount() > 0) {
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        $toppings[] = $row;
    }
}

echo json_encode($toppings);
