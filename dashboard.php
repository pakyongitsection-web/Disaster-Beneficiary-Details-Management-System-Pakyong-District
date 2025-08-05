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
  <title>Submitted Beneficiaries - Dashboard</title>
  <link rel="icon" type="image/x-icon" href="logo.png">
  <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 17px;
        background: #f4f6f8;
        padding: 20px;
        color: #2c3e50;
    }

    header, footer {
      text-align: center;
      padding: 20px;
      background-color: #002244;
      color: white;
    }

    .filters {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      margin-top: 20px;
    }

    .filters select {
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
      background-color: #fff;
    }

    .record-card {
      background: white;
      margin: 20px 0;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .record-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }

    .record-header {
      font-weight: bold;
      font-size: 1.4em;
      background-color: #fbe9e7;
      color: #bf360c;
      padding: 10px 14px;
      border-left: 6px solid #e64a19;
      margin-bottom: 12px;
    }

    .record-field {
      margin: 10px 0;
      font-size: 18px;
    }

    .record-label {
        font-weight: 700;
        color: #2b2b2b;
    }

    .record-value {
      padding: 4px 10px;
      display: inline-block;
      margin-left: 6px;
      font-weight: 500;
    }

    .value-blue { background-color: #e3f2fd; color: #0d47a1; }
    .value-green { background-color: #e8f5e9; color: #2e7d32; }
    .value-orange { background-color: #fff3e0; color: #ef6c00; }
    .value-purple { background-color: #ede7f6; color: #5e35b1; }

    .remarks { margin-top: 14px; }

    .save-btn {
      padding: 6px 14px;
      margin-left: 8px;
      background-color: #1e88e5;
      color: white;
      border: none;
      cursor: pointer;
      border-radius: 4px;
      font-size: 14px;
    }

    .save-btn:hover {
      background-color: #1565c0;
    }
  </style>
</head>
<body>
  <header>
    <h1>Disaster Beneficiary Dashboard - Pakyong District</h1>
  </header>

  <a class="back-link" href="home.php">⬅ Back to Submission Form</a>

  <h2>Submitted Applications</h2>

  <div class="filters">
    <select id="filterYear"><option value="">Filter by Year</option></select>
    <select id="filterGPU"><option value="">Filter by GPU</option></select>
    <select id="filterBlock"><option value="">Filter by Block</option></select>
    <select id="filterKhasra"><option value="">Filter by Khasra No</option></select>
    <select id="filterKhatiyan"><option value="">Filter by Khatiyan No</option></select>
    <select id="filterFund"><option value="">Filter by Fund Category</option></select>
    <select id="filterCircle"><option value="">Filter by Revenue Circle</option></select>
    <select id="filterRevBlock"><option value="">Filter by Revenue Block</option></select>
    <select id="filterConstituency"><option value="">Filter by Constituency</option></select>
  </div>

  <div id="recordContainer"></div>

  <footer>
    Developed by IT Section DAC Pakyong Version 1.0
  </footer>

  <script>
    let allData = [];

    async function loadData() {
      const res = await fetch('fetch_records.php');
      allData = await res.json();
      populateFilters();
      displayData(allData);
    }

    function populateFilters() {
      const yearSet = new Set(), gpuSet = new Set(), blockSet = new Set(), khasraSet = new Set(), khatiyanSet = new Set();
      const fundSet = new Set(), circleSet = new Set(), revBlockSet = new Set(), constSet = new Set();

      allData.forEach(row => {
        yearSet.add(row.year);
        gpuSet.add(row.gpu_name);
        blockSet.add(row.block_name);
        khasraSet.add(row.khasra_number);
        khatiyanSet.add(row.khatiyan_number);
        fundSet.add(row.fund_category);
        circleSet.add(row.revenue_circle);
        revBlockSet.add(row.revenue_block);
        constSet.add(row.constituency);
      });

      populateSelect('filterYear', yearSet);
      populateSelect('filterGPU', gpuSet);
      populateSelect('filterBlock', blockSet);
      populateSelect('filterKhasra', khasraSet);
      populateSelect('filterKhatiyan', khatiyanSet);
      populateSelect('filterFund', fundSet);
      populateSelect('filterCircle', circleSet);
      populateSelect('filterRevBlock', revBlockSet);
      populateSelect('filterConstituency', constSet);
    }

    function populateSelect(id, set) {
      const select = document.getElementById(id);
      Array.from(set).sort().forEach(val => {
        const opt = document.createElement('option');
        opt.value = val;
        opt.textContent = val;
        select.appendChild(opt);
      });
    }

    function displayData(data) {
      const container = document.getElementById('recordContainer');
      container.innerHTML = '';

      data.forEach(row => {
        const card = document.createElement('div');
        card.className = 'record-card';

        const memberList = row.family_members?.join(', ') || '-';
        const remarksText = document.createElement('div');
        remarksText.className = 'record-field';
        remarksText.innerHTML = `<span class="record-label">Saved Remarks:</span> <span class="record-value value-purple">${row.remarks || ''}</span>`;

        const remarksInput = document.createElement('input');
        remarksInput.type = 'text';
        remarksInput.value = row.remarks || '';
        remarksInput.placeholder = 'Add remarks';

        const saveBtn = document.createElement('button');
        saveBtn.textContent = 'Save';
        saveBtn.className = 'save-btn';
        saveBtn.onclick = async () => {
          await fetch('update_remarks.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: row.id, remarks: remarksInput.value })
          });
          remarksText.innerHTML = `<span class="record-label">Saved Remarks:</span> <span class="record-value value-purple">${remarksInput.value}</span>`;
        };

        card.innerHTML = `
          <div class="record-header">
            <span class="record-label">Beneficiary:</span>
            <span class="record-value"><strong>${row.beneficiary_name}</strong></span> -
            <span class="record-label">Work:</span>
            <span class="record-value"><strong>${row.work_name}</strong></span>
          </div>

          <div style="background-color:#e3f2fd; padding: 12px; border-radius: 8px; margin: 12px 0;">
            <div class="record-field"><span class="record-label">Contact Number:</span> <span class="record-value value-blue">${row.contact_number}</span></div>
            <div class="record-field"><span class="record-label">Father:</span> <span class="record-value value-blue">${row.father_name}</span></div>
            <div class="record-field"><span class="record-label">Mother:</span> <span class="record-value value-blue">${row.mother_name}</span></div>
            <div class="record-field"><span class="record-label">Wife:</span> <span class="record-value value-blue">${row.wife_name}</span></div>
            <div class="record-field"><span class="record-label">Family Members:</span> <span class="record-value value-blue">${memberList}</span></div>
          </div>

          <div style="background-color:#e8f5e9; padding: 12px; border-radius: 8px; margin: 12px 0;">
            <div class="record-field"><span class="record-label">Khasra Number:</span> <span class="record-value value-green">${row.khasra_number}</span></div>
            <div class="record-field"><span class="record-label">Khatiyan Number:</span> <span class="record-value value-green">${row.khatiyan_number}</span></div>
            <div class="record-field"><span class="record-label">Revenue Circle:</span> <span class="record-value value-green">${row.revenue_circle}</span></div>
            <div class="record-field"><span class="record-label">Revenue Block:</span> <span class="record-value value-green">${row.revenue_block}</span></div>
            <div class="record-field"><span class="record-label">Sanction Ref No:</span> <span class="record-value value-green">${row.sanction_ref_no}</span></div>
            <div class="record-field"><span class="record-label">Ward Name:</span> <span class="record-value value-green">${row.ward_name}</span></div>
            <div class="record-field"><span class="record-label">GPU Name:</span> <span class="record-value value-green">${row.gpu_name}</span></div>
            <div class="record-field"><span class="record-label">Block Name:</span> <span class="record-value value-green">${row.block_name}</span></div>
            <div class="record-field"><span class="record-label">Constituency:</span> <span class="record-value value-green">${row.constituency}</span></div>
          </div>

          <div style="background-color:#fff8e1; padding: 12px; border-radius: 8px; margin: 12px 0;">
            <div class="record-field"><span class="record-label">Year:</span> <span class="record-value value-orange">${row.year}</span></div>
            <div class="record-field"><span class="record-label">Fund:</span> <span class="record-value value-orange">${row.fund_category}</span></div>
            <div class="record-field"><span class="record-label">Fund Amount:</span> <span class="record-value value-orange">₹${row.fund_amount}</span></div>
          </div>
        `;

        card.appendChild(remarksText);
        const remarksBox = document.createElement('div');
        remarksBox.className = 'remarks';
        remarksBox.appendChild(remarksInput);
        remarksBox.appendChild(saveBtn);
        card.appendChild(remarksBox);

        container.appendChild(card);
      });
    }

    function applyFilters() {
      const year = document.getElementById('filterYear').value;
      const gpu = document.getElementById('filterGPU').value;
      const block = document.getElementById('filterBlock').value;
      const khasra = document.getElementById('filterKhasra').value;
      const khatiyan = document.getElementById('filterKhatiyan').value;
      const fund = document.getElementById('filterFund').value;
      const circle = document.getElementById('filterCircle').value;
      const revBlock = document.getElementById('filterRevBlock').value;
      const constituency = document.getElementById('filterConstituency').value;

      const filtered = allData.filter(row => {
        return (!year || row.year == year) &&
               (!gpu || row.gpu_name == gpu) &&
               (!block || row.block_name == block) &&
               (!khasra || row.khasra_number == khasra) &&
               (!khatiyan || row.khatiyan_number == khatiyan) &&
               (!fund || row.fund_category == fund) &&
               (!circle || row.revenue_circle == circle) &&
               (!revBlock || row.revenue_block == revBlock) &&
               (!constituency || row.constituency == constituency);
      });

      displayData(filtered);
    }

    document.querySelectorAll('.filters select').forEach(select => {
      select.addEventListener('change', applyFilters);
    });

    loadData();
  </script>
</body>
</html>
