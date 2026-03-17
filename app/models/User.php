<?php
class User {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function createUser($email, $password, $first_name, $last_name, $phone = '', $address = '') {
        // Check if user already exists
        if ($this->getUserByEmail($email)) {
            return ['success' => false, 'error' => 'Email already exists'];
        }
        
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        
        $stmt = $this->conn->prepare(
            "INSERT INTO users (email, password, first_name, last_name, phone, address) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        
        if (!$stmt) {
            return ['success' => false, 'error' => $this->conn->error];
        }
        
        $stmt->bind_param("ssssss", $email, $hashedPassword, $first_name, $last_name, $phone, $address);
        
        if ($stmt->execute()) {
            return ['success' => true, 'user_id' => $stmt->insert_id];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }
    
    public function authenticate($email, $password) {
        $user = $this->getUserByEmail($email);
        
        if (!$user) {
            return ['success' => false, 'error' => 'Invalid email or password'];
        }
        
        if (password_verify($password, $user['password'])) {
            // Remove password from returned user data
            unset($user['password']);
            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false, 'error' => 'Invalid email or password'];
        }
    }
    
    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    
    public function getUserById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user) {
            unset($user['password']);
        }
        return $user;
    }
    
    public function updateUser($id, $data) {
        $updates = [];
        $params = [];
        $types = "";
        
        if (isset($data['first_name'])) {
            $updates[] = "first_name = ?";
            $params[] = $data['first_name'];
            $types .= "s";
        }
        if (isset($data['last_name'])) {
            $updates[] = "last_name = ?";
            $params[] = $data['last_name'];
            $types .= "s";
        }
        if (isset($data['phone'])) {
            $updates[] = "phone = ?";
            $params[] = $data['phone'];
            $types .= "s";
        }
        if (isset($data['address'])) {
            $updates[] = "address = ?";
            $params[] = $data['address'];
            $types .= "s";
        }
        
        if (empty($updates)) {
            return ['success' => true, 'message' => 'No updates'];
        }
        
        $params[] = $id;
        $types .= "i";
        
        $query = "UPDATE users SET " . implode(", ", $updates) . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            return ['success' => true, 'message' => 'User updated successfully'];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }
    
    // Legacy methods for backward compatibility
    public function register($email, $name, $password) {
        $names = explode(' ', $name, 2);
        $first_name = $names[0];
        $last_name = $names[1] ?? '';
        return $this->createUser($email, $password, $first_name, $last_name);
    }
    
    public function login($email, $password) {
        return $this->authenticate($email, $password);
    }
}
