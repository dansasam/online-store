<?php
class AuthController {
    private $user;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        $this->user = new User($conn);
    }
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            
            if (empty($email) || empty($password)) {
                $error = 'Email and password are required';
            } else {
                $user_data = $this->user->login($email, $password);
                
                if ($user_data) {
                    $_SESSION['user_id'] = $user_data['id'];
                    $_SESSION['user_email'] = $user_data['email'];
                    $_SESSION['user_name'] = $user_data['name'];
                    
                    header("Location: /online_store_mvc/");
                    exit;
                } else {
                    $error = 'Invalid email or password';
                }
            }
        }
        
        include dirname(__DIR__) . '/views/auth/login.php';
    }
    
    public function register() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';
            
            if (empty($email) || empty($name) || empty($password)) {
                $error = 'All fields are required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email format';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters';
            } elseif ($password !== $password_confirm) {
                $error = 'Passwords do not match';
            } else {
                if ($this->user->register($email, $name, $password)) {
                    header("Location: /online_store_mvc/auth/login?msg=Registration successful");
                    exit;
                } else {
                    $error = 'Email already exists or registration failed';
                }
            }
        }
        
        include dirname(__DIR__) . '/views/auth/register.php';
    }
    
    public function logout() {
        session_destroy();
        header("Location: /online_store_mvc/");
        exit;
    }
}
?>
