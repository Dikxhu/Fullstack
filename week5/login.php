<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub Student Learning Resource Platform">
    <title>Login | LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<header class="header">
    <div class="container navbar">

        <a href="index.php" class="logo">Learn<span>Hub.</span></a>

        <nav>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#media">Media</a></li>
                <li><a href="index.php#about">About</a></li>
            </ul>
        </nav>

        <a href="register.php" class="nav-btn">Register</a>

    </div>
</header>


<main>

    <div class="container form-layout">

        <div class="form-main">

            <div class="section-heading">
                <div>
                    <span class="tag">WELCOME BACK</span>
                    <h2>Login to LearnHub</h2>
                    <p>Enter your credentials to access your account.</p>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <ul class="errors">
                    <li><?= htmlspecialchars($error) ?></li>
                </ul>
            <?php endif; ?>

            <div class="form-card">

                <form method="post">

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Login</button>
                        <a href="register.php" class="btn-cancel">Register</a>
                    </div>

                </form>

            </div>

        </div>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-card welcome-card">
                <h3>👋 Welcome Back!</h3>
                <p>Log in to manage courses, add new content, and keep your platform up to date.</p>
            </div>

            <div class="sidebar-card">
                <h3>📌 Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="index.php">← Back to Home</a></li>
                    <li><a href="register.php">Create an Account</a></li>
                </ul>
            </div>

            <div class="sidebar-card quote-card">
                <span>💡 DAILY MOTIVATION</span>
                <h3>"Education is the most powerful weapon which you can use to change the world."</h3>
                <p>— Nelson Mandela</p>
            </div>

        </aside>

    </div>

</main>


<!-- FOOTER -->
<footer class="footer">

    <div class="container footer-grid">

        <div>
            <a href="index.php" class="logo footer-logo">Learn<span>Hub.</span></a>
            <p>Your digital companion for knowledge, creativity, and academic success.</p>
        </div>

        <div>
            <h3>Quick Navigation</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="index.php#resources">Resources</a></li>
                <li><a href="index.php#media">Media</a></li>
            </ul>
        </div>

        <div>
            <h3>Learning Websites</h3>
            <ul>
                <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
                <li><a href="https://www.coursera.org/" target="_blank">Coursera</a></li>
                <li><a href="https://developer.mozilla.org/" target="_blank">MDN Web Docs</a></li>
            </ul>
        </div>

    </div>

    <div class="copyright">
        <p>© 2026 LearnHub. All Rights Reserved. | Student Learning Resource Platform</p>
    </div>

</footer>

</body>
</html>
