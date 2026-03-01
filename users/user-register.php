<?php
include('../config/constants.php');
require '../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['register'])) {
    $username = trim(mysqli_real_escape_string($conn, $_POST['username']));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email']));
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // ✅ Validation rules
    if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        $_SESSION['error'] = "Only Gmail addresses (example@gmail.com) are allowed.";
    } elseif (!preg_match('/^(?=.{7,}$)(?![0-9]+$)[a-zA-Z0-9]+$/', $username)) {
        $_SESSION['error'] = "Username must be at least 7 characters and cannot be all numbers.";
    } elseif (strlen($password) < 7 || !preg_match('/[0-9]/', $password)) {
        $_SESSION['error'] = "Password must be at least 7 characters and include at least one number.";
    } elseif ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
    } else {
        $check_sql = "SELECT * FROM tbl_users WHERE username='$username' OR email='$email' LIMIT 1";
        $check_res = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_res) > 0) {
            $_SESSION['error'] = "Username or Email already exists.";
        } else {
            $token = md5(uniqid(rand(), true));
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'kennethbriangalletes@gmail.com';
                $mail->Password = 'vtyr tmgn hqeb uwsv';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('kennethbriangalletes@gmail.com', 'Sip & Snip');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Verify your Sip & Snip Account';
                $mail->Body = "
                    <h2>Welcome, $username!</h2>
                    <p>Thank you for registering at Sip & Snip.</p>
                    <p>Please click the link below to verify your email:</p>
                    <a href='http://localhost/coffee-order/users/verify.php?code=$token'>
                        Verify My Email
                    </a>
                ";

                if ($mail->send()) {
                    $insert_sql = "INSERT INTO tbl_users (username, email, password, token, is_verified, created_at)
                                   VALUES ('$username', '$email', '$hashed_password', '$token', 0, NOW())";
                    if (mysqli_query($conn, $insert_sql)) {
                        $_SESSION['success'] = "Registration successful! Please check your Gmail to verify your account.";
                    } else {
                        $_SESSION['error'] = "Database error. Please try again.";
                    }
                } else {
                    $_SESSION['error'] = "Failed to send verification email.";
                }
            } catch (Exception $e) {
                $_SESSION['error'] = "Email error: {$mail->ErrorInfo}";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | Sip & Snip</title>
<style>
@font-face {
    font-family: menufont;
    src: url(fonts/TAN-NIMBUS.otf);
}

body {
    font-family: Arial, sans-serif;
    background: url(../images/bg-log.jpg) center/cover no-repeat;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
}

.register-container {
    background: #816b57;
     opacity: 0.95;
    padding: 45px 50px;
    border-radius: 12px;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
    width: 380px;
    color: white;
}

h1 {
    font-family: menufont;
    text-align: center;
    font-size: 36px;
    margin-bottom: 5px;
      text-shadow: 2px 2px 5px black;
}

h2 {
    text-align: center;
    font-size: 22px;
    margin-bottom: 25px;
      text-shadow: 2px 2px 5px black;
}

label {
    font-weight: bold;
    display: block;
    margin-top: 10px;
      text-shadow: 2px 2px 5px black;
}

input {
    width: 95%;
    padding: 11px;
    border-radius: 5px;
    border: none;
    margin-top: 5px;
    margin-bottom: 4px;
    font-size: 15px;
}

.validation {
    display: block;
    font-size: 13px;
    margin-bottom: 8px;
}

.valid {
    color: #4CAF50;
}
.invalid {
    color: #ff4d4d;
}

button {
    width: 100%;
    padding: 12px;
   background: #37220f;
        border: none;
        color: white;
    border-radius: 5px;
    font-weight: bold;
    font-size: 16px;
    margin-top: 10px;
    cursor: pointer;
}

button:hover {
      background: #64462e;
}

.register-container a {
         color: #37220f;
        text-decoration: none;
        font-weight: bolder;
}

.register-container a:hover {
     text-decoration: underline;
}

p {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
       text-shadow: 1px 1px 0px black;
}

.error, .success {
    text-align: center;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 12px;
}

.error { background: rgba(255, 0, 0, 0.1); color: #ff4d4d; }
.success { background: rgba(0, 255, 0, 0.1); color: #4CAF50; }

@media (max-width: 480px) {
    .register-container {
        width: 300px;
        padding: 35px;
    }
}
</style>
</head>
<body>

<div class="register-container">
    <h1>Sip & Snip</h1>
    <h2>Create Account</h2>

    <?php
    if (isset($_SESSION['error'])) {
        echo "<div class='error'>{$_SESSION['error']}</div>";
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo "<div class='success'>{$_SESSION['success']}</div>";
        unset($_SESSION['success']);
    }
    ?>

    <form method="POST" id="registerForm">
        <label>Username:</label>
        <input type="text" name="username" id="username" placeholder="Enter username" required>
        <span id="user-valid" class="validation"></span>

        <label>Email:</label>
        <input type="email" name="email" id="email" placeholder="example@gmail.com" required>
        <span id="email-valid" class="validation"></span>

        <label>Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter password" required>
        <span id="pass-valid" class="validation"></span>

        <label>Confirm Password:</label>
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm password" required>

        <button type="submit" name="register">Register</button>
    </form>

    <p>Already have an account? <a href="user-login.php">Login here</a></p>
</div>

<script>
const email = document.getElementById('email');
const username = document.getElementById('username');
const password = document.getElementById('password');
const emailValid = document.getElementById('email-valid');
const userValid = document.getElementById('user-valid');
const passValid = document.getElementById('pass-valid');
const form = document.getElementById('registerForm');

// Email validation
email.addEventListener('input', () => {
    const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
    if (pattern.test(email.value)) {
        emailValid.textContent = '✅ Valid Gmail';
        emailValid.className = 'validation valid';
    } else {
        emailValid.textContent = '❌ Must be a Gmail address (example@gmail.com)';
        emailValid.className = 'validation invalid';
    }
});

// Username validation (min 7 chars, not all numbers)
username.addEventListener('input', () => {
    const pattern = /^(?=.{7,}$)(?![0-9]+$)[a-zA-Z0-9]+$/;
    if (pattern.test(username.value)) {
        userValid.textContent = '✅ Valid username';
        userValid.className = 'validation valid';
    } else {
        userValid.textContent = '❌ Min 7 chars, no symbols or all-numbers';
        userValid.className = 'validation invalid';
    }
});

// Password validation (min 7 chars, 1 number)
password.addEventListener('input', () => {
    const pattern = /^(?=.*[0-9]).{7,}$/;
    if (pattern.test(password.value)) {
        passValid.textContent = '✅ Strong password';
        passValid.className = 'validation valid';
    } else {
        passValid.textContent = '❌ Must be ≥7 chars & include a number';
        passValid.className = 'validation invalid';
    }
});

// Block submit if invalid
form.addEventListener('submit', (e) => {
    if (!/^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(email.value) ||
        !/^(?=.{7,}$)(?![0-9]+$)[a-zA-Z0-9]+$/.test(username.value) ||
        !/^(?=.*[0-9]).{7,}$/.test(password.value)) {
        e.preventDefault();
        alert("Please fix the highlighted errors before submitting.");
    }
});
</script>

</body>
</html>
