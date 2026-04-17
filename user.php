<?php
class User
{
    private $conn;
    private $table = "tbl_users";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Register a new user with profile photo
    public function register($name, $email, $phone, $course, $password)
    {
        // First check if email already exists
        $checkStmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE email = ?");
        $checkStmt->execute([$email]);

        if ($checkStmt->rowCount() > 0) {
            return false; // Email already exists
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("
            INSERT INTO {$this->table} 
            (name, email, phone, course, password, profile_photo)
            VALUES (?, ?, ?, ?, ?, '')
        ");

        return $stmt->execute([$name, $email, $phone, $course, $hashedPassword]);
    }

    // Login using username/email and password
    public function login($Email, $password)
    {
        $stmt = $this->conn->prepare("
            SELECT * FROM {$this->table}
            WHERE email = ?
            LIMIT 1
        ");
        $stmt->execute([$Email]);
        $user = $stmt->fetch();
        // $hashp=password_hash($user->password, PASSWORD_DEFAULT);
        // echo"$hashp";

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }

        return false;
    }

    // Update profile (optionally with photo & password)
    public function updateProfile($id, $name, $email, $phone, $course, $profile_photo = null, $password = null)
    {
        if (!empty($password) && !empty($profile_photo)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE {$this->table} SET name=?, email=?, phone=?, course=?, password=?, profile_photo=? WHERE id=?";
            return $this->conn->prepare($sql)->execute([$name, $email, $phone, $course, $hashed, $profile_photo, $id]);
        } elseif (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE {$this->table} SET name=?, email=?, phone=?, course=?, password=? WHERE id=?";
            return $this->conn->prepare($sql)->execute([$name, $email, $phone, $course, $hashed, $id]);
        } elseif (!empty($profile_photo)) {
            $sql = "UPDATE {$this->table} SET name=?, email=?, phone=?, course=?, profile_photo=? WHERE id=?";
            return $this->conn->prepare($sql)->execute([$name, $email, $phone, $course, $profile_photo, $id]);
        } else {
            $sql = "UPDATE {$this->table} SET name=?, email=?, phone=?, course=? WHERE id=?";
            return $this->conn->prepare($sql)->execute([$name, $email, $phone, $course, $id]);
        }
    }



    public function getById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function emailExists($email, $excludeId = 0)
    {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE email = ? AND id != ?");
        $stmt->execute([$email, $excludeId]);
        return $stmt->fetch() ? true : false;
    }

    public function usernameExists($username, $excludeId = 0)
    {
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE username = ? AND id != ?");
        $stmt->execute([$username, $excludeId]);
        return $stmt->fetch() ? true : false;
    }

    public function exists($username, $email)
    {
        $stmt = $this->conn->prepare("
            SELECT COUNT(*) as count FROM {$this->table}
            WHERE username = ? OR email = ?
        ");
        $stmt->execute([$username, $email]);
        $result = $stmt->fetch();
        return $result->count > 0;
    }
}
