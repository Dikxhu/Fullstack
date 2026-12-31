<?php

require 'session_config.php';
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {

        // Check if username already taken
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {

            // Store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="LearnHub Student Learning Resource Platform">
    <title>Register | LearnHub</title>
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

        <a href="login.php" class="nav-btn">Login</a>

    </div>
</header>


<main>

    <div class="container form-layout">

        <div class="form-main">

            <div class="section-heading">
                <div>
                    <span class="tag">JOIN LEARNHUB</span>
                    <h2>Create an Account</h2>
                    <p>Register to manage courses and learning content.</p>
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
                            placeholder="Choose a username"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Choose a password"
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Register</button>
                        <a href="login.php" class="btn-cancel">Login</a>
                    </div>

                </form>

            </div>

        </div>


        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-card welcome-card">
                <h3>🎓 New Here?</h3>
                <p>Create your account to start managing courses and contributing to the learning platform.</p>
            </div>

            <div class="sidebar-card">
                <h3>📌 Quick Links</h3>
                <ul class="quick-links">
                    <li><a href="index.php">← Back to Home</a></li>
                    <li><a href="login.php">Already have an account?</a></li>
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
