<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" type="image/x-icon">
  
  <title>Register</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet" />
  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff0f5;
      min-height: 100vh;
      margin: 0;
      display: flex;
      flex-direction: column;
      animation: fadeIn 1.2s ease-in-out both;
    }

    main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
    }

    .register-box {
      background: #ffffff;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 8px 20px rgba(180, 200, 255, 0.2);
      width: 100%;
      max-width: 500px;
      animation: fadeInUp 1s ease forwards;
    }

    h2 {
      text-align: center;
      color: #6b5b95;
      margin-bottom: 30px;
    }

    label {
      font-weight: 600;
      color: #d36f94;
      margin-bottom: 6px;
    }

    input[type="text"],
    input[type="email"],
    input[type="tel"],
    input[type="password"],
    input[type="file"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #cce7f6;
      background-color: #f9fbff;
      border-radius: 10px;
      margin-bottom: 20px;
      transition: border-color 0.3s;
    }

    input:focus {
      border-color: #a0d4ff;
      box-shadow: 0 0 8px #a0d4ff66;
      outline: none;
    }

    .btn-register {
      background-color: #f8a5c2;
      color: white;
      font-weight: bold;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      width: 100%;
      transition: 0.3s ease;
    }

    .btn-register:hover {
      background-color: #e684a4;
      animation: wiggle 0.3s ease-in-out;
    }

    #register_msg {
      min-height: 30px;
    }

    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(30px);
      }

      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes wiggle {

      0%,
      100% {
        transform: rotate(0deg);
      }

      25% {
        transform: rotate(1deg);
      }

      50% {
        transform: rotate(-1deg);
      }

      75% {
        transform: rotate(1deg);
      }
    }

    .bg-pink {
      background-color: #f7a8c3;
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-pink">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php"><img src="iims.png" width="50px" alt="IIMS Logo"></a>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
              Menu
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

  <main>
    <div class="register-box">
      <h2>Register</h2>
      <form id="register-form" enctype="multipart/form-data" autocomplete="off">
        <input type="hidden" name="id" value="" />

        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required value="" />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="" />

        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" required value="" />

        <label for="course">Course</label>
        <input type="text" id="course" name="course" required value="" />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required value="" />

        <div id="register_msg" class="mt-2"></div>
        <button type="submit" class="btn-register">Register</button>
      </form>
    </div>
  </main>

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
    document.getElementById("year").textContent = new Date().getFullYear();

    jQuery(document).ready(function() {
      jQuery("#register-form").on("submit", function(e) {
        e.preventDefault();

        var formData = new FormData(this);
        formData.append('action', 'register');

        jQuery(".btn-register").prop("disabled", true).text("Registering...");

        jQuery.ajax({
          url: "crud.php",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "json",
          success: function(response) {
            if (response.status === 'success') {
              jQuery("#register_msg").html(response.message)
                .removeClass().addClass("alert alert-success")
                .fadeIn().delay(2000).fadeOut();
              jQuery(".btn-register").prop("disabled", false).text("Register");
              // Optionally redirect after success
              setTimeout(() => {
                window.location.href = "login.php";
              }, 2000);
            } else {
              jQuery("#register_msg").html(response.message)
                .removeClass().addClass("alert alert-danger")
                .fadeIn().delay(3000).fadeOut();
              jQuery(".btn-register").prop("disabled", false).text("Register");
            }
          },
          error: function() {
            jQuery("#register_msg").html("Something went wrong. Please try again.")
              .removeClass().addClass("alert alert-danger")
              .fadeIn().delay(3000).fadeOut();
            jQuery(".btn-register").prop("disabled", false).text("Register");
          }
        });
      });
    });
  </script>
</body>

</html>