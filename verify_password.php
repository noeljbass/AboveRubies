<?php
// Define your correct password
$correct_password = "aboverubies2025";

// Check if password is submitted
if(isset($_POST['password'])) {
    $password = $_POST['password'];

    // Verify password
    if($password === $correct_password) {
        // Password is correct, redirect to Google
        header("Location: https://www.convergepay.com/hosted-payments?ssl_txn_auth_token=0Z7Z%2BZtYRgOgBuVLGvlClAAAAY6beuKq");
        exit;
    } else {
        // Password is incorrect, display error message
        echo "Incorrect password. Please join our signal group to get access to this password.";
    }
}
?>
