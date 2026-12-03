<?php
session_start();

class Database {
    public $host = "localhost";
    public $user = "root";
    public $pass = "";
    public $dbname = "techshop";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
    }
}

class User extends Database {
    public function signup($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);
        return $stmt->execute();
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['user'] = $result;
            return true;
        }
        return false;
    }
}

class Admin extends Database {
    public function signup($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hash);
        return $stmt->execute();
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['admin'] = $result;
            return true;
        }
        return false;
    }
}

// Handle incoming request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    // Validate required fields
    $required_fields = ['name', 'email', 'password'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
            $missing_fields[] = $field;
        }
    }
    
    if (!empty($missing_fields)) {
        echo "Missing required fields: " . implode(', ', $missing_fields);
        exit;
    }
    
    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password']);
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit;
    }
    
    switch ($action) {
        case 'user_signup':
            $user = new User();
            try {
                $result = $user->signup($name, $email, $password);
                echo $result ? "User registered successfully." : "Error registering user.";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            break;

        case 'user_login':
            $user = new User();
            try {
                $result = $user->login($email, $password);
                echo $result ? "User login successful." : "Invalid email or password.";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            break;

        case 'admin_signup':
            $admin = new Admin();
            try {
                $result = $admin->signup($name, $email, $password);
                echo $result ? "Admin registered successfully." : "Error registering admin.";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            break;

        case 'admin_login':
            $admin = new Admin();
            try {
                $result = $admin->login($email, $password);
                echo $result ? "Admin login successful." : "Invalid admin credentials.";
            } catch (Exception $e) {
                echo "Error: " . $e->getMessage();
            }
            break;

        default:
            echo "Unknown action.";
    }
} else {
    echo "Invalid request.";
}
?>
