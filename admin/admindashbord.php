<?php include('../component/sidebar.php'); ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Cafee58</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body { 
      background: linear-gradient(135deg, #f9fafc, #eef2f7); 
      font-family: "Segoe UI", sans-serif; 
      color: #2d3436;
    }
    h2 { font-weight: 700; color: #2c3e50; margin-bottom: 25px; }
    .container-fluid { padding: 25px 40px; padding-left: calc(250px + 20px); }

    .summary-card { 
      border-radius: 20px; padding: 25px 20px; background: #fff; 
      box-shadow: 0 8px 25px rgba(0,0,0,0.08); text-align: center; 
      margin: 10px 5px; transition: transform 0.25s ease, box-shadow 0.25s ease; 
    }
    .summary-card:hover { transform: translateY(-6px); box-shadow: 0 12px 28px rgba(0,0,0,0.15); }
    .summary-card i { font-size: 2.6rem; margin-bottom: 12px; }
    .summary-card h4 { font-weight: 700; font-size: 1.8rem; margin-bottom: 5px; }

    .filter-box { background: #fff; border-radius: 15px; padding: 20px; margin-bottom: 25px; box-shadow: 0 5px 18px rgba(0,0,0,0.07); }
    .filter-box input { border-radius: 30px; border: 1px solid #dee2e6; padding: 8px 15px; }

    .chart-card { border-radius: 20px; background: #fff; margin-bottom: 30px; padding: 20px; box-shadow: 0 8px 20px rgba(0,0,0,0.06); }

    .accordion-button { font-weight: 600; }
    .accordion-button:not(.collapsed) { background: linear-gradient(90deg, #0d6efd, #6610f2); color: #fff; }
    .accordion-body { padding: 20px; background: #fdfdfd; border-radius: 12px; }
    .table thead { background: linear-gradient(90deg, #212529, #495057); color: #fff; }
    .table-hover tbody tr:hover { background: rgba(13,110,253,0.07); }

    /* 📄 Print Style */
    @media print {
      body { background: #fff !important; }
      .filter-box, .btn, .accordion-button, .sidebar { display: none !important; }
      .container-fluid { padding: 10px !important; }
      h2 { font-size: 22px; text-align: center; margin-bottom: 15px; }
      .chart-card, .summary-card, .table, #deliveryStats { box-shadow: none !important; border: 1px solid #ccc !important; }
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <h2 class="text-center mb-4">📊 Dashboard Admin Cafee58</h2>

  <!-- ฟิลเตอร์ -->
  <div class="filter-box">
    <div class="row g-3">
      <div class="col-md-3">
        <label class="form-label fw-semibold">เลือกวัน</label>
        <input type="date" id="filterDate" class="form-control shadow-sm">
      </div>
      <div class="col-md-3">
        <label class="form-label fw-semibold">เลือกเดือน</label>
        <input type="month" id="filterMonth" class="form-control shadow-sm">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100 shadow-sm fw-bold" onclick="setMode('day')">
          <i class="bi bi-calendar-day"></i> ดูรายวัน
        </button>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-success w-100 shadow-sm fw-bold" onclick="setMode('month')">
          <i class="bi bi-calendar3"></i> ดูรายเดือน
        </button>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-dark w-100 shadow-sm fw-bold" onclick="printDashboard()">
          <i class="bi bi-printer"></i> ปริ้นรายงาน
        </button>
      </div>
    </div>
  </div>

  <!-- Summary Cards -->
  <div class="row g-3 text-center mb-4">
    <div class="col-md-6">
      <div class="summary-card text-info">
        <i class="bi bi-card-list"></i>
        <h4 id="totalOrders">0</h4>
        <p id="labelOrders">จำนวนออเดอร์</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="summary-card text-success">
        <i class="bi bi-cash-coin"></i>
        <h4 id="totalRevenue">฿0</h4>
        <p id="labelRevenue">ยอดรวม</p>
      </div>
    </div>
  </div>

  <!-- กราฟ -->
  <div class="card chart-card border-0">
    <div class="card-body">
      <h5><i class="bi bi-graph-up"></i> กราฟยอดขาย</h5>
      <canvas id="salesChart" height="70"></canvas>
    </div>
  </div>

  <!-- Delivery Stats -->
  <div class="card chart-card border-0">
    <div class="card-body">
      <h5><i class="bi bi-truck"></i> การจัดส่ง</h5>
      <ul class="list-group" id="deliveryStats">
        <li class="list-group-item text-center">⏳ กำลังโหลด...</li>
      </ul>
    </div>
  </div>

  <!-- ตาราง -->
  <div class="accordion" id="dashboardAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingSales">
        <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSales" aria-expanded="true" aria-controls="collapseSales">
          📋 รายการขายทั้งหมด
        </button>
      </h2>
      <div id="collapseSales" class="accordion-collapse collapse show" aria-labelledby="headingSales">
        <div class="accordion-body">
          <div class="table-responsive">
            <table class="table table-hover align-middle shadow-sm rounded">
              <thead>
                <tr>
                  <th>รหัส</th>
                  <th>สินค้า/ออเดอร์</th>
                  <th>ราคา</th>
                  <th>ช่องทาง</th>
                  <th>วันที่</th>
                </tr>
              </thead>
              <tbody id="salesTable">
                <tr><td colspan="5" class="text-center">⏳ กำลังโหลด...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let salesChart = null;
let mode = "day";

function setMode(m) {
  mode = m;
  loadSales();
}

function printDashboard() {
  window.print();
}

async function loadSales() {
  let url = "http://localhost/cafeev2/api/sales-summary.php";
  if (mode === "day") {
    let date = document.getElementById("filterDate").value || new Date().toISOString().split("T")[0];
    url += `?date=${date}`;
    document.getElementById("labelOrders").innerText = "จำนวนออเดอร์ของวัน";
    document.getElementById("labelRevenue").innerText = "ยอดรวมของวัน";
  } else {
    let month = document.getElementById("filterMonth").value || new Date().toISOString().slice(0,7);
    url += `?month=${month}`;
    document.getElementById("labelOrders").innerText = "จำนวนออเดอร์ของเดือน";
    document.getElementById("labelRevenue").innerText = "ยอดรวมของเดือน";
  }

  let tbody = document.getElementById("salesTable");
  tbody.innerHTML = `<tr><td colspan="5" class="text-center">⏳ กำลังโหลด...</td></tr>`;
  document.getElementById("deliveryStats").innerHTML = `<li class="list-group-item text-center">⏳ กำลังโหลด...</li>`;

  try {
    let res = await fetch(url);
    let data = await res.json();

    document.getElementById("totalOrders").innerText = data.summary?.total_orders ?? 0;
    document.getElementById("totalRevenue").innerText = "฿" + (data.summary?.total_revenue ?? 0);

    // ---- ตารางออเดอร์ ----
    tbody.innerHTML = "";
    if (!data.orders || data.orders.length === 0) {
      tbody.innerHTML = `<tr><td colspan="5" class="text-center">❌ ไม่มีข้อมูล</td></tr>`;
    } else {
      data.orders.forEach(o => {
        let showTime;
        if (mode === "day") {
          showTime = o.created_at.split(" ")[1].substring(0,5); // เวลา HH:MM
        } else {
          showTime = o.created_at.split(" ")[0]; // แสดงเฉพาะวันที่
        }
        tbody.innerHTML += `<tr>
          <td>${o.id}</td>
          <td>${o.products ?? '-'}</td>
          <td>฿${o.total}</td>
          <td>${o.delivery_method}</td>
          <td>${showTime}</td>
        </tr>`;
      });
    }

    // ---- Delivery Stats ----
    let deliveryBox = document.getElementById("deliveryStats");
    deliveryBox.innerHTML = "";
    if (!data.delivery || data.delivery.length === 0) {
      deliveryBox.innerHTML = `<li class="list-group-item text-center">❌ ไม่มีข้อมูล</li>`;
    } else {
      let totalDelivery = data.delivery.reduce((sum, d) => sum + parseInt(d.count), 0);
      deliveryBox.innerHTML += `<li class="list-group-item fw-bold bg-light">รวมทั้งหมด: ${totalDelivery} รายการ</li>`;
      data.delivery.forEach(d => {
        deliveryBox.innerHTML += `<li class="list-group-item">${d.delivery_method} : ${d.count} รายการ</li>`;
      });
    }

    // ---- กราฟ ----
    let labels = [];
    let revenues = [];
    if (data.orders && data.orders.length > 0) {
      labels = mode === "day" 
        ? data.orders.map(o => o.created_at.split(" ")[1].substring(0,5))
        : data.orders.map(o => o.created_at.split(" ")[0]);
      revenues = data.orders.map(o => o.total);
    }

    if (salesChart) salesChart.destroy();
    salesChart = new Chart(document.getElementById("salesChart"), {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: "ยอดขาย (฿)",
          data: revenues,
          borderColor: "#0d6efd",
          backgroundColor: "rgba(13,110,253,0.15)",
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: "#0d6efd"
        }]
      },
      options: { 
        responsive: true, 
        plugins: { legend: { display: false } }
      }
    });

  } catch (err) {
    console.error(err);
    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger">⚠️ โหลดข้อมูลล้มเหลว</td></tr>`;
    document.getElementById("deliveryStats").innerHTML = `<li class="list-group-item text-danger text-center">⚠️ โหลดข้อมูลล้มเหลว</li>`;
  }
}
loadSales();
</script>
</body>
</html>
