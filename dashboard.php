<!-- dashboard.html -->
<?php
require_once 'login_verify.php';
require_once 'user.php';
require_once 'db.php';
$db = new Database();
$conn = $db->connect();
$user = new User($conn);
$currentUser = $user->getById($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" type="image/x-icon">

  <title>Student Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css" />
  <style>

  </style>
</head>

<body>
  <div class="d-flex min-vh-100 flex-column">
    <div class="d-flex flex-grow-1">
      <!-- Sidebar -->
      <div class="bg-pink sidebar p-4 min-vh-90">
        <h3 class="text-white mb-4">🎀 IIMS College</h3>
        <ul class="nav flex-column">
          <li class="nav-item mb-3"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item mb-3"><a class="nav-link text-white" href="profile.php">Profile</a></li>
          <li class="nav-item mb-3"><a class="nav-link text-white" href="logout.php">Logout</a></li>
        </ul>
        <div class="mt-auto text-white small d-none">Need help? 💡</div>
      </div>

      <!-- Main Content -->
      <div class="flex-grow-1 d-flex flex-column">
        <!-- Topbar -->
        <div class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center">
          <div>📅 <?php echo date('j F Y'); ?></div>
          <div><strong>Hi, <?php echo $_SESSION['name']; ?>!</strong></div>
        </div>

        <!-- Main Page Content -->
        <div class="p-4 flex-grow-1">
          <div class="card bg-light-pink p-4 rounded-4 border-0 d-flex flex-md-row align-items-center justify-content-between">
            <div>
              <h4>Welcome back, <?php echo $_SESSION['name']; ?>! 🎓</h4>
              <p class="text-muted">Your personalized student space is here!</p>
              <a href="profile.php" class="btn btn-pastel">Update Profile</a>
            </div>
            <?php
            $file_path = $currentUser->profile_photo;
            if (!file_exists($file_path)) {
              $currentUser->profile_photo = 'https://cdn-icons-png.flaticon.com/512/3468/3468371.png';
            }
            ?>
            <img src="<?php echo $currentUser->profile_photo; ?>" alt="Cute Book" class="cute-img ms-4" />
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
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
  </div>

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>

  <script src="jquery.min.js" type="text/javascript"> </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>