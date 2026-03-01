<?php
include('../config/constants.php');

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Check if username or email exists
    $sql = "SELECT * FROM tbl_users WHERE username='$username' OR email='$username' LIMIT 1";
    $res = mysqli_query($conn, $sql);

    if ($res && mysqli_num_rows($res) === 1) {
        $user = mysqli_fetch_assoc($res);

        // Check if account is verified
        if ($user['is_verified'] != 1) {
            $_SESSION['error'] = "Please verify your email before logging in.";
        } 
        // Check password
        elseif (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_success'] = true;

            header("Location: ./index.php");
            exit;
        } else {
            $_SESSION['error'] = "Incorrect username or password.";
        }
    } else {
        $_SESSION['error'] = "Incorrect username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Sip & Snip</title>
    <style>
    @font-face {
        font-family: menufont;
        src: url(fonts/TAN-NIMBUS.otf);
    }

    body {
        font-family: Arial, sans-serif;
        margin: 0;
        background: #f7f7f7;
    }

    .main-content {
        height: 100vh;
        background-image: url(../images/bg-log.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .login-container {
        background: #816b57;
        padding: 40px 30px;
        border-radius: 10px;
        box-shadow: 4px 4px 20px black;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0.95;
        width: 100%;
        max-width: 400px;  
        min-width: 320px;  
        box-sizing: border-box;
    }

    h1 {
        font-family: menufont;
        font-size: 2rem;
        font-weight: bold;
        color: white;
        letter-spacing: 2px;
        text-shadow: 2px 2px 5px black;
        margin-bottom: 10px;
        text-align: center;
    }

    .login-container h2 {
        font-size: 1.5rem;
        font-weight: 750;
        color: white;
        text-shadow: 2px 2px 3px black;
        margin-bottom: 20px;
        text-align: center;
    }

    label {
        color: white;
        text-shadow: 2px 2px 3px black;
        font-size: 0.9rem;
        display: block;
        margin-bottom: 5px;
    }

    .login-container input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border-radius: 5px;
        border: 1px solid #ccc;
        box-sizing: border-box;
        font-size: 1rem;
    }

    .login-container button {
        width: 100%;
        padding: 12px;
        background: #37220f;
        border: none;
        color: white;
        border-radius: 5px;
        font-size: 1rem;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .login-container button:hover {
        background: #64462e;
    }

    .login-container p {
        text-align: center;
        margin-top: 10px;
        color: white;
        text-shadow: 1px 1px 0px black;
        font-size: 0.9rem;
    }

    .login-container a {
        color: #37220f;
        text-decoration: none;
        font-weight: bold;
    }

    .login-container a:hover {
        text-decoration: underline;
    }

    .error {
        color: #ff4d4d;
        font-size: 14px;
        text-align: center;
        margin-bottom: 10px;
        background: rgba(255, 0, 0, 0.1);
        padding: 5px;
        border-radius: 4px;
    }

    .success {
        color: #4CAF50;
        font-size: 14px;
        text-align: center;
        margin-bottom: 10px;
        background: rgba(0, 255, 0, 0.1);
        padding: 5px;
        border-radius: 4px;
    }

    @media (max-width: 768px) {
        .login-container {
            padding: 30px 20px;
        }
        h1 { font-size: 1.8rem; }
        .login-container h2 { font-size: 1.3rem; }
    }

    @media (max-width: 480px) {
        .login-container {
            padding: 25px 15px;
        }
        h1 { font-size: 1.5rem; }
        .login-container h2 { font-size: 1.2rem; }
    }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="login-container">
            <h1>Sip & Snip</h1>
            <h2>Sign in</h2>

            <?php
                if (isset($_SESSION['error'])) {
                    echo "<div class='error'>" . $_SESSION['error'] . "</div>";
                    unset($_SESSION['error']);
                }

                if (isset($_SESSION['success'])) {
                    echo "<div class='success'>" . $_SESSION['success'] . "</div>";
                    unset($_SESSION['success']);
                }
            ?>

            <form method="POST">
                <label>Email or Username:</label>
                <input type="text" name="username" placeholder="Username or Email" required>

                <label>Password: </label>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" name="login">Login</button>
            </form>

            <p>Don't have an account? <a href="user-register.php">Register here</a></p>
           
        </div>
    </div>
</body>
</html>
