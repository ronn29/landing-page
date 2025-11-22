<?php
session_start();
require './db/dbconn.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $school_id = mysqli_real_escape_string($conn, $_POST['school_id']);
    $password = $_POST['password'];

    // Check if school_id exists in the database
    $query = "SELECT * FROM user_tbl WHERE school_id = '$school_id'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $hashed_password = $user['password'];

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['school_id'] = $user['school_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role']; 

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: ./admin/index.php");

            } elseif ($user['role'] === 'student') {
                header("Location: ./student/index.php");

            } elseif ($user['role'] === 'faculty') {
                header("Location: ./faculty/index.php");

            } else {
                $_SESSION['error'] = 'Unknown user role!';
                header('Location: login.php');
            }
            exit();
        } else {
            $_SESSION['error'] = 'Invalid password!';
            header('Location: login.php');
            exit();
        }
    } else {
        $_SESSION['error'] = 'School ID not found!';
        header('Location: login.php');
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tragabay Main - Login</title>
 
    <link rel="stylesheet" href="assets/css/free.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
</head>
<body>
    <header>
        <a href="#" class="logo">TRAGABAY</a>
        <img src="assets/img/pcb_logo.png" alt="">
        <img src="assets/img/guidance_logo.png" alt="">
        <ul class="navbar">
            <li><a href="#hero" class="hero-active" style="color: #ffffff;">Home</a></li>
        </ul>
    </header>

    <section class="login">
        <div class="login-container">
            <h2>Login</h2>

            <?php
            if (isset($_SESSION['error'])) {
                echo '<p style="color:red; font-size: 12px;">' . $_SESSION['error'] . '</p>';
                unset($_SESSION['error']);
            }
            ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label for="school_id"><span class="las la-user-alt"></span> School ID</label>
                    <input type="text" id="school_id" name="school_id" required>
                </div>

                <div class="input-group">
                    <label for="password"><span class="las la-lock"></span> Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="text"><a href="#">Forgot password?</a></div>
                <button type="submit" class="login-btn">Login</button>
                <div class="text"><a href="register.php">Sign up here</a></div>
            </form>
        </div>
    </section>
</body>
</html>
