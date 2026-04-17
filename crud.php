<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'user.php';
$db = new Database();
$conn = $db->connect();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'login':
            $user = new user($conn);
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $login = $user->login($email, $password);
            if ($login) {
                session_start();
                $_SESSION['user_id']    = $login->id;
                $_SESSION['email']      = $login->email;
                $_SESSION['name']       = $login->name;

                $response = ['status' => 'success', 'message' => 'Login successful!'];
                echo json_encode($response);
            } else {
                $response = ['status' => 'error', 'message' => 'Invalid email or password.'];
                echo json_encode(value: $response);
            }
            break;

        case 'register':
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $course = trim($_POST['course'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = new User($conn);
            $registered = $user->register($name, $email, $phone, $course, $password);

            if ($registered) {
                echo json_encode(['status' => 'success', 'message' => 'Registration successful. You can now log in.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Registration failed. Email already exists.']);
            }
            break;

        case 'update_profile':
            session_start();
            $user = new User($conn);
            $id = $_SESSION['user_id'] ?? 0;

            $name   = trim($_POST['name'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $phone  = trim($_POST['phone'] ?? '');
            $course = trim($_POST['course'] ?? '');
            $password = $_POST['password'] ?? '';

            // File upload (optional)
            $profile_photo = $_POST['old_photo'] ?? null;
            $remove_photo = $_POST['remove_photo'] ?? '0';

            if (!empty($_FILES['profile_photo']['name'])) {
                $targetDir = "uploads/";
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0777, true);
                }
                $filename = uniqid("user_", true) . "." . pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION);
                $targetFile = $targetDir . $filename;

                if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $targetFile)) {
                    // Delete old if exists
                    if (!empty($profile_photo) && file_exists($profile_photo)) {
                        unlink($profile_photo);
                    }
                    $profile_photo = $targetFile;
                }
            } elseif ($remove_photo == '1' && !empty($profile_photo) && file_exists($profile_photo)) {
                unlink(filename: $profile_photo);
                $profile_photo = null;
            }

            $updated = $user->updateProfile($id, $name, $email, $phone, $course, $profile_photo, $password);

            if ($updated) {
                $_SESSION['name'] = $name; // update session
                echo json_encode(['status' => 'success', 'message' => 'Profile updated successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to update profile.']);
            }
            break;
    }
}
