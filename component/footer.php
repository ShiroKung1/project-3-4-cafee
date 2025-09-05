<footer class="site-footer">
  <div class="footer-container">
    
    <!-- โลโก้ -->
    <div class="footer-logo">
      <h3>Cafee58</h3>
      <p>กาแฟรสชาติเยี่ยม บริการด้วยใจ ☕</p>
      <div class="social-icons">
        <a href="#"><i class="bi bi-facebook"></i></a>
        <a href="#"><i class="bi bi-instagram"></i></a>
        <a href="#"><i class="bi bi-line"></i></a>
      </div>
    </div>

    <!-- เมนูลิงก์ -->
    <div class="footer-links">
      <h4>เมนู</h4>
      <ul>
        <li><a href="index.php">🏠 หน้าหลัก</a></li>
        <li><a href="menu.php">📋 เมนูทั้งหมด</a></li>
        <li><a href="about.php">ℹ️ เกี่ยวกับเรา</a></li>
        <li><a href="contact.php">📞 ติดต่อเรา</a></li>
      </ul>
    </div>

    <!-- ติดต่อ -->
    <div class="footer-contact">
      <h4>ติดต่อ</h4>
      <p>📍 58/1 ถนนหลัก, กรุงเทพฯ</p>
      <p>📞 081-234-5678</p>
      <p>✉ cafe58@email.com</p>
    </div>
  </div>

  <div class="footer-bottom">
    <p>© 2025 Cafee58. All rights reserved.</p>
  </div>
</footer>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
.site-footer {
  background: linear-gradient(135deg, #2c2c2c, #1a1a1a);
  color: #eee;
  padding: 40px 0 15px;
  font-family: "Prompt", sans-serif;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 30px;
  max-width: 1200px;
  margin: auto;
  padding: 0 20px;
}

.footer-logo h3 {
  margin: 0 0 10px;
  font-size: 26px;
  color: #ffb347;
  font-weight: 700;
}

.footer-logo p {
  margin-bottom: 15px;
  font-size: 15px;
  color: #ccc;
}

.social-icons a {
  display: inline-block;
  margin: 0 8px;
  font-size: 22px;
  color: #ddd;
  transition: all 0.3s ease;
}
.social-icons a:hover {
  color: #ffb347;
  transform: scale(1.2) rotate(5deg);
}

.footer-links h4, 
.footer-contact h4 {
  font-size: 18px;
  margin-bottom: 12px;
  color: #ffb347;
  font-weight: 600;
}

.footer-links ul {
  list-style: none;
  padding: 0;
  margin: 0;
}
.footer-links li {
  margin-bottom: 10px;
}
.footer-links a {
  display: block;
  background: rgba(255,255,255,0.05);
  padding: 8px 12px;
  border-radius: 8px;
  color: #ddd;
  text-decoration: none;
  transition: all 0.3s ease;
}
.footer-links a:hover {
  color: #fff;
  background: #ffb347;
}

.footer-contact p {
  margin: 6px 0;
  font-size: 15px;
  color: #ccc;
}

.footer-bottom {
  text-align: center;
  border-top: 1px solid #444;
  padding-top: 12px;
  margin-top: 25px;
  font-size: 14px;
  color: #bbb;
}

/* 📱 Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    text-align: center;
    align-items: center;
    gap: 20px;
  }
  .footer-links ul {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .footer-links a {
    width: 100%;
    text-align: center;
  }
  .social-icons {
    margin-top: 12px;
  }
}
</style>
