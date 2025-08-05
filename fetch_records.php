<?php
header('Content-Type: application/json');

$host = 'sql208.infinityfree.com';
$db = 'if0_39492081_beneficiary_db';
$user = 'if0_39492081';
$pass = 'SikkimDDMA123';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

$query = "
    SELECT 
        b.id, 
        b.beneficiary_name, 
        b.work_name,
        b.contact_number,
        b.father_name,
        b.mother_name,
        b.wife_name,
        b.khasra_number,
        b.khatiyan_number,
        b.revenue_circle,
        b.revenue_block,
        b.sanction_ref_no,
        b.ward_name,
        b.gpu_name,
        b.block_name,
        b.constituency,
        b.year,
        b.fund_category,
        b.fund_amount,
        b.remarks,
        GROUP_CONCAT(fm.family_member_name SEPARATOR '|') as family_members
    FROM beneficiaries b
    LEFT JOIN family_members fm ON b.id = fm.beneficiary_id
    GROUP BY b.id
    ORDER BY b.year DESC, b.id DESC
";

$result = $conn->query($query);
$data = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $row['family_members'] = $row['family_members'] ? explode('|', $row['family_members']) : [];
        $data[] = $row;
    }
}

echo json_encode($data);
$conn->close();
