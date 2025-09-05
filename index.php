<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cafèé58</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mali:wght@500;700&display=swap" rel="stylesheet">
  <style>
    body {
      background-image: url('img/bg.jpg');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      font-family: 'Mali', cursive;
      margin: 0;
    }

    /* overlay มัวๆ บน bg */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(6px);
      z-index: -1;
    }

    /* โลโก้ */
    .logo img {
      width: 50%;
      max-width: 400px;
      filter: drop-shadow(0 5px 12px rgba(0,0,0,0.3));
    }

    /* hero title */
    .hero h1 {
      font-size: 80px;
      font-weight: 700;
      background: linear-gradient(135deg, #6f4e37, #d7a86e);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
    }

    /* ปุ่ม menu */
    .glass-btn {
      background: rgba(255,255,255,0.4);
      backdrop-filter: blur(12px);
      border: 2px solid rgba(255,255,255,0.6);
      border-radius: 30px;
      font-size: 1.3rem;
      font-weight: bold;
      color: #6f4e37;
      padding: 12px 40px;
      transition: 0.3s ease;
    }
    .glass-btn:hover {
      background: linear-gradient(135deg, #d7a86e, #a56c4f);
      color: #fff;
      transform: scale(1.08);
      box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
  </style>
</head>
<body>

<!------ Navbar start ------>
<?php include 'component/navbar.php'; ?>

<!-- โลโก้ -->
<div class="logo text-center my-4">
  <img src="img/Cafe 58 Logo.png" alt="Cafee58 Banner">
</div>

<!-- Hero Section -->
<section class="hero text-center py-5">
  <div class="container">
    <h1>☕ Cafèé58 Coffee & Icecream</h1>
    <div class="mt-5 d-flex justify-content-center gap-3">
      <a href="Promote.php" class="glass-btn">☕ Menu</a>
    </div>
  </div>
</section>

</body>
</html>
  <?php include 'component/footer.php'; ?>