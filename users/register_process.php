<?php
include('config.php');

if (isset($_POST['email'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(50)); // unique token

    $sql = "INSERT INTO users (name, email, password, token, is_verified) 
            VALUES ('$name', '$email', '$password', '$token', 0)";
    mysqli_query($conn, $sql);

    // Send verification email
    $subject = "Verify your account";
    $message = "Click this link to verify your account: " .
               "http://localhost/yourproject/verify.php?token=$token";
    $headers = "From: no-reply@yourwebsite.com";

    if (mail($email, $subject, $message, $headers)) {
        echo "A verification email has been sent to $email";
    } else {
        echo "Failed to send verification email.";
    }
}
?>
