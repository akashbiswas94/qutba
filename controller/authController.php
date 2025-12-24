<?php
include_once('database.php');

class AuthController {
    private $db;

    // FIXED constructor
    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }

    public function login($qutid, $password) {

        $query = "SELECT * FROM qutba_user WHERE qut_id = :qutid LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":qutid", $qutid);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {

                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                // FIXED → your previous code had wrong syntax
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['user_id']   = $user['qut_id'];
                $_SESSION['user_name'] = $user['full_name'];

                return true;
            }
        }
        return false;
    }

    public function register($name, $contact, $qut_id, $email, $password) {

        // Check if QUT ID already exists
        $check = $this->db->prepare("SELECT qut_id FROM qutba_user WHERE qut_id = :qutid LIMIT 1");
        $check->bindParam(":qutid", $qut_id);
        $check->execute();

        if ($check->rowCount() > 0) {
            return "QUT ID already registered";
        }

        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $query = "INSERT INTO qutba_user (full_name, contact, qut_id, email, password, user_type,status) 
                  VALUES (:name, :contact, :qut_id, :email, :password, '2','1')";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":contact", $contact);
        $stmt->bindParam(":qut_id", $qut_id);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashed);

        if ($stmt->execute()) {
            return true;
        } else {
            return "Something went wrong";
        }
    }

    public function getMemberById($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM qutba_user WHERE qut_id = :id LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function changePassword($id, $current, $new, $confirm)
    {
        if ($new !== $confirm) {
            return "New passwords do not match.";
        }

        if (strlen($new) < 6) {
            return "Password must be at least 6 characters.";
        }

        // Get current password hash
        $stmt = $this->db->prepare(
            "SELECT password FROM qutba_user WHERE qut_id = :id"
        );
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($current, $user['password'])) {
            return "Current password is incorrect.";
        }

        $newHash = password_hash($new, PASSWORD_DEFAULT);

        $update = $this->db->prepare(
            "UPDATE qutba_user SET password = :pwd WHERE qut_id = :id"
        );

        return $update->execute([
            ':pwd' => $newHash,
            ':id' => $id
        ]);
    }

    public function updateOwnProfile($id, $name, $contact)
    {
        $stmt = $this->db->prepare(
            "UPDATE qutba_user
            SET full_name = :name,
                contact = :contact
            WHERE qut_id = :id"
        );

        return $stmt->execute([
            ':name' => $name,
            ':contact' => $contact,
            ':id' => $id
        ]);
    }

    public function checkLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public function logout() {
        session_start();
        session_unset();
        session_destroy();
    }
}
