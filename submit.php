<?php
header('Content-Type: application/json');

$host = 'sql208.infinityfree.com';
$db = 'if0_39492081_beneficiary_db';
$user = 'if0_39492081';
$pass = 'SikkimDDMA123';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed."]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// Extract and sanitize data
$beneficiary_name = $conn->real_escape_string($data['beneficiary_name']);
$work_name = $conn->real_escape_string($data['work_name']);
$contact_number = $conn->real_escape_string($data['contact_number']); // New field
$father_name = $conn->real_escape_string($data['father_name']);
$mother_name = $conn->real_escape_string($data['mother_name']);
$wife_name = $conn->real_escape_string($data['wife_name']);
$khasra_number = $conn->real_escape_string($data['khasra_number']);
$khatiyan_number = $conn->real_escape_string($data['khatiyan_number']);
$revenue_circle = $conn->real_escape_string($data['revenue_circle']);
$revenue_block = $conn->real_escape_string($data['revenue_block']);
$sanction_ref_no = $conn->real_escape_string($data['sanction_ref_no']);
$ward_name = $conn->real_escape_string($data['ward_name']);
$gpu_name = $conn->real_escape_string($data['gpu_name']);
$block_name = $conn->real_escape_string($data['block_name']);
$constituency = $conn->real_escape_string($data['constituency']);
$year = $conn->real_escape_string($data['year']);
$fund_category = $conn->real_escape_string($data['fund_category']);
$fund_amount = (int)$data['fund_amount'];
$family_members = $data['family_member_name'] ?? [];

// Insert into beneficiaries table
$stmt = $conn->prepare("INSERT INTO beneficiaries (
    beneficiary_name, work_name, contact_number, father_name, mother_name, wife_name, khasra_number, khatiyan_number,
    revenue_circle, revenue_block, sanction_ref_no, ward_name, gpu_name, block_name,
    constituency, year, fund_category, fund_amount
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("sssssssssssssssssi", 
    $beneficiary_name, $work_name, $contact_number, $father_name, $mother_name, $wife_name,
    $khasra_number, $khatiyan_number, $revenue_circle, $revenue_block,
    $sanction_ref_no, $ward_name, $gpu_name, $block_name,
    $constituency, $year, $fund_category, $fund_amount
);

if (!$stmt->execute()) {
    echo json_encode(["status" => "error", "message" => "Error inserting beneficiary."]);
    exit;
}

$beneficiary_id = $stmt->insert_id;

// Insert family members
if (!empty($family_members)) {
    $insert_family = $conn->prepare("INSERT INTO family_members (beneficiary_id, family_member_name) VALUES (?, ?)");
    foreach ($family_members as $member) {
        $name = $conn->real_escape_string($member);
        $insert_family->bind_param("is", $beneficiary_id, $name);
        $insert_family->execute();
    }
}

echo json_encode(["status" => "success", "message" => "Beneficiary details submitted successfully."]);
$conn->close();
?>
