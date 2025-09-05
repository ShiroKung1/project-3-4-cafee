<!-- admin/login.php -->
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>เข้าสู่ระบบแอดมิน - Cafee58</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mali&family=Pacifico&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    body {
      font-family: 'Mali', cursive;
      background: linear-gradient(135deg, #f3e5ab, #d7a86e);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-box {
      background: rgba(255, 248, 240, 0.95);
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
      width: 100%;
      max-width: 400px;
      text-align: center;
      backdrop-filter: blur(8px);
      transition: 0.3s;
    }
    .login-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    }
    .login-box h4 {
      font-family: 'Pacifico', cursive;
      color: #6f4e37;
      margin-bottom: 25px;
      font-size: 1.6rem;
    }
    .form-label {
      font-weight: bold;
      color: #5a3e2e;
    }
    .form-control {
      border-radius: 12px;
      border: 1px solid #d0bfa8;
      transition: 0.3s;
    }
    .form-control:focus {
      border-color: #a56c4f;
      box-shadow: 0 0 8px rgba(165,108,79,0.3);
    }
    .btn-login {
      background: linear-gradient(135deg, #d7a86e, #a56c4f);
      border: none;
      border-radius: 14px;
      color: white;
      font-weight: bold;
      padding: 12px;
      font-size: 1.1rem;
      transition: 0.3s ease;
    }
    .btn-login:hover {
      background: linear-gradient(135deg, #c18a54, #8c5a3e);
      transform: scale(1.05);
      box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    }
    .btn-login:active {
      transform: scale(0.95);
    }
  </style>
</head>
<body>
  <div class="login-box">
    <h4>☕ เข้าสู่ระบบแอดมิน</h4>
    <form id="login-form">
      <div class="mb-3 text-start">
        <label for="username" class="form-label">ชื่อผู้ใช้</label>
        <input type="text" class="form-control" id="username" required placeholder="admin" autofocus>
      </div>
      <div class="mb-3 text-start">
        <label for="password" class="form-label">รหัสผ่าน</label>
        <input type="password" class="form-control" id="password" required placeholder="••••••">
      </div>
      <button type="submit" class="btn btn-login w-100">เข้าสู่ระบบ</button>
    </form>
  </div>

<script>
document.getElementById('login-form').addEventListener('submit', function(e) {
  e.preventDefault();

  const username = document.getElementById('username').value.trim();
  const password = document.getElementById('password').value.trim();
  const btn = document.querySelector(".btn-login");

  btn.disabled = true;
  btn.innerText = "กำลังเข้าสู่ระบบ...";

  // ใช้ relative path เพื่อหลีกเลี่ยง ERR_INTERNET_DISCONNECTED
  fetch("http://localhost/cafeev2/api/check-login.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ username, password })
  })

  .then(res => res.json())
  .then(data => {
    if(data.status === "success"){
      Swal.fire({
        icon: "success",
        title: "เข้าสู่ระบบสำเร็จ",
        text: "กำลังพาไปยังหน้าแดชบอร์ด...",
        showConfirmButton: false,
        timer: 2000
      }).then(() => {
        window.location.replace("admindashbord.php"); // แก้ชื่อ dashboard ให้ถูก
      });
    } else {
      Swal.fire({
        icon: "error",
        title: "เข้าสู่ระบบล้มเหลว",
        text: data.message || "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง"
      });
      btn.disabled = false;
      btn.innerText = "เข้าสู่ระบบ";
    }
  })
  .catch(err => {
    Swal.fire({
      icon: "error",
      title: "เกิดข้อผิดพลาด",
      text: err.message
    });
    btn.disabled = false;
    btn.innerText = "เข้าสู่ระบบ";
  });
});
</script>
</body>
</html>
