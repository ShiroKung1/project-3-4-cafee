<?php include("../component/sidebar.php"); ?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เปลี่ยนรหัสผ่าน - Cafee58</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #fff6f6, #ffeaea);
      font-family: "Prompt", sans-serif;
    }

    .change-password-card {
      max-width: 450px;
      margin: 60px auto;
      background: white;
      border-radius: 18px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
      padding: 30px;
    }

    .change-password-card h3 {
      color: #a83232;
      font-weight: bold;
      margin-bottom: 20px;
      text-align: center;
    }

    .btn-custom {
      background: linear-gradient(135deg, #ff3b3b, #d10000);
      color: #fff;
      font-weight: bold;
      border-radius: 10px;
      transition: 0.3s;
    }
    .btn-custom:hover {
      background: linear-gradient(135deg, #d10000, #ff3b3b);
      transform: scale(1.03);
    }
  </style>
</head>
<body>

  <div class="change-password-card">
    <h3>🔑 เปลี่ยนรหัสผ่าน</h3>
    <form action="process-change-password.php" method="POST">
      <div class="mb-3">
        <label class="form-label">รหัสผ่านเดิม</label>
        <input type="password" name="old_password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">รหัสผ่านใหม่</label>
        <input type="password" name="new_password" class="form-control" minlength="6" required>
      </div>
      <div class="mb-3">
        <label class="form-label">ยืนยันรหัสผ่านใหม่</label>
        <input type="password" name="confirm_password" class="form-control" minlength="6" required>
      </div>
      <button type="submit" class="btn btn-custom w-100">บันทึกการเปลี่ยนแปลง</button>
    </form>
  </div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
