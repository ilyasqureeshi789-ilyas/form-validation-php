<?php
session_start();

// Check if valid data exists in session
if (!isset($_SESSION['valid_data'])) {
    header("Location: index.php");
    exit();
}

// Get data from session
$name = htmlspecialchars($_SESSION['valid_data']['name']);
$email = htmlspecialchars($_SESSION['valid_data']['email']);

// Clear session data
unset($_SESSION['valid_data']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome <?php echo $name; ?>!</h2>
    <p>Your email address is: <?php echo $email; ?></p>
    <p><a href="index.php">Go back to form</a></p>
</body>
</html>