<!-- register.html -->
<?php
require_once 'login_verify.php';
require_once 'db.php';
require_once 'user.php';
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
  <title>Register</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" type="image/x-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Nunito&display=swap" rel="stylesheet">
  <link href="style.css" rel="stylesheet">

</head>

<body>
  <div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <div class="bg-pink sidebar min-vh-100 p-4">
      <h3 class="text-white mb-4">🎀 IIMS College</h3>
      <ul class="nav flex-column">
        <li class="nav-item mb-3"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item mb-3"><a class="nav-link text-white" href="profile.php">Profile</a></li>
        <li class="nav-item mb-3"><a class="nav-link text-white" href="logout.php">Logout</a></li>
      </ul>
      <div class="mt-auto text-white small d-none">Need help? 💡</div>
    </div>

    <!-- Page Content -->
    <div class="flex-grow-1">
      <!-- Topbar -->
      <div class="bg-white shadow-sm p-3 d-flex justify-content-between align-items-center">
        <div>📅 <?php echo date('j F Y'); ?></div>
        <div><strong>Hi, <?php echo $_SESSION['name']; ?>!</strong></div>
      </div>
      <div class="flex-grow-1">
        <!-- Welcome Banner -->
        <div class="p-4">
          <div class="register-box">
            <img src="https://cdn-icons-png.flaticon.com/512/3468/3468371.png" alt="Books" class="cute-img" />
            <h2>Student Profile </h2>

            <div class="container py-5">
              <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                  <div class="register-box p-4 shadow-sm rounded bg-white">
                    <form id="profile-form">
                      <input type="hidden" name="id" value="<?= $currentUser->id ?>">

                      <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($currentUser->name) ?>" class="form-control" required />
                      </div>

                      <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($currentUser->email) ?>" class="form-control" required />
                      </div>

                      <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($currentUser->phone) ?>" class="form-control" required />
                      </div>

                      <div class="mb-3">
                        <label for="course" class="form-label">Course</label>
                        <input type="text" id="course" name="course" value="<?= htmlspecialchars($currentUser->course) ?>" class="form-control" required />
                      </div>

                      <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control" />
                      </div>

                      <div class="mb-3">
                        <label for="photo" class="form-label">Profile Photo</label><br>

                        <?php
                        $photoExists = !empty($currentUser->profile_photo) && file_exists('uploads/' . $currentUser->profile_photo);
                        $photoPath = $photoExists ? 'uploads/' . $currentUser->profile_photo : '';
                        ?>

                        <?php if ($photoExists) : ?>
                          <img src="<?= $photoPath ?>" id="previewImage" alt="Profile" class="img-thumbnail mb-2" style="width:100px;">
                          <br>
                          <button type="button" class="btn btn-danger btn-sm mb-2" id="removePhotoBtn">Remove Image</button>
                        <?php else : ?>
                          <img src="" id="previewImage" style="display:none;" class="img-thumbnail mb-2" width="100">
                        <?php endif; ?>

                        <input type="file" id="photo" name="profile_photo" accept="image/*" class="form-control mt-2">
                        <input type="hidden" name="old_photo" value="<?= $currentUser->profile_photo ?>">
                        <input type="hidden" id="remove_photo_flag" name="remove_photo" value="0">
                      </div>

                      <div id="profile_msg" class="mt-3"></div>

                      <button type="submit" class="btn bg-light-pink w-100" id="profile-submit">Update</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>

          </div>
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

  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>

  <script src="jquery.min.js" type="text/javascript"> </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    jQuery(document).ready(function() {
      jQuery("#profile-form").on("submit", function(e) {
        e.preventDefault();

        let form = this;
        let formData = new FormData(form);
        formData.append("action", "update_profile");

        jQuery("#profile-submit").prop("disabled", true).text("Updating...");

        jQuery.ajax({
          url: "crud.php",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          dataType: "json",
          success: function(response) {
            if (response.status === 'success') {
              jQuery("#profile_msg").html(response.message)
                .removeClass().addClass("alert alert-success")
                .fadeIn().delay(2000).fadeOut();
            } else {
              jQuery("#profile_msg").html(response.message)
                .removeClass().addClass("alert alert-danger")
                .fadeIn().delay(3000).fadeOut();
            }
            jQuery("#profile-submit").prop("disabled", false).text("Update");
          },
          error: function() {
            jQuery("#profile_msg").html("Something went wrong.")
              .removeClass().addClass("alert alert-danger")
              .fadeIn().delay(3000).fadeOut();
            jQuery("#profile-submit").prop("disabled", false).text("Update");
          }
        });
      });
    });
    jQuery(document).ready(function() {
      // Preview on file change
      jQuery("#photo").on("change", function() {
        const input = this;
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          reader.onload = function(e) {
            jQuery("#previewImage").attr("src", e.target.result).show();
          };
          reader.readAsDataURL(input.files[0]);
        }
      });

      // Remove image logic
      jQuery("#removePhotoBtn").on("click", function() {
        jQuery("#previewImage").hide().attr("src", "");
        jQuery("#photo").val('');
        jQuery("#remove_photo_flag").val("1");
        jQuery(this).hide();
      });
    });
  </script>


</body>

</html>