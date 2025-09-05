let cart = [];

// โหลดสินค้า
function fetchProducts() {
  fetch('http://localhost/cafeev2/api/get-products.php')
    .then(res => res.json())
    .then(data => {
      const container = document.getElementById('product-list');
      container.innerHTML = '';
      data.forEach(p => {
        container.innerHTML += `
        <div class="col-md-4">
          <div class="product-card card">
            <img src="${p.image}" alt="${p.name}">
            <div class="p-3">
              <h5>${p.name}</h5>
              <p>${p.description}</p>
              <strong>฿${p.price}</strong>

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
                <label>ร้อน/เย็น :</label>
                <select id="ice-${p.id}" class="form-select form-select-sm">
                  <option value="เย็น">เย็น</option>
                  <option value="ร้อน">ร้อน</option>
                </select>
              </div>
              <div class="mt-2">
                <label>ท็อปปิ้ง:</label>
                <select id="topping-${p.id}" class="form-select form-select-sm">
                  <option>โหลดข้อมูล...</option>
                </select>
              </div>

              <button class="btn btn-sm btn-primary mt-3 w-100"
                      onclick="addToCart(${p.id}, '${p.name}', ${p.price}, '${p.image}')">
                เพิ่มลงตะกร้า
              </button>
            </div>
          </div>
        </div>`;
        loadToppings(p.id);
      });
    });
}

// โหลด topping จาก API
function loadToppings(productId){
  fetch('http://localhost/cafeev2/api/get-toppings.php')
    .then(res=>res.json())
    .then(data=>{
      const select = document.getElementById(`topping-${productId}`);
      select.innerHTML = '<option value="">ไม่มี</option>';
      data.forEach(t=>{
        select.innerHTML += `<option value="${t.id}">${t.name} ${t.price>0?`(+${t.price}฿)`:""}</option>`;
      });
    });
}

// เพิ่มลง cart
function addToCart(id,name,basePrice,image){
  const size = document.getElementById(`size-${id}`).value;
  const sweet = document.getElementById(`sweet-${id}`).value;
  const ice = document.getElementById(`ice-${id}`).value;

  const toppingSelect = document.getElementById(`topping-${id}`);
  const toppingId = toppingSelect.value;
  const toppingName = toppingSelect.options[toppingSelect.selectedIndex].text;

  let price = basePrice;
  if(size==="M") price+=10;
  if(size==="L") price+=18;

  const toppingPriceMatch = toppingName.match(/\+(\d+)/);
  if(toppingPriceMatch) price += parseInt(toppingPriceMatch[1]);

  const exist = cart.find(item=>
    item.id===id && item.size===size && item.sweet===sweet &&
    item.ice===ice && item.toppingId===toppingId
  );
  if(exist) exist.qty+=1;
  else cart.push({id,name,price,image,size,sweet,ice,toppingId,toppingName,qty:1});

  renderCart();
}

// แสดงตะกร้า
function renderCart(){
  let html=''; let total=0;
  cart.forEach((item,index)=>{
    total += item.price*item.qty;
    html += `
    <div class="d-flex align-items-center mb-2">
      <img src="${item.image}" class="me-2" style="width:50px;height:50px;object-fit:cover;">
      <div class="flex-fill">
        ${item.name} (${item.size},${item.sweet},${item.ice})
        <br>ท็อปปิ้ง: ${item.toppingName}
        <br>฿${item.price} x ${item.qty}
      </div>
      <button class="btn btn-sm btn-danger" onclick="removeItem(${index})">ลบ</button>
    </div>`;
  });
  document.getElementById('cart-items').innerHTML = html || "<p>ยังไม่มีสินค้าในตะกร้า</p>";
  document.getElementById('cart-total').innerText = total;
}

function removeItem(index){ cart.splice(index,1); renderCart(); }

fetchProducts();

// Checkout
document.getElementById("checkoutBtn").addEventListener("click", ()=>{
  if(cart.length===0){ alert("❌ กรุณาเลือกสินค้า"); return; }
  const method = document.getElementById("delivery-method").value;
  const payment = document.getElementById("payment-method").value;
  if(method===""||payment===""){ alert("⚠️ กรุณาเลือกวิธีรับสินค้าและวิธีชำระเงิน"); return; }

  const orderData = {
    cart: cart.map(item=>({
      product_id: item.id,
      size: item.size,
      sweet: item.sweet,
      ice: item.ice,
      topping_id: item.toppingId,
      topping_name: item.toppingName,
      price: item.price,
      qty: item.qty
    })),
    method: method,
    payment: payment
  };

  fetch("http://localhost/cafeev2/api/save-order.php",{
    method:"POST",
    headers:{"Content-Type":"application/json"},
    body:JSON.stringify(orderData)
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.status==="success"){
      alert(`✅ สั่งซื้อสำเร็จ (Order #${data.order_id})\nวิธีรับสินค้า: ${method}\nวิธีชำระเงิน: ${payment}`);
      cart=[]; renderCart();
      document.getElementById("delivery-method").value="";
      document.getElementById("payment-method").value="";
      bootstrap.Modal.getInstance(document.getElementById("cartModal")).hide();
    }else alert("❌ เกิดข้อผิดพลาด: "+data.message);
  })
  .catch(err=>alert("⚠️ Error: "+err));
});

// Accessibility: คืน focus ให้ปุ่มเมื่อ modal ปิด
const cartModal = document.getElementById('cartModal');
cartModal.addEventListener('hidden.bs.modal', () => {
  document.querySelector('[data-bs-target="#cartModal"]').focus();
});
