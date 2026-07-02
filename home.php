<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Sphere</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="logo-area">
                <img src="logo/logo.png" alt="logo">
                <h2>Student Sphere</h2>
            </div>

            <div class="menu-toggle" id="menuBtn">☰</div>
            <ul class="nav-links" id="navLinks">
                <li><a href="home.php">Home</a></li>
                <li><a href="forum.html">Forum</a></li>
                <li>
    <a href="dashboard.php" style="color:#E5E7EB; text-decoration:none;">
        👤 <?php echo $_SESSION['user_name']; ?>
    </a>
</li>

            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="image">
            <img src="images/1.png" alt="">
        </div>
        <h1>Learn Smarter, Grow Faster 🚀</h1>
        <p>All notes, video lectures, and AI doubt solving — in one place.</p>
    </section>

    <section class="classes">
        <h2>Select Your Class</h2>
        <div class="class-container">
            <a href="class html/10.html">
                <div class="card">class 10</div>
            </a>
            <a href="class html/11.html">
                <div class="card">class 11</div>
            </a>
            <a href="class html/12.html">
                <div class="card">class 12</div>
            </a>
            <a href="class html/BCA.html">
                <div class="card">BCA</div>
            </a>
        </div>
    </section>

    <section class="blogs">

        <!-- Motivation Quote -->
        <div class="quote">
            <h2>"Start where you are. Use what you have. Do what you can."</h2>
        </div>

        <!-- Blog 10th -->
        <div class="blog">
            <img src="images/10.webp" alt="">
            <div class="text">
                <h2>Class 10th</h2>
                <p>Complete notes, video lessons, and expert support to help Class 10 students succeed with confidence.”
                </p>
                <a href="class html/10.html" class="btn">Read More</a>
            </div>
        </div>

        <!-- Blog 11th -->
        <div class="blog reverse">
            <img src="images/11.webp" alt="">
            <div class="text">
                <h2>Class 11th</h2>
                <p>Explore well-structured science resources with easy-to-understand explanations for a strong start in
                    Class 11.</p>
                <a href="class html/11.html" class="btn">Read More</a>
            </div>
        </div>

        <!-- Blog 12th -->
        <div class="blog">
            <img src="images/12.webp" alt="">
            <div class="text">
                <h2>Class 12th</h2>
                <p>Strengthen your concepts with focused science resources and simplified explanations designed for
                    Class 12 success.</p>
                <a href="class html/12.html" class="btn">Read More</a>
            </div>
        </div>

        <!-- Blog BCA -->
        <div class="blog reverse">
            <img src="images/bca.webp" alt="">
            <div class="text">
                <h2>BCA</h2>
                <p>Explore programming, projects, and career-focused learning with complete resources and practical
                    guidance for BCA students.</p>
                <a href="class html/BCA.html" class="btn">Read More</a>
            </div>
        </div>

    </section>


    <!-- Chatbot -->
    <div class="chatbot" id="chatToggle"><a href="ai-chatbot/templates/index.html" id="chat">💬</a></div>

    <div class="chatbox" id="chatBox">
        <h4>AI Chatbot</h4>
        <p>Hello 👋 How can I help you?</p>
    </div>
    <hr style="background-color: black; height: 1px; border: none;">


    <footer class="footer">
        <div class="links">
            <div class="links-1">
                <ul>
                    <li>Site Information</li>
                    <li><a href="about.html">About us</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="forum.html">Forum</a></li>
                </ul>
            </div>

            <div class="links-1">
                <ul>
                    <li>Explore</li>
                    <li><a href="https://www.geeksforgeeks.org/problem-of-the-day">Practice Problem</a></li>

                </ul>
            </div>

            <div class="links-1">
                <ul>
                    <li>Tutorials</li>
                    <li><a href="https://www.geeksforgeeks.org/dsa/geeksforgeeks-practice-best-online-coding-platform/">Programming</a></li>
                    <li><a href="https://www.geeksforgeeks.org/web-tech/web-technology/">Web Technology</a></li>
                    <li><a href="https://www.geeksforgeeks.org/dsa/dsa-tutorial-learn-data-structures-and-algorithms/">DSA</a></li>
                </ul>
            </div>

            <div class="links-1">
                <ul>
                    <li>Preparation Corner</li>
                    <li><a href="https://www.geeksforgeeks.org/interview-prep/interview-corner/">Interview corner</a></li>
                    <li><a href="https://www.geeksforgeeks.org/aptitude/aptitude-questions-and-answers/">Aptitude</a></li>
                    <li><a href="https://www.geeksforgeeks.org/html/web-developer-interview-questions-and-answers/">Interview question</a></li>
                </ul>
            </div>

        </div>
        <hr style="background-color: black; height: 1px; border: none;">

        <div class="copyright">
            <h4>@StudentSphere, All rights reserved</h4>
        </div>
    </footer>

    <script src="app.js"></script>
</body>

</html>

