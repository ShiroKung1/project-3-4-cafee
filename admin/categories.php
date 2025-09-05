<?php include("../component/sidebar.php"); ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>จัดการหมวดหมู่ | Cafee58</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      background: #f9fafb;
      font-family: "Prompt", sans-serif;
      margin-left: 240px;
      padding: 90px 15px 30px;
    }
    @media (max-width: 991px) {
      body {
        margin-left: 0; /* ซ่อน sidebar ในจอเล็ก */
        padding: 80px 10px 20px;
      }
    }
    .card {
      border-radius: 18px;
      border: none;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .card h4 {
      font-weight: bold;
      color: #15803d;
    }
    .btn-primary {
      border-radius: 10px;
      font-weight: 500;
      background: linear-gradient(90deg, #16a34a, #22c55e);
      border: none;
    }
    .btn-primary:hover {
      background: linear-gradient(90deg, #15803d, #16a34a);
    }
    .btn-warning, .btn-danger {
      border-radius: 8px;
      font-size: 0.85rem;
      padding: 4px 8px;
    }
    .table thead {
      background: linear-gradient(90deg, #16a34a, #22c55e);
      color: white;
    }
    .badge {
      font-size: 0.95rem;
      padding: 6px 10px;
      border-radius: 10px;
      background: #e2e8f0;
      color: #1e293b;
    }
    .table-row-hover:hover {
      background: #f1f5f9;
      transition: 0.2s;
    }
    /* 📱 ทำให้ตาราง scroll ได้ในมือถือ */
    .table-responsive {
      overflow-x: auto;
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <!-- ฟอร์มเพิ่มหมวดหมู่ -->
    <div class="card p-4 mb-4">
      <h4>➕ เพิ่มหมวดหมู่</h4>
      <form id="categoryForm" class="row g-3">
        <div class="col-12 col-md-8">
          <input type="text" id="category_name" class="form-control" placeholder="เช่น กาแฟ, เครื่องดื่ม, ขนม">
        </div>
        <div class="col-12 col-md-4 text-md-end">
          <button type="submit" class="btn btn-primary w-100">💾 บันทึก</button>
        </div>
      </form>
    </div>

    <!-- ตารางหมวดหมู่ -->
    <div class="card p-4">
      <h4>📋 รายการหมวดหมู่</h4>
      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead>
            <tr>
              <th width="10%">#</th>
              <th>ชื่อหมวดหมู่</th>
              <th width="30%">การจัดการ</th>
            </tr>
          </thead>
          <tbody id="categoryTable"></tbody>
        </table>
      </div>
    </div>
  </div>

<script>
/* JavaScript เหมือนเดิม (ไม่ต้องแก้) */
function showMessage(type, text) {
  Swal.fire({
    icon: type,
    html: `<div style="font-size: 18px; margin-top: 15px;">${text}</div>`,
    showConfirmButton: false,
    timer: 1800,
    background: "#fff",
    width: 420,
    padding: "25px",
  });
}
function showConfirmMessage(type, title, text) {
  Swal.fire({
    icon: type,
    title: title,
    html: `<div style="font-size: 18px; margin-top: 15px;">${text}</div>`,
    confirmButtonText: "✅ ตกลง",
    confirmButtonColor: "#16a34a",
    background: "#fff",
    width: 420,
    padding: "25px",
  });
}
function loadCategories() {
  let tbody = document.getElementById("categoryTable");
  tbody.innerHTML = `<tr><td colspan="3" class="text-center text-muted">⏳ กำลังโหลด...</td></tr>`;
  fetch("http://localhost/cafeev2/api/get-categories.php")
    .then(res => res.json())
    .then(data => {
      tbody.innerHTML = "";
      if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" class="text-center">❌ ไม่มีข้อมูล</td></tr>`;
      } else {
        data.forEach((cat, index) => {
          tbody.innerHTML += `
            <tr class="table-row-hover">
              <td class="fw-bold">${index + 1}</td>
              <td><span class="badge">${cat.name}</span></td>
              <td>
                <button class="btn btn-sm btn-warning me-1" onclick='editCategory(${cat.id}, "${cat.name}")'>✏ แก้ไข</button>
                <button class="btn btn-sm btn-danger" onclick="deleteCategory(${cat.id})">🗑 ลบ</button>
              </td>
            </tr>`;
        });
      }
    });
}
document.getElementById("categoryForm").addEventListener("submit", e => {
  e.preventDefault();
  let name = document.getElementById("category_name").value.trim();
  if (name === "") return showMessage("warning", "⚠ กรุณากรอกชื่อหมวดหมู่");
  fetch("http://localhost/cafeev2/api/save-category.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ name: name })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === "success") {
      showConfirmMessage("success", "สำเร็จ!", "✅ เพิ่มหมวดหมู่เรียบร้อย");
      document.getElementById("categoryForm").reset();
      loadCategories();
    } else {
      showMessage("error", `❌ ${data.message}`);
    }
  });
});
function editCategory(id, oldName) {
  Swal.fire({
    title: "แก้ไขหมวดหมู่",
    input: "text",
    inputValue: oldName,
    confirmButtonText: "💾 บันทึก",
    cancelButtonText: "❌ ยกเลิก",
    showCancelButton: true,
    inputValidator: value => !value && "⚠ กรุณากรอกชื่อหมวดหมู่"
  }).then(result => {
    if (result.isConfirmed) {
      fetch("http://localhost/cafeev2/api/update-category.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id, name: result.value.trim() })
      })
      .then(res => res.json())
      .then(data => {
        if(data.status === "success"){
          showConfirmMessage("success", "สำเร็จ!", "✅ แก้ไขหมวดหมู่เรียบร้อย");
          loadCategories();
        } else {
          showMessage("error", `❌ ${data.message}`);
        }
      });
    }
  });
}
function deleteCategory(id) {
  Swal.fire({
    icon: "warning",
    title: "คุณแน่ใจหรือไม่?",
    text: "หมวดหมู่นี้จะถูกลบถาวร!",
    showCancelButton: true,
    confirmButtonText: "🗑 ลบเลย",
    cancelButtonText: "❌ ยกเลิก",
    confirmButtonColor: "#dc2626",
    cancelButtonColor: "#6b7280",
    reverseButtons: true
  }).then(result => {
    if (result.isConfirmed) {
      fetch("http://localhost/cafeev2/api/delete-catrgory.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ id: id })
      })
      .then(res => res.json())
      .then(data => {
        if(data.status === "success"){
          showConfirmMessage("success", "สำเร็จ!", "✅ ลบหมวดหมู่เรียบร้อย");
          loadCategories();
        } else {
          showMessage("error", `❌ ${data.message}`);
        }
      });
    }
  });
}
document.addEventListener("DOMContentLoaded", loadCategories);
</script>
</body>
</html>
