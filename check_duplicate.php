<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

$host = 'sql208.infinityfree.com';
$user = 'if0_39492081';
$pass = 'SikkimDDMA123';
$db = 'if0_39492081_beneficiary_db'; // Replace XXX with your actual DB name

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['exists' => false, 'error' => 'DB connection failed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

$beneficiary_name = $conn->real_escape_string($data['beneficiary_name']);
$year = intval($data['year']);
$family_members = $data['family_members'] ?? [];

// Build dynamic SQL
$conditions = [];
$params = [];
$types = "";

// Beneficiary name condition
$conditions[] = "b.beneficiary_name = ?";
$params[] = $beneficiary_name;
$types .= "s";

// Family members
foreach ($family_members as $member) {
    $conditions[] = "fm.family_member_name = ?";
    $params[] = $member;
    $types .= "s";
}

// Final SQL
$sql = "
    SELECT b.id
    FROM beneficiaries b
    LEFT JOIN family_members fm ON b.id = fm.beneficiary_id
    WHERE (" . implode(" OR ", $conditions) . ") AND b.year = ?
";

$params[] = $year;
$types .= "i";

// Prepare statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['exists' => false, 'error' => 'SQL prepare failed']);
    exit;
}

$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

echo json_encode(['exists' => $result->num_rows > 0]);
$conn->close();
