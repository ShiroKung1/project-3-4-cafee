<?php include '../component/sidebar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>➕ สร้างสินค้าใหม่ - Cafee58</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { font-family:'Mali', sans-serif; background:#f4f1ed; color:#3e2723; }
.container-box { background:#fffdf8; border-radius:20px; padding:30px; box-shadow:0 8px 25px rgba(0,0,0,0.08); margin-bottom:30px; }
h2 { color:#6f4e37; display:flex; align-items:center; gap:10px; font-weight:bold; }
.card { border-radius:14px; overflow:hidden; transition: transform .25s; }
.card:hover { transform:translateY(-5px) scale(1.01); }
.btn-primary, .btn-success { border:none; border-radius:12px; }
.btn-primary { background:#6f4e37; }
.btn-success { background:#a56c4f; }
.btn-danger { background:#e74c3c; border:none; }
textarea.form-control { resize:none; }
select.form-select { border-radius:12px; }
.badge-cat { background:#ffe0b2; color:#5d4037; font-size:.8rem; padding:4px 10px; border-radius:10px; }
</style>
</head>
<body>

<div class="container py-4">
    <div class="row g-4">
        
        <!-- ฟอร์มเพิ่มสินค้า -->
        <div class="col-md-4">
            <div class="container-box">
                <h2>➕ สร้างสินค้าใหม่</h2>
                <form id="addProductForm" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>ชื่อสินค้า</label>
                        <input type="text" name="name" class="form-control" placeholder="เช่น กาแฟลาเต้" required>
                    </div>
                    <div class="mb-3">
                        <label>ราคา (บาท)</label>
                        <input type="number" name="price" class="form-control" placeholder="เช่น 65" required>
                    </div>
                    <div class="mb-3">
                        <label>รายละเอียด</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="ใส่รายละเอียดสินค้า" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>หมวดหมู่</label>
                        <select name="category" class="form-select" required>
                            <option value="">-- เลือกหมวดหมู่ --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>รูปภาพสินค้า</label>
                        <input type="file" name="image" class="form-control" accept="image/*" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">บันทึกสินค้า</button>
                </form>
            </div>
        </div>

        <!-- รายการสินค้า -->
        <div class="col-md-8">
            <div class="container-box">
                <h2>📦 รายการสินค้า</h2>
                <div id="product-list" class="row g-4"></div>
            </div>
        </div>

    </div>
</div>

<script>
// โหลดหมวดหมู่
function loadCategories(){
    fetch("../api/get-categories.php")
    .then(res=>res.json())
    .then(data=>{
        const select = document.querySelector("select[name='category']");
        select.innerHTML = `<option value="">-- เลือกหมวดหมู่ --</option>`;
        data.forEach(c=>{
            select.innerHTML += `<option value="${c.id}">${c.name}</option>`;
        });
    });
}

// โหลดสินค้า
function loadProducts(){
    fetch("../api/get-products.php")
    .then(res=>res.json())
    .then(data=>{
        const container = document.getElementById("product-list");
        container.innerHTML = '';
        if(data.length===0) {
            container.innerHTML=`<p class="text-center">😢 ไม่มีสินค้า</p>`;
        } else {
            data.forEach(p=>{
                container.innerHTML += `
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <img src="../products/${p.image}" class="card-img-top" alt="${p.name}">
                        <div class="card-body">
                            <h5 class="card-title">${p.name}</h5>
                            <p class="card-text">ราคา: <strong>${p.price} บาท</strong></p>
                            <span class="badge-cat">${p.category_name || '-'}</span>
                            <div class="mt-3 d-flex justify-content-between">
                                <a href="edit-product.php?id=${p.id}" class="btn btn-sm btn-primary">แก้ไข</a>
                                <button class="btn btn-sm btn-danger" onclick="deleteProduct(${p.id})">ลบ</button>
                            </div>
                        </div>
                    </div>
                </div>`;
            });
        }
    });
}

// เพิ่มสินค้า
document.getElementById("addProductForm").addEventListener("submit", function(e){
    e.preventDefault();
    let formData = new FormData(this);

    fetch("../api/add-product.php",{method:"POST",body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.status==="success"){
            Swal.fire({icon:"success",title:"เพิ่มสินค้าเรียบร้อย",timer:1500,showConfirmButton:false});
            this.reset();
            loadProducts();
        }else{
            Swal.fire({icon:"error",title:"ผิดพลาด",text:data.message});
        }
    });
});

// ลบสินค้า
function deleteProduct(id){
    Swal.fire({
        title:"คุณแน่ใจหรือไม่?",
        text:"สินค้านี้จะถูกลบถาวร!",
        icon:"warning",
        showCancelButton:true,
        confirmButtonText:"ลบเลย",
        cancelButtonText:"ยกเลิก",
        confirmButtonColor:"#e74c3c"
    }).then(result=>{
        if(result.isConfirmed){
            const formData = new FormData();
            formData.append('id',id);
            fetch("../api/delete-product.php",{method:"POST",body:formData})
            .then(res=>res.json())
            .then(data=>{
                if(data.status==="success"){
                    Swal.fire({icon:"success",title:"ลบสำเร็จ",timer:1500,showConfirmButton:false});
                    loadProducts();
                }else {
                    Swal.fire({icon:"error",title:"ผิดพลาด",text:data.message});
                }
            });
        }
    });
}

document.addEventListener("DOMContentLoaded",()=>{
    loadCategories();
    loadProducts();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
