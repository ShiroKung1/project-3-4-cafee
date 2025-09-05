<?php include '../component/sidebar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>แก้ไขสินค้า - Cafee58</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
body { font-family: 'Mali', sans-serif; background: #fdf6ec; color: #3e2723; }
.main-content { margin-left: 240px; padding: 30px; }
.card-edit { max-width: 720px; margin: 40px auto; padding: 35px; border-radius: 20px; background: #fff; box-shadow: 0 12px 28px rgba(0,0,0,0.12); transition: transform .3s; }
.card-edit:hover { transform: translateY(-5px); }
h2 { text-align: center; color:#6f4e37; margin-bottom:25px; font-weight:bold; }
input.form-control, textarea.form-control, select.form-select { border-radius:12px; border:1px solid #d0bfa8; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); transition:.3s; }
input.form-control:focus, textarea.form-control:focus, select.form-select:focus { border-color:#a56c4f; box-shadow:0 0 8px rgba(165,108,79,0.3); }
.btn-save { background: linear-gradient(135deg, #d7a86e, #a56c4f); border:none; border-radius:14px; font-weight:bold; font-size:1.1rem; padding:12px; width:100%; transition:.3s; }
.btn-save:hover { background: linear-gradient(135deg, #c18a54, #8c5a3e); transform: translateY(-2px) scale(1.03); box-shadow:0 6px 15px rgba(0,0,0,0.15); }
#preview-img { max-height:200px; border-radius:12px; margin-top:10px; display:block; }
</style>
</head>
<body>
<div class="main-content">
    <div class="card-edit">
        <h2>แก้ไขสินค้า</h2>
        <form id="editProductForm" enctype="multipart/form-data">
            <input type="hidden" name="id" id="edit-id">

            <div class="mb-3">
                <label class="form-label">ชื่อสินค้า</label>
                <input type="text" name="name" id="editname" class="form-control" placeholder="เช่น กาแฟลาเต้เย็น" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ราคา (บาท)</label>
                <input type="number" name="price" id="editprice" class="form-control" placeholder="เช่น 55" required>
            </div>

            <div class="mb-3">
                <label class="form-label">รายละเอียด</label>
                <textarea name="description" id="editdescription" class="form-control" rows="3" placeholder="เช่น กาแฟลาเต้เย็นหอมกรุ่น" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">หมวดหมู่</label>
                <select name="category" id="editcategory" class="form-select" required></select>
            </div>

            <div class="mb-3">
                <label class="form-label">รูปภาพใหม่ (ถ้าต้องการเปลี่ยน)</label>
                <input type="file" name="image" id="editimage" class="form-control" accept="image/*">
                <img id="preview-img" src="" alt="Preview">
            </div>

            <button type="submit" class="btn-save">💾 บันทึกการแก้ไข</button>
        </form>
    </div>
</div>

<script>
// preview รูปภาพ
document.getElementById('editimage').addEventListener('change', function(e){
    const file = e.target.files[0];
    if(file){
        document.getElementById('preview-img').src = URL.createObjectURL(file);
    }
});

// โหลดหมวดหมู่ (ใช้ id เป็น value)
function loadCategories(selectedId = null){
    fetch("http://localhost/cafeev2/api/get-categories.php")
    .then(res=>res.json())
    .then(data=>{
        const sel = document.getElementById('editcategory');
        sel.innerHTML = `<option value="">-- เลือกหมวดหมู่ --</option>`;
        data.forEach(c=>{
            sel.innerHTML += `<option value="${c.id}">${c.name}</option>`;
        });
        if(selectedId) sel.value = selectedId;
    });
}

// โหลดข้อมูลสินค้า
function loadProduct(id){
    fetch(`http://localhost/cafeev2/api/get-products.php?id=${id}`)
    .then(res=>res.json())
    .then(p=>{
        document.getElementById('edit-id').value = p.id;
        document.getElementById('editname').value = p.name;
        document.getElementById('editprice').value = p.price;
        document.getElementById('editdescription').value = p.description;

        // โหลด categories พร้อม set ค่า category_id
        loadCategories(p.category_id);

        // ใช้ path ที่ API ส่งมาแล้ว (ไม่ต้องเพิ่ม ../uploads/)
        document.getElementById('preview-img').src = p.image;
    });
}

// submit form
document.getElementById('editProductForm').addEventListener('submit', function(e){
    e.preventDefault();
    let formData = new FormData(this);
    fetch("http://localhost/cafeev2/api/save-products.php", {method:'POST', body: formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            Swal.fire({icon:'success', title:data.message, timer:1500, showConfirmButton:false})
            .then(()=>{ window.location.href="product.php"; });
        } else {
            Swal.fire({icon:'error', title:'ผิดพลาด', text:data.message});
        }
    });
});

// โหลดตอน DOM
document.addEventListener('DOMContentLoaded', ()=>{
    const id = new URLSearchParams(window.location.search).get('id');
    if(id) loadProduct(id);
    else loadCategories(); // ถ้าเป็นการเพิ่มใหม่
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
