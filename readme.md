FLOW EXPLANATION:
✅ User Journey:
User visits index.php → Sees form

User submits form → Goes to validate.php

If errors → Redirect back to index.php with errors

If success → Redirect to welcome.php with data

✅ Session Variables Used:
$_SESSION['errors'] - Stores error messages

$_SESSION['old_data'] - Stores submitted form values

$_SESSION['valid_data'] - Stores validated data

✅ Validation Conditions Applied:
For NAME field:
// Condition 1: Not empty
if (empty($name)) {
    $errors[] = "Name is required";
} 
// Condition 2: Minimum length
elseif (strlen($name) < 2) {
    $errors[] = "Name must be at least 2 characters long";
} 
// Condition 3: Only letters and spaces
elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
    $errors[] = "Name can only contain letters and spaces";
}

For EMAIL field:

// Condition 1: Not empty
if (empty($email)) {
    $errors[] = "Email is required";
} 
// Condition 2: Valid email format
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

FILE STRUCTURE:

your-project-folder/
│
├── index.php      (Form page)
├── validate.php   (Validation handler)
└── welcome.php    (Success page)

SUMMARY:
1)Use 3 pages for better organization

2)Session-based approach is more secure

3)validate.php handles all validation logic

4)Each page has a specific purpose

5)Proper redirects prevent direct access

6)This is the recommended approach for professional form validation in PHP!
