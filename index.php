<?php
session_start();
include("config/db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="google-signin-client_id" content="YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com">

  <title>Dr. Scooter Official - Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">
      <img src="assets/images/logo.png" alt="Logo" width="40" height="40" class="me-2">
      Dr. Scooter Official
    </a>
    <div>
      <a href="index.php" class="nav-link d-inline text-white">Dashboard</a>
      <a href="#" class="nav-link d-inline text-white" data-bs-toggle="modal" data-bs-target="#contactModal">Contact</a>
    </div>
  </div>
</nav>

<main>
  <!-- ABOUT / HERO with Parallax Background -->
  <section class="about-section text-center text-white d-flex align-items-center">
    <div class="container">
      <h1 class="fw-bold">Welcome to Dr. Scooter Official</h1>
      <p class="lead">
        Specialist in Vespa & Lambretta repair, restoration, and custom builds.<br>
        Serving scooter enthusiasts with passion since 2015.
      </p>
    </div>
  </section>

  <!-- GOOGLE SIGN-IN SECTION -->
  <section class="py-5 bg-light text-center">
    <div class="container">
      <?php if (!isset($_SESSION['user_email'])): ?>
        <h2 class="fw-bold">Are you a free user?</h2>
        <p class="lead">Login with Google to continue</p>

        <!-- Google Sign-In -->
        <div id="g_id_onload"
             data-client_id="YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com"
             data-login_uri="http://localhost/dr-scooter-official/google-callback.php"
             data-auto_prompt="false">
        </div>

        <div class="g_id_signin"
             data-type="standard"
             data-size="large"
             data-theme="outline"
             data-text="sign_in_with"
             data-shape="rectangular"
             data-logo_alignment="left">
        </div>
      <?php else: ?>
        <h2 class="fw-bold">Welcome, <?= $_SESSION['user_name']; ?>!</h2>
        <p class="lead">You are logged in as <?= $_SESSION['user_email']; ?></p>
        <img src="<?= $_SESSION['user_pic']; ?>" class="rounded-circle shadow" width="80">
        <br><br>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      <?php endif; ?>
    </div>
  </section>

  <!-- INFO CARDS -->
  <section class="container py-5">
    <div class="row text-center">
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">⚙️ Repairs</h5>
            <p class="card-text text=black">Complete scooter diagnostics, engine rebuilds, and servicing.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">🎨 Restorations</h5>
            <p class="card-text text=black">Classic Vespa & Lambretta restoration to original or custom style.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title">🛵 Custom Builds</h5>
            <p class="card-text text=black">Unique designs, modifications, and personalized scooter builds.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- OUR WORK CAROUSEL -->
  <section class="bg-dark py-5 text-white">
    <div class="container">
      <h2 class="text-center mb-4 text-white">Our Work</h2>

      <div id="workCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded shadow">
          <div class="carousel-item active">
            <img src="assets/images/work-1.jpg" class="d-block w-100" alt="Scooter Project 1">
            <div class="carousel-caption d-none d-md-block">
              <h5>Vespa Pickup Service & Restoration</h5>
            </div>
          </div>
          <div class="carousel-item">
            <img src="assets/images/work-2.jpg" class="d-block w-100" alt="Scooter Project 2">
            <div class="carousel-caption d-none d-md-block">
              <h5>Home Services</h5>
            </div>
          </div>
          <div class="carousel-item">
            <img src="assets/images/work-3.jpg" class="d-block w-100" alt="Scooter Project 3">
            <div class="carousel-caption d-none d-md-block">
              <h5>Lambretta Engine Upgrade</h5>
            </div>
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#workCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#workCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </section>

  <!-- BUSINESS HOURS -->
  <section class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="card-title">Business Hours</h4>
        <ul class="list-unstyled mb-3">
          <li><strong>Monday – Saturday:</strong> 9:00 AM – 6:00 PM</li>
          <li><strong>Sunday:</strong> CLOSED</li>
        </ul>
        <p class="status mb-0">Status: <span id="open-status" class="fw-bold"></span></p>
      </div>
    </div>
  </section>
</main>

<!-- FOOTER -->
<footer class="footer bg-dark text-white py-4 mt-5">
  <div class="container text-center">
    <div class="row mb-2">
      <div class="col-md-12">
        <p class="mb-1">
          <i class="bi bi-geo-alt-fill text-danger"></i> Cabuyao, Philippines |
          <i class="bi bi-telephone-fill text-warning"></i> 0906 220 4220 |
          <i class="bi bi-envelope-fill text-primary"></i>
          <a href="mailto:drscooterphofficial@gmail.com" class="text-info text-decoration-none">drscooterphofficial@gmail.com</a>
        </p>
      </div>
    </div>
    <div class="row">
      <div class="col-md-12">
        <small>© 2025 Dr. Scooter Official | All Rights Reserved</small>
      </div>
    </div>
  </div>
</footer>

<!-- CONTACT MODAL -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="contactModalLabel">Contact Us</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <!-- Contact Form -->
        <form id="contactForm">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4" required></textarea>
          </div>
          <button type="submit" class="btn btn-success w-100">Submit</button>
        </form>

        <!-- Alert Message (hidden at first) -->
        <div id="formAlert" class="alert mt-3 d-none"></div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://accounts.google.com/gsi/client" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>

<script>
// Save location
navigator.geolocation.getCurrentPosition(function(position) {
    let lat = position.coords.latitude;
    let lng = position.coords.longitude;

    fetch("save_location.php", {
        method: "POST",
        body: new URLSearchParams({latitude: lat, longitude: lng})
    });
});
</script>

</body>
</html>
