<?php include '../component/sidebar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มท็อปปิ้ง - Cafee58</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f7f3ef;
    font-family: 'Mali', sans-serif;
    color: #3e2723;
    margin-left: 240px;
    padding: 80px 15px 20px;
}
@media (max-width: 991px) {
    body {
        margin-left: 0; /* ซ่อน sidebar เวลาดูบนมือถือ */
        padding: 70px 10px 20px;
    }
}
h2, h3 {
    color: #6f4e37;
    font-weight: bold;
}
.card {
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}
.card:hover { transform: translateY(-3px); }
.table th {
    background-color: #6f4e37;
    color: #fff;
}
.table td, .table th {
    vertical-align: middle;
}
.table tbody tr:hover {
    background-color: #fff0e0;
}
.btn-primary, .btn-success, .btn-danger {
    border-radius: 6px;
    transition: transform 0.1s;
}
.btn-primary:hover, .btn-success:hover, .btn-danger:hover {
    transform: scale(1.05);
}

/* 📱 Mobile Friendly Table */
@media (max-width: 576px) {
    .table thead {
        display: none;
    }
    .table, .table tbody, .table tr, .table td {
        display: block;
        width: 100%;
    }
    .table tr {
        margin-bottom: 1rem;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 8px;
        background: #fff;
    }
    .table td {
        text-align: right;
        padding-left: 50%;
        position: relative;
        border: none !important;
    }
    .table td::before {
        content: attr(data-label);
        position: absolute;
        left: 1rem;
        width: 45%;
        text-align: left;
        font-weight: bold;
        color: #6f4e37;
    }
    /* 📱 ปุ่มในมือถือให้เต็มบรรทัด */
    .table td button {
        width: 100%;
        margin: 3px 0;
    }
}
</style>
</head>
<body>

<div class="container">
    <h2 class="mb-4">➕ เพิ่มท็อปปิ้ง</h2>

    <div class="card p-4 mb-5">
        <form id="toppingForm">
            <div class="mb-3">
                <label class="form-label">ชื่อท็อปปิ้ง</label>
                <input type="text" name="name" class="form-control" placeholder="เช่น วิปครีม" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ราคา (฿)</label>
                <input type="number" step="0.01" name="price" class="form-control" placeholder="เช่น 5.00" required>
            </div>
            <button type="submit" class="btn btn-success w-100">💾 บันทึกท็อปปิ้ง</button>
        </form>
    </div>

    <h3 class="mb-3">📋 รายการท็อปปิ้ง</h3>
    <div class="card p-3 table-responsive">
        <table class="table table-bordered table-striped" id="toppingTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อ</th>
                    <th>ราคา (฿)</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const apiURL = 'http://127.0.0.1/cafeev2/api/topping.php';

function loadToppings(){
    fetch(apiURL).then(res=>res.json()).then(res=>{
        const tbody = document.querySelector('#toppingTable tbody');
        tbody.innerHTML = '';
        res.data.forEach(t=>{
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td data-label="ID">${t.id}</td>
                <td data-label="ชื่อ">${t.name}</td>
                <td data-label="ราคา">${t.price}</td>
                <td data-label="จัดการ">
                    <button class="btn btn-sm btn-primary me-2" onclick="editTopping(${t.id}, '${t.name}', ${t.price})">✏️ แก้ไข</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteTopping(${t.id})">🗑️ ลบ</button>
                </td>`;
            tbody.appendChild(tr);
        });
    });
}

document.getElementById('toppingForm').addEventListener('submit', e=>{
    e.preventDefault();
    const formData = new FormData(e.target);

    fetch(apiURL, {
        method: 'POST',
        body: JSON.stringify({
            name: formData.get('name'),
            price: parseFloat(formData.get('price'))
        }),
        headers: { 'Content-Type':'application/json' }
    }).then(res=>res.json()).then(res=>{
        Swal.fire({
            icon: 'success',
            title: 'สำเร็จ',
            text: res.message,
            confirmButtonText: 'ตกลง'
        });
        e.target.reset();
        loadToppings();
    });
});

function deleteTopping(id){
    Swal.fire({
        title: 'คุณแน่ใจหรือไม่?',
        text: "ท็อปปิ้งนี้จะถูกลบถาวร!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '🗑️ ลบเลย',
        cancelButtonText: '❌ ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(apiURL, {
                method: 'DELETE',
                body: JSON.stringify({id}),
                headers: { 'Content-Type':'application/json' }
            }).then(res=>res.json()).then(res=>{
                Swal.fire({
                    icon: 'success',
                    title: 'ลบแล้ว!',
                    text: res.message,
                    confirmButtonText: 'ตกลง'
                });
                loadToppings();
            });
        }
    });
}

function editTopping(id, name, price){
    Swal.fire({
        title: 'แก้ไขท็อปปิ้ง',
        html: `
            <input id="swalName" class="swal2-input" placeholder="ชื่อท็อปปิ้ง" value="${name}">
            <input id="swalPrice" type="number" step="0.01" class="swal2-input" placeholder="ราคา" value="${price}">
        `,
        focusConfirm: false,
        showCancelButton: true,
        confirmButtonText: '💾 บันทึก',
        cancelButtonText: '❌ ยกเลิก',
        preConfirm: () => {
            const newName = document.getElementById('swalName').value;
            const newPrice = parseFloat(document.getElementById('swalPrice').value);
            if (!newName || isNaN(newPrice)) {
                Swal.showValidationMessage('กรุณากรอกข้อมูลให้ถูกต้อง');
                return false;
            }
            return {name:newName, price:newPrice};
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(apiURL, {
                method: 'PUT',
                body: JSON.stringify({id, name: result.value.name, price: result.value.price}),
                headers: { 'Content-Type':'application/json' }
            }).then(res=>res.json()).then(res=>{
                Swal.fire({
                    icon: 'success',
                    title: 'แก้ไขแล้ว!',
                    text: res.message,
                    confirmButtonText: 'ตกลง'
                });
                loadToppings();
            });
        }
    });
}

// โหลดตอนเริ่ม
loadToppings();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
