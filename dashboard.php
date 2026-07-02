<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Student Sphere</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>🎓 StudentSphere</h2>
        <ul>
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="courses.html">📚 My Courses</a></li>
            <li><a href="forum.html">💬 Forum</a></li>
            <li><a href="#">⚙️ Settings</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>

        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">

        <!-- Top Navbar -->
        <div class="topbar">
            <h2>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</h2>
            <div class="profile">
                👤 <?php echo $_SESSION['user_name']; ?>
            </div>
        </div>

        <!-- Cards -->
        <div class="cards">

        <a href="courses.html" class="card">
            <h3>📘 Courses</h3>
            <p>Open your learning</p>
        </a>


            <a href="assignment.html" class="card">
                <h3>📝 Assignments</h3>
                
            </a>

            <a href="courses.html" class="card">
                <h3>💬 Messages</h3>
                <p> New Messages</p>
            </a>

            <a href="courses.html" class="card">
                <h3>⭐ Progress</h3>
                
            </a>

        </div>

    </div>

</div>

</body>
</html>
