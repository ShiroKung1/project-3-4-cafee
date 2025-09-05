let cart = [];
let deliveryType = 'pickup';

function fetchMenu() {
  fetch('http://localhost/cafeev2/api/get-products.php')
    .then(res => res.json())
    .then(products => {
      const menuList = document.getElementById('menu-list');
      menuList.innerHTML = '';
      if(!products.length){
        menuList.innerHTML = '<p class="text-center">ไม่มีเมนู</p>';
        return;
      }

      products.forEach(p => {
        const card = document.createElement('div');
        card.className = 'col-md-4';

        card.innerHTML = `
          <div class="menu-card d-flex flex-column">
            <img src="${p.image}" alt="${p.name}" />
            <h5 class="mt-2">${p.name}</h5>
            <p>${p.category} | ${Number(p.price).toFixed(2)} บาท</p>
            <p>${p.description || ''}</p>

            <div class="option-group">
              <label for="sweet-${p.id}">ความหวาน:</label>
              <select id="sweet-${p.id}" class="form-select form-select-sm">
                <option value="100%">100%</option>
                <option value="75%">75%</option>
                <option value="50%">50%</option>
                <option value="25%">25%</option>
                <option value="0%">ไม่หวาน</option>
              </select>
            </div>

            <div class="option-group">
              <label for="size-${p.id}">ขนาดแก้ว:</label>
              <select id="size-${p.id}" class="form-select form-select-sm">
                <option value="S">เล็ก</option>
                <option value="M" selected>กลาง</option>
                <option value="L">ใหญ่</option>
              </select>
            </div>

            <div class="option-group">
              <label>ท้อปปิ้ง:</label><br />
              <label><input type="checkbox" class="topping-checkbox" data-product-id="${p.id}" value="ไข่มุก"> ไข่มุก</label>
              <label><input type="checkbox" class="topping-checkbox" data-product-id="${p.id}" value="วิปครีม"> วิปครีม</label>
              <label><input type="checkbox" class="topping-checkbox" data-product-id="${p.id}" value="เจลลี่"> เจลลี่</label>
            </div>

            <div class="mt-auto text-center">
              <button class="btn btn-primary btn-sm" onclick="addToCart(${p.id}, '${escapeQuotes(p.name)}', ${p.price})">เพิ่มลงตะกร้า</button>
            </div>
          </div>
        `;
        menuList.appendChild(card);
      });
    });
}

function escapeQuotes(str) {
  return str.replace(/'/g, "\\'").replace(/"/g, '\\"');
}

function addToCart(id, name, price) {
  const sweet = document.getElementById(`sweet-${id}`).value;
  const size = document.getElementById(`size-${id}`).value;
  const toppingEls = document.querySelectorAll(`.topping-checkbox[data-product-id="${id}"]:checked`);
  const toppings = Array.from(toppingEls).map(e => e.value);

  // เพิ่มสินค้าเข้า cart
  cart.push({ id, name, price, sweet, size, toppings });

  renderCart();
  alert(`เพิ่มสินค้า ${name} ลงตะกร้าแล้ว`);
}

function renderCart() {
  const cartList = document.getElementById('cart-list');
  cartList.innerHTML = '';

  if (cart.length === 0) {
    cartList.innerHTML = '<li>ยังไม่มีสินค้าในตะกร้า</li>';
  } else {
    cart.forEach((item, index) => {
      const toppingsText = item.toppings.length > 0 ? `| ท้อปปิ้ง: ${item.toppings.join(', ')}` : '';
      const li = document.createElement('li');
      li.className = 'mb-2';
      li.innerHTML = `
        ${item.name} (${item.size}) - ${item.sweet} ${toppingsText} - ฿${item.price.toFixed(2)}
        <button class="btn btn-danger btn-sm ms-2" onclick="removeFromCart(${index})">ลบ</button>
      `;
      cartList.appendChild(li);
    });
  }
  updateTotal();
}

function removeFromCart(index) {
  cart.splice(index, 1);
  renderCart();
}

function updateDeliveryType(type) {
  deliveryType = type;
  const icon = document.getElementById('deliveryTypeIcon');
  const text = document.getElementById('deliveryTypeText');
  const deliveryFeeRow = document.getElementById('deliveryFeeRow');

  if (type === 'delivery') {
    icon.innerHTML = '<img src="delivery.png" style="width:40px; height:40px; vertical-align: middle;">';
    text.textContent = ' เดลิเวอรี่';
    deliveryFeeRow.style.display = 'flex';
  } else {
    icon.innerHTML = '<img src="pickup.png" style="width:40px; height:40px; vertical-align: middle;">';
    text.textContent = ' รับหน้าร้าน';
    deliveryFeeRow.style.display = 'none';
  }
  updateTotal();
}

function calculateSubtotal() {
  return cart.reduce((sum, item) => sum + item.price, 0);
}

function updateTotal() {
  const subtotal = calculateSubtotal();
  const deliveryFee = deliveryType === 'delivery' ? 30 : 0;
  const total = subtotal + deliveryFee;

  document.getElementById('subtotal').textContent = `฿${subtotal.toFixed(2)}`;
  document.getElementById('total').textContent = `฿${total.toFixed(2)}`;
}

function toggleCart() {
  const modal = document.getElementById('cartModal');
  modal.style.display = modal.style.display === 'none' || modal.style.display === '' ? 'block' : 'none';
}

function proceedToCheckout() {
  if (cart.length === 0) {
    alert('ยังไม่มีสินค้าในตะกร้า');
    return;
  }

  // เตรียมข้อมูลส่งไป backend
  const orderData = {
    deliveryType,
    items: cart
  };

  console.log('ส่งคำสั่งซื้อ', orderData);

  // ตัวอย่าง POST ส่งข้อมูล (ต้องปรับ url และ backend รับให้ตรง)
  fetch('http://localhost/cafeev2/api/submit-order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(orderData)
  })
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        alert('สั่งซื้อเรียบร้อย หมายเลขคำสั่งซื้อ: ' + res.order_id);
        cart = [];
        toggleCart();
        renderCart();
      } else {
        alert('เกิดข้อผิดพลาด: ' + (res.error || 'ไม่ทราบสาเหตุ'));
      }
    })
    .catch(() => alert('เกิดข้อผิดพลาดในการส่งคำสั่งซื้อ'));
}

// โหลดเมนูเมื่อโหลดหน้า
document.addEventListener('DOMContentLoaded', fetchMenu);
