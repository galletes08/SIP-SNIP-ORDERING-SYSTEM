<?php
include('../config/constants.php');
session_start();

if (isset($_GET['code'])) {
    $token = mysqli_real_escape_string($conn, $_GET['code']);

    // Check if token exists and account not verified yet
    $check_sql = "SELECT * FROM tbl_users WHERE token='$token' AND is_verified = 0 LIMIT 1";
    $check_res = mysqli_query($conn, $check_sql);

    if ($check_res && mysqli_num_rows($check_res) > 0) {
        // Update verification status
        $update_sql = "UPDATE tbl_users SET is_verified = 1, token = NULL WHERE token='$token'";
        if (mysqli_query($conn, $update_sql)) {
            echo "<script>
                alert('✅ Your email has been verified successfully! You can now log in.');
                window.location.href='user-login.php';
            </script>";
        } else {
            echo "<script>
                alert('❌ Verification failed due to a database error. Please try again.');
                window.location.href='index.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('⚠️ Invalid or already verified token.');
            window.location.href='index.php';
        </script>";
    }
} else {
    echo "<script>
        alert('⚠️ No verification token provided.');
        window.location.href='index.php';
    </script>";
}
?>
