<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เกี่ยวกับเรา - Cafee58</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Mali&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: "Mali", cursive;
      background: linear-gradient(135deg, #fffdfd, #fff1f1);
    }

    h2 {
      font-weight: 700;
      color: #a83232;
      margin-bottom: 20px;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 20px;
      border: none;
      box-shadow: 0 6px 18px rgba(0,0,0,0.12);
      transition: all 0.3s ease-in-out;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 28px rgba(0,0,0,0.18);
    }

    .map-cafee58 {
      border-radius: 20px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    .highlight {
      color: #d12c2c;
      font-weight: bold;
    }

    .about-icon {
      font-size: 2rem;
      color: #ff4c4c;
    }

    .divider {
      height: 4px;
      width: 80px;
      background: #ff4c4c;
      margin: 0 auto 25px;
      border-radius: 10px;
    }
  </style>
</head>
<body>
<?php include 'component/navbar.php'; ?>

  <div class="container my-5">
    <div class="text-center mb-5">
      <h2>☕ เกี่ยวกับเรา</h2>
      <div class="divider"></div>
      <p class="text-muted">เพราะทุกแก้วของคุณมีความหมายสำหรับเรา 💖</p>
    </div>

    <div class="row align-items-center g-4">
      <!-- ฝั่งซ้าย: Google Map -->
      <div class="col-md-6 text-center">
        <iframe src="https://shorturl.at/tS4Bs" 
                width="100%" height="400" 
                style="border:0;" allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade" 
                class="map-cafee58"></iframe>
      </div>

      <!-- ฝั่งขวา: เกี่ยวกับเรา -->
      <div class="col-md-6">
        <div class="card p-4">
          <div class="card-body">
            <h4 class="card-title text-center about-icon">🍰</h4>
            <p class="card-text">
              ยินดีต้อนรับสู่ <span class="highlight">Cafee58</span>!  
              เราคือคาเฟ่ที่ใส่ใจทุกรายละเอียด ตั้งแต่การคัดสรรเมล็ดกาแฟคุณภาพ  
              ไปจนถึงวัตถุดิบสดใหม่ เพื่อให้คุณได้สัมผัสรสชาติที่ดีที่สุดทุกแก้ว
            </p>
            <p class="card-text">
              เรามีเมนูหลากหลายทั้ง <span class="highlight">กาแฟสด</span>,  
              <span class="highlight">ไอศกรีมโฮมเมด</span>, และ  
              <span class="highlight">เบเกอรี่โฮมเมด</span>  
              ที่จะเติมเต็มวันของคุณด้วยความสุขและความสดชื่น
            </p>
            <p class="card-text">
              🌟 นอกจากนี้ เรายังมีบริการ <span class="highlight">Delivery</span>  
              เพื่อความสะดวกสบายของคุณ ไม่ว่าคุณจะอยู่ที่ไหนก็สามารถ  
              เพลิดเพลินกับเมนูโปรดได้ทุกเวลา
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include 'component/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
