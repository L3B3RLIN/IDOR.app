<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "idor_lab_db");

if ($conn->connect_error) {
    die();
}

$invoice_id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM invoices WHERE id = $invoice_id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Not found"]);
}

$conn->close();
?>
