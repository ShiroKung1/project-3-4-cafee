<?php include 'component/navbar.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>🍹 เมนูของเรา | Cafee58</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<style>
:root {
  --primary-color: #a83232;
  --secondary-color: #ff6b6b;
  --bg-gradient: linear-gradient(135deg, #fff5f7, #ffe0e0);
}

body {
  font-family: "Prompt", sans-serif;
  background: var(--bg-gradient);
  color: #3e2723;
}

/* หัวข้อ */
h2 {
  font-size: 2.4rem;
  font-weight: 800;
  color: var(--primary-color);
  text-align: center;
  margin-bottom: 2rem;
  position: relative;
  text-shadow: 1px 2px 6px rgba(0,0,0,0.15);
}
h2::after {
  content: "";
  width: 120px;
  height: 5px;
  background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
  display: block;
  margin: 12px auto 0;
  border-radius: 8px;
}

/* การ์ดเมนู */
.menu-card {
  background: rgba(255,255,255,0.85);
  border-radius: 1.3rem;
  box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  overflow: hidden;
  transition: all .35s ease-in-out;
  position: relative;
  cursor: pointer;
  backdrop-filter: blur(12px);
}
.menu-card:hover {
  transform: translateY(-8px) scale(1.04);
  box-shadow: 0 14px 35px rgba(0,0,0,0.25);
}
.menu-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  transition: transform .5s ease;
}
.menu-card:hover img {
  transform: scale(1.12);
}

.menu-info {
  padding: 18px;
  text-align: center;
}
.menu-info h5 {
  font-size: 1.25rem;
  font-weight: 700;
  color: #2c2c2c;
  margin-bottom: 8px;
}
.menu-info p {
  font-size: 0.9rem;
  color: #555;
  margin-bottom: 8px;
  min-height: 40px;
}
.menu-info small {
  display: inline-block;
  padding: 5px 12px;
  font-size: 0.75rem;
  border-radius: 999px;
  background: #ffe1e1;
  color: var(--primary-color);
  font-weight: 600;
}

/* Price Tag */
.price-tag {
  position: absolute;
  top: 14px;
  right: 14px;
  background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
  color: #fff;
  font-weight: bold;
  border-radius: 50%;
  width: 60px;
  height: 60px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size: 1rem;
  box-shadow: 0 6px 12px rgba(0,0,0,0.25);
  animation: pulse 2s infinite;
}
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.15); }
  100% { transform: scale(1); }
}
</style>
</head>
<body>
<div class="container py-5">
  <h2 class="animate__animated animate__fadeInDown">🍹 เมนูทั้งหมด 🍦</h2>

  <!-- 🔽 Dropdown เลือกหมวดหมู่ -->
  <div class="text-center mb-4">
    <select id="categorySelect" class="form-select w-auto d-inline-block shadow-sm rounded-pill px-3">
      <option value="">ทั้งหมด</option>
    </select>
  </div>

  <!-- 🔽 Menu Grid -->
  <div class="row g-4" id="menu-container"></div>
</div>

<script>
// 🔹 ดึงหมวดหมู่
async function fetchCategories() {
  try {
    let catRes = await fetch("api/get-categories.php");
    let categories = await catRes.json();
    let select = document.getElementById("categorySelect");
    categories.forEach(cat => {
      let option = document.createElement("option");
      option.value = cat.id;
      option.textContent = cat.name;
      select.appendChild(option);
    });
  } catch (err) {
    console.error("Error fetching categories:", err);
  }
}

// 🔹 ดึงสินค้า
async function fetchMenu(category_id = "") {
  try {
    let prodRes = await fetch("api/get-products.php");
    let products = await prodRes.json();

    if (!products || products.length === 0) {
      document.getElementById("menu-container").innerHTML =
        `<p class="text-center text-muted">ยังไม่มีเมนูในระบบ</p>`;
      return;
    }

    if (category_id) {
      products = products.filter(p => p.category == category_id);
    }

    let html = "";
    products.forEach(p => {
      html += `
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 animate__animated animate__zoomIn">
          <div class="menu-card">
            <div class="price-tag">฿${p.price}</div>
            <img src="products/${p.image}" alt="${p.name}">
            <div class="menu-info">
              <h5>${p.name}</h5>
              <p>${p.description || ""}</p>
              <small>${p.category_name || "-"}</small>
            </div>
          </div>
        </div>
      `;
    });

    document.getElementById("menu-container").innerHTML =
      html || `<p class="text-center text-muted">ไม่มีเมนูในหมวดนี้</p>`;
  } catch (err) {
    console.error("Error fetching menu:", err);
    document.getElementById("menu-container").innerHTML =
      `<p class="text-danger text-center">❌ ไม่สามารถโหลดเมนูได้</p>`;
  }
}

// 🔹 โหลดตอนเปิดหน้า
fetchCategories();
fetchMenu();

// 🔹 เวลาเลือกหมวดหมู่
document.getElementById("categorySelect").addEventListener("change", function() {
  fetchMenu(this.value);
});
</script>

<?php include 'component/footer.php'; ?>
</body>
</html>
