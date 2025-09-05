<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="img/Cafe 58 Logo.png" alt="Cafèé58 Logo" 
           class="img-fluid me-2" style="max-height: 50px;">
      <span class="fw-bold" style="font-family: 'Mali', cursive; font-size: 20px; color:#444;">
        Caféé 58
      </span>
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
      aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <i class="bi bi-list" style="font-size: 1.8rem; color:#444;"></i>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-center mt-3 mt-lg-0" id="navbarContent">
      <ul class="navbar-nav mb-2 mb-lg-0 gap-3" style="font-family: 'Mali', cursive; font-size:18px;">
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="index.php">🏠 Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="promote.php">📋 Menu</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold" href="about.php">📞 Contact</a>
        </li>
      </ul>
    </div>

    <!-- Admin -->
    <div class="d-flex ms-lg-3 mt-2 mt-lg-0">
      <a class="btn btn-outline-dark rounded-circle d-flex align-items-center justify-content-center" 
         href="admin/login.php" title="Admin Login" style="width:40px; height:40px;">
        <i class="bi bi-person-lock"></i>
      </a>
    </div>
  </div>
</nav>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
  /* ปรับ hover effect ของเมนู */
  .navbar-nav .nav-link {
    transition: color 0.2s ease-in-out, transform 0.2s ease-in-out;
  }
  .navbar-nav .nav-link:hover {
    color: #ff5722;
    transform: translateY(-2px);
  }
</style>
