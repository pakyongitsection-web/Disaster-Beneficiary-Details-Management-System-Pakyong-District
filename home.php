<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disaster Beneficiary Details Management</title>
    <link rel="icon" type="image/x-icon" href="logo.png">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f4f4; }
        header, footer { text-align: center; padding: 20px; background: #002244; color: white; }
        form { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 4px; border: 1px solid #ccc; }
        button { padding: 10px 20px; background: #004080; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #003060; }
        .alert { color: red; font-weight: bold; text-align: center; }
        .success { color: green; font-weight: bold; text-align: center; }
        .logo { max-height: 80px; margin-bottom: 10px; }
        .nav-link { display: block; margin: 20px auto; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
    <header>
        <img src="logo.png" alt="Organization Logo" class="logo">
        <h1>Disaster Beneficiary Details Management System<br>Pakyong District</h1>
    </header>

    <a class="nav-link" href="dashboard.php">View Submitted Applications</a>
    <a class="nav-link" href="logout.php">Logout</a>

    <form id="beneficiaryForm">
        <input type="text" id="beneficiary_name" name="beneficiary_name" placeholder="Beneficiary Name" required>
        <input type="text" name="work_name" placeholder="Name of Work" required>
        <input type="text" name="contact_number" placeholder="Contact Number" pattern="\d{10}" maxlength="10" title="Enter a valid 10-digit phone number" required>
        <input type="text" name="father_name" placeholder="Father's Name" required>
        <input type="text" name="mother_name" placeholder="Mother's Name" required>
        <input type="text" name="wife_name" placeholder="Wife's Name (if applicable)">

        <label for="family_count">Number of Other Family Members:</label>
        <select id="family_count">
            <option value="">Select number</option>
            <option value="0">0</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>

        <div id="familyInputs" style="display: none;"></div>

        <input type="text" name="khasra_number" placeholder="Khasra Number" required>
        <input type="text" name="khatiyan_number" placeholder="Khatiyan Number" required>
        <input type="text" name="revenue_circle" placeholder="Revenue Circle" required>
        <input type="text" name="revenue_block" placeholder="Revenue Block" required>
        <input type="text" name="sanction_ref_no" placeholder="Sanction Intimation Reference Number" required>
        <input type="text" name="ward_name" placeholder="Ward Name" required>
        <input type="text" name="gpu_name" placeholder="GPU Name" required>

        <label for="block_name">Block Name:</label>
        <select id="block_name" name="block_name" required>
            <option value="">Select Block</option>
            <option value="Pakyong">Pakyong</option>
            <option value="Duga">Duga</option>
            <option value="Parakha">Parakha</option>
            <option value="Regu">Regu</option>
            <option value="Rhenock">Rhenock</option>
            <option value="Namcheybung">Namcheybung</option>
        </select>

        <label for="constituency">Constituency:</label>
        <select id="constituency" name="constituency" required>
            <option value="">Select Constituency</option>
            <option value="18 - West Pendam">18 - West Pendam</option>
            <option value="19 - Rhenock">19 - Rhenock</option>
            <option value="20 - Chujachen">20 - Chujachen</option>
            <option value="21 - Gnathang-Machong">21 - Gnathang-Machong</option>
            <option value="22 - Namcheybung">22 - Namcheybung</option>
        </select>

        <input type="text" id="year" name="year" placeholder="Year" required>

        <label for="fund_category">Fund Allotted Category:</label>
        <select id="fund_category" name="fund_category" required>
            <option value="">Select Category</option>
            <option value="SLRC">SLRC</option>
            <option value="DLRC">DLRC</option>
            <option value="Ex-Gratia">Ex-Gratia</option>
        </select>

        <input type="number" name="fund_amount" placeholder="Fund Amount (in ₹)" required>

        <button type="submit">Submit</button>
    </form>

    <div id="alertBox"></div>

    <footer>
        Developed by IT Section DAC Pakyong Version 1.0
    </footer>

    <script>
        const form = document.getElementById('beneficiaryForm');
        const alertBox = document.getElementById('alertBox');
        const familyCount = document.getElementById('family_count');
        const familyInputs = document.getElementById('familyInputs');

        familyCount.addEventListener('change', () => {
            const count = parseInt(familyCount.value);
            familyInputs.innerHTML = '';
            if (count > 0) {
                familyInputs.style.display = 'block';
                for (let i = 1; i <= count; i++) {
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.name = 'family_member_name[]';
                    input.placeholder = `Family Member ${i} Name`;
                    input.required = true;
                    familyInputs.appendChild(input);
                }
            } else {
                familyInputs.style.display = 'none';
            }
        });

        async function checkDuplicate(beneficiary, members, year) {
            const res = await fetch('check_duplicate.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    beneficiary_name: beneficiary,
                    family_members: members,
                    year: year
                })
            });
            const result = await res.json();
            return result.exists;
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();

            const data = {
                beneficiary_name: form.beneficiary_name.value.trim(),
                work_name: form.work_name.value.trim(),
                contact_number: form.contact_number.value.trim(),
                father_name: form.father_name.value.trim(),
                mother_name: form.mother_name.value.trim(),
                wife_name: form.wife_name.value.trim(),
                khasra_number: form.khasra_number.value.trim(),
                khatiyan_number: form.khatiyan_number.value.trim(),
                revenue_circle: form.revenue_circle.value.trim(),
                revenue_block: form.revenue_block.value.trim(),
                sanction_ref_no: form.sanction_ref_no.value.trim(),
                ward_name: form.ward_name.value.trim(),
                gpu_name: form.gpu_name.value.trim(),
                block_name: form.block_name.value,
                constituency: form.constituency.value,
                year: form.year.value.trim(),
                fund_category: form.fund_category.value,
                fund_amount: parseInt(form.fund_amount.value),
                family_member_name: Array.from(document.querySelectorAll('input[name="family_member_name[]"]')).map(input => input.value.trim())
            };

            if (!/^\d{10}$/.test(data.contact_number)) {
                alertBox.textContent = 'Please enter a valid 10-digit contact number.';
                alertBox.classList.remove('success');
                alertBox.classList.add('alert');
                return;
            }

            const isDuplicate = await checkDuplicate(data.beneficiary_name, data.family_member_name, data.year);
            if (isDuplicate) {
                alertBox.textContent = 'Duplicate entry: beneficiary or a family member already applied this year.';
                alertBox.classList.remove('success');
                alertBox.classList.add('alert');
                return;
            }

            const res = await fetch('submit.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });

            const result = await res.json();
            alertBox.textContent = result.message;
            alertBox.classList.remove('alert', 'success');
            alertBox.classList.add(result.status === 'success' ? 'success' : 'alert');

            if (result.status === 'success') {
                form.reset();
                familyInputs.innerHTML = '';
            }
        });
    </script>
</body>
</html>
