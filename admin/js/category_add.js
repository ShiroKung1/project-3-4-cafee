document.addEventListener("DOMContentLoaded", () => {
    loadCategories();

    document.getElementById("categoryForm").addEventListener("submit", function(e) {
        e.preventDefault();

        let name = document.getElementById("category_name").value.trim();
        let messageBox = document.getElementById("message");

        if (name === "") {
            messageBox.innerHTML = `<div class="alert alert-warning">⚠ กรุณากรอกชื่อหมวดหมู่</div>`;
            return;
        }

        fetch("http://localhost/cafeev2/api/save-category.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ name: name })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "success") {
                messageBox.innerHTML = `<div class="alert alert-success">✅ ${data.message}</div>`;
                document.getElementById("categoryForm").reset();
                loadCategories(); // โหลดใหม่หลังบันทึก
            } else {
                messageBox.innerHTML = `<div class="alert alert-danger">❌ ${data.message}</div>`;
            }
        })
        .catch(err => {
            messageBox.innerHTML = `<div class="alert alert-danger">❌ เกิดข้อผิดพลาด</div>`;
            console.error(err);
        });
    });
});

function loadCategories() {
    fetch("http://localhost/cafeev2/api/get-categories.php", )
    .then(res => res.json())
    .then(data => {
        let tbody = document.getElementById("categoryTable");
        tbody.innerHTML = "";

        if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="2" class="text-center">ไม่มีข้อมูล</td></tr>`;
        } else {
            data.forEach((cat, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${cat.name}</td>
                    </tr>
                `;
            });
        }
    })
    .catch(err => console.error(err));
}
