<?php
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    // Initialize errors array
    $errors = [];
    
    // === VALIDATION RULES ===
    
    // Name validation
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters long";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
        $errors[] = "Name can only contain letters and spaces";
    }
    
    // Email validation
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // === CHECK VALIDATION RESULTS ===
    
    if (!empty($errors)) {
        // If errors exist, store them in session and redirect back
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = [
            'name' => $name,
            'email' => $email
        ];
        header("Location: index.php");
        exit();
    } else {
        // If no errors, redirect to welcome page
        $_SESSION['valid_data'] = [
            'name' => $name,
            'email' => $email
        ];
        header("Location: welcome.php");
        exit();
    }
    
} else {
    // If someone tries to access directly, redirect to form
    header("Location: index.php");
    exit();
}
?>