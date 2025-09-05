document.addEventListener("DOMContentLoaded", () => {
    loadCategories();
    loadProducts();

    // ✅ ฟอร์มเพิ่มสินค้า
    const addForm = document.getElementById("addProductForm");
    addForm.addEventListener("submit", function(e){
        e.preventDefault();
        let formData = new FormData(addForm);

        fetch("http://localhost/cafeev2/api/save-products.php", { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            showMessage(data);
            if(data.status === "success") {
                addForm.reset();
                loadProducts();
            }
        }).catch(err => console.error(err));
    });

    // ✅ ฟอร์มแก้ไขสินค้า
    const editForm = document.getElementById("editProductForm");
    editForm.addEventListener("submit", function(e){
        e.preventDefault();
        let formData = new FormData(editForm);
        fetch("http://localhost/cafeev2/api/update-product.php", { method: "POST", body: formData })
        .then(res => res.json())
        .then(data => {
            showMessage(data);
            if(data.status === "success") {
                loadProducts();
                bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
            }
        }).catch(err => console.error(err));
    });
});

// โหลดหมวดหมู่
function loadCategories(){
    fetch("http://localhost/cafeev2/api/get-categories.php")
    .then(res => res.json())
    .then(data => {
        const addSelect = document.querySelector("#addProductForm select[name='category']");
        const editSelect = document.querySelector("#edit-category");
        addSelect.innerHTML = `<option value="">-- เลือกหมวดหมู่ --</option>`;
        editSelect.innerHTML = `<option value="">-- เลือกหมวดหมู่ --</option>`;
        data.forEach(cat => {
            addSelect.innerHTML += `<option value="${cat.name}">${cat.name}</option>`;
            editSelect.innerHTML += `<option value="${cat.name}">${cat.name}</option>`;
        });
    });
}

// แก้ไขสินค้า
function editProduct(id){
    fetch(`http://localhost/cafeev2/api/get-products.php?id=${id}`)
    .then(res => res.json())
    .then(p => {
        document.getElementById("edit-id").value = p.id;
        document.getElementById("edit-name").value = p.name;
        document.getElementById("edit-price").value = p.price;
        document.getElementById("edit-description").value = p.description;

        // ✅ set ค่า category ที่เลือกไว้
        document.getElementById("edit-category").value = p.category;

        const modal = new bootstrap.Modal(document.getElementById("editModal"));
        modal.show();
    });
}
