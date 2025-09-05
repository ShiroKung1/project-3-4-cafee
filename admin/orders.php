<?php include '../component/sidebar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เมนูของเรา - Cafee58</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600&display=swap" rel="stylesheet">
<style>
body { 
    background: #fdfaf6; 
    font-family: 'Mali', sans-serif; 
    color: #3e2723; 
}

h2 { 
    font-weight: bold; 
    color: #5d4037; 
    margin-bottom: 30px; 
    text-align: center;
    font-size: 2rem;
}
h2::before { content: "☕ "; }
h2::after { content: " 🍩"; }

/* Navbar */
.navbar {
    background: #fff8f0;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}
.navbar-brand {
    font-weight: bold;
    font-size: 1.3rem;
    color: #5d4037 !important;
}

/* Card Menu */
.product-card {
    border-radius: 20px;
    overflow: hidden;
    background: #fffdf9;
    border: 1px solid #e6d9c7;
    box-shadow: 0 4px 15px rgba(92,64,51,0.15);
    transition: all 0.3s ease-in-out;
    position: relative;
}
.product-card:hover { 
    transform: translateY(-8px); 
    box-shadow: 0 6px 18px rgba(92,64,51,0.25);
}
.product-card img { 
    width: 100%; 
    height: 220px; 
    object-fit: cover; 
    border-bottom: 3px solid #e6d9c7;
}
.product-card h5 { 
    color: #5d4037; 
    font-weight: bold; 
    font-size: 1.2rem;
}
.product-card p { 
    color: #7b5e57; 
    font-size: 14px; 
    min-height: 40px;
}

/* Badge */
.badge-custom {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ff7043;
    color: white;
    padding: 6px 10px;
    border-radius: 12px;
    font-size: 12px;
}

/* ปุ่ม */
.btn-primary {
    background: linear-gradient(45deg,#8d6e63,#a1887f);
    border: none;
    border-radius: 12px;
    font-weight: bold;
}
.btn-primary:hover {
    background: linear-gradient(45deg,#a1887f,#8d6e63);
}

/* ปุ่มตะกร้า */
.btn-warning {
    font-size: 18px;
    border-radius: 50px;
    padding: 14px 28px;
    background: linear-gradient(45deg,#ffb347,#ffcc33);
    border: none;
    font-weight: bold;
}
.btn-warning:hover { background: linear-gradient(45deg,#ffcc33,#ffb347); }

/* Modal */
.modal-content {
    border-radius: 20px;
    border: none;
    background: #fffdf9;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}
.modal-header {
    background: #f1e2d2;
    border-bottom: none;
}
.modal-title {
    font-weight: bold;
    color: #5d4037;
}

/* Cart item */
#cart-items .d-flex {
    background: #faf4ee;
    border-radius: 12px;
    padding: 10px;
    margin-bottom: 8px;
}

/* Responsive */
@media(max-width: 768px){
    .product-card img { height: 160px; }
}
</style>
</head>
<body>
<div class="container py-4">
    <h2>เมนูของเรา</h2>
    <div id="product-list" class="row g-4"></div>
</div>

<!-- ปุ่มตะกร้า -->
<button class="btn btn-warning position-fixed bottom-0 end-0 m-3 shadow-lg" onclick="openCartModal()">
    🛒 ดูตะกร้า
</button>

<!-- Modal ตะกร้า -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">ตะกร้าสินค้า</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="cart-items"></div>
      <div class="modal-footer d-flex flex-column">
        <h5 class="w-100 text-end">รวมทั้งหมด: <span id="cart-total">0</span> บาท</h5>
        <div class="mb-2 w-100">
          <label>วิธีรับสินค้า</label>
          <select id="delivery-method" class="form-select">
            <option value="">-- เลือกวิธีรับสินค้า --</option>
            <option value="หน้าร้าน">หน้าร้าน 🏪</option>
            <option value="Lineman">Lineman 🚖</option>
            <option value="Grab">Grab 🛵</option>
            <option value="Shopee Food">Shopee Food 🍱</option>
          </select>
        </div>
        <div class="mb-2 w-100">
          <label>วิธีชำระเงิน</label>
          <select id="payment-method" class="form-select">
            <option value="">-- เลือกวิธีชำระเงิน --</option>
            <option value="เงินสด">เงินสด 💵</option>
            <option value="โอน">โอน 💳</option>
          </select>
        </div>
        <button id="checkoutBtn" class="btn btn-success w-100">✅ สั่งซื้อ</button>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script>
let cart = [];
let cartModal = null;

document.addEventListener("DOMContentLoaded", () => {
    fetchProducts();
    cartModal = new bootstrap.Modal(document.getElementById('cartModal'));
    document.getElementById('checkoutBtn').addEventListener("click", checkout);
});

// โหลดสินค้า
function fetchProducts() {
    fetch('http://localhost/cafeev2/api/get-products.php')
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('product-list');
            container.innerHTML = '';
            data.forEach(p => {
                let drinkOptions = "";
                if(p.category == 1 || p.category == 2){
                    drinkOptions = `
                      <div class="mt-2">
                        <label>ประเภท:</label>
                        <select id="type-${p.id}" class="form-select form-select-sm">
                          <option value="ร้อน">ร้อน</option>
                          <option value="เย็น">เย็น (+5฿)</option>
                          <option value="ปั่น">ปั่น (+10฿)</option>
                        </select>
                      </div>`;
                }

                container.innerHTML += `
                <div class="col-md-4 col-sm-6">
                  <div class="product-card card h-100">
                    <span class="badge-custom">แนะนำ</span>
                    <img src="${p.image}" alt="${p.name}">
                    <div class="p-3">
                      <h5>🥤 ${p.name}</h5>
                      <p>${p.description || ""}</p>
                      <strong>฿${p.price}</strong>

                      ${drinkOptions}

                      <div class="mt-2">
                        <label>ขนาด:</label>
                        <select id="size-${p.id}" class="form-select form-select-sm">
                          <option value="S">S</option>
                          <option value="M">M (+10฿)</option>
                          <option value="L">L (+18฿)</option>
                        </select>
                      </div>
                      <div class="mt-2">
                        <label>ความหวาน:</label>
                        <select id="sweet-${p.id}" class="form-select form-select-sm">
                          <option value="ไม่หวาน">ไม่หวาน</option>
                          <option value="หวานน้อย">หวานน้อย</option>
                          <option value="ปกติ">ปกติ</option>
                          <option value="หวานมาก">หวานมาก</option>
                        </select>
                      </div>
                      <div class="mt-2">
                        <label>น้ำแข็ง:</label>
                        <select id="ice-${p.id}" class="form-select form-select-sm">
                          <option value="มีน้ำแข็ง">มีน้ำแข็ง</option>
                          <option value="ไม่น้ำแข็ง">ไม่น้ำแข็ง</option>
                        </select>
                      </div>
                      <div class="mt-2">
                        <label>ท็อปปิ้ง:</label>
                        <select id="topping-${p.id}" class="form-select form-select-sm">
                          <option>โหลดข้อมูล...</option>
                        </select>
                      </div>

                      <button class="btn btn-sm btn-primary mt-3 w-100" onclick="addToCart(${p.id}, '${p.name}', ${p.price}, '${p.image}', ${p.category})">เพิ่มลงตะกร้า</button>
                    </div>
                  </div>
                </div>`;
                loadToppings(p.id);
            });
        });
}

// โหลด topping
function loadToppings(productId){
    fetch('http://localhost/cafeev2/api/get-toppings.php')
    .then(res=>res.json())
    .then(data=>{
        const select = document.getElementById(`topping-${productId}`);
        select.innerHTML = '<option value="">ไม่มี</option>';
        data.forEach(t=>{
            select.innerHTML += `<option value="${t.name}">${t.name} ${t.price>0?`(+${t.price}฿)`:""}</option>`;
        });
    });
}

// เพิ่มลง cart
function addToCart(id,name,basePrice,image,category){
    let price = basePrice;
    let type = "";
    if(category == 1 || category == 2){
        type = document.getElementById(`type-${id}`).value;
        if(type==="เย็น") price+=5;
        if(type==="ปั่น") price+=10;
    }

    const size = document.getElementById(`size-${id}`).value;
    const sweet = document.getElementById(`sweet-${id}`).value;
    const ice = document.getElementById(`ice-${id}`).value;
    const toppingSelect = document.getElementById(`topping-${id}`);
    const toppingName = toppingSelect.value || "ไม่มี";

    if(size==="M") price+=10;
    if(size==="L") price+=18;

    const toppingPriceMatch = toppingSelect.options[toppingSelect.selectedIndex].text.match(/\+(\d+)/);
    if(toppingPriceMatch) price += parseInt(toppingPriceMatch[1]);

    const exist = cart.find(item=>item.id===id && item.size===size && item.sweet===sweet && item.ice===ice && item.topping===toppingName && item.type===type);
    if(exist) exist.qty+=1;
    else cart.push({product_id:id,name,price,image,size,sweet,ice,topping:toppingName,type,qty:1});

    renderCart();

    Swal.fire({
        icon: "success",
        title: "เพิ่มลงตะกร้าแล้ว",
        text: `${name} (${size} ${type})`,
        timer: 1200,
        showConfirmButton: false
    });
}

// แสดงตะกร้า
function renderCart(){
    let html=''; let total=0;
    cart.forEach((item,index)=>{
        total += item.price*item.qty;
        html += `
        <div class="d-flex align-items-center">
          <img src="${item.image}" class="me-2" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
          <div class="flex-fill small">
            <strong>${item.name}</strong> (${item.type} ${item.size}, ${item.sweet}, ${item.ice}) 
            <br>ท็อปปิ้ง: ${item.topping} 
            <br>฿${item.price} x ${item.qty}
          </div>
          <button class="btn btn-sm btn-danger" onclick="removeItem(${index})">ลบ</button>
        </div>`;
    });
    document.getElementById('cart-items').innerHTML = html || "<p>ยังไม่มีสินค้าในตะกร้า</p>";
    document.getElementById('cart-total').innerText = total;
}

function removeItem(index){ cart.splice(index,1); renderCart(); }
function openCartModal(){ renderCart(); cartModal.show(); }

// สั่งซื้อ
function checkout(){
    const method = document.getElementById("delivery-method").value;
    const payment = document.getElementById("payment-method").value;
    if(!method || !payment){
        Swal.fire("กรุณาเลือกวิธีรับสินค้าและวิธีชำระเงิน","","warning");
        return;
    }
    fetch("http://localhost/cafeev2/api/save-order.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({cart,method,payment})
    })
    .then(res=>res.json())
    .then(res=>{
        if(res.status==="success"){
            Swal.fire("สั่งซื้อสำเร็จ!","รหัสออเดอร์: "+res.order_id,"success");
            cart = [];
            renderCart();
            cartModal.hide();
        }else{
            Swal.fire("ผิดพลาด",res.message,"error");
        }
    })
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
