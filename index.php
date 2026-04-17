<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" type="image/x-icon">
  <title>Homepage</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
  <style>
    .bg-pink {
      background-color: #f7a8c3;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background-color: white;
      padding-top: 70px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-content {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 15px;
      /* Added horizontal padding */
    }

    .cookie-card {
      background-color: #ffe4ec;
      border: 2px solid #f8a5c2;
      border-radius: 20px;
      padding: 30px 25px;
      box-shadow: 0 10px 20px rgba(255, 192, 203, 0.15);
      animation: float 3s ease-in-out infinite;
      width: 100%;
      max-width: 900px;
      /* Limits width but keeps responsive */
      margin: 0 auto;
      /* Centers the card */
    }

    /* Rest of your existing styles remain the same */
    .cookie-card h2 {
      font-family: 'Pacifico', cursive;
      font-size: 26px;
      color: #c05585;
      margin-bottom: 10px;
    }

    .cookie-card p {
      color: #5e5e5e;
      font-size: 15px;
      font-weight: 500;
      max-width: 340px;
    }

    .btn-pastel {
      background-color: #f8a5c2;
      color: white;
      border: none;
      padding: 10px 20px;
      font-weight: 600;
      border-radius: 10px;
      transition: 0.3s ease;
    }

    .btn-pastel:hover {
      background-color: #e684a4;
    }

    .cute-img {
      width: 100px;
      animation: float 3s ease-in-out infinite;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-8px);
      }
    }

    footer {
      background-color: #343a40;
      color: white;
      padding: 12px 0;
      font-size: 14px;
      width: 100%;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-pink fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php"><img src="iims.png" width="50px"></a>

      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              <?php echo htmlspecialchars($_SESSION['username'] ?? 'Menu'); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="index.php">Home</a></li>
              <li><a class="dropdown-item" href="dashboard.php">Dashboard</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="main-content">
    <div class="container"> <!-- Added Bootstrap container for proper spacing -->
      <div class="cookie-card p-4 d-flex flex-md-row align-items-center justify-content-between">
        <div>
          <h2>Hello, Smart Cookie! 🍪</h2>
          <p>Your student portal is now your study buddy!</p>
          <a href="login.php" class="btn btn-pastel mt-3">Login</a>
          <a href="register.php" class="btn btn-pastel mt-3">Register</a>
        </div>
        <img src="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" alt="Cute Book" class="cute-img ms-4" />
      </div>
    </div>
  </div>

  <footer class="bg-pink text-white text-center text-lg-start py-3">
    <div class="container d-flex justify-content-between align-items-center flex-wrap">
      <div class="mb-2 mb-lg-0">
        <strong>Evengila Tuladhar</strong>
      </div>
      <div>
        &copy; <span id="year"></span> All rights reserved.
      </div>
    </div>
  </footer>

  <script src="jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Auto update the year
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>
</body>

</html>