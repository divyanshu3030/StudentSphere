<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "student_sphere");

if (!$conn) {
    die("Connection failed");
}

// ✅ Ye condition add kar
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        header("Location: home.php");
        exit();

    } else {
        echo "<script>alert('Invalid Email or Password ❌');</script>";
    }
}
?>


<!-- index.html -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Trendy Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css" />
</head>

<body>

    <div class="container">

        <!-- LEFT SIDE -->
        <div class="left">

            <div class="logo-area">
                <img src="logo/logo.png" alt="logo">
                <h2>Student Sphere</h2>
            </div>

            <h1>Welcome to <span style="color: orange;">Student Sphere</span></h1>
            <p>
            <h3>Learn Smarter, Grow <span style="color: aqua;">Faster </span>🚀</h3>
            <span>All your study materials in one place — from detailed notes and video lectures to instant
                <span style="color: aqua;">AI-powered</span> doubt solving. Stay focused, save time, and achieve your
                academic goals faster with <span style="color: aqua;">Student Sphere.</span> </span>
            </p>
        </div>

        <!-- RIGHT SIDE (LOGIN FORM) -->
        <div class="right">
            <div class="login-box">
                <h2>Login</h2>

                <form action="index.php" method="POST">
                    

                    <div class="input-box">
                        <input type="text" name="email" required>
                        <label>Email</label>
                    </div>

                    <div class="input-box">
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>



                    <button class="btn">Go to Login</button>


                    <p class="register">Don't have an account? <a href="register.html">Register</a></p>
                </form>
            </div>
        </div>

    </div>

</body>

</html>