<?php 
$current_page = basename($_SERVER['PHP_SELF']); 
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top shadow-sm bg-white" style="z-index:1050;">
  <div class="container-fluid">
    <!-- ปุ่มเปิด sidebar ใน mobile -->
    <button class="btn btn-outline-secondary d-md-none me-3" onclick="toggleSidebar()">
      <i class="bi bi-list"></i>
    </button>

    <!-- โลโก้ -->
    <a class="navbar-brand fw-bold text-brown d-flex align-items-center" href="admindashboard.php">
      ☕ <span class="ms-2">Cafee58</span>
    </a>

    <!-- ส่วนขวา -->
    <div class="d-flex align-items-center ms-auto">
      <!-- แจ้งเตือน -->
      <div class="dropdown me-3">
        <a class="btn btn-light position-relative" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-bell fs-5"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li><h6 class="dropdown-header">🔔 การแจ้งเตือน</h6></li>
          <li><a class="dropdown-item" href="#">🛒 ออเดอร์ใหม่</a></li>
          <li><a class="dropdown-item" href="#">💳 ชำระเงินแล้ว</a></li>
          <li><a class="dropdown-item" href="#">📦 จัดส่งสำเร็จ</a></li>
        </ul>
      </div>

      <!-- โปรไฟล์ -->
      <div class="dropdown">
        <a class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
          👤 <span class="ms-2">Admin</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li><a class="dropdown-item" href="admindashboard.php">⚙️ ตั้งค่า</a></li>
          <li><a href="../index.php" class="dropdown-item text-danger" onclick="return confirmLogout(event);">🚪 ออกจากระบบ</a></li>
        </ul>
      </div>
    </div>
  </div>
</nav>

<!-- Sidebar -->
<div class="sidebar p-3 d-flex flex-column" id="sidebar">
  <button class="btn btn-sm btn-light d-md-none mb-3" onclick="toggleSidebar()">✖ ปิดเมนู</button>
  <div class="flex-grow-1">
    <h3 class="text-center sidebar-logo">☕</h3>
    <a href="admindashbord.php" class="sidebar-link <?= ($current_page=='admindashboard.php')?'active':'' ?>">🏠 <span class="link-text">หน้าหลัก</span></a>
    <a href="categories.php" class="sidebar-link <?= ($current_page=='categories.php')?'active':'' ?>">📂 <span class="link-text">หมวดหมู่</span></a>
    <a href="product.php" class="sidebar-link <?= ($current_page=='product.php')?'active':'' ?>">🍰 <span class="link-text">สินค้า</span></a>
    <a href="add_topping.php" class="sidebar-link <?= ($current_page=='add_topping.php')?'active':'' ?>">➕ <span class="link-text">เพิ่มท็อปปิ้ง</span></a>
    <a href="orders.php" class="sidebar-link <?= ($current_page=='orders.php')?'active':'' ?>">🛒 <span class="link-text">คำสั่งซื้อ</span></a>
  </div>
  <div class="mt-auto">
    <hr>
    <a href="../../index.php" class="sidebar-link text-danger" onclick="return confirmLogout(event);">🚪 <span class="link-text">ออกจากระบบ</span></a>
  </div>
</div>

<!-- CSS -->
<style>
body { 
  padding-top:60px; 
  font-family:'Poppins',sans-serif; 
  background:#f8f9fa; 
  transition:margin-left 0.3s ease; 
}
.navbar { height:60px; }
.text-brown { color:#6f4e37 !important; font-size:1.3rem; }

.sidebar {
  position:fixed; top:60px; left:0; 
  height:calc(100vh - 60px); 
  width:70px; 
  background:linear-gradient(180deg,#6f4e37,#3e2723); 
  color:#fff; 
  display:flex; 
  flex-direction:column; 
  transition:width 0.3s ease, transform 0.3s ease; 
  z-index:1000; 
  overflow-x:hidden;
}
.sidebar:hover { width:240px; padding-left:15px; }
.sidebar-logo { font-family:'Pacifico',cursive; color:#ffdd99; font-size:2rem; margin-bottom:25px; text-align:center; }
.sidebar-link { 
  color:#fff; text-decoration:none; 
  padding:12px; border-radius:8px; 
  font-size:1.1rem; 
  display:flex; align-items:center; 
  transition:background 0.2s; 
}
.sidebar-link .link-text { margin-left:10px; display:none; }
.sidebar:hover .link-text { display:inline; }
.sidebar-link:hover, .sidebar-link.active { background-color: rgba(255,221,153,0.35); }

.main-content { margin-left:70px; transition:margin-left 0.3s ease; }
.sidebar:hover ~ .main-content { margin-left:240px; }

@media (max-width:768px){
  .sidebar { transform:translateX(-100%); width:240px; }
  .sidebar.active { transform:translateX(0); }
  .main-content { margin-left:0; }
}
</style>

<!-- JS -->
<script>
function toggleSidebar() { 
  document.getElementById("sidebar").classList.toggle("active"); 
}
function confirmLogout(e){
  e.preventDefault();
  Swal.fire({
    title:"คุณแน่ใจหรือไม่?",
    text:"คุณต้องการออกจากระบบหรือไม่",
    icon:"warning",
    showCancelButton:true,
    confirmButtonText:"🚪 ออกจากระบบ",
    cancelButtonText:"❌ ยกเลิก",
    confirmButtonColor:"#d33",
    cancelButtonColor:"#3085d6"
  }).then((r)=>{
    if(r.isConfirmed){
      Swal.fire({icon:"success",title:"ออกจากระบบแล้ว",timer:1500,showConfirmButton:false})
      .then(()=>{window.location.href="../index.php";});
    }
  });
}
</script>
