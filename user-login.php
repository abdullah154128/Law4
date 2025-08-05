<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="signup.css">
</head>

<body>

    <?php include('navbar.php') ?>

    <div class="form-wrapper">

        <form class="signup-form" action="user-login.php" method="POST">
            <h2>User Log-in</h2>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" placeholder="Email" required name="email">
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" placeholder="Password" required name="password">
            </div>

            <button type="submit" class="submit-btn" name="submit">Login</button>

            <p style="text-align: center; margin-top: 20px; font-size: 14px;">
                Don't have an account?
                <a href="user-signup.php" style="color: #27548A; text-decoration: none; font-weight: 500;">
                    Sign Up
                </a>
            </p>
        </form>
    </div>


    <?php include('footer.php') ?>
</body>

</html>

<?php
session_start();
include 'dbconnect.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        header("Location: user-dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials.";
    }
}
?>

