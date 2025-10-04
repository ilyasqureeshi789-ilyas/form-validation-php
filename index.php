<?php
session_start();
// This page only shows the form and displays errors
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM HANDLING</title>
    <style>
        .error { color: red; font-size: 14px; }
        .form-group { margin-bottom: 15px; }
        input[type="text"] { padding: 8px; width: 250px; }
    </style>
</head>
<body>
    <h2>Registration Form</h2>
    
    <?php
    // Display errors from session
    if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
        foreach ($_SESSION['errors'] as $error) {
            echo "<div class='error'>$error</div>";
        }
        // Clear errors after displaying
        unset($_SESSION['errors']);
    }
    ?>

    <form action="validate.php" method="POST">
        <div class="form-group">
            Name: <input type="text" name="name" 
                   value="<?php echo isset($_SESSION['old_data']['name']) ? htmlspecialchars($_SESSION['old_data']['name']) : ''; ?>">
        </div>

        <div class="form-group">
            E-mail: <input type="text" name="email" 
                     value="<?php echo isset($_SESSION['old_data']['email']) ? htmlspecialchars($_SESSION['old_data']['email']) : ''; ?>">
        </div>

        <input type="submit" value="Submit">
    </form>
</body>
</html>

<?php
// Clear old data after displaying
if (isset($_SESSION['old_data'])) {
    unset($_SESSION['old_data']);
}
?>