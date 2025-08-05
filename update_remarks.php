<?php
header('Content-Type: application/json');

$host = 'sql208.infinityfree.com';
$db = 'if0_39492081_beneficiary_db';
$user = 'if0_39492081';
$pass = 'SikkimDDMA123';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "DB connection failed"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'];
$remarks = $conn->real_escape_string($data['remarks']);

$sql = "UPDATE beneficiaries SET remarks='$remarks' WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$conn->close();
