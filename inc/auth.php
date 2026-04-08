<?php
require_once 'config.php';

// Handle registration
function registerUser($name, $email, $password, $confirm_password) {
    global $pdo;
    
    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        return "All fields are required";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format";
    }
    
    if ($password !== $confirm_password) {
        return "Passwords do not match";
    }
    
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }
    
    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return "Email already registered";
    }
    
    // Create user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    
    if ($stmt->execute([$name, $email, $hashed_password])) {
        return true;
    }
    
    return "Registration failed";
}

// Handle login
function loginUser($email, $password) {
    global $pdo;
    
    if (empty($email) || empty($password)) {
        return "Email and password are required";
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        return true;
    }
    
    return "Invalid email or password";
}
?>